<?php
// controllers/auth_controller.php  (gantikan isi file lama)
// Alur: nomor HP -> OTP -> profil -> masuk. Admin masuk dengan email dan kata sandi.

function loginForm()
{
    render('login', [
        'pageTitle' => 'Masuk',
        'extraCss'  => ['login.css'],
    ]);
}

// ---------- Fungsi internal ----------

function authFindUserByPhone(string $phone): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE no_hp = ? LIMIT 1');
    $stmt->execute([$phone]);
    return $stmt->fetch() ?: null;
}

function authFindUserById(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id_users = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** Tolak permintaan OTP baru jika yang sebelumnya masih terlalu baru. */
function authAssertCooldown(int $userId): void
{
    $stmt = db()->prepare('SELECT created_at FROM otp_codes WHERE id_users = ? ORDER BY id_otp_codes DESC LIMIT 1');
    $stmt->execute([$userId]);
    $last = $stmt->fetchColumn();

    if ($last) {
        $wait = (int) config('otp.resend_cooldown') - (time() - strtotime($last));
        if ($wait > 0) {
            throw new ApiException("Tunggu {$wait} detik sebelum meminta kode lagi.", 429);
        }
    }
}

/** Buat kode, simpan hash-nya, lalu kirim. */
function authIssueOtp(array $user, string $method): void
{
    $length = (int) config('otp.length');
    $code   = str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);

    $stmt = db()->prepare('INSERT INTO otp_codes (id_users, kode_hash, expired_at) VALUES (?, ?, ?)');
    $stmt->execute([
        $user['id_users'],
        password_hash($code, PASSWORD_DEFAULT),
        date('Y-m-d H:i:s', time() + (int) config('otp.ttl_seconds')),
    ]);

    authDeliverOtp($user['no_hp'], $code, $method);
}

function authDeliverOtp(string $phone, string $code, string $method): void
{
    if (config('otp.dev_mode')) {
        $dir = BASE_PATH . '/storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        file_put_contents(
            $dir . '/otp.log',
            sprintf("[%s] %s via %s: %s\n", date('Y-m-d H:i:s'), $phone, $method, $code),
            FILE_APPEND | LOCK_EX
        );
        return;
    }

    // PRODUKSI: panggil gateway WhatsApp atau SMS pilihan tim di sini (cURL ke API penyedia).
    throw new ApiException('Pengiriman OTP belum dikonfigurasi di server.', 501);
}

function authClearPending(): void
{
    unset(
        $_SESSION['pending_user_id'],
        $_SESSION['pending_phone'],
        $_SESSION['pending_role'],
        $_SESSION['otp_method'],
        $_SESSION['otp_verified'],
        $_SESSION['otp_origin']
    );
}

// ---------- Endpoint ----------

/** POST. Input: mode (login|register), country_code, phone, otp_method, account_type, origin (opsional). */
function authRequestOtp(array $in): array
{
    $mode   = ($in['mode'] ?? 'login') === 'register' ? 'register' : 'login';
    $method = in_array($in['otp_method'] ?? '', ['whatsapp', 'sms'], true) ? $in['otp_method'] : 'whatsapp';
    $origin = in_array($in['origin'] ?? '', ['login', 'register', 'driver_login', 'driver_register'], true)
        ? $in['origin']
        : $mode;

    $cc = preg_replace('/\D/', '', inputString($in, 'country_code', 6));
    $cc = $cc !== '' ? $cc : '62';

    $phone = normalizePhone($cc, inputString($in, 'phone', 20));
    $user  = authFindUserByPhone($phone);

    if ($mode === 'login') {
        if (!$user || $user['nama'] === '') {
            throw new ApiException('Nomor ini belum terdaftar. Silakan daftar dulu.', 404);
        }
        if ($user['role'] === 'admin') {
            throw new ApiException('Akun admin masuk lewat email dan kata sandi.', 403);
        }
    } else {
        if ($user && $user['nama'] !== '') {
            throw new ApiException('Nomor ini sudah terdaftar. Silakan masuk.', 409);
        }

        $role = in_array($in['account_type'] ?? '', ['penumpang', 'driver'], true) ? $in['account_type'] : 'penumpang';

        if ($user) {
            db()->prepare('UPDATE users SET role = ? WHERE id_users = ?')->execute([$role, $user['id_users']]);
        } else {
            // Baris sementara: nama diisi nanti di langkah profil.
            db()->prepare("INSERT INTO users (nama, no_hp, role) VALUES ('', ?, ?)")->execute([$phone, $role]);
        }
        $user = authFindUserByPhone($phone);
    }

    authAssertCooldown((int) $user['id_users']);
    authIssueOtp($user, $method);

    authClearPending();
    $_SESSION['pending_user_id'] = (int) $user['id_users'];
    $_SESSION['pending_phone']   = '+' . $cc . ' ' . substr($phone, strlen($cc));
    $_SESSION['pending_role']    = $user['role'];
    $_SESSION['otp_method']      = $method;
    $_SESSION['otp_origin']      = $origin;

    return [
        'message'  => 'Kode OTP sudah dikirim.',
        'cooldown' => (int) config('otp.resend_cooldown'),
    ];
}

/** POST. Input opsional: otp_method (whatsapp|sms). */
function authResendOtp(array $in): array
{
    $userId = (int) ($_SESSION['pending_user_id'] ?? 0);
    $user   = $userId ? authFindUserById($userId) : null;

    if (!$user) {
        throw new ApiException('Sesi verifikasi berakhir. Mulai lagi dari awal.', 400);
    }

    $method = in_array($in['otp_method'] ?? '', ['whatsapp', 'sms'], true)
        ? $in['otp_method']
        : ($_SESSION['otp_method'] ?? 'whatsapp');

    authAssertCooldown($userId);
    authIssueOtp($user, $method);
    $_SESSION['otp_method'] = $method;

    return ['message' => 'Kode OTP baru sudah dikirim.', 'cooldown' => (int) config('otp.resend_cooldown')];
}

/** POST. Input: otp_code. Hasil 'next': register-profile | landing. */
function authVerifyOtp(array $in): array
{
    $userId = (int) ($_SESSION['pending_user_id'] ?? 0);
    if (!$userId) {
        throw new ApiException('Sesi verifikasi berakhir. Mulai lagi dari awal.', 400);
    }

    $length = (int) config('otp.length');
    $code   = inputString($in, 'otp_code', 10);

    if (!preg_match('/^\d{' . $length . '}$/', $code)) {
        throw new ApiException("Masukkan {$length} digit kode OTP.", 422);
    }

    $stmt = db()->prepare(
        'SELECT * FROM otp_codes WHERE id_users = ? AND used_at IS NULL ORDER BY id_otp_codes DESC LIMIT 1'
    );
    $stmt->execute([$userId]);
    $otp = $stmt->fetch();

    if (!$otp) {
        throw new ApiException('Kode OTP tidak ditemukan. Minta kode baru.', 404);
    }
    if (strtotime($otp['expired_at']) < time()) {
        throw new ApiException('Kode OTP sudah kedaluwarsa. Minta kode baru.', 410);
    }
    if ((int) $otp['attempts'] >= (int) config('otp.max_attempts')) {
        throw new ApiException('Terlalu banyak percobaan. Minta kode baru.', 429);
    }

    if (!password_verify($code, $otp['kode_hash'])) {
        db()->prepare('UPDATE otp_codes SET attempts = attempts + 1 WHERE id_otp_codes = ?')
            ->execute([$otp['id_otp_codes']]);
        throw new ApiException('Kode OTP salah.', 422);
    }

    // Tandai terpakai. rowCount 0 berarti kode yang sama baru saja dipakai permintaan lain.
    $mark = db()->prepare('UPDATE otp_codes SET used_at = ? WHERE id_otp_codes = ? AND used_at IS NULL');
    $mark->execute([date('Y-m-d H:i:s'), $otp['id_otp_codes']]);
    if ($mark->rowCount() === 0) {
        throw new ApiException('Kode OTP sudah dipakai.', 409);
    }

    db()->prepare('UPDATE users SET is_verified = 1 WHERE id_users = ?')->execute([$userId]);
    $user = authFindUserById($userId);

    // Pengguna baru: lanjut isi profil.
    if ($user['nama'] === '') {
        $_SESSION['otp_verified'] = true;
        return ['next' => 'register-profile'];
    }

    $origin        = $_SESSION['otp_origin'] ?? 'login';
    $driver        = authDriverSummary((int) $user['id_users']);
    $isDriverLogin = in_array($origin, ['driver_login', 'driver_register'], true)
        || $user['role'] === 'driver';

    loginUser($user, $isDriverLogin ? 'driver' : 'penumpang');
    authClearPending();

    if ($isDriverLogin) {
        if (!$driver) {
            return ['next' => 'driver-berkas'];
        }
        if ($driver['status_verifikasi'] !== 'disetujui') {
            return ['next' => 'driver-aktivasi'];
        }
        return ['next' => 'driver-dashboard'];
    }

    return ['next' => 'landing'];
}

/** POST multipart. Input: name, terms, quiet_ride, account_type, file avatar. Hasil 'next': landing | driver-register. */
function authSaveProfile(array $in, array $files = []): array
{
    $userId = (int) ($_SESSION['pending_user_id'] ?? 0);
    if (!$userId || empty($_SESSION['otp_verified'])) {
        throw new ApiException('Verifikasi OTP dulu sebelum mengisi profil.', 403);
    }

    $name = inputString($in, 'name', 100);
    if (mb_strlen($name) < 2) {
        throw new ApiException('Nama minimal 2 karakter.', 422);
    }
    if (empty($in['terms'])) {
        throw new ApiException('Persetujuan syarat dan ketentuan wajib dicentang.', 422);
    }

    $role  = in_array($in['account_type'] ?? '', ['penumpang', 'driver'], true)
        ? $in['account_type']
        : ($_SESSION['pending_role'] ?? 'penumpang');
    $quiet = empty($in['quiet_ride']) ? 0 : 1;

    $foto = null;
    $avatar = $files['avatar'] ?? null;
    if ($avatar && ($avatar['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $foto = saveUploadedImage($avatar, 'avatar', 'user' . $userId);
    }

    db()->prepare('UPDATE users SET nama = ?, role = ?, quiet_ride = ?, foto = COALESCE(?, foto) WHERE id_users = ?')
        ->execute([$name, $role, $quiet, $foto, $userId]);

    $user = authFindUserById($userId);
    loginUser($user);
    authClearPending();

    return ['next' => $user['role'] === 'driver' ? 'driver-register' : 'landing'];
}

/** POST. Input: email, password. Khusus role admin. */
function authAdminLogin(array $in): array
{
    // Pembatas sederhana berbasis sesi. Untuk produksi pakai pembatas di sisi server (IP atau akun).
    $fails = $_SESSION['admin_fails'] ?? ['count' => 0, 'since' => time()];
    if (time() - $fails['since'] > 300) {
        $fails = ['count' => 0, 'since' => time()];
    }
    if ($fails['count'] >= 5) {
        throw new ApiException('Terlalu banyak percobaan. Coba lagi beberapa menit lagi.', 429);
    }

    $email    = inputString($in, 'email', 100);
    $password = is_string($in['password'] ?? null) ? $in['password'] : '';

    $stmt = db()->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if (!$admin || !$admin['password_hash'] || !password_verify($password, $admin['password_hash'])) {
        $fails['count']++;
        $_SESSION['admin_fails'] = $fails;
        throw new ApiException('Email atau kata sandi salah.', 401);
    }

    unset($_SESSION['admin_fails']);
    loginUser($admin);
    return ['next' => 'admin-beranda'];
}

function authLogout(array $in): array
{
    logoutUser();
    return ['message' => 'Kamu sudah keluar.'];
}

function authMe(array $in): array
{
    return ['user' => currentUser()];
}

/** POST multipart/JSON. Input: name, email (opsional), quiet_ride, file avatar (opsional). */
function authUpdateProfile(array $in, array $files = []): array
{
    $sessionUser = requireLogin();
    $userId = (int) $sessionUser['id'];

    $name = inputString($in, 'name', 100);
    if (mb_strlen($name) < 2) {
        throw new ApiException('Nama minimal 2 karakter.', 422);
    }

    $emailRaw = inputString($in, 'email', 100);
    $email = $emailRaw !== '' ? $emailRaw : null;
    if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new ApiException('Format alamat email tidak valid.', 422);
    }

    $quiet = empty($in['quiet_ride']) ? 0 : 1;

    $currentRow = authFindUserById($userId);
    if (!$currentRow) {
        throw new ApiException('Akun tidak ditemukan.', 404);
    }

    $foto = null;
    $avatar = $files['avatar'] ?? null;
    if ($avatar && ($avatar['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $foto = saveUploadedImage($avatar, 'avatar', 'user' . $userId);
    }

    try {
        db()->prepare(
            'UPDATE users
             SET nama = ?, email = ?, quiet_ride = ?, foto = COALESCE(?, foto)
             WHERE id_users = ?'
        )->execute([$name, $email, $quiet, $foto, $userId]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            throw new ApiException('Alamat email ini sudah digunakan akun lain.', 409);
        }
        throw $e;
    }

    if ($foto && !empty($currentRow['foto'])) {
        deleteStoredFile($currentRow['foto']);
    }

    $updated = authFindUserById($userId);
    loginUser($updated, $sessionUser['active_mode'] ?? null);

    return ['user' => currentUser(), 'message' => 'Profil berhasil diperbarui.'];
}
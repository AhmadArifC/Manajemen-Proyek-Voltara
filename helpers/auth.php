<?php
// helpers/auth.php
// Sesi login dan pembatasan akses berdasarkan role.

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Ambil ringkasan data driver berdasarkan id_users (tanpa bergantung pada controller). */
function authDriverSummary(int $userId): ?array
{
    try {
        $stmt = db()->prepare(
            'SELECT id_drivers, merek_tipe, plat_nomor, status_verifikasi, status_online
             FROM drivers WHERE id_users = ? LIMIT 1'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Tentukan label status akun yang tampil di header berdasarkan role DB dan status driver. */
function authStatusLabel(string $role, ?array $driver): string
{
    if ($role === 'admin') {
        return 'Admin';
    }
    if ($role === 'driver' || ($driver && $driver['status_verifikasi'] === 'disetujui')) {
        return 'Mitra Driver';
    }
    if ($driver) {
        return 'Calon Driver';
    }
    return 'Pelanggan';
}

/** Simpan pengguna ke sesi dengan bentuk data yang dipakai header.php (Opsi 1: 1 akun bisa 2 mode). */
function loginUser(array $row, ?string $preferredMode = null): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }

    $driver = ($row['role'] !== 'admin') ? authDriverSummary((int) $row['id_users']) : null;
    $isApprovedDriver = $driver && $driver['status_verifikasi'] === 'disetujui';

    if ($row['role'] === 'admin') {
        $mode = 'admin';
    } elseif ($preferredMode === 'driver' && $isApprovedDriver) {
        $mode = 'driver';
    } elseif ($preferredMode === 'penumpang') {
        $mode = 'penumpang';
    } elseif ($row['role'] === 'driver' && $isApprovedDriver) {
        $mode = 'driver';
    } else {
        $mode = 'penumpang';
    }

    $_SESSION['user'] = [
        'id'            => (int) $row['id_users'],
        'name'          => $row['nama'],
        'phone'         => $row['no_hp'],
        'role'          => $row['role'],
        'account_type'  => $row['role'],
        'active_mode'   => $mode,
        'is_driver'     => (bool) $driver,
        'driver_status' => $driver['status_verifikasi'] ?? null,
        'vehicle_name'  => $driver['merek_tipe'] ?? null,
        'vehicle_plate' => $driver['plat_nomor'] ?? null,
        'status'        => authStatusLabel($row['role'], $driver),
        'quiet_ride'    => (bool) ($row['quiet_ride'] ?? false),
    ];
}

/** Sinkronkan ulang data sesi dengan database (mis. setelah admin menyetujui driver). */
function refreshCurrentUser(): ?array
{
    $user = currentUser();
    if (!$user || empty($user['id'])) {
        return null;
    }

    try {
        $stmt = db()->prepare('SELECT * FROM users WHERE id_users = ? LIMIT 1');
        $stmt->execute([(int) $user['id']]);
        $row = $stmt->fetch();
        if (!$row) {
            logoutUser();
            return null;
        }
        loginUser($row, $user['active_mode'] ?? null);
        return currentUser();
    } catch (Throwable $e) {
        return $user;
    }
}

/** Ubah mode tampilan aktif antara penumpang dan driver tanpa mengubah status/role asli akun. */
function setActiveMode(string $mode): void
{
    if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') === 'admin') {
        return;
    }
    if ($mode === 'driver' && ($_SESSION['user']['driver_status'] ?? null) === 'disetujui') {
        $_SESSION['user']['active_mode'] = 'driver';
    } else {
        $_SESSION['user']['active_mode'] = 'penumpang';
    }
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function requireLogin(): array
{
    $user = currentUser();
    if (!$user) {
        throw new ApiException('Silakan masuk terlebih dahulu.', 401);
    }
    return $user;
}

function requireRole(string ...$roles): array
{
    $user = requireLogin();

    if ($user['role'] === 'admin') {
        if (!in_array('admin', $roles, true)) {
            throw new ApiException('Akun admin tidak dapat mengakses fitur ini.', 403);
        }
        return $user;
    }

    // Opsi 1: pengguna non-admin (penumpang/driver) memakai 1 akun yang sama untuk 2 mode.
    $allowedNonAdmin = array_intersect($roles, ['penumpang', 'driver']);
    if (empty($allowedNonAdmin)) {
        throw new ApiException('Kamu tidak punya akses ke fitur ini.', 403);
    }

    return $user;
}

/** Guard halaman PHP: wajib login sebagai pengguna (non-admin). */
function requirePageLogin(string $redirectPath = '/views/pages/public/login.php'): array
{
    $user = refreshCurrentUser();
    if (!$user) {
        header('Location: ' . BASE_URL . $redirectPath);
        exit;
    }
    if ($user['role'] === 'admin') {
        header('Location: ' . BASE_URL . '/views/pages/admin/beranda.php');
        exit;
    }
    return $user;
}

/** Guard halaman PHP: wajib login sebagai admin. */
function requireAdminPage(): array
{
    $user = refreshCurrentUser();
    if (!$user || $user['role'] !== 'admin') {
        header('Location: ' . BASE_URL . '/views/pages/admin/login.php');
        exit;
    }
    return $user;
}

/** Guard halaman PHP: wajib login & cek status pendaftaran driver. */
function requireDriverPage(bool $requireApproved = true): array
{
    $user = requirePageLogin('/views/pages/driver/driver.php');

    if (!$user['is_driver']) {
        header('Location: ' . BASE_URL . '/views/pages/driver/driver-berkas.php');
        exit;
    }

    if ($requireApproved && $user['driver_status'] !== 'disetujui') {
        header('Location: ' . BASE_URL . '/views/pages/driver/driver-aktivasi.php');
        exit;
    }

    if ($user['driver_status'] === 'disetujui') {
        setActiveMode('driver');
    }

    return currentUser();
}

/** Nama tujuan logis diubah menjadi URL halaman. */
function authRedirectUrl(string $next): string
{
    $map = [
        'register-profile' => '/views/pages/public/register-profile.php',
        'driver-register'  => '/views/pages/driver/driver-berkas.php',
        'driver-daftar'    => '/views/pages/driver/driver-daftar.php',
        'driver-berkas'    => '/views/pages/driver/driver-berkas.php',
        'driver-aktivasi'  => '/views/pages/driver/driver-aktivasi.php',
        'driver-dashboard' => '/views/pages/driver/driver-dashboard.php',
        'admin-beranda'    => '/views/pages/admin/beranda.php',
        'landing'          => '/views/pages/landing.php',
    ];

    return BASE_URL . ($map[$next] ?? $map['landing']);
}

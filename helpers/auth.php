<?php
// helpers/auth.php
// Sesi login dan pembatasan akses berdasarkan role.

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Simpan pengguna ke sesi dengan bentuk data yang dipakai header.php. */
function loginUser(array $row): void
{
    session_regenerate_id(true);

    $labels = [
        'penumpang' => 'Pelanggan',
        'driver'    => 'Mitra Driver',
        'admin'     => 'Admin',
    ];

    $_SESSION['user'] = [
        'id'           => (int) $row['id_users'],
        'name'         => $row['nama'],
        'phone'        => $row['no_hp'],
        'role'         => $row['role'],
        'account_type' => $row['role'],
        'status'       => $labels[$row['role']] ?? 'Pelanggan',
        'quiet_ride'   => (bool) ($row['quiet_ride'] ?? false),
    ];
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
    if (!in_array($user['role'], $roles, true)) {
        throw new ApiException('Kamu tidak punya akses ke fitur ini.', 403);
    }
    return $user;
}

/** Nama tujuan logis diubah menjadi URL halaman. Sesuaikan jika halaman baru sudah ada. */
function authRedirectUrl(string $next): string
{
    $map = [
        'register-profile' => '/views/pages/public/register-profile.php',
        'driver-register'  => '/views/pages/driver/driver-register.php',   // halaman ini belum ada di repo
        'landing'          => '/views/pages/landing.php',
    ];

    return BASE_URL . ($map[$next] ?? $map['landing']);
}

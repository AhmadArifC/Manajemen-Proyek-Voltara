<?php
// bootstrap.php  (taruh di root proyek, sejajar dengan index.php)
// Dipanggil paling awal oleh setiap halaman dan oleh api/index.php.

date_default_timezone_set('Asia/Jakarta');

define('BASE_PATH', __DIR__);
define('BASE_URL', '/voltara-app');   // samakan dengan nama folder di htdocs

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once BASE_PATH . '/helpers/functions.php';   // render() milik repo
require_once BASE_PATH . '/helpers/http.php';
require_once BASE_PATH . '/helpers/db.php';
require_once BASE_PATH . '/helpers/auth.php';

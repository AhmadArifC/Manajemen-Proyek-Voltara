<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/pages/driver/driver.php');
    exit;
}

try {
    authRequestOtp([
        'mode'         => 'login',
        'require_role' => 'driver',
        'country_code' => '+62',
        'phone'        => $_POST['phone'] ?? '',
        'otp_method'   => $_POST['otp_method'] ?? 'whatsapp',
    ]);
    header('Location: ' . BASE_URL . '/views/pages/public/verifikasi-otp.php');
} catch (ApiException $e) {
    $_SESSION['driver_error'] = $e->getMessage();
    $_SESSION['driver_phone'] = $_POST['phone'] ?? '';
    header('Location: ' . BASE_URL . '/views/pages/driver/driver.php');
}
exit;
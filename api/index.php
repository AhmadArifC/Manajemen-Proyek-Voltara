<?php
// api/index.php
// Pintu masuk tunggal untuk semua panggilan JSON dari JavaScript.
// Contoh: POST /voltara-app/api/index.php?r=order/create

require __DIR__ . '/../bootstrap.php';

foreach (['auth', 'order', 'driver', 'review', 'admin'] as $name) {
    require_once BASE_PATH . '/controllers/' . $name . '_controller.php';
}

// 'rute' => [metode HTTP, nama fungsi]
$routes = [
    // Autentikasi
    'auth/request-otp'       => ['POST', 'authRequestOtp'],
    'auth/resend-otp'        => ['POST', 'authResendOtp'],
    'auth/verify-otp'        => ['POST', 'authVerifyOtp'],
    'auth/save-profile'      => ['POST', 'authSaveProfile'],
    'auth/update-profile'    => ['POST', 'authUpdateProfile'],
    'auth/admin-login'       => ['POST', 'authAdminLogin'],
    'auth/logout'            => ['POST', 'authLogout'],
    'auth/me'                => ['GET',  'authMe'],

    // Penumpang
    'order/create'           => ['POST', 'orderCreate'],
    'order/status'           => ['GET',  'orderStatus'],
    'order/choose-offer'     => ['POST', 'orderChooseOffer'],
    'order/cancel'           => ['POST', 'orderCancel'],
    'order/history'          => ['GET',  'historyList'],
    'review/create'          => ['POST', 'reviewCreate'],

    // Driver
    'driver/register'        => ['POST', 'driverRegister'],
    'driver/upload-document' => ['POST', 'driverUploadDocument'],
    'driver/status'          => ['GET',  'driverStatus'],
    'driver/online'          => ['POST', 'driverSetOnline'],
    'driver/location'        => ['POST', 'driverUpdateLocation'],
    'driver/nearby-orders'   => ['GET',  'driverNearbyOrders'],
    'driver/offer'           => ['POST', 'driverSubmitOffer'],
    'driver/trip'            => ['POST', 'driverUpdateTrip'],

    // Admin
    'admin/pending-drivers'  => ['GET',  'adminPendingDrivers'],
    'admin/review-document'  => ['POST', 'adminReviewDocument'],
    'admin/review-driver'    => ['POST', 'adminReviewDriver'],
    'admin/document-file'    => ['GET',  'adminDocumentFile'],
];

try {
    $route = $_GET['r'] ?? '';

    if (!isset($routes[$route])) {
        throw new ApiException('Endpoint tidak ditemukan.', 404);
    }

    [$method, $handler] = $routes[$route];

    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        throw new ApiException('Metode HTTP tidak diizinkan.', 405);
    }

    if ($method === 'POST') {
        verifyOrigin();
    }

    // Argumen kedua ($_FILES) hanya dibaca oleh fungsi yang memintanya, yang lain mengabaikannya.
    $data = $handler(array_merge($_GET, requestData()), $_FILES);

    jsonResponse(['ok' => true, 'data' => $data]);

} catch (ApiException $e) {
    jsonResponse(['ok' => false, 'message' => $e->getMessage()], $e->status);

} catch (Throwable $e) {
    error_log('[VOLTARA] ' . $e);
    jsonResponse(['ok' => false, 'message' => 'Terjadi kesalahan pada server.'], 500);
}

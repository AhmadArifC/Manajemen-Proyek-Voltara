
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

// PROSES PERMINTAAN OTP JIKA DIKIRIM LANGSUNG KE HALAMAN INI
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'request_otp'
) {
    try {
        authRequestOtp([
            'mode'         => 'login',
            'origin'       => 'driver_login',
            'country_code' => '+62',
            'phone'        => $_POST['phone'] ?? '',
            'otp_method'   => $_POST['otp_method'] ?? 'whatsapp',
        ]);
        header('Location: ' . $base . '/views/pages/driver/driver-verifikasi.php');
    } catch (ApiException $e) {
        $_SESSION['driver_error'] = $e->getMessage();
        header('Location: ' . $base . '/views/pages/driver/driver.php');
    }
    exit;
}

// PASTIKAN SESI VERIFIKASI OTP TERSEDIA
if (empty($_SESSION['pending_user_id']) || empty($_SESSION['pending_phone'])) {
    $_SESSION['driver_error'] = 'Silakan masukkan nomor HP terlebih dahulu.';
    header('Location: ' . $base . '/views/pages/driver/driver.php');
    exit;
}

// PROSES VERIFIKASI OTP MELALUI BACKEND
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'verify_otp'
) {
    try {
        $hasil = authVerifyOtp([
            'otp_code' => $_POST['otp_code'] ?? '',
        ]);

        if ($hasil['next'] === 'register-profile') {
            $driverName = trim($_SESSION['driver_name'] ?? '');
            if ($driverName !== '') {
                $profileResult = authSaveProfile([
                    'name'         => $driverName,
                    'account_type' => 'driver',
                    'terms'        => '1',
                ]);
                header('Location: ' . authRedirectUrl($profileResult['next']));
                exit;
            }
        }

        header('Location: ' . authRedirectUrl($hasil['next']));
    } catch (ApiException $e) {
        $_SESSION['driver_otp_error'] = $e->getMessage();
        header('Location: ' . $base . '/views/pages/driver/driver-verifikasi.php');
    }
    exit;
}

// PENGATURAN HALAMAN
$pageTitle = 'VOLTARA - Verifikasi OTP Driver';
$pageCss = 'driver-verifikasi.css';
$pageJs = 'driver/driver-verifikasi.js';
$activePage = '';

$isLoginPage = true;
$isPublicPage = false;

$showHeader = false;
$showFooter = false;

$phoneNumber = $_SESSION['pending_phone'];
$otpMethod = $_SESSION['otp_method'] ?? 'whatsapp';
$backUrl = ($_SESSION['otp_origin'] ?? '') === 'driver_login'
    ? $base . '/views/pages/driver/driver.php'
    : $base . '/views/pages/driver/driver-daftar.php';

$otpError = $_SESSION['driver_otp_error'] ?? '';
unset($_SESSION['driver_otp_error']);

ob_start();

?>

<div class="otp-page">

    <div class="otp-card">

        <!-- TOP NAVIGATION -->
        <div class="otp-top">

      <a
    href="<?= htmlspecialchars($backUrl) ?>"
    class="change-number"
>
    <span>←</span>
    GANTI NOMOR
</a>

            <span class="electric-badge">
                ⚡ 100% ELECTRIC
            </span>

        </div>

        <!-- HEADER -->
        <div class="otp-heading">

            <span class="security-badge">
                ◈ VERIFIKASI KEAMANAN DRIVER
            </span>

            <h1>Masukkan 4 Digit Kode OTP</h1>

            <p>
                Kode telah dikirim melalui
                <?= $otpMethod === 'sms' ? 'SMS' : 'WhatsApp' ?>
                ke
            </p>

            <span class="otp-phone">
                <?= htmlspecialchars($phoneNumber) ?>
                <span>↗</span>
            </span>

        </div>

        <!-- ERROR -->
        <?php if (!empty($otpError)): ?>
            <div class="otp-error">
                <?= htmlspecialchars($otpError) ?>
            </div>
        <?php endif; ?>

        <!-- OTP FORM -->
        <form
            class="otp-form"
            method="POST"
            action=""
            id="driverOtpForm"
        >

            <input type="hidden" name="action" value="verify_otp">

            <div class="otp-inputs">

                <input
                    type="text"
                    class="otp-digit"
                    inputmode="numeric"
                    maxlength="1"
                    autocomplete="one-time-code"
                    aria-label="Digit OTP pertama"
                    required
                    autofocus
                >

                <input
                    type="text"
                    class="otp-digit"
                    inputmode="numeric"
                    maxlength="1"
                    aria-label="Digit OTP kedua"
                    required
                >

                <input
                    type="text"
                    class="otp-digit"
                    inputmode="numeric"
                    maxlength="1"
                    aria-label="Digit OTP ketiga"
                    required
                >

                <input
                    type="text"
                    class="otp-digit"
                    inputmode="numeric"
                    maxlength="1"
                    aria-label="Digit OTP keempat"
                    required
                >

            </div>

            <input type="hidden" name="otp_code" id="otpCode">

            <!-- OTP STATUS -->
            <div class="otp-status" id="otpStatus">
                <span>✓</span>
                Kode OTP lengkap terdeteksi
            </div>

            <!-- RESEND TIMER -->
            <div class="otp-resend">

                <p>
                    ◷ Kirim ulang kode dalam
                    <strong id="countdown">00:48</strong>
                </p>

                <button
                    type="button"
                    id="resendOtp"
                    class="resend-button"
                    disabled
                >
                    Kirim ulang kode
                </button>

            </div>

            <!-- SMS FALLBACK -->
            <button
                type="button"
                class="sms-fallback"
                id="smsFallback"
            >
                Kirim via SMS biasa jika WhatsApp terkendala
            </button>

            <input
                type="hidden"
                name="otp_method"
                id="otpMethod"
                value="<?= htmlspecialchars($otpMethod) ?>"
            >

            <!-- CASH INFORMATION -->
            <div class="otp-cash-info">

                <span class="cash-icon">▣</span>

                <div class="cash-text">
                    <strong>Tunai ke Driver</strong>
                    <p>Deal harganya langsung di jalan</p>
                </div>

                <span class="cash-badge">100% CASH</span>

            </div>

            <!-- SUBMIT -->
            <button type="submit" class="otp-submit">
                Verifikasi & Lanjutkan
            </button>

            <!-- FOOTER NOTES -->
            <div class="otp-security-note">
                <span>♙</span>
                Bebas password dan repot. Kerahasiaan data dijamin aman.
            </div>

            <div class="otp-emission">
                <span></span>
                0 Gram Emisi Perjalanan Bersama Voltara
            </div>

        </form>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

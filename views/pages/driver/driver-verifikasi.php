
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

      <a href="<?= htmlspecialchars($backUrl) ?>" class="change-number">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/>
    </svg>
    GANTI NOMOR
</a>

<span class="electric-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
    100% ELECTRIC
</span>

        </div>

        <!-- HEADER -->
        <div class="otp-heading">

           <span class="security-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/>
        <path d="M9 12l2 2 4-4"/>
    </svg>
    VERIFIKASI KEAMANAN DRIVER
</span>

            <h1>Masukkan 4 Digit Kode OTP</h1>

            <p>
                Kode telah dikirim melalui
                <?= $otpMethod === 'sms' ? 'SMS' : 'WhatsApp' ?>
                ke
            </p>

           <span class="otp-phone">
    <?= htmlspecialchars($phoneNumber) ?>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M7 17L17 7"/><path d="M8 7h9v9"/>
    </svg>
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
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
    Kode OTP lengkap terdeteksi
</div>

            <!-- RESEND TIMER -->
            <div class="otp-resend">

                <p>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    </svg>
    Kirim ulang kode dalam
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

<span class="cash-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/>
        <circle cx="12" cy="12" r="2.5"/>
        <path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</span>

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
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="4" y="11" width="16" height="10" rx="2"/>
        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
    </svg>
    Bebas password dan repot. Kerahasiaan data dijamin aman.
</div>

<div class="otp-emission">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/>
        <path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
    </svg>
    0 Gram Emisi Perjalanan Bersama Voltara
</div>

        </form>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

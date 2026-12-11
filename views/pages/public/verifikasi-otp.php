
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

// Pastikan sesi verifikasi OTP tersedia
if (empty($_SESSION['pending_user_id']) || empty($_SESSION['pending_phone'])) {
    $_SESSION['error'] = 'Silakan masukkan nomor HP terlebih dahulu.';
    header('Location: ' . $base . '/views/pages/public/login.php');
    exit;
}

// Proses verifikasi OTP melalui backend
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $hasil = authVerifyOtp([
            'otp_code' => $_POST['otp_code'] ?? '',
        ]);
        header('Location: ' . authRedirectUrl($hasil['next']));
    } catch (ApiException $e) {
        $_SESSION['otp_error'] = $e->getMessage();
        header('Location: ' . $base . '/views/pages/public/verifikasi-otp.php');
    }
    exit;
}

$backUrl = ($_SESSION['otp_origin'] ?? '') === 'login'
    ? $base . '/views/pages/public/login.php'
    : $base . '/views/pages/public/register-verifikasi.php';

// Pengaturan halaman
$pageTitle = 'VOLTARA - Verifikasi OTP';
$pageCss = 'verifikasi-otp.css';
$pageJs = 'public/verifikasi-otp.js';
$activePage = '';

$showHeader = false;
$showFooter = false;

$phoneNumber = $_SESSION['pending_phone'] ?? '';
$otpError = $_SESSION['otp_error'] ?? '';

unset($_SESSION['otp_error']);

ob_start();

?>

<div class="otp-page">

    <div class="otp-card">

        <!-- TOP NAVIGATION -->
        <div class="otp-top">

            <a href="<?= htmlspecialchars($backUrl) ?>" class="change-number">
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
                ◈ VERIFIKASI KEAMANAN
            </span>

            <h1>Masukkan 4 Digit Kode OTP</h1>

            <p>
                Kode telah dikirim melalui WhatsApp & SMS ke
            </p>

            <span class="otp-phone">
                <?= htmlspecialchars($phoneNumber) ?>
                <span>↗</span>
            </span>

        </div>
<?php if (!empty($otpError)): ?>
    <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:10px;margin-bottom:12px;font-size:14px;">
        <?= htmlspecialchars($otpError) ?>
    </div>
<?php endif; ?>


        <!-- OTP FORM -->
        <form class="otp-form" method="POST" action="">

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


            <button
                type="button"
                class="sms-fallback"
                id="smsFallback"
            >
                Kirim via SMS biasa jika WhatsApp terkendala
            </button>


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

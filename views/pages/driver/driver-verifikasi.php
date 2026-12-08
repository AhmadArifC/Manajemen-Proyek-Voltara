
<?php

require_once __DIR__ . '/../../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = BASE_URL;

// PROSES PERMINTAAN OTP DARI HALAMAN DRIVER
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'request_otp'
) {
    $phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $otpMethod = $_POST['otp_method'] ?? 'whatsapp';

    if ($phone === '') {
        $_SESSION['driver_error'] = 'Nomor HP wajib diisi.';
        header('Location: ' . $base . '/views/pages/driver/driver.php');
        exit;
    }

    if (!in_array($otpMethod, ['whatsapp', 'sms'], true)) {
        $otpMethod = 'whatsapp';
    }

    $_SESSION['driver_phone'] = '+62 ' . $phone;
    $_SESSION['driver_otp_method'] = $otpMethod;
    $_SESSION['driver_otp_verified'] = false;

    header('Location: ' . $base . '/views/pages/driver/driver-verifikasi.php');
    exit;
}

// PASTIKAN NOMOR HP TERSEDIA
if (empty($_SESSION['driver_phone'])) {
    $_SESSION['driver_error'] = 'Silakan masukkan nomor HP terlebih dahulu.';
    header('Location: ' . $base . '/views/pages/driver/driver.php');
    exit;
}

// PROSES VERIFIKASI OTP
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'verify_otp'
) {
    $otpCode = $_POST['otp_code'] ?? '';

    if (!preg_match('/^[0-9]{4}$/', $otpCode)) {
        $_SESSION['driver_otp_error'] = 'Masukkan 4 digit kode OTP yang benar.';
        header('Location: ' . $base . '/views/pages/driver/driver-verifikasi.php');
        exit;
    }

    // SIMULASI OTP TANPA DATABASE
    // SIMULASI OTP TANPA DATABASE
$_SESSION['user'] = [
    'name' => $_SESSION['driver_name'] ?? 'Driver',
    'phone' => $_SESSION['driver_phone'],
    'city' => $_SESSION['driver_city'] ?? '',
    'role' => 'driver',
    'account_type' => 'driver',
    'status' => 'Driver',
    'quiet_ride' => false
];

$_SESSION['driver_otp_verified'] = true;

// BERSIHKAN SESSION OTP SEMENTARA
unset(
    $_SESSION['driver_phone'],
    $_SESSION['driver_phone_input'],
    $_SESSION['driver_otp_method'],
    $_SESSION['driver_otp_error']
);

// LANJUT KE LANGKAH 2: UNGGAH DOKUMEN
header('Location: ' . $base . '/views/pages/driver/driver-berkas.php');
exit;

}

// PENGATURAN HALAMAN
$pageTitle = 'VOLTARA - Verifikasi OTP Driver';
$pageCss = 'driver-verifikasi.css';
$pageJs = 'public/driver-verifikasi.js';
$activePage = '';

$isLoginPage = true;
$isPublicPage = false;

$showHeader = false;
$showFooter = false;

$phoneNumber = $_SESSION['driver_phone'];
$otpMethod = $_SESSION['driver_otp_method'] ?? 'whatsapp';

$otpError = $_SESSION['driver_otp_error'] ?? '';
unset($_SESSION['driver_otp_error']);

ob_start();

?>

<div class="otp-page">

    <div class="otp-card">

        <!-- TOP NAVIGATION -->
        <div class="otp-top">

      <a
    href="<?= $base ?>/views/pages/driver/driver-daftar.php"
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

<!-- JAVASCRIPT OTP -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const inputs = document.querySelectorAll(".otp-digit");
    const hiddenCode = document.getElementById("otpCode");
    const form = document.getElementById("driverOtpForm");
    const status = document.getElementById("otpStatus");

    if (!inputs.length || !hiddenCode || !form) return;

    // UPDATE KODE OTP
    function updateOtp() {
        const code = Array.from(inputs)
            .map(input => input.value)
            .join("");

        hiddenCode.value = code;

        if (status) {
            status.classList.toggle("complete", code.length === 4);
        }

        return code.length === 4;
    }

    // INPUT OTP DAN OTOMATIS PINDAH KOTAK
    inputs.forEach((input, index) => {

        input.addEventListener("input", function () {

            const digits = this.value.replace(/\D/g, "");

            if (!digits) {
                this.value = "";
                updateOtp();
                return;
            }

            // MENDUKUNG AUTOFILL BEBERAPA DIGIT
            if (digits.length > 1) {

                const digitArray = digits.split("");

                digitArray.forEach((digit, i) => {
                    if (index + i < inputs.length) {
                        inputs[index + i].value = digit;
                    }
                });

                const nextEmpty = Array.from(inputs)
                    .findIndex(input => input.value === "");

                if (nextEmpty !== -1) {
                    inputs[nextEmpty].focus();
                } else {
                    inputs[inputs.length - 1].focus();
                }

                updateOtp();
                return;
            }

            this.value = digits.charAt(0);

            // PINDAH OTOMATIS KE KOTAK SELANJUTNYA
            if (index < inputs.length - 1) {
                inputs[index + 1].focus();
            }

            updateOtp();
        });

        // BACKSPACE DAN TOMBOL PANAH
        input.addEventListener("keydown", function (event) {

            if (
                event.key === "Backspace" &&
                this.value === "" &&
                index > 0
            ) {
                inputs[index - 1].focus();
            }

            if (event.key === "ArrowLeft" && index > 0) {
                event.preventDefault();
                inputs[index - 1].focus();
            }

            if (event.key === "ArrowRight" && index < inputs.length - 1) {
                event.preventDefault();
                inputs[index + 1].focus();
            }

        });

        // PASTE KODE OTP
        input.addEventListener("paste", function (event) {

            event.preventDefault();

            const pasted = (event.clipboardData || window.clipboardData)
                .getData("text")
                .replace(/\D/g, "");

            pasted.split("").slice(0, 4).forEach((digit, i) => {
                inputs[i].value = digit;
            });

            const nextEmpty = Array.from(inputs)
                .findIndex(input => input.value === "");

            if (nextEmpty !== -1) {
                inputs[nextEmpty].focus();
            } else {
                inputs[inputs.length - 1].focus();
            }

            updateOtp();

        });

    });

    // VALIDASI SEBELUM FORM DIKIRIM
    form.addEventListener("submit", function (event) {

        if (!updateOtp()) {

            event.preventDefault();

            alert("Masukkan 4 digit kode OTP terlebih dahulu.");

            const firstEmpty = Array.from(inputs)
                .find(input => input.value === "");

            if (firstEmpty) {
                firstEmpty.focus();
            }

        }

    });

    // FOKUS AWAL KE KOTAK OTP PERTAMA
    inputs[0].focus();

});
</script>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

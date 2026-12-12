<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

if ($loggedUser = currentUser()) {
    header('Location: ' . $base . '/views/pages/landing.php');
    exit;
}

$selectedRole = $_SESSION['pending_role'] ?? 'penumpang';
if (!in_array($selectedRole, ['penumpang', 'driver'], true)) {
    $selectedRole = 'penumpang';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accountType = in_array($_POST['account_type'] ?? '', ['penumpang', 'driver'], true)
        ? $_POST['account_type'] : 'penumpang';

    try {
        authRequestOtp([
            'mode'         => 'register',
            'origin'       => $accountType === 'driver' ? 'driver_register' : 'register',
            'country_code' => $_POST['country_code'] ?? '+62',
            'phone'        => $_POST['phone'] ?? '',
            'otp_method'   => $_POST['otp_method'] ?? 'whatsapp',
            'account_type' => $accountType,
        ]);
        header('Location: verifikasi-otp.php');
    } catch (ApiException $e) {
        $_SESSION['error'] = $e->getMessage();
        $_SESSION['pending_role'] = $accountType;
        header('Location: register-verifikasi.php');
    }
    exit;
}

$pageTitle = 'VOLTARA - Verifikasi Nomor HP';
$pageCss = 'register-verifikasi.css';
$pageJs = 'public/register-verifikasi.js';
$activePage = '';
$isLoginPage = true;

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

ob_start();

?>

<div class="verify-page">

    <div class="verify-container">

        <!-- PROGRESS -->
        <div class="verify-progress">

            <div class="progress-steps">

                <div class="progress-step active">
                    <span class="step-number">1</span>
                    <strong>1. Verifikasi Nomor HP</strong>
                    <span class="step-status">AKTIF</span>
                </div>

<span class="step-arrow">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>
    </svg>
</span>
               <div class="progress-note">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    </svg>
    Hanya butuh 30 detik untuk verifikasi!
</div>

            </div>

            <div class="progress-note">
                <span>◴</span>
                Hanya butuh 30 detik untuk verifikasi!
            </div>

        </div>

        <!-- CONTENT GRID -->
        <div class="verify-grid">

            <!-- LEFT: FORM -->
            <section class="verify-form-card">

                <!-- ACCOUNT TYPE -->
                <div class="account-tabs">

    <label class="account-tab <?= $selectedRole === 'penumpang' ? 'selected' : '' ?>">
        <input
            type="radio"
            name="account_type_tab"
            value="penumpang"
            <?= $selectedRole === 'penumpang' ? 'checked' : '' ?>
        >
        <span>Penumpang</span>
    </label>

    <!-- <label class="account-tab <?= $selectedRole === 'driver' ? 'selected' : '' ?>">
        <input
            type="radio"
            name="account_type_tab"
            value="driver"
            <?= $selectedRole === 'driver' ? 'checked' : '' ?>
        >
        <span>Driver</span>
    </label> -->

</div>

                <!-- FORM HEADER -->
                <div class="verify-heading">

                    <div class="verify-label">
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="10" cy="8" r="4"/>
        <path d="M2 21c0-4 3.6-7 8-7"/>
        <path d="M19 8v6"/><path d="M16 11h6"/>
    </svg>
    PENGGUNA BARU VOLTARA
</span>                        <small>· Langkah 1 dari 2</small>
                    </div>

                    <h1>Verifikasi Nomor HP</h1>

                    <p>
                        Masukkan 4 digit kode OTP yang kami kirimkan
                        ke nomor WhatsApp / SMS kamu untuk
                        melanjutkan pembuatan akun.
                    </p>

                </div>

                <?php if ($error): ?>
                    <div class="register-error">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- PHONE FORM -->
                <form
                    id="verifyForm"
                    class="verify-form"
                    action=""
                    method="POST"
                >
                    <input
                        type="hidden"
                        name="account_type"
                        id="registerAccountType"
                        value="<?= htmlspecialchars($selectedRole) ?>"
                    >

                    <div class="phone-label-row">
                        <label for="phone">Nomor Handphone</label>
                        <span>WhatsApp / SMS</span>
                    </div>

                    <div class="phone-field">

    <div class="country-select">

        <svg class="flag-id" viewBox="0 0 24 16" aria-hidden="true">
            <rect width="24" height="8" fill="#e11d2e"/>
            <rect y="8" width="24" height="8" fill="#ffffff"/>
        </svg>

        <select name="country_code" aria-label="Kode negara">
            <option value="+62">+62</option>
        </select>

        <svg class="select-chevron" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9l6 6 6-6"/>
        </svg>

    </div>

    <input
        type="tel"
        id="phone"
        name="phone"
        placeholder="812-3456-7890"
        value=""
        required
    >

    <span class="phone-valid">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
    </span>

</div>

<div class="phone-hint">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>
    </svg>
    Pastikan nomor terhubung dengan WhatsApp atau SMS aktif.
</div>

                    <!-- OTP METHOD -->
                    <div class="otp-method">

                        <strong class="otp-method-title">
                            Pilih Jalur Pengiriman OTP:
                        </strong>

                        <div class="otp-options">

                            <label class="otp-option selected">

                                <input
                                    type="radio"
                                    name="otp_method"
                                    value="whatsapp"
                                    <?= ($_SESSION['otp_method'] ?? 'whatsapp') === 'whatsapp' ? 'checked' : '' ?>
                                >

<span class="otp-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a8 8 0 0 1-11.6 7.1L3 21l1.9-6.2A8 8 0 1 1 21 12z"/>
    </svg>
</span>

                                <span class="otp-option-text">
                                    <strong>Via WhatsApp</strong>
                                    <small>Instan · Disarankan</small>
                                </span>

                            </label>

                            <label class="otp-option">

                                <input
                                    type="radio"
                                    name="otp_method"
                                    value="sms"
                                    <?= ($_SESSION['otp_method'] ?? '') === 'sms' ? 'checked' : '' ?>
                                >

<span class="otp-icon sms">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
    </svg>
</span>

                                <span class="otp-option-text">
                                    <strong>Via SMS Biasa</strong>
                                    <small>Standar Operator</small>
                                </span>

                            </label>

                        </div>

                    </div>

                    <!-- PRIVACY INFO -->
                    <div class="privacy-note">

<span class="privacy-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="4" y="11" width="16" height="10" rx="2"/>
        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
    </svg>
</span>

                        <p>
                            Privasi dan keamanan nomor handphonemu
                            terjamin 100% aman dan bebas spam.
                        </p>

                    </div>

                    <!-- SUBMIT -->
                    <button
                        type="submit"
                        class="verify-submit"
                    >
                        Lanjutkan & Kirim OTP
                    </button>

                    <!-- ACCOUNT INFO -->
                    <div class="verify-account-info">

                        <p>
                            <strong>Sudah punya akun?</strong>
                            <a href="login.php">Login</a>
                            untuk masuk ke akun kamu.
                        </p>

                        <p class="verify-terms">
                            Dengan melanjutkan, kamu menyetujui
                            <a href="#">Syarat & Ketentuan</a>
                            serta
                            <a href="#">Kebijakan Privasi</a>
                            VOLTARA.
                        </p>

                    </div>

                </form>

            </section>

            <!-- RIGHT: INFORMATION -->
            <aside class="verify-sidebar">

                <!-- PAYMENT CARD -->
                <section class="payment-card">

                   <span class="payment-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/>
        <circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
    100% PEMBAYARAN TUNAI
</span>

                    <h2>
                        Deal Harganya, Langsung
                        Bayar di Tempat.
                    </h2>

                    <p class="payment-description">
                        Tidak perlu repot hubungkan kartu kredit,
                        e-wallet, atau transfer bank. Tawar harga
                        secara transparan, sepakati tarif, lalu
                        serahkan uang tunai langsung ke tangan
                        driver saat tiba di tujuan.
                    </p>

                    <div class="payment-features">

                        <div class="payment-feature">

<span class="feature-icon dark">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>
    </svg>
</span>

                            <strong>Harga Pasti</strong>

                            <p>
                                Sesuai kesepakatan awal tanpa
                                biaya tersembunyi.
                            </p>

                        </div>

                        <div class="payment-feature">

<span class="feature-icon lime">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
</span>

                            <strong>100% Listrik</strong>

                            <p>
                                Nol emisi knalpot, senyap
                                dan bebas polusi.
                            </p>

                        </div>

                    </div>

                </section>

                <!-- SECURITY CARD -->
                <section class="security-card">

                    <div class="security-header">

                        <div class="security-label">
<span class="security-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/>
        <path d="M9 12l2 2 4-4"/>
    </svg>
</span>
                            KEAMANAN AKUN
                        </div>

                        <span class="password-badge">
                            Bebas Password
                        </span>

                    </div>

                    <h3>
                        Akses Cepat & Aman Tanpa Kata Sandi
                    </h3>

                    <p class="security-description">
                        VOLTARA menggunakan sistem login kode
                        sekali pakai (OTP) langsung ke nomor HP
                        aktifmu. Tak perlu menghafal atau khawatir
                        kehilangan password akun.
                    </p>

                    <div class="security-stat">

                        <div>
                            <strong>0% Ribet</strong>
                            <small>Tanpa Simpan Sandi</small>
                        </div>

                        <div>
                            <strong>100%</strong>
                            <small>Cepat Masuk</small>
                        </div>

                    </div>

                    <div class="data-protection">

                        <strong>PROTEKSI DATA PENUMPANG</strong>

                        <p>
                            Nomor telepon disamarkan saat proses
                            penjemputan.
                        </p>

                    </div>

                </section>

            </aside>

        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

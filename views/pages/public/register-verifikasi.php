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

                <span class="step-arrow">→</span>

                <div class="progress-step">
                    <span class="step-number">2</span>
                    <strong>2. Buat Profil Diri</strong>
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
                        <span>♧ PENGGUNA BARU VOLTARA</span>
                        <small>· Langkah 1 dari 2</small>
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

                        <span class="country-flag">🇮🇩</span>

                        <select
                            name="country_code"
                            aria-label="Kode negara"
                        >
                            <option value="+62">+62</option>
                        </select>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="812-3456-7890"
                            value=""
                            required
                        >

                        <span class="phone-valid">✓</span>

                    </div>

                    <div class="phone-hint">
                        <span>▤</span>
                        Pastikan nomor terhubung dengan WhatsApp
                        atau SMS aktif.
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

                                <span class="otp-icon">▤</span>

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

                                <span class="otp-icon sms">▤</span>

                                <span class="otp-option-text">
                                    <strong>Via SMS Biasa</strong>
                                    <small>Standar Operator</small>
                                </span>

                            </label>

                        </div>

                    </div>

                    <!-- PRIVACY INFO -->
                    <div class="privacy-note">

                        <span class="privacy-icon">♧</span>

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
                        ▣ 100% PEMBAYARAN TUNAI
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

                            <span class="feature-icon dark">♧</span>

                            <strong>Harga Pasti</strong>

                            <p>
                                Sesuai kesepakatan awal tanpa
                                biaya tersembunyi.
                            </p>

                        </div>

                        <div class="payment-feature">

                            <span class="feature-icon lime">▣</span>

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
                            <span class="security-icon">◈</span>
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

<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

if (empty($_SESSION['pending_user_id']) || empty($_SESSION['otp_verified'])) {
    header('Location: ' . $base . '/views/pages/public/verifikasi-otp.php');
    exit;
}

$selectedRole = $_SESSION['pending_role'] ?? 'penumpang';
if (!in_array($selectedRole, ['penumpang', 'driver'], true)) {
    $selectedRole = 'penumpang';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $hasil = authSaveProfile($_POST, $_FILES);
        header('Location: ' . authRedirectUrl($hasil['next']));
    } catch (ApiException $e) {
        $_SESSION['register_error'] = $e->getMessage();
        if (in_array($_POST['account_type'] ?? '', ['penumpang', 'driver'], true)) {
            $_SESSION['pending_role'] = $_POST['account_type'];
        }
        header('Location: register-profile.php');
    }
    exit;
}

$pageTitle = 'VOLTARA - Buat Profil User';
$pageCss = 'register-profile.css';
$pageJs = 'public/register-profile.js';
$activePage = 'beranda';

$isLoginPage = false;
$showHeader = true;
$showFooter = true;

$phoneNumber = $_SESSION['pending_phone'] ?? '+62 812-3456-7890';
$phoneParts = explode(' ', trim($phoneNumber), 2);
$phoneCode  = $phoneParts[0] ?? '+62';
$phoneRest  = $phoneParts[1] ?? '';
$error = $_SESSION['register_error'] ?? '';

unset($_SESSION['register_error']);

ob_start();
?>

<div class="register-profile-page">

    <!-- PROGRESS -->
    <div class="register-progress">
        <div class="progress-step completed">
<span class="step-number">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</span>            <strong>1. Verifikasi Nomor HP</strong>
        </div>

<span class="progress-arrow">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>
    </svg>
</span>

        <div class="progress-step active">
            <span class="step-number">2</span>
            <strong>2. Buat Profil User</strong>
            <span class="active-label">AKTIF</span>
        </div>

        <span class="progress-info">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    </svg>
    Hanya butuh 30 detik untuk selesai!
</span>
    </div>

    <div class="register-profile-grid">

        <!-- FORM PROFIL -->
        <section class="profile-form-card">

            <!-- PILIHAN ROLE -->
            <div class="role-tabs">

    <button type="button" class="role-tab <?= $selectedRole === 'penumpang' ? 'selected' : '' ?>" data-role="penumpang">
        User
    </button>

    <!-- <button type="button" class="role-tab <?= $selectedRole === 'driver' ? 'selected' : '' ?>" data-role="driver">
        Driver
    </button> -->

</div>

            <div class="profile-heading">
                <span class="new-user-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="10" cy="8" r="4"/>
        <path d="M2 21c0-4 3.6-7 8-7"/>
        <path d="M19 8v6"/><path d="M16 11h6"/>
    </svg>
    PENGGUNA BARU VOLTARA
</span>
                <span class="last-step">· Langkah Terakhir</span>

                <h1>Kenalan dulu, yuk!</h1>

                <p>
                    Cukup masukkan nama panggilan atau nama lengkapmu
                    agar driver armada EV bisa menyapamu dengan ramah
                    saat penjemputan.
                </p>
            </div>

            <?php if ($error): ?>
                <div class="register-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="profile-form" enctype="multipart/form-data">

                <!-- ROLE YANG DIPILIH -->
                <input
                    type="hidden"
                    name="account_type"
                    id="accountType"
                    value="<?= htmlspecialchars($selectedRole) ?>"
                >

                <!-- NOMOR HP -->
                <div class="field-heading">
                    <label>Nomor Handphone</label>
<span class="verified-label">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/>
        <path d="M9 12l2 2 4-4"/>
    </svg>
    Terverifikasi OTP
</span>                </div>

                <div class="verified-phone">

    <div class="country-select">

        <svg class="flag-id" viewBox="0 0 24 16" aria-hidden="true">
            <rect width="24" height="8" fill="#e11d2e"/>
            <rect y="8" width="24" height="8" fill="#ffffff"/>
        </svg>

        <span class="country-code"><?= htmlspecialchars($phoneCode) ?></span>

        <svg class="select-chevron" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9l6 6 6-6"/>
        </svg>

    </div>

    <strong><?= htmlspecialchars($phoneRest) ?></strong>

    <span class="verified-check">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
    </span>

</div>

                <!-- NAMA -->
                <div class="profile-field">
                    <label for="name">
                        Nama Lengkap / Panggilan User
                        <span>*</span>
                    </label>

                    <div class="name-input">
<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
    </svg>                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="User"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            maxlength="60"
                            required
                        >
                    </div>

                 <small class="field-hint">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>
    </svg>
    Nama ini akan ditampilkan langsung kepada driver
    EV saat proses negosiasi dan titik jemput.
</small>
                </div>

                <!-- AVATAR -->
                <div class="avatar-section">
                    <div class="avatar-heading">
                        <label>Pilih Karakter Avatar atau Foto</label>
                        <small>Opsional</small>
                    </div>

                    <label for="avatar" class="avatar-upload">
<span class="camera-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>
    </svg>
</span>                        <span>Unggah</span>
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/*"
                        hidden
                    >
                </div>

                <!-- PREFERENSI -->
                <div class="preference-section">
                    <label class="preference-title">
                        Preferensi Kenyamanan EV (Opsional)
                    </label>

                    <label class="quiet-option">
<span class="quiet-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 5L6 9H3v6h3l5 4V5z"/>
        <path d="M22 9l-6 6"/><path d="M16 9l6 6"/>
    </svg>
</span>
                        <span class="quiet-description">
                            <strong>Mode Perjalanan Tenang (Quiet Ride)</strong>
                            <small>
                                Driver hanya berbicara untuk hal konfirmasi
                                rute penting.
                            </small>
                        </span>

                        <input
                            type="checkbox"
                            name="quiet_ride"
                            value="1"
                        >
                    </label>
                </div>

                <!-- TERMS -->
                <label class="terms-option">
                    <input type="checkbox" name="terms" required>

                    <span>
                        Saya menyetujui
                        <a href="#">Syarat & Ketentuan Penggunaan</a>
                        dan
                        <a href="#">Kebijakan Privasi</a>
                        VOLTARA.
                    </span>
                </label>

                <!-- SUBMIT -->
                <button type="submit" class="profile-submit">
    Mulai Perjalanan Pertama
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
</button>

                <p class="profile-note">
                    Kamu bisa memperbarui foto atau data profilmu kapan saja
                    di menu <strong>Akun</strong>.
                </p>

            </form>
        </section>

        <!-- PANEL KANAN -->
        <aside class="register-side">

            <section class="cash-promo">

              <span class="cash-promo-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/>
        <circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
    100% PEMBAYARAN TUNAI
</span>

                <h2>Deal Harganya, Langsung Bayar di Tempat.</h2>

                <p>
                    Tidak perlu repot hubungkan kartu kredit, e-wallet,
                    atau transfer bank. Tawar harga secara transparan,
                    sepakati tarif, lalu serahkan uang tunai langsung
                    ke tangan driver saat tiba di tujuan.
                </p>

                <div class="promo-features">

                    <div class="promo-feature">
<span class="feature-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>
    </svg>
</span>                        <strong>Harga Pasti</strong>
                        <small>
                            Sesuai kesepakatan awal tanpa biaya tersembunyi.
                        </small>
                    </div>

                    <div class="promo-feature">
<span class="feature-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
</span>                        <strong>100% Listrik</strong>
                        <small>
                            Nol emisi knalpot, senyap dan bebas polusi.
                        </small>
                    </div>

                </div>
            </section>

            <section class="security-promo">

                <div class="security-top">
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/>
        <path d="M9 12l2 2 4-4"/>
    </svg>
    KEAMANAN AKUN
</span>                    <strong>Bebas Password</strong>
                </div>

                <h2>Akses Cepat & Aman Tanpa Kata Sandi</h2>

                <p>
                    VOLTARA menggunakan sistem login kode sekali pakai
                    (OTP) langsung ke nomor HP aktifmu. Tak perlu
                    menghafal atau khawatir kehilangan password akun.
                </p>

                <div class="security-stats">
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
                    <strong>PROTEKSI DATA USER</strong>
                    <span>Nomor telepon disamarkan saat proses penjemputan.</span>
                </div>

            </section>

        </aside>

    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

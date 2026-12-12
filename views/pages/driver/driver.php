
<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

// Opsi 1: jika user sudah login, arahkan sesuai status profil drivernya
if ($loggedUser = refreshCurrentUser()) {
    if (($loggedUser['role'] ?? '') === 'admin') {
        header('Location: ' . $base . '/views/pages/admin/beranda.php');
        exit;
    }
    if (!$loggedUser['is_driver']) {
        header('Location: ' . $base . '/views/pages/driver/driver-berkas.php');
        exit;
    }
    if ($loggedUser['driver_status'] !== 'disetujui') {
        header('Location: ' . $base . '/views/pages/driver/driver-aktivasi.php');
        exit;
    }
    setActiveMode('driver');
    header('Location: ' . $base . '/views/pages/driver/driver-dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'request_otp') {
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

$pageTitle = 'VOLTARA - Mode Pengemudi';
$pageCss = 'driver.css';
$activePage = 'beranda';

$isPublicPage = true;
$isLoginPage = false;
$isDriverPage = true;

$showHeader = true;
$showFooter = true;

$error = $_SESSION['driver_error'] ?? '';
unset($_SESSION['driver_error']);

$phone = $_SESSION['driver_phone'] ?? '';

ob_start();
?>

<div class="driver-page">

    <!-- HERO -->
    <section class="driver-hero">

        <div class="driver-left">

            <span class="driver-main-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
    MITRA PENGEMUDI RESMI · 100% MOBIL LISTRIK (RODA 4)
</span>

            <h1>
                Nyetir Tenang, Rezeki
                Utuh Tanpa Potongan
                Komisi.
            </h1>

            <p class="driver-description">
                Gabung bersama ribuan pengemudi mobil listrik
                <strong>VOLTARA CAR.</strong>
                Deal langsung dengan penumpang, uang tunai dan QRIS
                100% masuk ke dompet Anda tanpa potongan aplikasi
                sepersepuluh pun.
            </p>

            <!-- KEUNGGULAN -->
            <div class="driver-benefits">

                <article class="driver-benefit">
<span class="benefit-symbol lime">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
    </svg>
</span>                    <h3>0% Komisi Tetap</h3>
                    <p>
                        Semua hasil kesepakatan ongkos diterima utuh,
                        tanpa potongan admin per trip.
                    </p>
                </article>

                <article class="driver-benefit">

<span class="benefit-symbol green">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M8 4v16"/><path d="M4 8l4-4 4 4"/><path d="M16 20V4"/><path d="M12 16l4 4 4-4"/>
    </svg>
</span>                    <h3>Fleksibilitas Nego</h3>
                    <p>
                        Berhak tawar balik tawaran penumpang sesuai
                        rute dan kondisi kapasitas baterai Anda.
                    </p>
                </article>

                <article class="driver-benefit">

<span class="benefit-symbol blue">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
</span>                    <h3>SPKLU Prioritas</h3>
                    <p>
                        Akses fast-charging rekanan resmi dengan
                        jalur reservasi tanpa antre dan diskon tarif.
                    </p>
                </article>

            </div>

            <!-- SIMULASI PENDAPATAN -->
            <section class="income-card">

                <div class="income-heading">
<strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8"/><path d="M8 12h.01"/><path d="M12 12h.01"/><path d="M16 12h.01"/><path d="M8 16h.01"/><path d="M12 16h.01"/><path d="M16 16h.01"/>
    </svg>
    SIMULASI ESTIMASI PENDAPATAN BERSIH
</strong>                    <span>Kalkulator Real-time</span>
                </div>

                <div class="income-content">

                    <div class="trip-target">
                        <span>Target Perjalanan Harian:</span>
                        <strong>8 Trip / Hari</strong>

                        <div class="trip-progress">
                            <span></span>
                        </div>

                        <div class="trip-labels">
                            <small>Santai (4 trip)</small>
                            <small>Produktif (8 trip)</small>
                            <small>Maksimal (16 trip)</small>
                        </div>
                    </div>

                    <div class="income-result">

                        <div class="income-row">
                            <span>Pendapatan Kotor:</span>
                            <strong>Rp336.000<small>/hari</small></strong>
                        </div>

                        <div class="income-row deduction">
                            <span>Potongan Komisi VOLTARA:</span>
                            <strong>Rp0</strong>
                        </div>

                        <div class="monthly-income">
                            <span>Estimasi Bulanan Bersih:</span>
                            <strong>~Rp8.736.000</strong>
                        </div>

                    </div>

                </div>

                <div class="income-comparison">

                    <div class="comparison-other">
<strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M9 9l6 6"/><path d="M15 9l-6 6"/>
    </svg>
</strong>                        <span>
                            Aplikasi Lain: Terpotong
                            <b>20% - 30%</b>
                            <br>
                            (~Rp2.6 Juta/bulan)
                        </span>
                    </div>

                    <div class="comparison-voltara">
<strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</strong>                        <span>
                            Mitra VOLTARA:
                            <b>100% Hak Pengemudi</b>,
                            Rp0 komisi
                        </span>
                    </div>

                </div>

            </section>

            <!-- ARMADA -->
            <section class="fleet-card">

                <div class="fleet-heading">
                    <strong>ARMADA 4 RODA YANG MEMENUHI SYARAT</strong>
                    <span>● LIS BIRU EV INDONESIA</span>
                </div>

                <p>
                    VOLTARA CAR khusus memfasilitasi kendaraan listrik
                    berbasis baterai (BEV) dan hybrid modern demi
                    kenyamanan penumpang dan emisi nol.
                </p>

                <div class="fleet-brands">

                    <div>
                        <strong>Toyota</strong>
                        <span>Innova Zenix EV / HEV</span>
                    </div>

                    <div>
                        <strong>BYD</strong>
                        <span>M6 EV • Atto 3</span>
                    </div>

                    <div>
                        <strong>Hyundai</strong>
                        <span>Ioniq 5 • Kona EV</span>
                    </div>

                    <div>
                        <strong>Wuling</strong>
                        <span>Cloud EV • Binguo</span>
                    </div>

                </div>

            </section>

            <!-- TESTIMONI -->
            <section class="driver-testimonial">

                <div class="testimonial-avatar">HG</div>

                <div>
                    <div class="testimonial-heading">
                        <strong>Pak Hendra Gunawan</strong>
                        <span>Mitra Driver Surabaya</span>
<small>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="7" width="20" height="10" rx="2"/><path d="M6 12h4"/><path d="M14 12h4"/>
    </svg>
    L 2042 EV
</small>                    </div>

                    <p>
                        "Nyetir Zenix EV di VOLTARA enak banget.
                        Penumpang lebih menghargai armada listrik,
                        nego harga fair, dan uang ongkos langsung
                        saya terima tunai di tempat tanpa nunggu
                        dicairkan admin."
                    </p>
                </div>

            </section>

        </div>

        <!-- PANEL LOGIN DRIVER -->
        <aside class="driver-right">

            <div class="driver-login-card">

                <!-- SWITCH ROLE -->
             <div class="driver-role-switch">

    <a href="<?= $base ?>/views/pages/public/login.php" class="switch-option" style="text-decoration:none;text-align:center;">
        Penumpang
    </a>

    <button type="button" class="switch-option active">
        Driver
    </button>

</div>

              <span class="driver-secure-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
    MASUK CEPAT & AMAN
</span>

                <h2>Mulai Perjalanan Hijau</h2>

                <p class="driver-login-description">
                    Masukkan nomor WhatsApp atau HP aktifmu.
                    Kami akan mengirimkan kode verifikasi OTP
                    langsung tanpa repot kata sandi.
                </p>

                <?php if ($error): ?>
                    <div class="driver-error">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form
                    method="POST"
                    action="<?= $base ?>/views/pages/driver/driver.php"
                    class="driver-login-form"
                >
                <input type="hidden" name="action" value="request_otp">

                    <!-- NOMOR HP -->
                    <div class="driver-field-heading">
                        <label for="driver-phone">Nomor Handphone</label>
                        <span>WhatsApp / SMS</span>
                    </div>

                    <div class="driver-phone-input">

                       <div class="country-code">
    <svg class="flag-id" viewBox="0 0 24 16" aria-hidden="true">
        <rect width="24" height="8" fill="#e70011"/>
        <rect y="8" width="24" height="8" fill="#ffffff"/>
        <rect x="0.5" y="0.5" width="23" height="15" rx="2" fill="none" stroke="rgba(0,0,0,.15)"/>
    </svg>
    <strong>+62</strong>
    <span class="country-arrow">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </span>
</div>

                        <input
                            type="tel"
                            id="driver-phone"
                            name="phone"
                            placeholder="812-3456-7890"
                            value="<?= htmlspecialchars($phone) ?>"
                            required
                        >

<span class="phone-valid">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</span>
                    </div>

                   <small class="driver-phone-hint">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 8h.01"/><path d="M11 12h1v4h1"/>
    </svg>
    Pastikan nomor terhubung dengan WhatsApp atau SMS aktif.
</small>

                    <!-- METODE OTP -->
                    <div class="otp-heading">
                        Pilih Jalur Pengiriman OTP:
                    </div>

                    <div class="otp-methods">

                        <label class="otp-method selected">

                            <input
                                type="radio"
                                name="otp_method"
                                value="whatsapp"
                                checked
                            >

<span class="otp-method-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>
    </svg>
</span>
                            <span class="otp-method-text">
                                <strong>Via WhatsApp</strong>
                                <small>Instan · Disarankan</small>
                            </span>

                        </label>

                        <label class="otp-method">

                            <input
                                type="radio"
                                name="otp_method"
                                value="sms"
                            >

<span class="otp-method-icon sms-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 5h16v11H9l-5 4z"/><path d="M8 10h8"/>
    </svg>
</span>
                            <span class="otp-method-text">
                                <strong>Via SMS Biasa</strong>
                                <small>Standar Operator</small>
                            </span>

                        </label>

                    </div>

                    <button type="submit" class="driver-submit">
                        Lanjutkan & Kirim OTP
                    </button>

                </form>

                <!-- DAFTAR / MASUK -->
                <div class="driver-register-login">
                    <strong>Belum punya akun?</strong>
                    <a href="<?= $base ?>/views/pages/driver/driver-daftar.php">
                        Daftar
                    </a>
                    sekarang.
                </div>

                <div class="driver-terms">
                    Dengan melanjutkan, kamu menyetujui
                    <a href="#">Syarat & Ketentuan</a>
                    serta
                    <a href="#">Kebijakan Privasi</a>
                    VOLTARA.
                </div>

            </div>

        </aside>

    </section>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

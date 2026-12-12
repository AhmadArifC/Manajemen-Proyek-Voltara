
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

// Jika sudah login, arahkan ke halaman semestinya
if ($loggedUser = currentUser()) {
    $dest = ($loggedUser['role'] ?? '') === 'admin'
        ? '/views/pages/admin/beranda.php'
        : '/views/pages/landing.php';
    header('Location: ' . $base . $dest);
    exit;
}

// Proses tombol Lanjutkan & Kirim OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        authRequestOtp([
            'mode'         => 'login',
            'origin'       => 'login',
            'country_code' => $_POST['country_code'] ?? '+62',
            'phone'        => $_POST['phone'] ?? '',
            'otp_method'   => $_POST['otp_method'] ?? 'whatsapp',
        ]);
        header('Location: ' . $base . '/views/pages/public/verifikasi-otp.php');
    } catch (ApiException $e) {
        $_SESSION['error'] = $e->getMessage();
        header('Location: ' . $base . '/views/pages/public/login.php');
    }
    exit;
}

// Ambil pesan error
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

$pageTitle = 'VOLTARA - Masuk';
$pageCss = 'login.css';
$activePage = 'beranda';
$isLoginPage = true;

ob_start();

?>

<div class="login-page">

    <div class="login-container">

        <!-- ================= LEFT CONTENT ================= -->

        <section class="login-intro">

           <span class="intro-badge">
    <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
    100% ARMADA LISTRIK & BEBAS ASAP
</span>

<h1>
    Masuk & Nikmati Tarif Bersih
    Tanpa Tekanan Algoritma.
</h1>

<p class="intro-description">
    Tentukan tarif perjalananmu sendiri, negosiasi langsung
    dengan mitra driver EV, dan bayar tunai di tujuan
    dengan bebas beban.
</p>

<!-- BENEFITS -->

<div class="intro-benefits">

    <div class="benefit-card">

        <span class="benefit-icon lime">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M17 3l4 4-4 4"/>
                <path d="M3 7h18"/>
                <path d="M7 21l-4-4 4-4"/>
                <path d="M21 17H3"/>
            </svg>
        </span>

        <strong>Tawar Langsung</strong>

        <p>
            Kesepakatan harga adil dua arah.
        </p>

    </div>

    <div class="benefit-card">

        <span class="benefit-icon mint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/>
                <path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
            </svg>
        </span>

        <strong>Bebas Polusi</strong>

        <p>
            Hemat emisi karbon nyata di tiap km.
        </p>

    </div>

    <div class="benefit-card">

        <span class="benefit-icon lime">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <rect x="2" y="6" width="20" height="12" rx="2"/>
                <circle cx="12" cy="12" r="2.5"/>
                <path d="M6 12h.01"/>
                                <path d="M18 12h.01"/>
            </svg>
        </span>

        <strong>Tanpa Admin</strong>

        <p>
            Bayar cash pas langsung ke driver.
        </p>

    </div>

</div>

<!-- VEHICLE IMAGE -->

<div class="intro-image">

    <img
        src="<?= $base ?>/public/images/<?= rawurlencode('mobil voltara.png') ?>"
        alt="Mobil listrik VOLTARA"
    >

    <span class="image-top-badge">
        <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
            <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
        </svg>
        DEAL HARGANYA, CLEAN JALANNYA
    </span>

    <span class="image-bottom-badge">
        <svg class="badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
            <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/>
            <path d="M3 12h18"/>
            <circle cx="7.5" cy="17" r="2"/>
            <circle cx="16.5" cy="17" r="2"/>
            <path d="M9.5 17h5"/>
        </svg>
        VOLTARA CAR
    </span>

</div>

        </section>


        <!-- ================= RIGHT LOGIN FORM ================= -->

        <section class="login-form-section">

            <div class="login-form-header">

                <span class="form-badge">
                    ♧ MASUK CEPAT & AMAN
                </span>

                <h2>
                    Mulai Perjalanan Hijau
                </h2>

                <p>
                    Masukkan nomor WhatsApp atau HP aktifmu.
                    Kami akan mengirimkan kode verifikasi OTP
                    langsung tanpa repot kata sandi.
                </p>

            </div>

<?php if (!empty($error)): ?>
    <div style="background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:10px;margin-bottom:12px;font-size:14px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

            <!-- LOGIN FORM -->

            <form class="otp-form" action="login.php" method="POST">

                <!-- PHONE NUMBER -->

                <div class="form-label-row">

                    <label for="phone">
                        Nomor Handphone
                    </label>

                    <span>WhatsApp / SMS</span>

                </div>


                <div class="phone-input">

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
                        required
                    >

                    <span class="phone-check">
                        ✓
                    </span>

                </div>


                <div class="phone-hint">

                    <span>▤</span>

                    <p>
                        Pastikan nomor terhubung dengan WhatsApp
                        atau SMS aktif.
                    </p>

                </div>


                <!-- OTP METHOD -->

                <div class="otp-method">

                    <strong class="method-title">
                        Pilih Jalur Pengiriman OTP:
                    </strong>

                    <div class="method-options">

                        <label class="method-option selected">

                            <input
                                type="radio"
                                name="otp_method"
                                value="whatsapp"
                                checked
                            >

                            <span class="method-icon">
                                ▤
                            </span>

                            <span class="method-text">

                                <strong>Via WhatsApp</strong>

                                <small>Instan • Disarankan</small>

                            </span>

                        </label>


                        <label class="method-option">

                            <input
                                type="radio"
                                name="otp_method"
                                value="sms"
                            >

                            <span class="method-icon sms-icon">
                                ▤
                            </span>

                            <span class="method-text">

                                <strong>Via SMS Biasa</strong>

                                <small>Standar Operator</small>

                            </span>

                        </label>

                    </div>

                </div>


                <!-- PAYMENT INFORMATION -->

                <div class="payment-info">
<span class="payment-icon">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
         stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/>
        <circle cx="12" cy="12" r="2.5"/>
        <path d="M6 12h.01"/>
        <path d="M18 12h.01"/>
    </svg>
</span>

                    <div>

                        <strong>
                            TUNAI LANGSUNG KE DRIVER
                        </strong>

                        <p>
                            Tanpa perlu kartu kredit atau saldo
                            tersangkut. Negosiasi dan bayar tunai pas.
                        </p>

                    </div>

                </div>


                <!-- SUBMIT -->

                <button type="submit" class="otp-submit">

                    Lanjutkan & Kirim OTP

                </button>


                <!-- TERMS -->

                <div class="form-terms">

                    <p>
                        <strong>Belum punya akun?</strong>
                        <a href="<?= $base ?>/views/pages/public/register-verifikasi.php">Daftar sekarang</a>
                        untuk membuat akun baru via OTP.
                    </p>

                    <p>
                        Dengan melanjutkan, kamu menyetujui
                        <a href="#">Syarat & Ketentuan</a>
                        serta
                        <a href="#">Kebijakan Privasi</a>
                        VOLTARA.
                    </p>

                </div>

            </form>

        </section>

    </div>

</div>


<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

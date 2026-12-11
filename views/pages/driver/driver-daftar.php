
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;

// Jika sudah login, langsung arahkan ke tahap berkas/aktivasi/dashboard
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

$error = $_SESSION['driver_error'] ?? '';
unset($_SESSION['driver_error']);

$name = $_SESSION['driver_name'] ?? '';
$city = $_SESSION['driver_city'] ?? 'Surabaya';
$phone = $_SESSION['driver_phone_input'] ?? '';
$method = $_SESSION['driver_otp_method'] ?? 'whatsapp';

// PROSES FORM PENDAFTARAN DRIVER
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
    $method = $_POST['otp_method'] ?? 'whatsapp';

    if ($name === '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif ($city === '') {
        $error = 'Kota operasional wajib dipilih.';
    } elseif ($phone === '') {
        $error = 'Nomor HP wajib diisi.';
    } elseif (!in_array($method, ['whatsapp', 'sms'], true)) {
        $error = 'Metode OTP tidak valid.';
    }

    $_SESSION['driver_name'] = $name;
    $_SESSION['driver_city'] = $city;
    $_SESSION['driver_phone_input'] = $phone;
    $_SESSION['driver_otp_method'] = $method;

    if ($error === '') {
        try {
            authRequestOtp([
                'mode'         => 'register',
                'origin'       => 'driver_register',
                'country_code' => '+62',
                'phone'        => $phone,
                'otp_method'   => $method,
                'account_type' => 'driver',
            ]);
            header('Location: ' . $base . '/views/pages/driver/driver-verifikasi.php');
            exit;
        } catch (ApiException $e) {
            $error = $e->status === 409
                ? 'Nomor ini sudah terdaftar di VOLTARA. Silakan masuk lewat Login Driver untuk mengaktifkan Mode Pengemudi.'
                : $e->getMessage();
        }
    }

    $_SESSION['driver_error'] = $error;
    header('Location: ' . $base . '/views/pages/driver/driver-daftar.php');
    exit;
}

// PENGATURAN LAYOUT
$pageTitle = 'VOLTARA - Pendaftaran Mitra Driver';
$pageCss = 'driver-daftar.css';
$pageJs = 'driver/driver-daftar.js';
$activePage = '';

$isLoginPage = false;
$isPublicPage = true;

$showHeader = true;
$showFooter = true;

ob_start();

?>

<div class="driver-register-page">

    <div class="driver-progress">

        <div class="progress-step active">
            <span class="step-number">1</span>
            <div>
                <strong>AKTIF • 66% SELESAI</strong>
                <p>Data Diri & Kontak</p>
            </div>
        </div>

        <div class="progress-divider"></div>

        <div class="progress-step">
            <span class="step-number">2</span>
            <div>
                <strong>LANGKAH 2</strong>
                <p>Unggah Dokumen Wajib</p>
            </div>
        </div>

        <div class="progress-divider"></div>

        <div class="progress-step">
            <span class="step-number">3</span>
            <div>
                <strong>LANGKAH 3</strong>
                <p>Verifikasi & Aktivasi</p>
            </div>
        </div>

    </div>

    <div class="driver-register-content">

        <!-- BAGIAN KIRI -->
        <section class="driver-intro">

            <div class="intro-labels">
                <span>DOKUMEN RESMI EV</span>
                <small>VERIFIKASI KILAT 1X24 JAM</small>
            </div>

            <div class="intro-badge">
                ▣ PENDAFTARAN MITRA BARU • 100% MOBIL LISTRIK (RODA 4)
            </div>

            <h1>
                Mulai Babak Baru Bersama VOLTARA RIDE.
                <span>100% Hasil Milik Anda.</span>
            </h1>

            <p class="intro-description">
                Sistem kemitraan adil khusus mobil listrik roda 4.
                Tanpa potongan persentase komisi, tanpa algoritma sepihak.
                Pembayaran tunai langsung di tangan Anda di setiap perjalanan.
            </p>

            <div class="driver-car-image">
                <img
                    src="<?= $base ?>/public/images/driver-ev.jpg"
                    alt="Armada mobil listrik VOLTARA"
                >

                <div class="car-image-caption">
                    <strong>Armada Modern Listrik Murni (BEV)</strong>
                    <span>Bebas Ganjil-Genap • Biaya Energi 70% Lebih Murah</span>
                </div>

                <span class="car-lightning">⚡</span>
            </div>

            <div class="driver-benefits">

                <div class="benefit-card">
                    <span class="benefit-icon lime">%</span>
                    <div>
                        <h3>0% Komisi Selamanya</h3>
                        <p>
                            Hasil tawar-menawar tarif diterima utuh tanpa
                            potongan komisi aplikasi. Penghasilan harian Anda
                            tidak pernah terpotong sepeserpun.
                        </p>
                    </div>
                </div>

                <div class="benefit-card">
                    <span class="benefit-icon dark">▣</span>
                    <div>
                        <h3>Pembayaran Tunai Pas</h3>
                        <p>
                            Penumpang bayar tunai langsung di tujuan.
                            Tidak ada risiko saldo tersangkut atau penundaan
                            pencairan.
                        </p>
                    </div>
                </div>

                <div class="benefit-card">
                    <span class="benefit-icon pale">♧</span>
                    <div>
                        <h3>Kemudahan Ekosistem EV</h3>
                        <p>
                            Dapatkan tarif khusus pengisian baterai di jaringan
                            mitra SPKLU nasional dan slot prioritas antrean
                            fast-charging.
                        </p>
                    </div>
                </div>

            </div>

            <div class="document-card">

                <div class="document-heading">
                    <h3>♧ Syarat & Dokumen Wajib</h3>
                    <span>4 Berkas</span>
                </div>

                <div class="document-grid">

                    <div class="document-item">
                        <strong>✓ KTP Asli & Aktif</strong>
                        <span>WNI min. usia 21 tahun</span>
                    </div>

                    <div class="document-item">
                        <strong>✓ SIM A / A Umum</strong>
                        <span>Masa berlaku masih aktif</span>
                    </div>

                    <div class="document-item">
                        <strong>✓ STNK Mobil Listrik</strong>
                        <span>BEV Roda 4 / Surat Rental</span>
                    </div>

                    <div class="document-item">
                        <strong>✓ SKCK & Pasfoto</strong>
                        <span>Latar polos, pencahayaan jelas</span>
                    </div>

                </div>

                <div class="driver-help">
                    <span class="help-icon">◉</span>
                    <div>
                        <strong>Butuh Panduan Pendaftaran?</strong>
                        <p>Tim Onboarding Driver aktif 24 jam via WhatsApp</p>
                    </div>
                    <strong class="help-number">0811-VOLT-CAR →</strong>
                </div>

            </div>

        </section>

        <!-- BAGIAN KANAN -->
        <section class="driver-form-card">

            <div class="account-switch">
                <a href="<?= $base ?>/views/pages/public/register-verifikasi.php" class="switch-passenger" style="text-decoration:none;">Penumpang</a>
                <span class="switch-driver active">Driver</span>
            </div>

            <div class="form-badge">♙ MASUK CEPAT & AMAN</div>

            <h2>Mulai Perjalanan Hijau</h2>

            <p class="form-description">
                Masukkan nomor WhatsApp atau HP aktifmu.
                Kami akan mengirimkan kode verifikasi OTP langsung
                tanpa repot kata sandi.
            </p>

            <?php if ($error !== ''): ?>
                <div class="driver-form-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="driverRegisterForm">

                <div class="form-group">

                    <label for="driverName">
                        Nama Lengkap (Sesuai KTP)
                        <span>*Wajib</span>
                    </label>

                    <div class="input-wrapper">
                        <span class="input-icon">♙</span>

                        <input
                            type="text"
                            id="driverName"
                            name="name"
                            placeholder="Contoh: Hendra Gunawan"
                            value="<?= htmlspecialchars($name) ?>"
                            required
                        >
                    </div>

                </div>

                <div class="form-group">

                    <label for="driverCity">Kota Operasional Utama</label>

                    <div class="input-wrapper">
                        <span class="input-icon">⌖</span>

                        <select name="city" id="driverCity" required>
                            <option value="Surabaya" <?= $city === 'Surabaya' ? 'selected' : '' ?>>
                                Surabaya & Sekitarnya (Aktif)
                            </option>

                            <option value="Jakarta" <?= $city === 'Jakarta' ? 'selected' : '' ?>>
                                Jakarta & Sekitarnya
                            </option>

                            <option value="Bandung" <?= $city === 'Bandung' ? 'selected' : '' ?>>
                                Bandung & Sekitarnya
                            </option>

                            <option value="Semarang" <?= $city === 'Semarang' ? 'selected' : '' ?>>
                                Semarang & Sekitarnya
                            </option>

                            <option value="Yogyakarta" <?= $city === 'Yogyakarta' ? 'selected' : '' ?>>
                                Yogyakarta & Sekitarnya
                            </option>

                            <option value="Bali" <?= $city === 'Bali' ? 'selected' : '' ?>>
                                Bali
                            </option>
                        </select>
                    </div>

                </div>

                <div class="form-group">

                    <div class="label-row">
                        <label for="driverPhone">Nomor Handphone</label>
                        <small>WhatsApp / SMS</small>
                    </div>

                    <div class="phone-wrapper">

                        <div class="country-code">
                            <span class="indonesia-flag"></span>
                            <strong>+62</strong>
                            <span>⌄</span>
                        </div>

                        <input
                            type="tel"
                            id="driverPhone"
                            name="phone"
                            placeholder="812-3456-7890"
                            value="<?= htmlspecialchars($phone) ?>"
                            inputmode="numeric"
                            required
                        >

                        <span class="phone-check">✓</span>

                    </div>

                    <small class="phone-hint">
                        ▣ Pastikan nomor terhubung dengan WhatsApp atau SMS aktif.
                    </small>

                </div>

                <div class="form-group">

                    <label>Pilih Jalur Pengiriman OTP:</label>

                    <div class="otp-method-options">

                        <label class="otp-method-option <?= $method === 'whatsapp' ? 'selected' : '' ?>">
                            <input
                                type="radio"
                                name="otp_method"
                                value="whatsapp"
                                <?= $method === 'whatsapp' ? 'checked' : '' ?>
                            >

                            <span class="method-icon">▣</span>

                            <span>
                                <strong>Via WhatsApp</strong>
                                <small>Instan • Disarankan</small>
                            </span>
                        </label>

                        <label class="otp-method-option <?= $method === 'sms' ? 'selected' : '' ?>">
                            <input
                                type="radio"
                                name="otp_method"
                                value="sms"
                                <?= $method === 'sms' ? 'checked' : '' ?>
                            >

                            <span class="method-icon sms-icon">▤</span>

                            <span>
                                <strong>Via SMS Biasa</strong>
                                <small>Standar Operator</small>
                            </span>
                        </label>

                    </div>

                </div>

                <button type="submit" class="driver-submit">
                    Lanjutkan & Kirim OTP
                </button>

                <div class="form-register-note">
                    <strong>Sudah punya akun?</strong>
                    <a href="<?= $base ?>/views/pages/driver/driver.php">
                        Masuk
                    </a>
                    sekarang.
                </div>

                <p class="form-terms">
                    Dengan melanjutkan, kamu menyetujui
                    <u>Syarat & Ketentuan</u>
                    serta <u>Kebijakan Privasi</u> VOLTARA.
                </p>

            </form>

        </section>

    </div>

    <div class="driver-statistics">

        <div>
            <strong>4.200+</strong>
            <span>Mitra Driver Aktif</span>
        </div>

        <div>
            <strong>0%</strong>
            <span>Potongan Komisi</span>
        </div>

        <div>
            <strong>100%</strong>
            <span>Tunai Langsung Cair</span>
        </div>

        <div>
            <strong>&lt; 24 Jam</strong>
            <span>Proses Persetujuan Akun</span>
        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

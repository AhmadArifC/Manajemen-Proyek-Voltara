
<?php

require_once __DIR__ . '/../../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = BASE_URL;

// HALAMAN INI HANYA UNTUK DRIVER
if (
    empty($_SESSION['user']) ||
    ($_SESSION['user']['role'] ?? '') !== 'driver'
) {
    header('Location: ' . $base . '/views/pages/driver/driver-daftar.php');
    exit;
}

$user = $_SESSION['user'];

$driverName = $user['name'] ?? 'Driver';
$driverCity = $user['city'] ?? 'Surabaya & Sekitarnya';

$formData = $_SESSION['driver_document_data'] ?? [];
$documents = $_SESSION['driver_documents'] ?? [];

$vehicleName = $_SESSION['driver_vehicle_name']
    ?? ($formData['vehicle_model'] ?? 'Belum dipilih');

$vehiclePlate = $_SESSION['driver_plate']
    ?? ($formData['plate_number'] ?? 'Belum diisi');

// BUAT ID REGISTRASI JIKA BELUM ADA
if (empty($_SESSION['driver_registration_id'])) {
    $_SESSION['driver_registration_id'] =
        'VLT-DRV-' . date('Y') . '-' . random_int(1000, 9999);
}

$registrationId = $_SESSION['driver_registration_id'];

// CEK DOKUMEN YANG SUDAH DIUNGGAH
$ktpUploaded = !empty($documents['ktp']['file']);
$simUploaded = !empty($documents['sim']['file']);
$stnkUploaded = !empty($documents['stnk']['file']);
$skckUploaded = !empty($documents['skck']['file']);
$photoUploaded = !empty($documents['photo']['file']);

$requiredDocumentsComplete = (
    $ktpUploaded &&
    $simUploaded &&
    $stnkUploaded
);

function driverDocumentStatus($uploaded)
{
    if ($uploaded) {
        return [
            'class' => 'doc-status-done',
            'icon' => '✓',
            'text' => 'Berhasil Diunggah'
        ];
    }

    return [
        'class' => 'doc-status-pending',
        'icon' => '!',
        'text' => 'Belum Diunggah'
    ];
}

$ktpStatus = driverDocumentStatus($ktpUploaded);
$simStatus = driverDocumentStatus($simUploaded);
$stnkStatus = driverDocumentStatus($stnkUploaded);
$skckStatus = driverDocumentStatus($skckUploaded && $photoUploaded);

$pageTitle = 'VOLTARA - Verifikasi & Aktivasi Driver';
$pageCss = 'driver-aktivasi.css';
$pageJs = 'public/driver-aktivasi.js';

$activePage = '';
$isLoginPage = false;
$isPublicPage = false;

$showHeader = true;
$showFooter = true;

ob_start();

?>

<div class="activation-page">

    <!-- PROGRESS PENDAFTARAN -->
    <div class="activation-progress">

        <div class="activation-progress-step completed">
            <span class="activation-step-icon">✓</span>
            <div class="activation-step-text">
                <strong>LANGKAH 1</strong>
                <p>Data Diri & Kontak</p>
            </div>
            <span class="activation-step-badge">Selesai</span>
        </div>

        <div class="activation-progress-step completed">
            <span class="activation-step-icon">✓</span>
            <div class="activation-step-text">
                <strong>LANGKAH 2</strong>
                <p>Unggah Dokumen Wajib</p>
            </div>
            <span class="activation-step-badge">Selesai</span>
        </div>

        <div class="activation-progress-step active">
            <span class="activation-step-icon">↻</span>
            <div class="activation-step-text">
                <strong>LANGKAH 3 • AKTIF</strong>
                <p>Verifikasi & Aktivasi</p>
            </div>
            <span class="activation-step-badge active-badge">Terkirim</span>
        </div>

    </div>

    <!-- KONTEN UTAMA -->
    <div class="activation-grid">

        <!-- KOLOM KIRI -->
        <aside class="activation-sidebar">

            <div class="activation-estimate-card">
                <div class="activation-estimate-icon">ϟ</div>

                <div>
                    <strong>Estimasi Persetujuan Kilat: &lt; 2 Jam</strong>
                    <span class="activation-estimate-label">Maks. 24 Jam</span>

                    <p>
                        Tim verifikasi VOLTARA sedang memeriksa
                        kecocokan data dan dokumen kendaraan EV Anda.
                        Notifikasi aktivasi akan dikirim melalui SMS
                        dan WhatsApp.
                    </p>
                </div>
            </div>

            <div class="activation-car-card">

                <img
                    src="<?= htmlspecialchars($base) ?>/public/images/driver-ev.jpg"
                    alt="Armada mobil listrik VOLTARA"
                >

                <div class="activation-car-overlay">
                    <span>ARMADA SIAP NARIK</span>
                    <strong>✓ 100% Bebas Emisi & 0% Komisi</strong>
                </div>

                <p>
                    Armada listrik VOLTARA mengutamakan efisiensi biaya
                    operasional dan pendapatan bersih tanpa potongan
                    komisi harian.
                </p>

            </div>

            <div class="activation-preparation-card">

                <div class="activation-card-heading">
                    <h2>☷ Persiapan Siap Narik</h2>
                    <span>PRIORITAS</span>
                </div>

                <div class="activation-preparation-item">
                    <span class="preparation-icon">▣</span>
                    <div>
                        <strong>100% Tunai Pas (Uang Kembalian)</strong>
                        <p>
                            VOLTARA menerapkan sistem tunai langsung ke
                            driver. Siapkan uang pecahan kecil agar
                            transaksi tawar-menawar berjalan lancar.
                        </p>
                    </div>
                </div>

                <div class="activation-preparation-item">
                    <span class="preparation-icon">ϟ</span>
                    <div>
                        <strong>Kondisi Baterai &gt; 50%</strong>
                        <p>
                            Pastikan baterai mobil listrik Anda terisi
                            minimal 50% sebelum menjalankan radar order
                            agar perjalanan lebih nyaman.
                        </p>
                    </div>
                </div>

                <div class="activation-preparation-item">
                    <span class="preparation-icon">▣</span>
                    <div>
                        <strong>Kupon Diskon SPKLU Rekanan</strong>
                        <p>
                            Voucher tarif khusus di titik pengisian daya
                            ultra-fast charging rekanan tersedia setelah
                            akun aktif.
                        </p>
                    </div>
                </div>

            </div>

            <div class="activation-help-card">
                <span class="activation-help-icon">◉</span>

                <div>
                    <small>BUTUH BANTUAN PENDAFTARAN?</small>
                    <strong>WhatsApp Tim Onboarding Mitra</strong>
                </div>

                <a
                    href="https://wa.me/628118658227"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    ▤ Chat CS (24 Jam)
                </a>
            </div>

        </aside>

        <!-- KOLOM KANAN -->
        <section class="activation-main-card">

            <!-- NOTIFIKASI SELAMAT: MUNCUL SETELAH 3 DETIK -->
<div
    class="activation-success-banner"
    id="activationSuccessMessage"
    hidden
>
    <span>✓</span>
    <strong>
        Selamat! Pendaftaran kemitraan Anda berhasil dikirim.
    </strong>
</div>

<!-- STATUS PENGIRIMAN: LANGSUNG TAMPIL -->
<div class="activation-submission-row">
    <span class="activation-submission-badge">
        ● BERKAS BERHASIL TERKIRIM
    </span>

    <div class="activation-registration-id">
        Reg ID:
        <strong>
            #<?= htmlspecialchars($registrationId) ?>
        </strong>
    </div>
</div>

            <!-- PROFIL DRIVER -->
            <div class="activation-driver-profile">

                <div class="activation-avatar">
                    <?= htmlspecialchars(strtoupper(substr($driverName, 0, 2))) ?>
                </div>

                <div class="activation-driver-info">
                    <h2><?= htmlspecialchars($driverName) ?></h2>

                    <div class="activation-driver-meta">
                        <span>▣ <?= htmlspecialchars($vehicleName) ?></span>
                        <span>•</span>
                        <strong><?= htmlspecialchars($vehiclePlate) ?></strong>
                        <span>•</span>
                        <span><?= htmlspecialchars($driverCity) ?></span>
                    </div>
                </div>

                <span class="activation-vehicle-badge">
                    ◉ Lis Biru EV
                </span>

            </div>

            <!-- STATUS DOKUMEN -->
            <div class="activation-document-heading">
                <h3>Status Kelengkapan Dokumen</h3>
                <span>Pembaruan setelah dokumen dikirim</span>
            </div>

            <div class="activation-document-list">

                <div class="activation-document-item">
                    <div class="activation-document-icon">▣</div>

                    <div class="activation-document-info">
                        <strong>KTP Elektronik (e-KTP)</strong>
                        <p>Pencocokan identitas & NIK kependudukan</p>
                    </div>

                    <span class="activation-document-status <?= $ktpStatus['class'] ?>">
                        <?= $ktpStatus['icon'] ?>
                        <?= $ktpStatus['text'] ?>
                    </span>
                </div>

                <div class="activation-document-item">
                    <div class="activation-document-icon">▣</div>

                    <div class="activation-document-info">
                        <strong>SIM A / SIM A Umum Aktif</strong>
                        <p>Pemeriksaan masa berlaku & keaslian fisik</p>
                    </div>

                    <span class="activation-document-status <?= $simStatus['class'] ?>">
                        <?= $simStatus['icon'] ?>
                        <?= $simStatus['text'] ?>
                    </span>
                </div>

                <div class="activation-document-item">
                    <div class="activation-document-icon">▤</div>

                    <div class="activation-document-info">
                        <strong>STNK EV / Surat Kuasa Rental</strong>
                        <p>Validasi lisensi plat & nomor rangka</p>
                    </div>

                    <span class="activation-document-status <?= $stnkStatus['class'] ?>">
                        <?= $stnkStatus['icon'] ?>
                        <?= $stnkStatus['text'] ?>
                    </span>
                </div>

                <div class="activation-document-item">
                    <div class="activation-document-icon">♧</div>

                    <div class="activation-document-info">
                        <strong>SKCK & Pasfoto Profil Mitra</strong>
                        <p>Dokumen pendukung profil mitra berkendara</p>
                    </div>

                    <span class="activation-document-status <?= $skckStatus['class'] ?>">
                        <?= $skckStatus['icon'] ?>
                        <?= ($skckUploaded && $photoUploaded)
                            ? 'Berhasil Diunggah'
                            : 'Belum Lengkap' ?>
                    </span>
                </div>

            </div>

            <?php if (!$requiredDocumentsComplete): ?>
                <div class="activation-incomplete-notice">
                    <strong>ℹ Dokumen wajib belum lengkap</strong>
                    <p>
                        Anda tetap dapat masuk ke halaman driver.
                        Namun, lengkapi KTP, SIM, dan STNK agar proses
                        verifikasi kemitraan dapat dilanjutkan.
                    </p>
                    <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-berkas.php">
                        Lengkapi Dokumen
                    </a>
                </div>
            <?php endif; ?>

            <!-- TRANSPARANSI -->
            <div class="activation-transparency-card">

                <h2>♧ Transparansi Kemitraan VOLTARA</h2>

                <div class="activation-transparency-grid">

                    <div>
                        <strong>0% Komisi Selamanya</strong>
                        <p>
                            Penghasilan tarif dari penumpang murni milik
                            pengemudi tanpa potongan aplikasi per trip.
                        </p>
                    </div>

                    <div>
                        <strong>100% Tunai di Tangan</strong>
                        <p>
                            Penumpang membayar tunai pas saat sampai
                            tujuan. Tidak perlu antre withdraw saldo digital.
                        </p>
                    </div>

                    <div>
                        <strong>Tawar-Menawar Bebas</strong>
                        <p>
                            Anda berhak menetapkan tawaran tarif yang
                            adil tanpa sanksi suspend algoritma otomatis.
                        </p>
                    </div>

                </div>

            </div>

            <!-- TOMBOL AKSI -->
            <div class="activation-actions">

                <a
                    href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-berkas.php"
                    class="activation-back-button"
                >
                    Kembali
                </a>

                <button
                    type="button"
                    class="activation-waiting-button"
                    id="waitingButton"
                    disabled
                >
                    <span class="waiting-spinner"></span>
                    Menunggu Proses Verifikasi
                </button>

               <a
    href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
    class="activation-enter-button"
    id="enterDriverButton"
    hidden
>
    Masuk sebagai Driver
</a>

            </div>

        </section>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

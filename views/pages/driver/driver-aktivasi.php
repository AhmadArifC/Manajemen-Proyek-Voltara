
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/driver_controller.php';

$base = BASE_URL;

// HALAMAN INI UNTUK USER YANG SUDAH LOGIN & SUDAH MENGISI DATA KENDARAAN
$user = requireDriverPage(false);
$driver = driverRow($user['id']);

$driverName = $user['name'] ?: 'Driver';
$driverCity = $_SESSION['driver_city'] ?? 'Surabaya & Sekitarnya';

$vehicleName = $driver['merek_tipe'] ?? 'Belum dipilih';
$vehiclePlate = $driver['plat_nomor'] ?? 'Belum diisi';
$registrationId = 'VLT-DRV-' . str_pad((string) $driver['id_drivers'], 4, '0', STR_PAD_LEFT);

$docsByType = [];
$stmt = db()->prepare('SELECT * FROM driver_dokumen WHERE id_drivers = ?');
$stmt->execute([$driver['id_drivers']]);
foreach ($stmt->fetchAll() as $row) {
    $docsByType[$row['jenis_dokumen']] = $row;
}

$isApproved = $driver['status_verifikasi'] === 'disetujui';
$requiredDocumentsComplete = (
    !empty($docsByType['ktp']) &&
    !empty($docsByType['sim']) &&
    !empty($docsByType['stnk'])
);

function driverDocumentStatus(?array $doc)
{
    if (!$doc) {
        return [
            'class' => 'doc-status-pending',
            'icon'  => '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>',
            'text'  => 'Belum Diunggah',
        ];
    }

    if ($doc['status'] === 'disetujui') {
        return [
            'class' => 'doc-status-done',
            'icon'  => '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>',
            'text'  => 'Disetujui Admin',
        ];
    }

    if ($doc['status'] === 'ditolak') {
        return [
            'class' => 'doc-status-pending',
            'icon'  => '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12"/><path d="M18 6L6 18"/></svg>',
            'text'  => 'Ditolak: ' . ($doc['catatan_admin'] ?: 'Unggah ulang'),
        ];
    }

    return [
        'class' => 'doc-status-done',
        'icon'  => '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'text'  => 'Menunggu Verifikasi',
    ];
}


$ktpStatus   = driverDocumentStatus($docsByType['ktp'] ?? null);
$simStatus   = driverDocumentStatus($docsByType['sim'] ?? null);
$stnkStatus  = driverDocumentStatus($docsByType['stnk'] ?? null);
$photoStatus = driverDocumentStatus($docsByType['foto_selfie'] ?? null);

$pageTitle = 'VOLTARA - Verifikasi & Aktivasi Driver';
$pageCss = 'driver-aktivasi.css';
$pageJs = 'driver/driver-aktivasi.js';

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
<span class="activation-step-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</span>            <div class="activation-step-text">
                <strong>LANGKAH 1</strong>
                <p>Data Diri & Kontak</p>
            </div>
            <span class="activation-step-badge">Selesai</span>
        </div>

        <div class="activation-progress-step completed">
<span class="activation-step-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4v5h-5"/>
    </svg>
</span>            <div class="activation-step-text">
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
                    src="<?= htmlspecialchars($base) ?>/public/images/mobil voltara.png"
                    alt=""
                >

                <div class="activation-car-overlay">
                    <span>ARMADA SIAP NARIK</span>
<strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
    100% Bebas Emisi &amp; 0% Komisi
</strong>                </div>

                <p>
                    Armada listrik VOLTARA mengutamakan efisiensi biaya
                    operasional dan pendapatan bersih tanpa potongan
                    komisi harian.
                </p>

            </div>

            <div class="activation-preparation-card">

                <div class="activation-card-heading">
<h2>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9z"/><path d="M9 14l2 2 4-4"/>
    </svg>
    Persiapan Siap Narik
</h2>                    <span>PRIORITAS</span>
                </div>

                <div class="activation-preparation-item">
<span class="preparation-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</span>                    <div>
                        <strong>100% Tunai Pas (Uang Kembalian)</strong>
                        <p>
                            VOLTARA menerapkan sistem tunai langsung ke
                            driver. Siapkan uang pecahan kecil agar
                            transaksi tawar-menawar berjalan lancar.
                        </p>
                    </div>
                </div>

                <div class="activation-preparation-item">
<span class="preparation-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 11v2"/><path d="M9 10l-2 4h4l-2 4"/>
    </svg>
</span>                    <div>
                        <strong>Kondisi Baterai &gt; 50%</strong>
                        <p>
                            Pastikan baterai mobil listrik Anda terisi
                            minimal 50% sebelum menjalankan radar order
                            agar perjalanan lebih nyaman.
                        </p>
                    </div>
                </div>

                <div class="activation-preparation-item">
<span class="preparation-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 9V6a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v3a3 3 0 0 0 0 6v3a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-3a3 3 0 0 0 0-6z"/><path d="M14 6v2"/><path d="M14 11v2"/><path d="M14 16v2"/>
    </svg>
</span>                    <div>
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
<span class="activation-help-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>
    </svg>
</span>
                <div>
                    <small>BUTUH BANTUAN PENDAFTARAN?</small>
                    <strong>WhatsApp Tim Onboarding Mitra</strong>
                </div>

                <a href="https://wa.me/628118658227" target="_blank" rel="noopener noreferrer">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 5h16v11H9l-5 4z"/><path d="M8 10h8"/>
    </svg>
    Chat CS (24 Jam)
</a>
            </div>

        </aside>

        <!-- KOLOM KANAN -->
        <section class="activation-main-card">

            <!-- NOTIFIKASI SELAMAT: MUNCUL JIKA SUDAH DISETUJUI ADMIN -->
<div class="activation-success-banner" id="activationSuccessMessage" <?= $isApproved ? '' : 'hidden' ?>>
    <span>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
    </span>
    <strong>Selamat! Akun mitra pengemudi Anda sudah disetujui dan aktif.</strong>
</div>

<!-- STATUS PENGIRIMAN: LANGSUNG TAMPIL -->
<div class="activation-submission-row">
    <span class="activation-submission-badge">
    <i class="status-dot"></i>
    <?= $isApproved
        ? 'AKUN DRIVER DISETUJUI'
        : ($driver['status_verifikasi'] === 'ditolak'
            ? 'BERKAS PERLU PERBAIKAN'
            : 'BERKAS BERHASIL TERKIRIM') ?>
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
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
    <?= htmlspecialchars($vehicleName) ?>
</span>                        <span>•</span>
                        <strong><?= htmlspecialchars($vehiclePlate) ?></strong>
                        <span>•</span>
                        <span><?= htmlspecialchars($driverCity) ?></span>
                    </div>
                </div>

                <span class="activation-vehicle-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
    Lis Biru EV
</span>

            </div>

            <!-- STATUS DOKUMEN -->
            <div class="activation-document-heading">
                <h3>Status Kelengkapan Dokumen</h3>
                <span>Pembaruan setelah dokumen dikirim</span>
            </div>

            <div class="activation-document-list">

                <div class="activation-document-item">
<div class="activation-document-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="11" r="2.2"/><path d="M5.5 17c.5-2 2-3 3.5-3s3 1 3.5 3"/><path d="M15 9h3"/><path d="M15 13h3"/>
    </svg>
</div>
                    <div class="activation-document-info">
                        <strong>KTP Elektronik (e-KTP)</strong>
                        <p>Pencocokan identitas & NIK kependudukan</p>
                    </div>

                    <span class="activation-document-status <?= $ktpStatus['class'] ?>">
    <?= $ktpStatus['icon'] ?>
    <?= htmlspecialchars($ktpStatus['text']) ?>
</span>
                </div>

                <div class="activation-document-item">
<div class="activation-document-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M6 10h5"/><path d="M6 14h3"/><circle cx="16" cy="12" r="2"/>
    </svg>
</div>
                    <div class="activation-document-info">
                        <strong>SIM A / SIM A Umum Aktif</strong>
                        <p>Pemeriksaan masa berlaku & keaslian fisik</p>
                    </div>

                    <span class="activation-document-status <?= $simStatus['class'] ?>">
    <?= $simStatus['icon'] ?>
    <?= htmlspecialchars($simStatus['text']) ?>
</span>
                </div>

                <div class="activation-document-item">
<div class="activation-document-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 3h12v18H6z"/><path d="M9 8h6"/><path d="M9 12h6"/><path d="M9 16h4"/>
    </svg>
</div>
                    <div class="activation-document-info">
                        <strong>STNK EV / Surat Kuasa Rental</strong>
                        <p>Validasi lisensi plat & nomor rangka</p>
                    </div>

                    <span class="activation-document-status <?= $stnkStatus['class'] ?>">
    <?= $stnkStatus['icon'] ?>
    <?= htmlspecialchars($stnkStatus['text']) ?>
</span>
                </div>

                <div class="activation-document-item">
<div class="activation-document-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
    </svg>
</div>
                    <div class="activation-document-info">
                        <strong>Pasfoto Profil Mitra</strong>
                        <p>Dokumen pendukung profil mitra berkendara</p>
                    </div>

                    <span class="activation-document-status <?= $photoStatus['class'] ?>">
                        <?= $photoStatus['icon'] ?>
                        <?= htmlspecialchars($photoStatus['text']) ?>
                    </span>
                </div>

            </div>

            <?php if (!$requiredDocumentsComplete || $driver['status_verifikasi'] === 'ditolak'): ?>
                <div class="activation-incomplete-notice">
<strong>
    <?php if ($driver['status_verifikasi'] === 'ditolak'): ?>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 6l12 12"/><path d="M18 6L6 18"/>
        </svg>
        Ada berkas yang ditolak admin
    <?php else: ?>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><path d="M12 8h.01"/><path d="M11 12h1v4h1"/>
        </svg>
        Dokumen wajib belum lengkap
    <?php endif; ?>
</strong>                    <p>
                        Lengkapi atau unggah ulang KTP, SIM, dan STNK agar proses
                        verifikasi kemitraan oleh admin dapat dilanjutkan.
                    </p>
                    <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-berkas.php">
                        Perbarui Dokumen
                    </a>
                </div>
            <?php endif; ?>

            <!-- TRANSPARANSI -->
            <div class="activation-transparency-card">

<h2>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
    Transparansi Kemitraan VOLTARA
</h2>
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
                    <?= $isApproved ? 'hidden' : '' ?>
                    disabled
                >
                    <span class="waiting-spinner"></span>
                    Menunggu Verifikasi Admin
                </button>

               <a
    href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
    class="activation-enter-button"
    id="enterDriverButton"
    <?= $isApproved ? '' : 'hidden' ?>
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

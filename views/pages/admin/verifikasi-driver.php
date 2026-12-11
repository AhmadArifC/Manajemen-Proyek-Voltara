
<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/admin_controller.php';
$adminUser = requireAdminPage();
$base = BASE_URL;

// ======================================================
// VOLTARA - HALAMAN VERIFIKASI DRIVER (DATA REAL DB)
// ======================================================

$rawDrivers = adminAllDriversForVerification();
$drivers = [];

$counts = [
    "pending"  => 0,
    "revision" => 0,
    "approved" => 0,
    "rejected" => 0,
];

function driverInitials(string $nama): string
{
    $words = preg_split('/\s+/', trim($nama));
    if (count($words) >= 2) {
        return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    }
    return strtoupper(mb_substr($nama ?: 'DR', 0, 2));
}

$totalDrivers = count($rawDrivers);

foreach ($rawDrivers as $idx => $row) {
    $dbStatus = $row['status_verifikasi'];
    $hasWaitingDoc = false;
    foreach ($row['dokumen'] as $doc) {
        if ($doc['status'] === 'menunggu') {
            $hasWaitingDoc = true;
            break;
        }
    }

    if ($dbStatus === 'disetujui') {
        $uiStatus = 'approved';
    } elseif ($dbStatus === 'ditolak') {
        $uiStatus = $hasWaitingDoc ? 'revision' : 'rejected';
    } else {
        $uiStatus = 'pending';
    }
    $counts[$uiStatus]++;

    $docBadges = [];
    $labelsDoc = [
        'ktp'            => 'KTP',
        'sim'            => 'SIM A',
        'stnk'           => 'STNK EV',
        'foto_selfie'    => 'Foto',
        'foto_kendaraan' => 'Foto EV',
    ];
    foreach ($row['dokumen'] as $doc) {
        $docBadges[] = [
            'label'  => $labelsDoc[$doc['jenis_dokumen']] ?? strtoupper($doc['jenis_dokumen']),
            'status' => $doc['status'],
        ];
    }

    $drivers[] = [
        'id_drivers' => (int) $row['id_drivers'],
        'queue'      => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '/' . max(1, $totalDrivers),
        'initials'   => driverInitials($row['nama'] ?: 'Driver'),
        'nama'       => $row['nama'] ?: '(Tanpa Nama)',
        'no_hp'      => $row['no_hp'],
        'merek_tipe' => $row['merek_tipe'],
        'plat_nomor' => $row['plat_nomor'],
        'dokumen'    => $docBadges,
        'status'     => $uiStatus,
        'updated_at' => $row['updated_at'],
    ];
}

$pendingBadgeCount = $counts['pending'] + $counts['revision'];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusLabel($status) {
    $labels = [
        "pending"  => "Menunggu Persetujuan",
        "revision" => "Perlu Cek Berkas",
        "approved" => "Disetujui",
        "rejected" => "Ditolak"
    ];

    return $labels[$status] ?? "Menunggu Persetujuan";
}

function initialsColor($index) {
    $colors = [
        "green", "lime", "mint", "dark",
        "pink", "mint", "dark"
    ];

    return $colors[$index % count($colors)];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>VOLTARA | Antrean Verifikasi Driver</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="<?= htmlspecialchars($base) ?>/public/css/admin/verifikasi-driver.css">

</head>

<body>

<div class="app-shell">

    <aside class="sidebar" id="sidebar">

        <a href="beranda.php" class="brand">
            <span class="brand-mark">V</span>
            <span>
                OLTARA
                <small>Admin Panel</small>
            </span>
        </a>

        <nav class="side-nav">

            <!-- RINGKASAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'beranda.php' ? 'active' : '' ?>"
               href="beranda.php">

                <i class="fa-solid fa-border-all"></i>
                Ringkasan

            </a>


            <!-- VERIFIKASI DRIVER -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'verifikasi-driver.php' ? 'active' : '' ?>"
               href="verifikasi-driver.php">

                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver

                <b class="count"><?= $pendingBadgeCount ?></b>

            </a>


            <!-- DAFTAR DRIVER -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'daftar-driver.php' ? 'active' : '' ?>"
               href="daftar-driver.php">

                <i class="fa-solid fa-users"></i>
                Daftar Driver

                <b class="count"><?= $counts['approved'] ?></b>

            </a>


            <!-- KEUANGAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'keuangan.php' ? 'active' : '' ?>"
               href="keuangan.php">

                <i class="fa-solid fa-money-bill-transfer"></i>
                Keuangan & Kas Tunai

            </a>


            <!-- PENGATURAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pengaturan-sistem.php' ? 'active' : '' ?>"
               href="pengaturan-sistem.php">

                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem

            </a>

        </nav>


        <button class="logout" id="logoutBtn">

            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar Sistem

        </button>

    </aside>



    <!-- ==========================================
         MAIN CONTENT
    =========================================== -->

    <main class="main-content">


        <!-- TOPBAR -->

        <header class="topbar">

            <button class="mobile-menu"
                    id="menuBtn"
                    aria-label="Buka menu">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"
                       placeholder="Cari driver, ID trip, atau plat EV..."
                       id="globalSearch">

            </div>

            <div class="top-actions">

                <button class="icon-button notification">
                    <i class="fa-regular fa-bell"></i>
                    <span></span>
                </button>

                <div class="profile">

                    <div>
                        <strong><?= e($adminUser['name'] ?: 'Admin Voltara') ?></strong>
                        <small>Admin Panel</small>
                    </div>

                    <div class="avatar-admin">
                        <i class="fa-solid fa-user"></i>
                    </div>

                </div>

            </div>

        </header>


        <!-- ======================================
             PAGE CONTENT
        ======================================= -->

        <section class="page-content">


            <!-- BREADCRUMB -->

            <div class="breadcrumb">

                <span>VOLTARA OPS</span>

                <i class="fa-solid fa-chevron-right"></i>

                <span>MANAJEMEN MITRA</span>

                <i class="fa-solid fa-chevron-right"></i>

                <span class="breadcrumb-active">
                    ANTREAN VERIFIKASI
                </span>

            </div>


            <!-- PAGE HEADING -->

            <div class="welcome-row">

                <div class="page-title">

                    <div class="title-with-badge">

                        <h1>
                            Antrean Verifikasi Driver
                        </h1>

                        <span class="ev-badge">
                            <i class="fa-solid fa-charging-station"></i>
                            EV Only
                        </span>

                    </div>

                    <p>
                        Pemeriksaan dan validasi berkas pendaftaran mitra
                        pengemudi mobil listrik (e-KTP, SIM A Umum,
                        STNK EV Plat Lis Biru) dengan bantuan AI Vision OCR.
                    </p>

                </div>


                <div class="header-controls">

                    <button class="export-btn"
                            id="exportQueueBtn">

                        <i class="fa-solid fa-download"></i>

                        Unduh Laporan Antrean (.CSV)

                    </button>

                    <button class="batch-btn"
                            id="batchVerifyBtn">

                        <i class="fa-solid fa-circle-check"></i>

                        Mulai Verifikasi Batch

                    </button>

                </div>

            </div>


            <!-- ==================================
                 STATISTIC CARDS
            =================================== -->

            <section class="stats-grid">


                <!-- CARD 1 -->

                <article class="stat-card">

                    <div class="stat-top">

                        <span>Total Menunggu Verifikasi</span>

                        <span class="card-badge red-badge">
                            <i class="fa-solid fa-flag"></i>
                            Prioritas Tinggi
                        </span>

                    </div>

                    <div class="stat-value">

                        <?= $counts['pending'] + $counts['revision'] ?>

                        <small>Berkas</small>

                    </div>

                    <div class="stat-foot">

                        <span>
                            <i class="fa-regular fa-clock"></i>
                            Rata-rata waktu tunggu:
                        </span>

                        <strong>24 Menit</strong>

                    </div>

                    <div class="progress">
                        <span class="progress-red"
                              style="width:65%"></span>
                    </div>

                </article>


                <!-- CARD 2 -->

                <article class="stat-card">

                    <div class="stat-top">

                        <span>Skor AI OCR Tinggi (≥95%)</span>

                        <span class="card-badge green-badge">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            Rekomendasi Cepat
                        </span>

                    </div>

                    <div class="stat-value">
                        12 <small>Pendaftar</small>
                    </div>

                    <div class="stat-foot">

                        <span>
                            <i class="fa-solid fa-circle-check"></i>
                            Dokumen terverifikasi valid otomatis
                        </span>

                    </div>

                    <div class="progress">
                        <span class="progress-lime"
                              style="width:82%"></span>
                    </div>

                </article>


                <!-- CARD 3 -->

                <article class="stat-card">

                    <div class="stat-top">

                        <span>Perlu Tinjauan Manual</span>

                        <span class="card-badge lime-badge">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            Butuh Cek
                        </span>

                    </div>

                    <div class="stat-value">
                        <?= $counts['revision'] ?>
                        <small>Berkas</small>
                    </div>

                    <div class="stat-foot">

                        <span>
                            Foto SIM/STNK buram / masa aktif tipis
                        </span>

                    </div>

                    <div class="progress">
                        <span class="progress-olive"
                              style="width:25%"></span>
                    </div>

                </article>


                <!-- CARD 4 -->

                <article class="stat-card">

                    <div class="stat-top">

                        <span>Disetujui Hari Ini</span>

                        <span class="card-badge dark-badge">
                            <i class="fa-solid fa-circle-check"></i>
                            Live Siap Narik
                        </span>

                    </div>

                    <div class="stat-value">
                        32 <small>Mitra</small>
                    </div>

                    <div class="stat-foot">

                        <span>
                            Akun aktif & 100% uang tunai driver
                        </span>

                    </div>

                    <div class="progress">
                        <span class="progress-dark"
                              style="width:100%"></span>
                    </div>

                </article>

            </section>


            <!-- ==================================
                 FILTER PANEL
            =================================== -->

            <section class="filter-panel">

                <div class="verification-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="search"
                           id="verificationSearch"
                           placeholder="Cari nama driver, NIK, no. handphone, atau plat nomor EV...">

                </div>


                <div class="filter-tabs">

                    <button class="filter-tab active"
                            data-filter="all">

                        Semua Antrean

                        <span class="number">
                            <?= $totalDrivers ?>
                        </span>

                    </button>


                    <button class="filter-tab"
                            data-filter="pending">

                        Menunggu Tinjauan

                        <span class="number">
                            <?= $counts['pending'] ?>
                        </span>

                    </button>


                    <button class="filter-tab"
                            data-filter="revision">

                        Butuh Revisi

                        <span class="number">
                            <?= $counts['revision'] ?>
                        </span>

                    </button>


                    <button class="filter-tab"
                            data-filter="approved">

                        Disetujui Baru Ini

                        <span class="number">
                            <?= $counts['approved'] ?>
                        </span>

                    </button>


                    <button class="filter-tab"
                            data-filter="rejected">

                        Ditolak

                        <span class="number">
                            <?= $counts['rejected'] ?>
                        </span>

                    </button>

                </div>

            </section>


            <!-- ==================================
                 VERIFICATION TABLE
            =================================== -->

            <section class="panel table-panel">

                <div class="table-scroll">

                    <table id="verificationTable">

                        <thead>

                            <tr>

                                <th>
                                    <input type="checkbox"
                                           id="selectAll">
                                </th>

                                <th>ANTREAN</th>

                                <th>NAMA & KONTAK DRIVER</th>

                                <th>ARMADA EV & PLAT LIS BIRU</th>

                                <th>KELENGKAPAN DOKUMEN</th>

                                <th>TERAKHIR DIUBAH</th>

                                <th>STATUS</th>

                                <th class="align-right">AKSI</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($drivers as $index => $d): ?>

                            <tr data-status="<?= e($d['status']) ?>" data-driver-id="<?= (int) $d['id_drivers'] ?>">

                                <!-- CHECKBOX -->

                                <td>

                                    <input type="checkbox"
                                           class="row-check">

                                </td>


                                <!-- NOMOR ANTREAN -->

                                <td>

                                    <strong class="queue-number">
                                        <?= e($d['queue']) ?>
                                    </strong>

                                </td>


                                <!-- DRIVER -->

                                <td>

                                    <div class="driver-cell">

                                        <span class="initials <?= e(initialsColor($index)) ?>">
                                            <?= e($d['initials']) ?>
                                        </span>

                                        <div class="driver-details">

                                            <strong>
                                                <?= e($d['nama']) ?>
                                            </strong>

                                            <small>
                                                <i class="fa-solid fa-phone"></i>
                                                <?= e($d['no_hp']) ?>
                                            </small>

                                            <small class="submitted-time">
                                                ID Driver #<?= (int) $d['id_drivers'] ?>
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <!-- ARMADA -->

                                <td>

                                    <div class="vehicle-info">

                                        <strong>
                                            <?= e($d['merek_tipe']) ?>
                                        </strong>

                                        <span class="plate">
                                            <?= e($d['plat_nomor']) ?>
                                            <i class="fa-solid fa-bolt"></i>
                                        </span>

                                    </div>

                                </td>


                                <!-- DOCUMENTS -->

                                <td>

                                    <div class="document-list">

                                        <?php if (empty($d['dokumen'])): ?>
                                            <span class="doc-tag doc-warning">
                                                <i class="fa-solid fa-triangle-exclamation"></i>
                                                Belum unggah dokumen
                                            </span>
                                        <?php else: ?>
                                            <?php foreach ($d['dokumen'] as $doc): ?>
                                                <?php
                                                $isBad = $doc['status'] === 'ditolak';
                                                $isWarning = $doc['status'] === 'menunggu';
                                                ?>
                                                <span class="doc-tag <?= $isBad ? 'doc-danger' : ($isWarning ? 'doc-warning' : 'doc-ok') ?>">
                                                    <?php if ($isBad): ?>
                                                        <i class="fa-solid fa-xmark"></i>
                                                    <?php elseif ($isWarning): ?>
                                                        <i class="fa-solid fa-clock"></i>
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-check"></i>
                                                    <?php endif; ?>
                                                    <?= e($doc['label']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>

                                    </div>

                                </td>


                                <!-- WAKTU UPDATE -->

                                <td>

                                    <div class="ocr-score score-good">
                                        <?= e(date('d M Y', strtotime($d['updated_at']))) ?>
                                    </div>

                                    <small class="ocr-description">
                                        <?= e(date('H:i', strtotime($d['updated_at']))) ?> WIB
                                    </small>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="status-pill <?= e($d['status']) ?>"
                                          data-status="<?= e($d['status']) ?>">

                                        <i class="fa-solid fa-circle"></i>

                                        <?= e(statusLabel($d['status'])) ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="actions">

                                        <a href="detail-verifikasi-driver.php?id=<?= (int) $d['id_drivers'] ?>"
   class="btn-muted detail-btn">

    <i class="fa-regular fa-eye"></i>
    Detail

</a>

                                        <?php if ($d['status'] !== 'approved' && $d['status'] !== 'rejected'): ?>

                                            <button type="button"
                                                    class="btn-dark approve-btn"
                                                    title="Setujui driver">

                                                <i class="fa-solid fa-check"></i>

                                                Setujui

                                            </button>

                                            <button type="button"
                                                    class="revision-btn"
                                                    title="Minta revisi">

                                                <i class="fa-solid fa-rotate"></i>

                                            </button>

                                            <button type="button"
                                                    class="reject-btn"
                                                    title="Tolak driver">

                                                <i class="fa-solid fa-xmark"></i>

                                            </button>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>


                <!-- TABLE FOOTER -->

                <div class="table-footer">

                    <span id="tableInfo">
                        Menampilkan data antrean verifikasi
                    </span>

                    <div class="pagination"
                         id="pagination"></div>

                </div>

            </section>


        </section>


        <!-- ======================================
             FOOTER
        ======================================= -->

        <footer class="footer">

            <div>

                <strong class="footer-brand">
                    VOLTARA
                    <span>CLEAN JALANNYA</span>
                </strong>

                <p>
                    Kemitraan adil 100% listrik dengan kepastian
                    penghasilan tanpa potongan komisi tersembunyi.
                </p>

            </div>


            <strong class="footer-promise">
                JAMINAN KEMITRAAN ADIL &
                <br>
                TRANSPARAN
            </strong>


            <span class="copyright">
                © 2024 VOLTARA Clean Mobility.
                <br>
                All rights reserved.
            </span>

        </footer>


    </main>

</div>


<!-- ==========================================
     MODAL REVIEW DRIVER
=========================================== -->

<div class="review-modal" id="reviewModal">

    <div class="modal-content">

        <div class="modal-header">

            <div>
                <h2>Tinjau Pengajuan Driver</h2>
                <p id="modalDriverName">Nama Driver</p>
            </div>

            <button type="button"
                    class="modal-close"
                    aria-label="Tutup modal">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>


        <div class="modal-body">

            <div id="modalDriverContent">
                Informasi pengajuan driver akan ditampilkan di sini.
            </div>

            <p class="modal-note">
                <i class="fa-solid fa-circle-info"></i>
                Pemeriksaan dokumen masih berupa simulasi.
            </p>

        </div>


        <div class="modal-footer">

            <button type="button"
                    class="btn-muted modal-close">

                Tutup

            </button>

        </div>

    </div>

</div>


<!-- ==========================================
     TOAST NOTIFICATION
=========================================== -->

<div class="toast" id="toast"></div>


<!-- JAVASCRIPT -->

<script>
    window.VOLTARA_BASE = <?= json_encode($base, JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= htmlspecialchars($base) ?>/public/js/admin/verifikasi-driver.js"></script>

</body>
</html>

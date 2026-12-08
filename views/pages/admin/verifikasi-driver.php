
<?php
// ======================================================
// VOLTARA - HALAMAN VERIFIKASI DRIVER
// PHP NATIVE
// ======================================================

$drivers = [
    [
        "04/18", "HG", "Hendra Gunawan", "0812-3498-1120",
        "Toyota Innova Zenix EV", "B 1024 EV",
        ["KTP", "SIM A", "STNK EV", "Biometrik"],
        "98.4%", "Cocok Sempurna", "pending"
    ],
    [
        "05/18", "RP", "Rizky Pratama", "0857-1129-4401",
        "BYD M6 Electric", "L 1882 EV",
        ["KTP", "Cek SIM", "STNK EV"],
        "89.2%", "Cek SIM Manual", "revision"
    ],
    [
        "06/18", "SA", "Siti Aminah", "0813-8820-9943",
        "Hyundai Ioniq 5", "W 1402 EV",
        ["KTP", "SIM A", "STNK EV", "Surat Sewa"],
        "97.6%", "Valid Sesuai", "pending"
    ],
    [
        "07/18", "BS", "Budi Santoso", "0811-9234-8812",
        "Wuling Binguo EV", "L 1904 EV",
        ["KTP", "SIM A", "STNK EV"],
        "95.8%", "Siap Terbit Akun", "pending"
    ],
    [
        "08/18", "AW", "Agus Wijaya", "0852-7711-2309",
        "BYD Seal Electric", "L 1102 EV",
        ["KTP Buram", "SIM A", "STNK EV"],
        "78.4%", "NIK Tidak Terbaca", "revision"
    ],
    [
        "09/18", "FS", "Farhan Syahputra", "0819-3324-5510",
        "Hyundai Kona Electric", "W 1650 EV",
        ["KTP", "SIM A", "STNK EV"],
        "96.2%", "Cocok Akurat", "pending"
    ],
    [
        "10/18", "DW", "Dimas Wahyu", "0878-4450-9911",
        "Chery Omoda E5", "B 2045 EV",
        ["KTP", "SIM A", "STNK Proses"],
        "82.0%", "Cek STNK Fisik", "pending"
    ],
    [
        "11/18", "NA", "Nadia Putri", "0821-7788-1122",
        "BYD Dolphin", "L 1980 EV",
        ["KTP", "SIM A", "STNK EV"],
        "99.1%", "Cocok Sempurna", "approved"
    ],
    [
        "12/18", "AR", "Andi Ramadhan", "0812-7788-3344",
        "Wuling Air EV", "L 1770 EV",
        ["KTP", "SIM A", "STNK EV"],
        "91.5%", "Valid Sesuai", "rejected"
    ],
    [
        "13/18", "DP", "Dewi Permata", "0856-7788-1122",
        "Hyundai Kona", "W 1772 EV",
        ["KTP", "SIM A", "STNK EV"],
        "97.2%", "Cocok Akurat", "pending"
    ]
];

$totalDrivers = count($drivers);

$counts = [
    "pending" => 0,
    "revision" => 0,
    "approved" => 0,
    "rejected" => 0
];

foreach ($drivers as $driver) {
    $counts[$driver[9]]++;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusLabel($status) {
    $labels = [
        "pending" => "Menunggu Persetujuan",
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
          href="/public/css/admin/verifikasi-driver.css">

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

                <b class="count">18</b>

            </a>


            <!-- DAFTAR DRIVER -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'daftar-driver.php' ? 'active' : '' ?>"
               href="daftar-driver.php">

                <i class="fa-solid fa-users"></i>
                Daftar Driver

                <b class="count">18</b>

            </a>


            <!-- KEUANGAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'keuangan.php' ? 'active' : '' ?>"
               href="keuangan.php">

                <i class="fa-solid fa-money-bill-transfer"></i>
                Keuangan & Kas Tunai

            </a>


            <!-- PENGATURAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pengaturan.php' ? 'active' : '' ?>"
               href="pengaturan.php">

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
                        <strong>Firandita Yunia R.</strong>
                        <small>Super Admin</small>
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
                            Antrean Verifikasi
                            <br>
                            Driver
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

                                <th># ANTREAN</th>

                                <th>NAMA & KONTAK DRIVER</th>

                                <th>ARMADA EV & PLAT LIS BIRU</th>

                                <th>KELENGKAPAN DOKUMEN</th>

                                <th>SKOR AI OCR</th>

                                <th>STATUS</th>

                                <th class="align-right">AKSI</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($drivers as $index => $d): ?>

                            <tr data-status="<?= e($d[9]) ?>">

                                <!-- CHECKBOX -->

                                <td>

                                    <input type="checkbox"
                                           class="row-check">

                                </td>


                                <!-- NOMOR ANTREAN -->

                                <td>

                                    <strong class="queue-number">
                                        #<?= e($d[0]) ?>
                                    </strong>

                                </td>


                                <!-- DRIVER -->

                                <td>

                                    <div class="driver-cell">

                                        <span class="initials <?= e(initialsColor($index)) ?>">
                                            <?= e($d[1]) ?>
                                        </span>

                                        <div class="driver-details">

                                            <strong>
                                                <?= e($d[2]) ?>
                                            </strong>

                                            <small>
                                                <i class="fa-solid fa-phone"></i>
                                                <?= e($d[3]) ?>
                                            </small>

                                            <small class="submitted-time">
                                                Diajukan <?= 14 + ($index * 7) ?> mnt lalu
                                            </small>

                                        </div>

                                    </div>

                                </td>


                                <!-- ARMADA -->

                                <td>

                                    <div class="vehicle-info">

                                        <strong>
                                            <?= e($d[4]) ?>
                                        </strong>

                                        <span class="plate">
                                            <?= e($d[5]) ?>
                                            <i class="fa-solid fa-bolt"></i>
                                        </span>

                                    </div>

                                </td>


                                <!-- DOCUMENTS -->

                                <td>

                                    <div class="document-list">

                                        <?php foreach ($d[6] as $document): ?>

                                            <?php
                                            $isBad = stripos($document, 'buram') !== false;
                                            $isWarning = stripos($document, 'cek') !== false
                                                || stripos($document, 'proses') !== false
                                                || stripos($document, 'sewa') !== false;
                                            ?>

                                            <span class="doc-tag <?= $isBad ? 'doc-danger' : ($isWarning ? 'doc-warning' : 'doc-ok') ?>">

                                                <?php if ($isBad): ?>

                                                    <i class="fa-solid fa-xmark"></i>

                                                <?php elseif ($isWarning): ?>

                                                    <i class="fa-solid fa-triangle-exclamation"></i>

                                                <?php else: ?>

                                                    <i class="fa-solid fa-check"></i>

                                                <?php endif; ?>

                                                <?= e($document) ?>

                                            </span>

                                        <?php endforeach; ?>

                                    </div>

                                </td>


                                <!-- AI OCR -->

                                <td>

                                    <div class="ocr-score <?= (float)$d[7] >= 95 ? 'score-good' : ((float)$d[7] >= 85 ? 'score-medium' : 'score-low') ?>">

                                        <i class="fa-solid fa-wand-magic-sparkles"></i>

                                        <?= e($d[7]) ?>

                                    </div>

                                    <small class="ocr-description">
                                        <?= e($d[8]) ?>
                                    </small>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <span class="status-pill <?= e($d[9]) ?>"
                                          data-status="<?= e($d[9]) ?>">

                                        <i class="fa-solid fa-circle"></i>

                                        <?= e(statusLabel($d[9])) ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="actions">

                                        <button type="button"
                                                class="btn-muted review-btn">

                                            <i class="fa-regular fa-eye"></i>
                                            Tinjau

                                        </button>

                                        <?php if ($d[9] !== 'approved' && $d[9] !== 'rejected'): ?>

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

<script src="/public/js/admin/verifikasi-driver.js"></script>

</body>
</html>

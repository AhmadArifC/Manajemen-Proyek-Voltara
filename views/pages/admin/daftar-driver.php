
<?php
// ======================================================
// VOLTARA - DAFTAR DRIVER AKTIF
// PHP NATIVE
// ======================================================

$drivers = [
    [
        "HG", "Hendra Gunawan", "VLT-3882",
        "0812-4421-9901", "Surabaya Barat (PTC)",
        "Hyundai Ioniq 5", "L 1882 EV",
        "online", "4.95", "412",
        ["KTP", "SIM A", "STNK '27"]
    ],
    [
        "RP", "Rizky Pratama", "VLT-1092",
        "0857-9011-2334", "Surabaya Pusat (Tunjungan)",
        "BYD M6 Electric", "L 1994 EV",
        "trip", "4.88", "620",
        ["KTP", "SIM A", "STNK '29"]
    ],
    [
        "SA", "Siti Aminah", "VLT-2104",
        "0813-8822-1049", "Surabaya Timur (ITS/MERR)",
        "Wuling Binguo EV", "W 1402 EV",
        "online", "4.98", "389",
        ["KTP", "SIM A", "STNK '28"]
    ],
    [
        "BS", "Budi Santoso", "VLT-0419",
        "0821-3990-1120", "Sidoarjo (Juanda)",
        "Toyota Innova Zenix EV", "W 2045 EV",
        "trip", "4.91", "742",
        ["KTP", "SIM A", "STNK '27"]
    ],
    [
        "DW", "Dimas Wahyu", "VLT-4510",
        "0878-5512-3099", "Surabaya Selatan (Wonokromo)",
        "Chery Omoda E5", "L 1024 EV",
        "online", "4.82", "295",
        ["KTP", "SIM A", "STNK '28"]
    ],
    [
        "FS", "Farhan Syahputra", "VLT-1980",
        "0852-1109-7740", "Surabaya Utara (Perak)",
        "Wuling Binguo EV", "L 1332 EV",
        "offline", "4.76", "180",
        ["KTP", "SIM A", "STNK '28"]
    ],
    [
        "AW", "Agus Wijaya", "VLT-0871",
        "0819-3382-0192", "Surabaya Pusat (Gubeng)",
        "BYD M6 Electric", "L 1655 EV",
        "online", "4.92", "510",
        ["KTP", "SIM A", "STNK '29"]
    ],
    [
        "DL", "Dewi Lestari", "VLT-3301",
        "0822-4418-8771", "Surabaya Barat (Citraland)",
        "Hyundai Ioniq 5", "L 2045 EV",
        "trip", "4.97", "440",
        ["KTP", "SIM A", "STNK '27"]
    ]
];

$totalDrivers = 342;
$online = 198;
$onTrip = 86;
$offline = 58;
$suspended = 3;

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$currentPage = basename($_SERVER['PHP_SELF']);

function activeMenu($file, $currentPage) {
    return $file === $currentPage ? 'active' : '';
}

$statusLabels = [
    'online' => 'Online / Siap Narik',
    'trip' => 'Sedang On-Trip',
    'offline' => 'Offline / Istirahat',
    'suspended' => 'Ditangguhkan'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VOLTARA | Daftar Driver Aktif</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="/public/css/admin/daftar-driver.css">
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a href="beranda.php" class="brand">
            <span class="brand-mark">V</span>
            <span>OLTARA<small>Admin Panel</small></span>
        </a>

        <nav class="side-nav">

            <a class="nav-link <?= activeMenu('beranda.php', $currentPage) ?>" href="beranda.php">
                <i class="fa-solid fa-border-all"></i>
                Ringkasan
            </a>

            <a class="nav-link <?= activeMenu('verifikasi-driver.php', $currentPage) ?>" href="verifikasi-driver.php">
                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver
                <b class="count">18</b>
            </a>

            <a class="nav-link <?= activeMenu('daftar-driver.php', $currentPage) ?>" href="daftar-driver.php">
                <i class="fa-solid fa-users"></i>
                Daftar Driver
            </a>

            <a class="nav-link <?= activeMenu('keuangan.php', $currentPage) ?>" href="keuangan.php">
                <i class="fa-solid fa-money-bill-transfer"></i>
                Keuangan & Kas Tunai
            </a>

            <a class="nav-link <?= activeMenu('pengaturan-sistem.php', $currentPage) ?>" href="pengaturan-sistem.php">
                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem
            </a>

        </nav>

        <button class="logout" id="logoutBtn" type="button">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar Sistem
        </button>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <button class="mobile-menu" id="menuBtn" type="button">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="globalSearch"
                       placeholder="Cari driver, ID trip, atau plat EV...">
            </div>

            <div class="top-actions">

                <button class="icon-button notification" type="button">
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

        <!-- PAGE CONTENT -->
        <section class="page-content">

            <!-- BREADCRUMB -->
            <div class="breadcrumb">

                <span>VOLTARA OPS</span>

                <i class="fa-solid fa-chevron-right"></i>

                <span>MANAJEMEN MITRA</span>

                <i class="fa-solid fa-chevron-right"></i>

                <span class="breadcrumb-active">
                    DAFTAR DRIVER AKTIF
                </span>

            </div>

            <!-- HEADING -->
            <div class="page-heading">

                <div class="page-title">

                    <div class="title-with-badge">
                        <h1>Daftar Driver Aktif</h1>

                        <span class="ev-badge">
                            <i class="fa-solid fa-circle"></i>
                            <?= $totalDrivers ?> Mitra Terverifikasi
                        </span>

                        <span class="ev-badge dark-badge">
                            <i class="fa-solid fa-car"></i>
                            100% Armada EV
                        </span>
                    </div>

                    <p>
                        Direktori seluruh mitra pengemudi mobil listrik resmi
                        VOLTARA yang beroperasi di wilayah Surabaya dan
                        sekitarnya dengan kebijakan 0% komisi.
                    </p>

                </div>

                <div class="heading-actions">

                    <button class="btn btn-outline" id="exportBtn" type="button">
                        <i class="fa-solid fa-download"></i>
                        Ekspor Data (.CSV)
                    </button>

                    <button class="btn btn-primary" id="addDriverBtn" type="button">
                        <i class="fa-solid fa-user-plus"></i>
                        + Daftarkan Mitra
                    </button>

                </div>

            </div>

            <!-- STATISTICS -->
            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">TOTAL TERDAFTAR</span>
                        <span class="stat-icon green-icon">
                            <i class="fa-solid fa-users"></i>
                        </span>
                    </div>

                    <div class="stat-number">
                        <?= $totalDrivers ?> <small>Mitra</small>
                    </div>

                    <div class="stat-description">
                        <i class="fa-solid fa-circle-check"></i>
                        100% Akun Aktif
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">ONLINE & SIAP NARIK</span>
                        <span class="stat-icon lime-icon">
                            <i class="fa-solid fa-tower-broadcast"></i>
                        </span>
                    </div>

                    <div class="stat-number green-number">
                        <?= $online ?> <small>Armada</small>
                    </div>

                    <div class="stat-description">
                        <span class="mini-badge">58% Standby</span>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">SEDANG ON-TRIP</span>
                        <span class="stat-icon blue-icon">
                            <i class="fa-solid fa-car-side"></i>
                        </span>
                    </div>

                    <div class="stat-number blue-number">
                        <?= $onTrip ?> <small>Di Jalan</small>
                    </div>

                    <div class="stat-description">
                        <i class="fa-solid fa-route"></i>
                        Trip berlangsung
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">OFFLINE / ISTIRAHAT</span>
                        <span class="stat-icon gray-icon">
                            <i class="fa-solid fa-power-off"></i>
                        </span>
                    </div>

                    <div class="stat-number gray-number">
                        <?= $offline ?> <small>Mitra</small>
                    </div>

                    <div class="stat-description">
                        <i class="fa-regular fa-moon"></i>
                        Sedang Charging
                    </div>
                </article>

            </section>

            <!-- FILTER AND SEARCH -->
            <section class="driver-panel">

                <div class="filter-tabs">

                    <button class="filter-tab active" data-filter="all">
                        Semua Driver <span><?= $totalDrivers ?></span>
                    </button>

                    <button class="filter-tab" data-filter="online">
                        <i class="fa-solid fa-circle green-dot"></i>
                        Sedang Online <span><?= $online ?></span>
                    </button>

                    <button class="filter-tab" data-filter="trip">
                        <i class="fa-solid fa-circle blue-dot"></i>
                        Sedang On-Trip <span><?= $onTrip ?></span>
                    </button>

                    <button class="filter-tab" data-filter="offline">
                        <i class="fa-solid fa-circle gray-dot"></i>
                        Offline <span><?= $offline ?></span>
                    </button>

                    <button class="filter-tab suspended-tab" data-filter="suspended">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Ditangguhkan <span><?= $suspended ?></span>
                    </button>

                </div>

                <div class="driver-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="driverSearch"
                           placeholder="Cari nama driver, ID (VLT-xxxx), nomor WhatsApp, atau plat EV...">
                </div>

                <!-- TABLE -->
                <div class="table-scroll">

                    <table class="driver-table" id="driverTable">

                        <thead>
                            <tr>
                                <th class="check-column">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>ID MITRA & DRIVER</th>
                                <th>KONTAK & PANGKALAN</th>
                                <th>ARMADA EV & PLAT LIS BIRU</th>
                                <th>STATUS OPERASIONAL</th>
                                <th>PERFORMA / RATING</th>
                                <th>DOKUMEN RESMI</th>
                                <th>AKSI CEPAT</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($drivers as $index => $d): ?>

                            <tr data-status="<?= e($d[7]) ?>">

                                <td class="check-column">
                                    <input type="checkbox" class="row-check">
                                </td>

                                <td>
                                    <div class="driver-cell">

                                        <span class="driver-avatar avatar-<?= $index % 4 ?>">
                                            <?= e($d[0]) ?>
                                        </span>

                                        <div class="driver-details">
                                            <strong><?= e($d[1]) ?></strong>
                                            <small class="driver-id"><?= e($d[2]) ?></small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <div class="contact-info">
                                        <strong><?= e($d[3]) ?></strong>
                                        <small>
                                            <i class="fa-solid fa-location-dot"></i>
                                            <?= e($d[4]) ?>
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <div class="vehicle-info">
                                        <strong><?= e($d[5]) ?></strong>
                                        <span class="plate">
                                            <?= e($d[6]) ?>
                                            <i class="fa-solid fa-bolt"></i>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="operational-status <?= e($d[7]) ?>">
                                        <i class="fa-solid fa-circle"></i>
                                        <?= e($statusLabels[$d[7]]) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        <strong><?= e($d[8]) ?></strong>
                                        <small>/ <?= e($d[9]) ?> Trip</small>
                                    </div>
                                </td>

                                <td>
                                    <div class="document-list">
                                        <?php foreach ($d[10] as $doc): ?>
                                            <span class="document">
                                                <?= e($doc) ?>
                                                <i class="fa-solid fa-check"></i>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <button class="action-btn message-btn"
                                                type="button"
                                                title="Kirim pesan">
                                            <i class="fa-regular fa-message"></i>
                                        </button>

                                        <button class="action-btn detail-btn"
                                                type="button">
                                            Detail
                                        </button>

                                        <button class="action-btn more-btn"
                                                type="button"
                                                title="Lainnya">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <!-- TABLE FOOTER -->
                <div class="table-bottom">

                    <span class="table-info" id="tableInfo">
                        Menampilkan <?= count($drivers) ?> data contoh dari <?= $totalDrivers ?> Driver Terdaftar
                    </span>

                    <div class="pagination" id="pagination"></div>

                </div>

            </section>

        </section>

        <!-- FOOTER -->
        <footer class="footer">

            <div>
                <strong class="footer-brand">
                    VOLTARA
                    <span>CLEAN JALANNYA</span>
                </strong>

                <p>
                    Kemitraan adil 100% listrik dengan kepastian penghasilan
                    tanpa potongan komisi tersembunyi.
                </p>
            </div>

            <strong class="footer-promise">
                JAMINAN KEMITRAAN ADIL &
                <br>TRANSPARAN
            </strong>

            <span class="copyright">
                © 2024 VOLTARA Clean Mobility.
                <br>All rights reserved.
            </span>

        </footer>

    </main>

</div>

<!-- MODAL DETAIL -->
<div class="modal-overlay" id="detailModal">

    <div class="modal-box">

        <div class="modal-header">
            <div>
                <h3>Detail Driver</h3>
                <p id="detailSubtitle">Informasi mitra VOLTARA</p>
            </div>

            <button class="modal-close" type="button">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-content" id="detailContent"></div>

        <div class="modal-footer">
            <button class="btn btn-outline modal-close" type="button">Tutup</button>
        </div>

    </div>

</div>

<div class="toast" id="toast"></div>

<script src="/public/js/admin/daftar-driver.js"></script>

</body>
</html>

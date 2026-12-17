
<?php
require_once __DIR__ . '/../../../bootstrap.php';
$adminUser = requireAdminPage();
$base = BASE_URL;

/*
|--------------------------------------------------------------------------
| DATA TRANSAKSI SEMENTARA
|--------------------------------------------------------------------------
*/

$transactions = [
    [
        'id' => '#VLT-8821',
        'time' => '14:22 WIB',
        'driver' => 'Bagas Pratama',
        'vehicle' => 'B 4120 EVJ • VOLTARA RIDE',
        'passenger' => 'Nadia Kusuma',
        'fare' => 28000,
        'status' => 'Lunas Tunai',
        'commission' => 0,
        'date' => date('Y-m-d')
    ],
    [
        'id' => '#VLT-8820',
        'time' => '14:05 WIB',
        'driver' => 'Rizaldy Akbar',
        'vehicle' => 'B 1904 VLT • VOLTARA CAR',
        'passenger' => 'Dimas Wijaya',
        'fare' => 65000,
        'status' => 'Lunas Tunai',
        'commission' => 0,
        'date' => date('Y-m-d')
    ],
    [
        'id' => '#VLT-8819',
        'time' => '13:48 WIB',
        'driver' => 'Siti Aminah',
        'vehicle' => 'D 5512 EVB • VOLTARA RIDE',
        'passenger' => 'Raka Mahendra',
        'fare' => 22000,
        'status' => 'Lunas Tunai',
        'commission' => 0,
        'date' => date('Y-m-d')
    ],
    [
        'id' => '#VLT-8817',
        'time' => '12:50 WIB',
        'driver' => 'Fajar Nugroho',
        'vehicle' => 'B 3309 EVZ • VOLTARA RIDE',
        'passenger' => 'Aulia Rahma',
        'fare' => 35000,
        'status' => 'Lunas Tunai',
        'commission' => 0,
        'date' => date('Y-m-d')
    ]
];

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rupiahAdmin($value) {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

/*
|--------------------------------------------------------------------------
| DOWNLOAD CSV
|--------------------------------------------------------------------------
*/

if (isset($_GET['export']) && $_GET['export'] === 'csv') {

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-keuangan-voltara.csv"');

    $output = fopen('php://output', 'w');

    // BOM agar karakter CSV terbaca dengan baik di Excel
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, [
        'ID Trip',
        'Waktu',
        'Driver',
        'Kendaraan & Plat',
        'Penumpang',
        'Tarif Deal',
        'Status Pembayaran',
        'Komisi Aplikasi'
    ], ';');

    foreach ($transactions as $transaction) {
        fputcsv($output, [
            $transaction['id'],
            $transaction['time'],
            $transaction['driver'],
            $transaction['vehicle'],
            $transaction['passenger'],
            $transaction['fare'],
            $transaction['status'],
            $transaction['commission']
        ], ';');
    }

    fclose($output);
    exit;
}

/*
|--------------------------------------------------------------------------
| RINGKASAN KEUANGAN
|--------------------------------------------------------------------------
| Angka ringkasan mengikuti tampilan desain pada gambar.
*/

$totalRevenue = 48750000;
$totalTrips = 312;
$averageFare = 42500;
$totalCommission = 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keuangan & Kas Tunai - VOLTARA Admin</title>

    <link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/public/css/admin/keuangan.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <a href="beranda.php" class="brand">
            <span class="brand-mark">V</span>
            OLTARA
            <small>Admin Panel</small>
        </a>

        <nav class="side-nav">

            <a href="beranda.php" class="nav-link">
                <i class="fa-solid fa-border-all"></i>
                Ringkasan
            </a>

            <a href="verifikasi-driver.php" class="nav-link">
                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver
                <span class="count">18</span>
            </a>

            <a href="daftar-driver.php" class="nav-link">
                <i class="fa-solid fa-user-gear"></i>
                Daftar Driver
            </a>

            <a href="keuangan.php" class="nav-link active">
                <i class="fa-solid fa-money-bill-wave"></i>
                Keuangan & Kas Tunai
            </a>

            <a href="pengaturan-sistem.php" class="nav-link">
                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem
            </a>

        </nav>

        <a href="logout.php" class="logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            Keluar Sistem
        </a>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <button class="mobile-menu" id="mobileMenu" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="globalSearch"
                    placeholder="Cari driver, ID trip, atau plat EV..."
                >
            </div>

            <div class="top-actions">

                <button class="icon-button notification" aria-label="Notifikasi">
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
                <span>/</span>
                <span>MANAJEMEN KEUANGAN</span>
                <span>/</span>
                <span class="breadcrumb-active">
                    KEUANGAN & KAS TUNAI
                </span>

            </div>


            <!-- PAGE HEADING -->

            <div class="finance-heading">

                <div class="finance-title">

                    <h1>Keuangan & Kas Tunai</h1>

                    <span class="commission-badge">
                        <i class="fa-solid fa-certificate"></i>
                        0% Komisi Tetap
                    </span>

                    <span class="cash-badge">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        Cash Direct to Driver
                    </span>

                </div>

                <a href="keuangan.php?export=csv" class="btn-export">
                    <i class="fa-solid fa-download"></i>
                    Unduh Rekap (.CSV)
                </a>

            </div>


            <!-- SUMMARY CARDS -->

            <div class="finance-summary">

                <div class="summary-card">

                    <div class="summary-top">
                        <span>Total Perputaran Tunai Hari Ini</span>

                        <div class="summary-icon mint">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>

                    <h2><?= rupiahAdmin($totalRevenue) ?></h2>

                    <p>100% diterima langsung oleh driver</p>

                </div>


                <div class="summary-card">

                    <div class="summary-top">
                        <span>Transaksi Tunai Selesai</span>

                        <div class="summary-icon lime">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>

                    <h2><?= number_format($totalTrips, 0, ',', '.') ?> Trip</h2>

                    <p>Pembayaran cash di tujuan</p>

                </div>


                <div class="summary-card">

                    <div class="summary-top">
                        <span>Rata-rata Tarif Deal</span>

                        <div class="summary-icon grey">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                    </div>

                    <h2><?= rupiahAdmin($averageFare) ?></h2>

                    <p>Hasil negosiasi penumpang & driver</p>

                </div>


                <div class="summary-card commission-card">

                    <div class="summary-top">
                        <span>Potongan Komisi Aplikasi</span>

                        <div class="summary-icon dark">
                            <i class="fa-solid fa-percent"></i>
                        </div>
                    </div>

                    <h2><?= rupiahAdmin($totalCommission) ?></h2>

                    <p>Kebijakan 0% bebas potongan</p>

                </div>

            </div>


            <!-- TRANSACTION SECTION -->

            <div class="transaction-card">

                <!-- FILTER TOOLBAR -->

                <div class="transaction-toolbar">

                    <div class="transaction-tabs">

                        <button
                            type="button"
                            class="tab-button active"
                            data-filter="semua"
                        >
                            Semua<br>Transaksi
                        </button>

                        <button
                            type="button"
                            class="tab-button"
                            data-filter="lunas"
                        >
                            Lunas<br>Tunai
                        </button>

                    </div>


                    <div class="transaction-filters">

                        <div class="table-search">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input
                                type="text"
                                id="transactionSearch"
                                placeholder="Cari ID trip atau nama driver..."
                            >

                        </div>

                        <select id="dateFilter">
                            <option value="semua">Semua Tanggal</option>
                            <option value="hari-ini" selected>Hari Ini</option>
                        </select>

                    </div>

                </div>


                <!-- TABLE -->

                <div class="table-responsive">

                    <table class="transaction-table">

                        <thead>

                            <tr>
                                <th>ID TRIP</th>
                                <th>WAKTU</th>
                                <th>DRIVER & PLAT EV</th>
                                <th>PENUMPANG</th>
                                <th>TARIF DEAL (RP)</th>
                                <th>STATUS PEMBAYARAN</th>
                                <th>KOMISI APP</th>
                            </tr>

                        </thead>

                        <tbody id="transactionTable">

                            <?php foreach ($transactions as $transaction): ?>

                                <tr
                                    data-status="<?= $transaction['status'] === 'Lunas Tunai' ? 'lunas' : 'belum' ?>"
                                    data-date="<?= e($transaction['date']) ?>"
                                >

                                    <td class="trip-id">
                                        <?= e($transaction['id']) ?>
                                    </td>

                                    <td>
                                        <?= e($transaction['time']) ?>
                                    </td>

                                    <td class="driver-cell">

                                        <strong>
                                            <?= e($transaction['driver']) ?>
                                        </strong>

                                        <small>
                                            <?= e($transaction['vehicle']) ?>
                                        </small>

                                    </td>

                                    <td>
                                        <?= e($transaction['passenger']) ?>
                                    </td>

                                    <td class="fare-cell">
                                        <?= rupiahAdmin($transaction['fare']) ?>
                                    </td>

                                    <td>

                                        <span class="payment-status">
                                            <i class="fa-solid fa-circle"></i>
                                            <?= e($transaction['status']) ?>
                                        </span>

                                    </td>

                                    <td class="commission-value">
                                        <?= rupiahAdmin($transaction['commission']) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <tr id="emptyRow" style="display:none;">
                                <td colspan="7" class="empty-message">
                                    Tidak ada transaksi yang sesuai dengan pencarian.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <!-- TABLE FOOTER -->

                <div class="table-footer">

                    <span id="transactionCount">
                        Menampilkan <?= count($transactions) ?> transaksi
                    </span>

                    <span>
                        Seluruh pembayaran tunai diterima langsung oleh driver.
                    </span>

                </div>

            </div>

        </section>


        <!-- FOOTER -->

        <footer class="page-footer">

            <div>

                <strong>VOLTARA</strong>

                <span class="footer-badge">
                    CLEAN JALANNYA
                </span>

                <p>
                    Kemitraan adil 100% listrik dengan kepastian
                    penghasilan tanpa potongan komisi tersembunyi.
                </p>

            </div>

            <div class="footer-center">
                JAMINAN KEMITRAAN ADIL &<br>
                TRANSPARAN
            </div>

            <div class="copyright">
                © 2024 VOLTARA Clean Mobility.<br>
                All rights reserved.
            </div>

        </footer>

    </main>

</div>


<script src="<?= htmlspecialchars($base) ?>/public/js/admin/keuangan.js"></script>

</body>
</html>

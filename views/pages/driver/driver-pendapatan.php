
<?php
/**
 * views/pages/driver/driver-pendapatan.php
 */

require_once __DIR__ . '/../../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = BASE_URL;

// HALAMAN KHUSUS DRIVER
if (
    empty($_SESSION['user']) ||
    ($_SESSION['user']['role'] ?? '') !== 'driver'
) {
    header('Location: ' . $base . '/views/pages/driver/driver-daftar.php');
    exit;
}

$user = $_SESSION['user'];

$driverName = $user['name'] ?? 'Pak Hendra Gunawan';

$vehicleName = $_SESSION['driver_vehicle_name']
    ?? ($user['vehicle_name'] ?? 'Innova Zenix EV');

$vehiclePlate = $_SESSION['driver_plate']
    ?? ($user['vehicle_plate'] ?? 'B 1928 EV');

$initials = 'HG';
$nameParts = preg_split('/\s+/', trim($driverName));

if (count($nameParts) >= 2) {
    $initials = strtoupper(
        substr($nameParts[0], 0, 1) .
        substr($nameParts[1], 0, 1)
    );
} elseif (!empty($nameParts[0])) {
    $initials = strtoupper(substr($nameParts[0], 0, 2));
}

// DATA CONTOH PENDAPATAN
$transactions = [
    [
        'initials' => 'DR',
        'name' => 'Dita Rahmawati',
        'distance' => '8.4 km',
        'pickup' => 'Kopi Kenangan Merr',
        'destination' => 'Kampus UPN Veteran Jatim',
        'fare' => 45000,
        'type' => 'deal',
        'category' => 'tawar',
    ],
    [
        'initials' => 'BS',
        'name' => 'Budi Santoso',
        'distance' => '11.2 km',
        'pickup' => 'Stasiun Gubeng',
        'destination' => 'Pakuwon Mall',
        'fare' => 58000,
        'type' => 'cash',
        'category' => 'semua',
    ],
    [
        'initials' => 'SA',
        'name' => 'Siti Aminah',
        'distance' => '18.5 km',
        'pickup' => 'Bandara Juanda T1',
        'destination' => 'Hotel Majapahit',
        'fare' => 95000,
        'type' => 'cash',
        'category' => 'semua',
    ],
    [
        'initials' => 'RP',
        'name' => 'Rizky Pratama',
        'distance' => '5.6 km',
        'pickup' => 'Tunjungan Plaza',
        'destination' => 'Universitas Airlangga',
        'fare' => 32000,
        'type' => 'cash',
        'category' => 'rekomendasi',
    ],
    [
        'initials' => 'MS',
        'name' => 'Maya Sari',
        'distance' => '12.0 km',
        'pickup' => 'Galaxy Mall',
        'destination' => 'Ciputra World',
        'fare' => 62000,
        'type' => 'cash',
        'category' => 'rekomendasi',
    ],
];

$weeklyChart = [
    ['day' => 'Sen', 'amount' => 260000],
    ['day' => 'Sel', 'amount' => 290000],
    ['day' => 'Rab', 'amount' => 230000],
    ['day' => 'Kam', 'amount' => 320000],
    ['day' => 'Jum', 'amount' => 320000],
    ['day' => 'Sab', 'amount' => 275000],
    ['day' => 'Min', 'amount' => 348000],
];

function driverIncomeRupiah($amount)
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// KONFIGURASI HALAMAN
$pageTitle = 'VOLTARA - Pendapatan & Kas Tunai';

$pageCss = 'driver-pendapatan.css';
$pageJs = 'driver/driver-pendapatan.js';

// HEADER DRIVER BERSAMA
$headerCss = 'driver-header.css';
$headerJs = 'driver/driver-header.js';

$activePage = '';
$isLoginPage = false;
$isPublicPage = false;

$showHeader = false;
$showFooter = false;

ob_start();
?>

<div class="dp-shell">

    <!-- SIDEBAR -->
    <aside class="dp-sidebar" id="ddSidebar">

        <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
           class="dp-logo">
            VOLT<span>ARA</span>
        </a>

        <nav class="dp-sidebar-nav">

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
               class="dp-side-link">
                <span class="dp-side-icon">◎</span>
                <span>Order Aktif</span>
            </a>

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php"
               class="dp-side-link active">
                <span class="dp-side-icon">▣</span>
                <span>Pendapatan & Tunai</span>
            </a>

            <a href="#bantuan" class="dp-side-link">
                <span class="dp-side-icon">◉</span>
                <span>Bantuan Mitra</span>
            </a>

        </nav>

        <a href="<?= htmlspecialchars($base) ?>/views/pages/landing.php"
           class="dp-passenger-mode">
            Mode Penumpang
        </a>

        <div class="dp-battery">
            <div class="dp-battery-heading">
                <strong>SISA BATERAI EV</strong>
                <strong>82%</strong>
            </div>

            <div class="dp-battery-track">
                <span></span>
            </div>

            <p>Est. Jarak Tempuh: 260 km</p>
        </div>

    </aside>

    <!-- MAIN -->
    <main class="dp-main">

        <!-- HEADER DARI KOMPONEN DRIVER -->
        <?php require __DIR__ . '/../../components/driver-header.php'; ?>

        <div class="dp-content">

            <!-- JUDUL HALAMAN -->
            <section class="dp-page-heading">

                <div class="dp-heading-left">
                    <div class="dp-eyebrow">
                        <span>0% KOMISI • 100% TUNAI</span>
                        <strong>MODE PENGEMUDI EV</strong>
                    </div>

                    <h1>Pendapatan & Kas Tunai</h1>

                    <p>
                        Ringkasan penghasilan bersih 100% milik Anda
                        tanpa potongan komisi aplikasi.
                    </p>
                </div>

                <div class="dp-heading-actions">

                    <div class="dp-period-tabs" role="group"
                         aria-label="Periode laporan">

                        <button type="button"
                                class="active"
                                data-period="today">
                            Hari Ini
                        </button>

                        <button type="button"
                                data-period="week">
                            Minggu Ini
                        </button>

                        <button type="button"
                                data-period="month">
                            Bulan Ini
                        </button>

                    </div>

                    <button type="button"
                            class="dp-pdf-button"
                            id="dpPrintButton">
                        ▣ Unduh Laporan (PDF)
                    </button>

                </div>

            </section>

            <!-- KARTU STATISTIK -->
            <section class="dp-stat-grid">

                <article class="dp-stat-card dp-stat-primary">

                    <div class="dp-stat-card-heading">
                        <span>Total Tunai Diterima<br>(Hari Ini)</span>
                        <span class="dp-stat-icon">▣</span>
                    </div>

                    <strong class="dp-primary-amount" id="dpMainIncome">
                        Rp<br>348.000
                    </strong>

                    <span class="dp-commission-badge">
                        0% Komisi • 100% Tunai
                    </span>

                    <small class="dp-growth">↗ +18% dari kemarin</small>

                </article>

                <article class="dp-stat-card">

                    <div class="dp-stat-card-heading">
                        <span>Total Perjalanan<br>Selesai</span>
                        <span class="dp-stat-icon">⑂</span>
                    </div>

                    <strong class="dp-stat-number" id="dpTripCount">
                        8 Trip
                    </strong>

                    <p>Rata-rata <b>Rp 43.500</b>/trip</p>

                </article>

                <article class="dp-stat-card">

                    <div class="dp-stat-card-heading">
                        <span>Efisiensi Energi EV</span>
                        <span class="dp-stat-icon dp-energy-icon">ϟ</span>
                    </div>

                    <strong class="dp-stat-number">
                        Rp 28.500
                    </strong>

                    <p>
                        Estimasi listrik harian vs<br>
                        BBM hemat <b>Rp 95.000</b>
                    </p>

                </article>

                <article class="dp-stat-card">

                    <div class="dp-stat-card-heading">
                        <span>Uang Kembalian<br>Disarankan</span>
                        <span class="dp-stat-icon">▣</span>
                    </div>

                    <strong class="dp-change-title">
                        Siap Pecahan<br>Kecil
                    </strong>

                    <p>Sediakan Rp2.000 - Rp20.000</p>

                </article>

            </section>

            <!-- GRAFIK DAN TRANSPARANSI -->
            <section class="dp-analysis-grid">

                <article class="dp-chart-card">

                    <div class="dp-chart-heading">
                        <div>
                            <h2>Tren Pendapatan Tunai 7 Hari Terakhir</h2>
                            <p>
                                Klik atau arahkan kursor pada batang grafik
                                untuk melihat nominal bersih
                            </p>
                        </div>

                        <div class="dp-chart-legend">
                            <span><i class="legend-normal"></i> Hari Biasa</span>
                            <span><i class="legend-active"></i> Hari Aktif (Hari Ini)</span>
                        </div>
                    </div>

                    <div class="dp-chart" id="dpChart">

                        <?php
                        $maxChartAmount = max(array_column($weeklyChart, 'amount'));
                        ?>

                        <?php foreach ($weeklyChart as $index => $chart): ?>

                            <?php
                            $height = ($chart['amount'] / $maxChartAmount) * 100;
                            ?>

                            <button type="button"
                                    class="dp-chart-column <?= $index === 6 ? 'today' : '' ?>"
                                    data-amount="<?= (int) $chart['amount'] ?>"
                                    data-day="<?= htmlspecialchars($chart['day']) ?>"
                                    aria-label="<?= htmlspecialchars($chart['day']) ?> <?= driverIncomeRupiah($chart['amount']) ?>">

                                <span class="dp-chart-tooltip">
                                    <?= driverIncomeRupiah($chart['amount']) ?>
                                </span>

                                <span class="dp-chart-bar"
                                      style="height: <?= (float) $height ?>%">
                                </span>

                                <span class="dp-chart-day">
                                    <?= htmlspecialchars($chart['day']) ?>
                                </span>

                            </button>

                        <?php endforeach; ?>

                    </div>

                    <div class="dp-chart-total">
                        <span>▣ &nbsp;Total 7 Hari Terakhir:</span>
                        <strong>Rp 2.303.000 (100% Tunai)</strong>
                    </div>

                </article>

                <!-- TRANSPARANSI KOMISI -->
                <aside class="dp-transparency-card">

                    <div class="dp-guarantee-label">
                        ✹ JAMINAN MITRA
                    </div>

                    <h2>Transparansi 0% Komisi VOLTARA</h2>

                    <div class="dp-transparency-breakdown">

                        <div class="dp-breakdown-row">
                            <span>Total Tarif Kesepakatan</span>
                            <strong>Rp 348.000</strong>
                        </div>

                        <div class="dp-breakdown-row">
                            <span>Potongan Aplikasi (0%)</span>
                            <strong class="dp-zero">- Rp 0</strong>
                        </div>

                        <div class="dp-breakdown-divider"></div>

                        <div class="dp-net-income">
                            <span>Penghasilan Bersih<br>di Tangan</span>
                            <strong>Rp<br>348.000</strong>
                        </div>

                    </div>

                    <div class="dp-cash-notice">
                        <span>ⓘ</span>
                        <p>
                            Semua transaksi dibayar tunai langsung
                            oleh penumpang di tujuan. Tidak ada saldo tertahan.
                        </p>
                    </div>

                </aside>

            </section>

            <!-- RIWAYAT TRANSAKSI -->
            <section class="dp-transactions-card">

                <div class="dp-transactions-heading">

                    <div>
                        <h2>Riwayat Transaksi Tunai Hari Ini</h2>
                        <p>
                            <?= htmlspecialchars($driverName) ?>
                            • <?= htmlspecialchars($vehicleName) ?>
                            (<?= htmlspecialchars($vehiclePlate) ?>)
                        </p>
                    </div>

                    <div class="dp-transaction-tools">

                        <div class="dp-filter-tabs" role="group"
                             aria-label="Filter transaksi">

                            <button type="button"
                                    class="active"
                                    data-filter="all">
                                Semua
                            </button>

                            <button type="button"
                                    data-filter="tawar">
                                Tawar-Menawar
                            </button>

                            <button type="button"
                                    data-filter="rekomendasi">
                                Tarif Rekomendasi
                            </button>

                        </div>

                        <label class="dp-search-box">
                            <span>⌕</span>
                            <input type="search"
                                   id="dpTransactionSearch"
                                   placeholder="Cari rute atau penumpang...">
                        </label>

                    </div>

                </div>

                <div class="dp-transaction-list" id="dpTransactionList">

                    <?php foreach ($transactions as $transaction): ?>

                        <article class="dp-transaction-row"
                                 data-category="<?= htmlspecialchars($transaction['category']) ?>"
                                 data-search="<?= htmlspecialchars(strtolower(
                                     $transaction['name'] . ' ' .
                                     $transaction['pickup'] . ' ' .
                                     $transaction['destination']
                                 )) ?>">

                            <div class="dp-transaction-avatar">
                                <?= htmlspecialchars($transaction['initials']) ?>
                            </div>

                            <div class="dp-transaction-route">

                                <strong>
                                    <?= htmlspecialchars($transaction['name']) ?>
                                    <span>• <?= htmlspecialchars($transaction['distance']) ?></span>
                                </strong>

                                <p>
                                    <?= htmlspecialchars($transaction['pickup']) ?>
                                    <span>→</span>
                                    <?= htmlspecialchars($transaction['destination']) ?>
                                </p>

                            </div>

                            <div class="dp-transaction-payment">

                                <div class="dp-payment-badges">
                                    <span class="dp-paid-badge">Tunai Lunas</span>

                                    <?php if ($transaction['type'] === 'deal'): ?>
                                        <span class="dp-no-commission">0% Komisi</span>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <div class="dp-transaction-fare">
                                <small>Tarif Deal</small>
                                <strong>
                                    <?= driverIncomeRupiah($transaction['fare']) ?>
                                </strong>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <div class="dp-no-results" id="dpNoResults" hidden>
                    Tidak ada transaksi yang sesuai dengan pencarian.
                </div>

            </section>

        </div>

        <!-- FOOTER -->
        <footer class="dp-footer">

            <div class="dp-footer-brand">
                <strong>VOLTARA <span>CLEAN JALANNYA</span></strong>

                <p>
                    Kemitraan adil 100% listrik dengan kepastian penghasilan
                    tanpa potongan komisi tersembunyi.
                </p>
            </div>

            <div class="dp-footer-guarantee">
                JAMINAN KEMITRAAN ADIL &<br>
                TRANSPARAN
            </div>

            <div class="dp-footer-copyright">
                © 2024 VOLTARA Clean Mobility.<br>
                All rights reserved.
            </div>

        </footer>

    </main>

</div>

<div class="dp-toast" id="dpToast" role="status"></div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

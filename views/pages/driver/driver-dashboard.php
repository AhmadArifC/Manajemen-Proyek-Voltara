
<?php
/**
 * views/pages/driver/driver-dashboard.php
 */

require_once __DIR__ . '/../../../bootstrap.php';

$base = BASE_URL;

// HANYA DRIVER YANG SUDAH DISETUJUI YANG BOLEH MEMBUKA DASHBOARD
$user = requireDriverPage(true);

$driverName = $user['name'] ?: 'Mitra Driver';
$vehicleName = $user['vehicle_name'] ?: 'EV';
$vehiclePlate = $user['vehicle_plate'] ?: '-';

$initials = 'HG';
$words = preg_split('/\s+/', trim($driverName));

if (count($words) >= 2) {
    $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
} elseif (!empty($words[0])) {
    $initials = strtoupper(substr($words[0], 0, 2));
}

$offers = [
    [
        'id' => 1,
        'initials' => 'DR',
        'name' => 'Dita Rahmawati',
        'rating' => '4.95',
        'time' => 'Masuk 15 detik yang lalu',
        'fare' => 45000,
        'counter' => 50000,
        'counter_note' => '+5rb',
        'pickup_distance' => '1.1 KM DARI ANDA',
        'pickup' => 'Kopi Kenangan Merr, Surabaya Timur',
        'destination' => 'Kampus UPN Veteran Jawa Timur, Rungkut',
        'distance' => '8.4 km',
        'duration' => '~18 menit',
        'recommendation' => 'Rp42.000 - Rp48.000',
    ],
    [
        'id' => 2,
        'initials' => 'BS',
        'name' => 'Budi Santoso',
        'rating' => '4.88',
        'time' => 'Masuk 42 detik yang lalu',
        'fare' => 32000,
        'counter' => 35000,
        'counter_note' => '+3rb',
        'pickup_distance' => '600M DARI ANDA',
        'pickup' => 'Grand City Mall Surabaya (Lobby Timur)',
        'destination' => 'Stasiun Surabaya Gubeng Baru (Pintu Timur)',
        'distance' => '3.2 km',
        'duration' => '~10 menit',
        'recommendation' => 'Rp30.000 - Rp35.000',
    ],
    [
        'id' => 3,
        'initials' => 'MI',
        'name' => 'Dr. Maya Indah',
        'rating' => '5.0',
        'time' => 'Masuk 1 menit yang lalu',
        'fare' => 40000,
        'counter' => 43000,
        'counter_note' => '+3rb',
        'pickup_distance' => '1.5 KM DARI ANDA',
        'pickup' => 'RSUD Dr. Soetomo (Lobby Gedung Rawat Inap)',
        'destination' => 'Galaxy Mall Surabaya 3 (Main Lobby)',
        'distance' => '6.5 km',
        'duration' => '~15 menit',
        'recommendation' => 'Rp38.000 - Rp44.000',
    ],
];

$recentTrips = [
    [
        'destination' => 'Tunjungan Plaza',
        'passenger' => 'Andi Pratama',
        'time' => 'Hari ini, 10.30',
        'fare' => 35000,
    ],
    [
        'destination' => 'Stasiun Gubeng',
        'passenger' => 'Siti Amelia',
        'time' => 'Hari ini, 09.15',
        'fare' => 28000,
    ],
];

function driverDashboardRupiah($amount)
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}

$pageTitle = 'VOLTARA - Mode Pengemudi';
$pageCss = 'driver-dashboard.css';
$pageJs = 'driver/driver-dashboard.js';
$headerJs = 'driver/driver-header.js';

$activePage = '';
$isLoginPage = false;
$isPublicPage = false;
$showHeader = false;
$showFooter = false;

ob_start();
?>

<div class="dd-shell">

    <!-- SIDEBAR -->
    <aside class="dd-sidebar" id="ddSidebar">

        <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
           class="dd-logo">
            VOLT<span>ARA</span>
        </a>

        <nav class="dd-sidebar-nav">

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php" class="dd-side-link active">
<span class="dd-side-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="M2 12h3"/><path d="M19 12h3"/>
    </svg>
</span>                <span>Orderan Aktif</span>
            </a>

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php" class="dd-side-link">
<span class="dd-side-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</span>                <span>Pendapatan & Tunai</span>
            </a>

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-bantuan.php" class="dd-side-link">
<span class="dd-side-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>
    </svg>
</span>                <span>Bantuan Mitra</span>
            </a>

        </nav>

        <a href="<?= htmlspecialchars($base) ?>/views/pages/landing.php"
           class="dd-passenger-mode">
            Mode Penumpang
        </a>

        <div class="dd-battery">
            <div class="dd-battery-heading">
                <strong>SISA BATERAI EV</strong>
                <strong>82%</strong>
            </div>

            <div class="dd-battery-track">
                <span></span>
            </div>

            <p>Est. Jarak Tempuh: 260 km</p>
        </div>

    </aside>

    <!-- BAGIAN UTAMA -->
    <main class="dd-main">

        <!-- HEADER -->
                <?php require __DIR__ . '/../../components/driver-header.php'; ?>

        <div class="dd-content">

            <!-- PROFIL DRIVER -->
            <section class="dd-profile-card">

                <div class="dd-profile-main">

                    <div class="dd-profile-avatar">
                        <?= htmlspecialchars($initials) ?>
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</span>                    </div>

                    <div class="dd-profile-name-row">
                        <h1><?= htmlspecialchars($driverName) ?></h1>
                        <span class="dd-trip-count">1.240 Trip</span>
                    </div>

                    <span class="dd-priority">MITRA PRIORITAS EV</span>

                    <div class="dd-vehicle-line">
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
    VOLTARA RIDE • <?= htmlspecialchars($vehicleName) ?>
</span>                        <span class="dd-plate">
                            <?= htmlspecialchars($vehiclePlate) ?>
                            <b>EV</b>
                        </span>
                    </div>

                </div>

                <div class="dd-radar-status">
                    <div class="dd-radar-pulse"></div>

                    <div>
                        <small>RADAR DRIVER</small>
                        <strong id="ddRadarTitle">Siap Menerima Order</strong>
                    </div>

                   <span class="dd-radar-online" id="ddRadarOnline">
    <i class="status-dot"></i> ONLINE
</span>
                </div>

            </section>

            <!-- STATISTIK -->
            <section class="dd-stats">

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>TUNAI HARI INI</small>
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</span>                    </div>

<strong class="dd-stat-value">Rp348.000</strong>

                    <p class="dd-stat-note">
                        <span>✓</span>
                        Tunai 100% Langsung • 0% Potongan
                    </p>
                </article>

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>TRIP SELESAI</small>
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</span>                    </div>

                    <strong class="dd-stat-value">7 Perjalanan</strong>

                    <p class="dd-stat-description">
                        <span>✓</span>
                        100% Layanan VOLTARA RIDE EV
                    </p>
                </article>

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>WAKTU ONLINE</small>
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    </svg>
</span>                    </div>

                    <strong class="dd-stat-value" id="ddOnlineDuration">5j 20m</strong>

                    <p class="dd-stat-description">
                        <span class="dd-lime-dot"></span>
                        Mode Efisiensi Listrik Aktif
                    </p>
                </article>

            </section>

            <!-- AREA RADAR DAN KENDARAAN -->
            <section class="dd-workspace">

                <div class="dd-order-column" id="orderan">

                    <div class="dd-live-radar">
                        <div class="dd-live-radar-icon">↻</div>

                        <div>
                            <h2>Radar Permintaan Live</h2>
                            <p>Negosiasi terbuka langsung dengan</p>
                            <p>penumpang terdekat</p>
                        </div>
                    </div>

                    <!-- DAFTAR ORDER -->
                    <div class="dd-offer-list">

                        <?php foreach ($offers as $offer): ?>

                            <article class="dd-offer-card"
                                     data-offer-id="<?= (int) $offer['id'] ?>">

                                <div class="dd-offer-header">

                                    <div class="dd-passenger">
                                        <div class="dd-passenger-avatar">
                                            <?= htmlspecialchars($offer['initials']) ?>
                                        </div>

                                        <div class="dd-passenger-info">
                                            <strong><?= htmlspecialchars($offer['name']) ?></strong>

                                            <div class="dd-passenger-meta">
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
    </svg>
</span>                                                <?= htmlspecialchars($offer['time']) ?>
                                            </div>
                                        </div>

<span class="dd-rating">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>
    </svg>
    <?= htmlspecialchars($offer['rating']) ?>
</span>                                    </div>

                                    <div class="dd-fare">
                                        <small>TAWARAN PENUMPANG</small>
                                        <strong><?= driverDashboardRupiah($offer['fare']) ?></strong>
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
    Tunai Pas di Tempat
</span>                                    </div>

                                </div>

                                <div class="dd-route-box">

                                    <div class="dd-route-point">
                                        <span class="dd-route-marker pickup"></span>

                                        <div>
                                            <small>
                                                TITIK JEMPUT (<?= htmlspecialchars($offer['pickup_distance']) ?>)
                                            </small>

                                            <strong><?= htmlspecialchars($offer['pickup']) ?></strong>
                                        </div>
                                    </div>

                                    <div class="dd-route-divider"></div>

                                    <div class="dd-route-point">
                                        <span class="dd-route-marker destination"></span>

                                        <div>
                                            <small>TUJUAN AKHIR</small>
                                            <strong><?= htmlspecialchars($offer['destination']) ?></strong>
                                        </div>
                                    </div>

                                    <div class="dd-route-footer">
                                        <span>
                                            Jarak Tempuh:
                                            <strong><?= htmlspecialchars($offer['distance']) ?></strong>
                                            (<?= htmlspecialchars($offer['duration']) ?>)
                                        </span>

                                        <span>
                                            Rekomendasi Tarif:
                                            <strong><?= htmlspecialchars($offer['recommendation']) ?></strong>
                                        </span>
                                    </div>

                                </div>

                                <div class="dd-offer-actions">

                                    <button type="button" class="dd-accept-button" data-action="accept">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
    Terima <?= driverDashboardRupiah($offer['fare']) ?>
</button>


                                    <button type="button" class="dd-counter-button" data-action="counter" data-counter="<?= (int) $offer['counter'] ?>">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M7 17L17 7"/><path d="M8 7h9v9"/>
    </svg>
    Tawar <?= driverDashboardRupiah($offer['counter']) ?>
    (<?= htmlspecialchars($offer['counter_note']) ?>)
</button>

                                    <button type="button"
                                            class="dd-skip-button"
                                            data-action="skip">
                                        Abaikan
                                    </button>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <div class="dd-empty-orders" id="ddEmptyOrders" hidden>
                        <strong>Belum ada permintaan aktif</strong>
                        <p>Permintaan penumpang akan muncul di sini.</p>
                    </div>

                </div>

                <!-- STATUS KENDARAAN -->
                <aside class="dd-vehicle-card">

                    <div class="dd-vehicle-heading">
<h2>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="7" width="17" height="10" rx="2"/><path d="M22 11v2"/><path d="M9 10l-2 4h4l-2 4"/>
    </svg>
    Status Kendaraan Listrik
</h2>                        <span>ECO OPTIMAL</span>
                    </div>

                    <div class="dd-vehicle-detail">
                        <span>Layanan & Armada</span>
                        <strong>VOLTARA RIDE • <?= htmlspecialchars($vehicleName) ?></strong>
                    </div>

                    <div class="dd-vehicle-detail">
                        <span>Plat Khusus EV</span>
                        <strong>
                            <?= htmlspecialchars($vehiclePlate) ?>
                            <b>EV</b>
                        </strong>
                    </div>

                </aside>

            </section>

            <!-- RIWAYAT -->
            <section class="dd-history-banner">

<div class="dd-history-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6"/><path d="M9 12h6"/>
    </svg>
</div>
                <div class="dd-history-text">
                    <h2>Riwayat Perjalanan & Pembayaran Tunai Penuh</h2>
                    <p>
                        Data riwayat trip harian dan total tunai yang diterima
                        langsung kini dipusatkan di halaman terpisah.
                    </p>
                </div>

                <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php" class="dd-history-button">
    Buka Halaman Riwayat Perjalanan Penuh
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>
    </svg>
</a>

            </section>

        </div>

        <!-- FOOTER -->
        <footer class="dd-footer">

            <div class="dd-footer-brand">
                <strong>VOLTARA <span>CLEAN JALANNYA</span></strong>
                <p>
                    Kemitraan adil 100% listrik dengan kepastian penghasilan
                    tanpa potongan komisi tersembunyi.
                </p>
            </div>

            <div class="dd-footer-guarantee">
                JAMINAN KEMITRAAN ADIL &<br>
                TRANSPARAN
            </div>

            <div class="dd-footer-copyright">
                © 2024 VOLTARA Clean Mobility.<br>
                All rights reserved.
            </div>

        </footer>

    </main>

</div>

<div class="dd-toast" id="ddToast" role="status"></div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

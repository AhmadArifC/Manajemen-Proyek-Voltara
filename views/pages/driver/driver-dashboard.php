
<?php
/**
 * views/pages/driver/driver-dashboard.php
 */

require_once __DIR__ . '/../../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = BASE_URL;

// HANYA DRIVER YANG BOLEH MEMBUKA DASHBOARD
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
    ?? ($user['vehicle_plate'] ?? 'B 1928 VOL');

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

            <a href="#orderan" class="dd-side-link active">
                <span class="dd-side-icon">◎</span>
                <span>Orderan Aktif</span>
            </a>

            <a href="#pendapatan" class="dd-side-link">
                <span class="dd-side-icon">▣</span>
                <span>Pendapatan & Tunai</span>
            </a>

            <a href="#bantuan" class="dd-side-link">
                <span class="dd-side-icon">◉</span>
                <span>Bantuan Mitra</span>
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

        <!-- TOPBAR -->
        <header class="dd-topbar">

            <button type="button"
                    class="dd-mobile-menu"
                    id="ddMobileMenu"
                    aria-label="Buka menu">
                ☰
            </button>

            <div class="dd-online-area">
                <span class="dd-online-dot"></span>
                <strong id="ddOnlineText">ONLINE</strong>

                <button type="button"
                        class="dd-online-switch is-on"
                        id="ddOnlineSwitch"
                        aria-label="Ubah status online"
                        aria-pressed="true">
                    <span></span>
                </button>
            </div>

            <div class="dd-top-income" id="pendapatan">
                <span class="dd-income-icon">▣</span>
                <div>
                    <small>TUNAI HARI INI</small>
                    <strong>Rp 348.000</strong>
                </div>
            </div>

            <div class="dd-top-spacer"></div>

            <button type="button"
                    class="dd-notification"
                    id="ddNotification"
                    aria-label="Notifikasi">
                ♧
                <i></i>
            </button>

            <div class="dd-top-profile">
                <div class="dd-top-profile-text">
                    <strong><?= htmlspecialchars($driverName) ?></strong>
                    <span><?= htmlspecialchars($vehicleName) ?> • <?= htmlspecialchars($vehiclePlate) ?></span>
                </div>

                <div class="dd-top-avatar">
                    <?= htmlspecialchars($initials) ?>
                </div>
            </div>

        </header>

        <div class="dd-content">

            <!-- PROFIL DRIVER -->
            <section class="dd-profile-card">

                <div class="dd-profile-main">

                    <div class="dd-profile-avatar">
                        <?= htmlspecialchars($initials) ?>
                        <span>♙</span>
                    </div>

                    <div class="dd-profile-name-row">
                        <h1><?= htmlspecialchars($driverName) ?></h1>
                        <span class="dd-trip-count">1.240 Trip</span>
                    </div>

                    <span class="dd-priority">MITRA PRIORITAS EV</span>

                    <div class="dd-vehicle-line">
                        <span>▣ VOLTARA RIDE • <?= htmlspecialchars($vehicleName) ?></span>
                        <span class="dd-plate">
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
                        ◉ ONLINE
                    </span>
                </div>

            </section>

            <!-- STATISTIK -->
            <section class="dd-stats">

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>TUNAI HARI INI</small>
                        <span>▣</span>
                    </div>

                    <strong class="dd-stat-value">Rp342.000</strong>

                    <p class="dd-stat-note">
                        <span>✓</span>
                        Tunai 100% Langsung • 0% Potongan
                    </p>
                </article>

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>TRIP SELESAI</small>
                        <span>▣</span>
                    </div>

                    <strong class="dd-stat-value">7 Perjalanan</strong>

                    <p class="dd-stat-description">
                        <span>✓</span>
                        100% Layanan VOLTARA RIDE EV
                    </p>
                </article>

                <article class="dd-stat-card">
                    <div class="dd-stat-heading">
                        <small>WAKTU ONLINE</small>
                        <span>◷</span>
                    </div>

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
                                                <span>◷</span>
                                                <?= htmlspecialchars($offer['time']) ?>
                                            </div>
                                        </div>

                                        <span class="dd-rating">★ <?= htmlspecialchars($offer['rating']) ?></span>
                                    </div>

                                    <div class="dd-fare">
                                        <small>TAWARAN PENUMPANG</small>
                                        <strong><?= driverDashboardRupiah($offer['fare']) ?></strong>
                                        <span>▣ Tunai Pas di Tempat</span>
                                    </div>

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

                                    <button type="button"
                                            class="dd-accept-button"
                                            data-action="accept">
                                        ✓ Terima <?= driverDashboardRupiah($offer['fare']) ?>
                                    </button>

                                    <button type="button"
                                            class="dd-counter-button"
                                            data-action="counter"
                                            data-counter="<?= (int) $offer['counter'] ?>">
                                        ↗ Tawar <?= driverDashboardRupiah($offer['counter']) ?>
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
                        <h2>▣ Status Kendaraan Listrik</h2>
                        <span>ECO OPTIMAL</span>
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

                <div class="dd-history-icon">▣</div>

                <div class="dd-history-text">
                    <h2>Riwayat Perjalanan & Pembayaran Tunai Penuh</h2>
                    <p>
                        Data riwayat trip harian dan total tunai yang diterima
                        langsung kini dipusatkan di halaman terpisah.
                    </p>
                </div>

                <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver.php"
                   class="dd-history-button">
                    Buka Halaman Riwayat Perjalanan Penuh →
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

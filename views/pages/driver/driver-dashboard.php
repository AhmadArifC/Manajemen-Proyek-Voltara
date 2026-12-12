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

// Data nyata dari database. Daftar order masuk dimuat oleh driver-dashboard.js lewat API.
require_once BASE_PATH . '/helpers/trip_data.php';

$driverRow = authDriverSummary((int) $user['id']);
$earn      = driverEarnings((int) ($driverRow['id_drivers'] ?? 0));
$isOnline  = ($driverRow['status_online'] ?? 'offline') === 'online';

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

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php" class="dd-side-link active">
                <span class="dd-side-icon">◎</span>
                <span>Orderan Aktif</span>
            </a>

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php" class="dd-side-link">
                <span class="dd-side-icon">▣</span>
                <span>Pendapatan & Tunai</span>
            </a>

            <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-bantuan.php" class="dd-side-link">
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
                <strong id="ddOnlineText"><?= $isOnline ? 'ONLINE' : 'OFFLINE' ?></strong>

                <button type="button"
                        class="dd-online-switch<?= $isOnline ? ' is-on' : '' ?>"
                        id="ddOnlineSwitch"
                        aria-label="Ubah status online"
                        aria-pressed="<?= $isOnline ? 'true' : 'false' ?>">
                    <span></span>
                </button>
            </div>

            <div class="dd-top-income" id="pendapatan">
                <span class="dd-income-icon">▣</span>
                <div>
                    <small>TUNAI HARI INI</small>
                    <strong><?= driverDashboardRupiah($earn['today_total']) ?></strong>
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

                    <strong class="dd-stat-value"><?= driverDashboardRupiah($earn['today_total']) ?></strong>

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

                    <strong class="dd-stat-value"><?= (int) $earn['today_trips'] ?> Perjalanan</strong>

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

                    <strong class="dd-stat-value" id="ddOnlineDuration">0m</strong>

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

                    <!-- PERJALANAN AKTIF (diisi driver-dashboard.js) -->
                    <section class="dd-active-job" id="ddActiveJob" hidden>
                        <div class="dd-active-head">
                            <div>
                                <small id="ddJobStatus">PERJALANAN AKTIF</small>
                                <h2 id="ddJobPassenger">Penumpang</h2>
                            </div>
                            <div class="dd-active-fare">
                                <small>TARIF DEAL (TUNAI)</small>
                                <strong id="ddJobFare">Rp0</strong>
                            </div>
                        </div>

                        <div class="dd-route-box">
                            <div class="dd-route-point">
                                <span class="dd-route-marker pickup"></span>
                                <div>
                                    <small>TITIK JEMPUT</small>
                                    <strong id="ddJobPickup">-</strong>
                                </div>
                            </div>
                            <div class="dd-route-divider"></div>
                            <div class="dd-route-point">
                                <span class="dd-route-marker destination"></span>
                                <div>
                                    <small>TUJUAN AKHIR</small>
                                    <strong id="ddJobDestination">-</strong>
                                </div>
                            </div>
                        </div>

                        <div class="dd-active-actions">
                            <a class="dd-active-link" id="ddJobNavigate" href="#" target="_blank" rel="noopener">Buka Navigasi</a>
                            <a class="dd-active-link" id="ddJobWhatsapp" href="#" target="_blank" rel="noopener">WhatsApp Penumpang</a>
                            <label class="dd-active-payment" id="ddJobPaymentWrap" hidden>
                                <span>Pembayaran diterima via</span>
                                <select id="ddJobPayment">
                                    <option value="tunai">Tunai</option>
                                    <option value="qris">QRIS</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="e_wallet">E-Wallet</option>
                                </select>
                            </label>
                            <button type="button" class="dd-active-button" id="ddJobAction">Saya Sudah Tiba</button>
                        </div>
                    </section>

                    <!-- DAFTAR ORDER (diisi driver-dashboard.js) -->
                    <div class="dd-offer-list" id="ddOfferList"></div>

                    <div class="dd-empty-orders" id="ddEmptyOrders">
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

                <a href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php"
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
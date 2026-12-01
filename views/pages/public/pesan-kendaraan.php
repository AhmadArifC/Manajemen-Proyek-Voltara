
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle  = 'VOLTARA - Pesan Kendaraan';
$pageCss    = 'pesan-kendaraan.css';
$pageJs     = 'public/pesan-kendaraan.js';
$activePage = 'pesan';

$showHeader = true;
$showFooter = true;
$includeMap = true;

$base = '/voltara-app';

$user = $_SESSION['user'] ?? null;

$passengerName = htmlspecialchars(
    $user['name'] ?? 'Dimas',
    ENT_QUOTES,
    'UTF-8'
);

$pickup = htmlspecialchars(
    $_GET['pickup'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$destination = htmlspecialchars(
    $_GET['destination'] ?? '',
    ENT_QUOTES,
    'UTF-8'
);

$price = (int) ($_GET['price'] ?? 45000);
$price = max(1000, $price);

ob_start();
?>

<main class="booking-page">

    <!-- BAGIAN KIRI -->
    <section class="booking-left">

        <!-- FORM LOKASI -->
        <div class="booking-card">

            <div class="booking-card-heading">

                <div>
                    <span class="booking-label">
                        TRANSAKSI ADIL & HIJAU
                    </span>

                    <h1>
                        Mau ke mana hari ini, <?= $passengerName ?>?
                    </h1>

                    <p>
                        Tawar langsung harga terbaikmu ke mitra pengemudi.
                        Nol emisi, 100% bayar tunai di tempat.
                    </p>
                </div>

                <div class="heading-icon">▣</div>

            </div>

            <form id="bookingForm" class="booking-form">

                <!-- TITIK JEMPUT -->
                <div class="location-input-group">

                    <div class="location-input pickup-input">

                        <span class="location-indicator pickup-indicator"></span>

                        <div class="location-field">
                            <label for="pickup">TITIK JEMPUT</label>

                            <input
                                type="text"
                                id="pickup"
                                name="pickup"
                                placeholder="Masukkan lokasi penjemputan"
                                value="<?= $pickup ?>"
                                autocomplete="off"
                                required
                            >
                        </div>

                        <button
                            type="button"
                            class="location-action"
                            id="currentLocation"
                            title="Gunakan lokasi saat ini"
                        >
                            ◎
                        </button>

                    </div>

                    <!-- TUJUAN ANTAR -->
                    <div class="location-input destination-input">

                        <span class="location-indicator destination-indicator">
                            ⚑
                        </span>

                        <div class="location-field">
                            <label for="destination">TUJUAN ANTAR</label>

                            <input
                                type="text"
                                id="destination"
                                name="destination"
                                placeholder="Masukkan lokasi tujuan"
                                value="<?= $destination ?>"
                                autocomplete="off"
                                required
                            >
                        </div>

                        <button
                            type="button"
                            class="location-action"
                            id="swapLocation"
                            title="Tukar lokasi"
                        >
                            ↕
                        </button>

                    </div>

                    <!-- HASIL PERHITUNGAN -->
                    <div class="route-summary">

                        <div class="route-summary-item">
                            <small>JARAK</small>
                            <strong id="routeDistance">-- km</strong>
                        </div>

                        <div class="route-summary-item">
                            <small>ESTIMASI</small>
                            <strong id="routeDuration">--</strong>
                        </div>

                        <div class="route-summary-item">
                            <small>BEBAS EMISI</small>
                            <strong>0 kg CO₂*</strong>
                        </div>

                    </div>

                </div>

                <p class="route-note" id="routeStatus">
                    Masukkan titik jemput dan tujuan untuk menghitung rute.
                </p>

            </form>

        </div>

        <!-- PILIHAN ARMADA -->
        <div class="vehicle-card">

            <div class="vehicle-heading">
                <strong>PILIHAN ARMADA EV</strong>
                <span>100% BEBAS BISING</span>
            </div>

            <div class="vehicle-option">

                <div class="vehicle-image">
                    🚙
                </div>

                <div class="vehicle-description">

                    <div class="vehicle-name">
                        VOLTARA CAR
                        <span>PREMIUM</span>
                    </div>

                    <p>Toyota Innova Zenix EV</p>

                    <small>Kapasitas 4–6 Org</small>

                </div>

            </div>

        </div>

        <!-- PENAWARAN HARGA -->
        <div class="fare-card">

            <div class="fare-heading">
                <strong>Tentukan Nominal Penawaranmu</strong>

                <span id="recommendedFare">
                    Rekomendasi: Rp45.000
                </span>
            </div>

            <div class="fare-control">

                <button
                    type="button"
                    id="decreaseFare"
                    class="fare-step-button"
                    aria-label="Kurangi harga"
                >
                    −
                </button>

                <div class="fare-value">

                    <small>NOMINAL TAWARAN ANDA</small>

                    <strong id="fareDisplay">
                        Rp45.000
                    </strong>

                </div>

                <button
                    type="button"
                    id="increaseFare"
                    class="fare-step-button"
                    aria-label="Tambah harga"
                >
                    +
                </button>

            </div>

            <input
                type="hidden"
                id="fareInput"
                name="price"
                form="bookingForm"
                value="<?= $price ?>"
            >

            <p class="fare-note">
                Gunakan tombol tambah atau kurang untuk menentukan
                harga yang ingin kamu tawarkan.
            </p>

            <!-- TOMBOL CARI TAWARAN -->
            <button
                type="submit"
                class="search-driver-button"
                id="searchDriverButton"
                form="bookingForm"
            >
                CARI TAWARAN
            </button>

        </div>

    </section>

    <!-- BAGIAN KANAN -->
    <section class="booking-right">

        <!-- PETA -->
        <div class="driver-map-card">

            <div class="map-driver-status">
                <span class="status-dot"></span>
                <strong>Peta Rute Perjalanan</strong>
                <span id="mapStatus">Memuat peta...</span>
            </div>

            <div class="trip-map-card">

                <div id="driverMap"></div>

                <div class="map-legend">

                    <span>
                        <i class="legend-pickup"></i>
                        Titik Jemput
                    </span>

                    <span>
                        <i class="legend-destination"></i>
                        Tujuan Antar
                    </span>

                </div>

            </div>

        </div>

        <!-- INFORMASI TAMBAHAN -->
        <div class="booking-benefits">

            <div class="benefit-card">

                <div class="benefit-icon protection-icon">
                    ♧
                </div>

                <div>
                    <strong>Perlindungan Perjalanan Hijau</strong>

                    <p>
                        Informasi perlindungan perjalanan
                        ditampilkan sebelum pemesanan.
                    </p>
                </div>

            </div>

            <div class="benefit-card">

                <div class="benefit-icon price-icon">
                    $
                </div>

                <div>
                    <strong>Harga Deal & Tanpa Sengketa</strong>

                    <p>
                        Driver menyetujui tawaranmu sebelum
                        berangkat ke titik jemput.
                    </p>
                </div>

            </div>

        </div>

        <p class="map-disclaimer">
            *Emisi 0 kg CO₂ yang dimaksud adalah emisi knalpot langsung
            kendaraan listrik, bukan emisi sepanjang siklus hidup kendaraan.
        </p>

    </section>

</main>

<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';
?>


<?php
require_once __DIR__ . '/../../../bootstrap.php';

$base = BASE_URL;

$user = requirePageLogin('/views/pages/public/login.php');
setActiveMode('penumpang');

$pageTitle  = 'VOLTARA - Pesan Kendaraan';
$pageCss    = 'pesan-kendaraan.css';
$pageJs     = 'public/pesan-kendaraan.js';
$activePage = 'pesan';

$showHeader = true;
$showFooter = true;
$includeMap = true;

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

<div class="heading-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</div>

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

                       <button type="button" class="location-action" id="currentLocation" title="Gunakan lokasi saat ini">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="M2 12h3"/><path d="M19 12h3"/>
    </svg>
</button>

                    </div>

                    <!-- TUJUAN ANTAR -->
                    <div class="location-input destination-input">

                        <span class="location-indicator destination-indicator">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 21V4"/><path d="M5 4h11l-2 4 2 4H5"/>
    </svg>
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

                        <button type="button" class="location-action" id="swapLocation" title="Tukar lokasi">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M8 4v16"/><path d="M4 8l4-4 4 4"/><path d="M16 20V4"/><path d="M12 16l4 4 4-4"/>
    </svg>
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

                <img
    class="vehicle-image"
    src="<?= $base ?>/public/images/<?= rawurlencode('mobil voltara no bg.png') ?>"
    alt="VOLTARA CAR"
>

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

            <!-- PANEL PENCARIAN DRIVER -->
            <div
                class="driver-search-card"
                id="driverSearchCard"
                hidden
            >

                <div class="driver-search-heading">

                   <strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="M2 12h3"/><path d="M19 12h3"/>
    </svg>
    Belum ada penawaran
</strong>

                    <span class="bidding-badge">
                        BIDDING AKTIF
                    </span>

                </div>

                <!-- STATUS PENCARIAN -->
                <div class="driver-search-status">

                    <div class="search-status-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="M2 12h3"/><path d="M19 12h3"/>
    </svg>
</div>

                    <div class="search-status-info">

                        <strong id="driverSearchTitle">
                            Mencari Driver EV...
                        </strong>

                        <p>
                            <span class="search-status-dot"></span>

                            <span id="driverSearchDescription">
                                Menghubungi mitra pengemudi terdekat
                            </span>

                            <span id="searchTimer">
                                (00:00)
                            </span>
                        </p>

                    </div>

                </div>

                <!-- ILUSTRASI PENCARIAN -->
                <div class="driver-search-illustration">

                    <div class="search-illustration-circle">

         <span class="search-car">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</span>

<span class="search-magnifier">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>
    </svg>
</span>

                    </div>

                    <img
        class="search-illustration-image"
        src="<?= $base ?>/public/images/Cari.png"
        alt="Mencari driver"
    >

                    <p id="driverSearchMessage">
                        Lagi mencari Driver...
                    </p>

                </div>

                <!-- METODE PEMBAYARAN -->
                <div class="driver-search-payment">

                    <div class="payment-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</div>

                    <div>

                        <strong>
                            Metode Pembayaran: TUNAI (CASH)
                        </strong>

                        <p>
                            Bayar langsung ke mitra driver setelah sampai.
                            Tanpa saldo dompet digital dan tanpa potongan
                            biaya tersembunyi.
                        </p>

                    </div>

                </div>

                <!-- BATALKAN PESANAN -->
                <button type="button" class="cancel-booking-button" id="cancelBookingButton">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M9 9l6 6"/><path d="M15 9l-6 6"/>
    </svg>
    Batalkan Pesanan
</button>

                <p class="cancel-booking-note">
                    Pencarian driver sedang berlangsung.
                    Kamu dapat membatalkan pesanan kapan saja.
                </p>

            </div>

        </div>


<!-- =========================================
     TAMPILAN DRIVER MENUJU LOKASI PENUMPANG
========================================= -->

<div class="driver-arrival-view" id="driverArrivalView" hidden>

    <!-- INFORMASI DRIVER -->
    <div class="arrival-driver-card">

        <div class="arrival-driver-profile">

           <div class="arrival-driver-photo" id="arrivalDriverPhoto">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
    </svg>
</div>

            <div class="arrival-driver-identity">
                <h2 id="arrivalDriverName">Nama Driver</h2>
                <span class="official-driver-badge">
                    Mitra Resmi EV
                </span>

                <p id="arrivalDriverRating">★ 4.9 · 1.240 trip sukses</p>
                <p id="arrivalDriverVehicle">Toyota Innova Zenix EV Putih</p>
            </div>

            <div class="arrival-plate">
                <strong id="arrivalDriverPlate">B 3552 EV</strong>
                <small>VOLTARA</small>
            </div>

        </div>

        <!-- KONTAK DRIVER -->
        <div class="arrival-contact">

           <a href="#" id="arrivalWhatsapp" class="arrival-contact-button" target="_blank" rel="noopener">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>
    </svg>
    Hubungi WhatsApp
</a>

<a href="#" id="arrivalPhone" class="arrival-contact-button">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>
    </svg>
    Telepon Driver
</a>

        </div>

        <!-- DETAIL PERJALANAN -->
        <div class="arrival-trip-details">

            <h3>Detail Perjalanan</h3>

            <div class="arrival-status-box">

<div class="arrival-status-symbol">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
    </svg>
</div>
                <div class="arrival-status-text">
                    <strong id="arrivalStatusTitle">
                        Driver menuju lokasi kamu
                    </strong>

                    <p>Perjalanan Eco-Ride Aktif</p>
                </div>

                <div class="arrival-speed">
                    <strong id="arrivalSpeed">52 km/h</strong>
                    <small>Kecepatan</small>
                </div>

                <div class="arrival-eta">
                    <strong id="arrivalETA">-- mnt</strong>
                    <small>Estimasi Sisa</small>
                </div>

            </div>

            <!-- TITIK JEMPUT -->
            <div class="arrival-location">

                <span class="arrival-location-dot pickup-dot"></span>

                <div>
                    <small>TITIK JEMPUT</small>
                    <strong id="arrivalPickup">Lokasi Penumpang</strong>
                    <p id="arrivalPickupDetail">Lokasi penjemputan</p>
                </div>

            </div>

            <!-- TUJUAN -->
            <div class="arrival-location">

                <span class="arrival-location-dot destination-dot">◆</span>

                <div>
                    <small>TUJUAN AKHIR</small>
                    <strong id="arrivalDestination">Tujuan Perjalanan</strong>
                    <p id="arrivalDestinationDetail">Lokasi tujuan</p>
                </div>

            </div>

            <!-- INFORMASI PENUMPANG DAN ARMADA -->
            <div class="arrival-extra-info">

                <div>
                    <small>♙ PENUMPANG</small>
                    <strong id="arrivalPassenger">Dimas (1 Orang)</strong>
                </div>

                <div>
                    <small>▣ ARMADA</small>
                    <strong>VOLTARA CAR EV</strong>
                </div>

            </div>

        </div>

        <!-- BATALKAN -->
        <button
            type="button"
            class="arrival-cancel-button"
            id="arrivalCancelButton"
        >
            ⊗ Batalkan Pesanan
        </button>

        <p class="arrival-cancel-note">
            Driver sedang menuju lokasi penjemputan.
        </p>

    </div>

</div>


<!-- ==========================================
     TAMPILAN DRIVER SUDAH SAMPAI
========================================== -->
<div class="driver-arrived-view" id="driverArrivedView" hidden>

    <!-- KOTAK ATAS: STATUS SAMPAI, WAKTU TUNGGU & TOMBOL SAYA MENUJU LOKASI -->
    <div class="arrived-top-card">

        <div class="arrived-header">
            <div class="arrived-icon">
            <img
            src="public/images/notification.png"
            alt=""
            class="arrived-header-logo"
            >
            </div>
            <div class="arrived-header-text">
                <h2>Pengemudi Sudah Sampai!</h2>
                <p>Mohon segera temui driver di titik penjemputan dalam kurun waktu 5 menit.</p>
            </div>
            <span class="arrived-badge">SIAP DIJEMPUT</span>
        </div>

        <div class="waiting-card">
            <div class="waiting-top-row">
                <div class="waiting-left">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <span>WAKTU TUNGGU BEBAS BIAYA:</span>
                </div>
                <div class="waiting-timer-row">
                    <strong id="arrivalWaitingTimer">04:11</strong>
                    <small>tersisa</small>
                </div>
            </div>
        </div>

        <button type="button" class="passenger-ready-button" id="passengerReadyButton">
            <i class="fa-solid fa-person-walking" aria-hidden="true"></i>
            Saya Menuju Lokasi
        </button>

    </div>

    <!-- KOTAK LUAR BAWAH: MEMUAT 2 KOTAK BERBEDA DI DALAMNYA -->
    <div class="arrived-outer-box">

       <!-- INFORMASI DRIVER -->
    <div class="arrival-driver-card">

        <div class="arrival-driver-profile">

            <div class="arrival-driver-photo" id="arrivalDriverPhoto">
                👨🏻
            </div>

            <div class="arrival-driver-identity">
                <h2 id="arrivalDriverName">Nama Driver</h2>
                <span class="official-driver-badge">
                    Mitra Resmi EV
                </span>

                <p id="arrivalDriverRating">★ 4.9 · 1.240 trip sukses</p>
                <p id="arrivalDriverVehicle">Toyota Innova Zenix EV Putih</p>
            </div>

            <div class="arrival-plate">
                <strong id="arrivalDriverPlate">B 3552 EV</strong>
                <small>VOLTARA</small>
            </div>

        </div>

        <!-- KONTAK DRIVER -->
        <div class="arrival-contact">

            <a
                href="#"
                id="arrivalWhatsapp"
                class="arrival-contact-button"
                target="_blank"
                rel="noopener"
            >
                ☏ Hubungi WhatsApp
            </a>

            <a
                href="#"
                id="arrivalPhone"
                class="arrival-contact-button"
            >
                ☎ Telepon Driver
            </a>

        </div>

        <!-- DETAIL PERJALANAN -->
        <div class="arrival-trip-details">

            <h3>Detail Perjalanan</h3>

            <div class="arrival-status-box">

                <div class="arrival-status-symbol">♧</div>

                <div class="arrival-status-text">
                    <strong id="arrivalStatusTitle">
                        Driver sampai di titik jemput
                    </strong>

                    <p>Perjalanan Eco-Ride Aktif</p>
                </div>

            </div>

            <!-- TITIK JEMPUT -->
            <div class="arrival-location">

                <span class="arrival-location-dot pickup-dot"></span>

                <div>
                    <small>TITIK JEMPUT</small>
                    <strong id="arrivalPickup">Lokasi Penumpang</strong>
                    <p id="arrivalPickupDetail">Lokasi penjemputan</p>
                </div>

            </div>

            <!-- TUJUAN -->
            <div class="arrival-location">

                <span class="arrival-location-dot destination-dot">◆</span>

                <div>
                    <small>TUJUAN AKHIR</small>
                    <strong id="arrivalDestination">Tujuan Perjalanan</strong>
                    <p id="arrivalDestinationDetail">Lokasi tujuan</p>
                </div>

            </div>

            <!-- INFORMASI PENUMPANG DAN ARMADA -->
            <div class="arrival-extra-info">

                <div>
                    <small>♙ PENUMPANG</small>
                    <strong id="arrivalPassenger">Dimas (1 Orang)</strong>
                </div>

                <div>
                    <small>▣ ARMADA</small>
                    <strong>VOLTARA CAR EV</strong>
                </div>

            </div>

        

        </div>

        <div class="arrived-history">
                <div class="arrived-history-left">
                    <span class="history-check"><i class="fa-solid fa-check"></i></span>
                    <div>
                        <h3>Riwayat Pergerakan Driver</h3>
                        <p id="arrivedTimeText">Pak Hendra melaju dari Jl. Hayam Wuruk • Tiba tepat waktu</p>
                    </div>
                </div>
                <div class="arrived-history-right">
                    <span class="history-status">ARRIVED</span>
                    <small id="arrivedClockText">11:24</small>
                </div>
            </div>

    </div>

</div>

<!-- ==========================================
     TAMPILAN PENUMPANG SUDAH NAIK MOBIL
========================================== -->
<div class="passenger-onboard-view" id="passengerOnboardView" hidden>

    <!-- BAGIAN ATAS: MENGIKUTI TAMPILAN DRIVER MENUJU LOKASI -->
    <div class="onboard-top-card">

        <div class="arrival-driver-profile">
            <div class="arrival-driver-photo" id="onboardDriverPhoto">👨🏻</div>

            <div class="arrival-driver-identity">
                <h2 id="onboardDriverName">Pak Hendra</h2>
                <span class="official-driver-badge">Mitra Resmi EV</span>
                <p id="onboardDriverRating">★ 4.9 · 1.240 trip sukses</p>
                <p id="onboardDriverVehicle">Toyota Innova Zenix EV Putih</p>
            </div>

            <div class="arrival-plate">
                <strong id="onboardDriverPlate">B 3552 EV</strong>
                <div class="onboard-plate-sub">
                    <span>09•28</span>
                    <small>VOLTARA</small>
                </div>
            </div>
        </div>

        <div class="arrival-contact">
            <a
                href="#"
                id="onboardWhatsapp"
                class="arrival-contact-button"
                target="_blank"
                rel="noopener"
            >
                <i class="fa-brands fa-whatsapp"></i>
                Hubungi WhatsApp
            </a>

            <a
                href="#"
                id="onboardPhone"
                class="arrival-contact-button"
            >
                <i class="fa-solid fa-phone"></i>
                Telepon Driver
            </a>
        </div>

        <div class="arrival-trip-details">
            <h3>Detail Perjalanan</h3>

            <div class="arrival-status-box onboard-status-box">
<div class="arrival-status-symbol">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</div>
                <div class="arrival-status-text">
                    <strong id="onboardStatusTitle">Status Naik Mobil</strong>
                    <p>Perjalanan Eco-Ride Aktif</p>
                </div>

                <div class="arrival-speed">
                    <strong id="onboardSpeed">52 km/h</strong>
                    <small>Kecepatan Rerata</small>
                </div>

                <div class="arrival-eta">
                    <strong id="onboardETA">58 mnt</strong>
                    <small>Estimasi Sisa</small>
                </div>
            </div>

            <div class="arrival-location">
<span class="arrival-location-dot destination-dot">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 21V4"/><path d="M5 4h11l-2 4 2 4H5"/>
    </svg>
</span>                <div>
                    <small>TITIK JEMPUT</small>
                    <strong id="onboardPickup">Kopi Kenangan Merr</strong>
                    <p id="onboardPickupDetail">Depan Parkiran</p>
                </div>
            </div>

            <div class="arrival-location">
                <span class="arrival-location-dot destination-dot">◆</span>
                <div>
                    <small>TUJUAN AKHIR</small>
                    <strong id="onboardDestination">UPN Veteran Jawa Timur</strong>
                    <p id="onboardDestinationDetail">Pintu Gerbang Utama Rungkut Madya, Surabaya</p>
                </div>
            </div>

            <div class="arrival-extra-info">
                <div>
<small>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
    </svg>
    PENUMPANG
</small>                    <strong id="onboardPassenger"><?= $passengerName ?> (1 Orang)</strong>
                </div>

                <div>
<small>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
    ARMADA
</small>                    <strong>VOLTARA CAR EV</strong>
                </div>
            </div>
        </div>

    </div>

    <!-- BAGIAN BAWAH BARU: KESEPAKATAN TARIF, METODE TUNAI & AKSI PERJALANAN -->
    <div class="onboard-bottom-card">

        <div class="onboard-fare-header">
            <div class="onboard-fare-title">
                <strong>Kesepakatan Tarif</strong>
                <span class="deal-locked-badge">DEAL TERKUNCI</span>
            </div>
            <span class="onboard-recommended-fare" id="onboardRecommendedFare">
                Saran: Rp45.000
            </span>
        </div>

        <div class="onboard-fare-box">
            <div class="onboard-fare-note">
                <strong>Tawaran Disepakati:</strong>
                <span>Tanpa Komisi Tambahan</span>
            </div>
            <strong class="onboard-agreed-price" id="onboardAgreedPrice">
                Rp38.000
            </strong>
        </div>

        <div class="onboard-payment-strip">
            <div class="onboard-payment-left">
                <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
                <span>Metode: <strong>Tunai ke Driver</strong></span>
            </div>
            <span class="cash-only-badge">CASH ONLY</span>
        </div>

        <div class="onboard-action-buttons">
            <button type="button" class="onboard-sos-button" id="onboardSosButton">
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                Bantuan SOS
            </button>

            <button type="button" class="onboard-share-button" id="onboardShareButton">
                <i class="fa-regular fa-compass" aria-hidden="true"></i>
                Bagikan Rute
            </button>
        </div>

    </div>

</div>

<!-- PENAWARAN DRIVER MASUK -->
<div class="incoming-offers-card" id="incomingOffersSection" hidden>

    <div class="offers-heading">
        <div>
<strong>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8z"/><path d="M10 20a2 2 0 0 0 4 0"/>
    </svg>
    Penawaran Driver Masuk
</strong>            <p id="offersDescription">Menunggu penawaran dari driver...</p>
        </div>

        <span class="offers-status" id="offersStatus">
            MENCARI DRIVER
        </span>
    </div>

    <!-- DAFTAR PENAWARAN -->
    <div class="driver-offers-list" id="driverOffersList"></div>

    <!-- DRIVER TERPILIH -->
    <div class="selected-driver" id="selectedDriverSection" hidden>

        <div class="selected-driver-heading">
            <strong>Driver Pilihan Anda</strong>
            <span>TERPILIH</span>
        </div>

        <div id="selectedDriverInfo"></div>

        <div class="payment-information">
            <div class="payment-icon">▣</div>
            <div>
                <strong>Metode Pembayaran: TUNAI (CASH)</strong>
                <p>Bayar langsung kepada mitra driver setelah perjalanan selesai.</p>
            </div>
        </div>

        <button type="button" class="confirm-booking-button" id="confirmBookingButton">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
    Konfirmasi & Tunggu Driver Menuju Lokasi
</button>

        <button
            type="button"
            class="cancel-booking-button"
            id="cancelBookingButton"
        >
            ⊗ Batalkan Pesanan
        </button>

        <p class="booking-status-message" id="bookingStatusMessage"></p>

    </div>

</div>


<!-- PENAWARAN DRIVER MASUK -->
<div class="incoming-offers-card" id="incomingOffersSection" hidden>

    <div class="offers-heading">
        <div>
            <strong>◎ Penawaran Driver Masuk</strong>
            <p id="offersDescription">Menunggu penawaran dari driver...</p>
        </div>

        <span class="offers-status" id="offersStatus">
            MENCARI DRIVER
        </span>
    </div>

    <!-- DAFTAR PENAWARAN -->
    <div class="driver-offers-list" id="driverOffersList"></div>

    <!-- DRIVER TERPILIH -->
    <div class="selected-driver" id="selectedDriverSection" hidden>

        <div class="selected-driver-heading">
            <strong>Driver Pilihan Anda</strong>
            <span>TERPILIH</span>
        </div>

        <div id="selectedDriverInfo"></div>

        <div class="payment-information">
            <div class="payment-icon">▣</div>
            <div>
                <strong>Metode Pembayaran: TUNAI (CASH)</strong>
                <p>Bayar langsung kepada mitra driver setelah perjalanan selesai.</p>
            </div>
        </div>

        <button
            type="button"
            class="confirm-booking-button"
            id="confirmBookingButton"
        >
            ✓ Konfirmasi & Tunggu Driver Menuju Lokasi
        </button>

        <button
            type="button"
            class="cancel-booking-button"
            id="cancelBookingButton"
        >
            ⊗ Batalkan Pesanan
        </button>

        <p class="booking-status-message" id="bookingStatusMessage"></p>

    </div>

</div>


    </section>

    <!-- BAGIAN KANAN -->
    <section class="booking-right">

        <!-- PETA -->
        <div class="driver-map-card">

            <div class="map-driver-status">

                <span class="status-dot"></span>

                <strong>Peta Rute Perjalanan</strong>

                <span id="mapStatus">
                    Memuat peta...
                </span>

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
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
</div>

                <div>
                    <strong>
                        Perlindungan Perjalanan Hijau
                    </strong>

                    <p>
                        Informasi perlindungan perjalanan
                        ditampilkan sebelum pemesanan.
                    </p>
                </div>

            </div>

            <div class="benefit-card">

                <div class="benefit-icon price-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M14.5 9c-.5-1-1.5-1.5-2.5-1.5-1.4 0-2.5.8-2.5 2s1 1.7 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2c-1 0-2-.5-2.5-1.5"/><path d="M12 6v1.5"/><path d="M12 16.5V18"/>
    </svg>
</div>

                <div>
                    <strong>
                        Harga Deal & Tanpa Sengketa
                    </strong>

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

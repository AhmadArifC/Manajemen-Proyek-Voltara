
<?php
require_once __DIR__ . '/../../bootstrap.php';

$base = BASE_URL;

// Proses logout
if (isset($_GET['logout'])) {
    logoutUser();
    header('Location: ' . $base . '/views/pages/landing.php');
    exit;
}

if (currentUser()) {
    setActiveMode('penumpang');
}

$loggedInUser = currentUser();

$pageTitle  = "VOLTARA - Perjalanan Ramah Lingkungan";
$pageCss    = "landing.css";
$activePage = "beranda";

$isPublicPage = true;

$showHeader = true;
$showFooter = true;

// Helper icon SVG (stroke-only, fill transparan)
function icon(string $paths, string $sw = '2'): string {
    return '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
         . 'stroke-width="' . $sw . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . $paths . '</svg>';
}

$ICON = [
    'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
    'pin'      => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'tag'      => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
    'chat'     => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11h.01"/><path d="M12 11h.01"/><path d="M15.5 11h.01"/>',
    'cash'     => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>',
    'check'    => '<path d="M20 6L9 17l-5-5"/>',
    'circle'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/>',
    'leaf'     => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>',
    'shield'   => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
    'snow'     => '<path d="M12 2v20"/><path d="M4.9 7l14.2 10"/><path d="M19.1 7L4.9 17"/><path d="M9.5 3.5L12 6l2.5-2.5"/><path d="M9.5 20.5L12 18l2.5 2.5"/>',
    'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
    'lock'     => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    'driverid' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="11" r="2.2"/><path d="M5.5 17c.5-2 2-3 3.5-3s3 1 3.5 3"/><path d="M15 9h3"/><path d="M15 13h3"/>',
];

$steps = [
    [
        "number" => "01",
        "label" => "TAHAP 01 · Lokasi Titik",
        "title" => "Tentukan Tujuan",
        "description" => "Masukkan titik jemput dan tujuanmu secara akurat di peta digital cerdas tanpa batasan rute.",
        "icon" => icon($ICON['pin']),
        "tag" => "Pinpoint Lokasi Presisi"
    ],
    [
        "number" => "02",
        "label" => "TAHAP 02 · Input Tarif",
        "title" => "Ajukan Tarif",
        "description" => "Ketik nominal tawaran yang pas dengan anggaranmu sendiri. Bebas dari lonjakan otomatis algoritma dinamis.",
        "icon" => icon($ICON['tag']),
        "tag" => "Fleksibel Tanpa Algoritma"
    ],
    [
        "number" => "03",
        "label" => "TAHAP 03 · Respon Driver",
        "title" => "Negosiasi Driver",
        "description" => "Driver dapat langsung menyetujui atau mengajukan harga tandingan. Kamu leluasa memilih driver terbaik.",
        "icon" => icon($ICON['chat']),
        "tag" => "Deal Transparan Dua Arah"
    ],
    [
        "number" => "04",
        "label" => "TAHAP 04 · Perjalanan & Bayar",
        "title" => "Jalan & Bayar Tunai",
        "description" => "Nikmati kabin senyap kendaraan listrik, lalu selesaikan pembayaran tunai ke mitra tanpa potongan saldo tersembunyi.",
        "icon" => icon($ICON['cash']),
        "tag" => "Tunai di Akhir Trip"
    ]
];

$benefits = [
    [
        "icon" => icon($ICON['snow']),
        "title" => "Kabin Senyap & Sejuk",
        "description" => "AC otomatis efisien dengan kenyamanan motor listrik murni."
    ],
    [
        "icon" => icon($ICON['leaf']),
        "title" => "Zero Tailpipe Emissions",
        "description" => "Turut menurunkan polusi udara di setiap kilometer perjalanan."
    ],
    [
        "icon" => icon($ICON['driverid']),
        "title" => "Driver Profesional",
        "description" => "Mitra terlatih dalam keselamatan berkendara dan lingkungan."
    ],
    [
        "icon" => icon($ICON['shield']),
        "title" => "Keamanan Terstandar",
        "description" => "Fitur keselamatan aktif, sabuk pengaman menyeluruh, dan monitoring rute."
    ]
];

ob_start();
?>

<!-- ================= HERO SECTION ================= -->
<?php $heroImage = $base . '/public/images/' . rawurlencode('mobil voltara.png'); ?>

<section class="hero" id="beranda" style="background-image: url('<?= htmlspecialchars($heroImage, ENT_QUOTES) ?>');">

    <div class="hero-overlay"></div>

    <div class="floating-leaf leaf-one"><?= icon($ICON['leaf'], '1.8') ?></div>
<div class="floating-leaf leaf-two"><?= icon($ICON['leaf'], '1.8') ?></div>
<div class="floating-leaf leaf-three"><?= icon($ICON['leaf'], '1.8') ?></div>

    <div class="hero-content">

        <div class="hero-badge">
            DEAL HARGANYA, CLEAN JALANNYA
        </div>

        <h1>
            Nikmati Perjalanan Ramah Lingkungan
            Bersama <span>VOLTARA</span>
        </h1>

        <p>
            Nikmati perjalanan dengan armada mobil listrik resmi VOLTARA.
            Tentukan tarif sendiri, negosiasi langsung dengan driver tanpa
            lonjakan biaya, bayar tunai setelah sampai.
        </p>

        <a href="<?= $loggedInUser ? $base . '/views/pages/public/pesan-kendaraan.php' : $base . '/views/pages/public/login.php' ?>" class="hero-button">
            <?= $loggedInUser ? 'Pesan Sekarang' : 'Masuk untuk Pesan' ?>
        </a>

        <div class="hero-stats">

            <div>
                <strong>100%</strong>
                <span>Armada EV Murni</span>
            </div>

            <div>
                <strong>Rp0</strong>
                <span>Biaya Tambahan</span>
            </div>

            <div>
                <strong>Tunai</strong>
                <span>Bayar di Tempat</span>
            </div>

        </div>

    </div>

</section>


<!-- ================= RUNNING INFORMATION ================= -->

<?php
$tickerItems = [
    [$ICON['bolt'],   'DEAL HARGANYA, CLEAN JALANNYA.'],
    [$ICON['circle'], '100% MOBIL LISTRIK MURNI'],
    [$ICON['leaf'],   'NEGO TARIF LANGSUNG DRIVER'],
    [$ICON['cash'],   'BAYAR TUNAI TANPA POTONGAN'],
    [$ICON['shield'], 'TANPA ALGORITMA TARIF DINAMIS'],
];
?>
<div class="ticker">
    <div class="ticker-content">
        <?php for ($loop = 0; $loop < 2; $loop++): ?>
            <div class="ticker-group">
                <?php foreach ($tickerItems as $i => [$p, $text]): ?>
                    <span><?= icon($p) ?> <?= $text ?></span>
                    <span class="ticker-sep">●</span>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>


<!-- ================= HOW IT WORKS ================= -->

<section class="how-section" id="cara-kerja">

    <div class="section-heading">

<span class="section-badge"><?= icon($ICON['bolt']) ?> ALUR PERJALANAN INTUITIF</span>
        <h2>Sesimpel Itu Cara Kerjanya.</h2>

        <p>
            Empat langkah mudah dijemput hingga sampai tujuan dengan armada
            mobil listrik resmi dan transparansi tarif tanpa kejutan.
        </p>

    </div>


    <div class="steps-grid">

        <?php foreach ($steps as $index => $step): ?>

            <article class="step-card <?= $index === 3 ? 'highlight' : '' ?>">

                <div class="step-top">

                    <span class="step-number">
                        <?= htmlspecialchars($step['number']) ?>
                    </span>

                    <span class="step-tag">
    <?= icon($ICON['check'], '2.5') ?>
    <?= htmlspecialchars($step['tag']) ?>
</span>

                </div>

                <small><?= htmlspecialchars($step['label']) ?></small>

                <h3><?= htmlspecialchars($step['title']) ?></h3>

                <p><?= htmlspecialchars($step['description']) ?></p>

                <span class="step-tag">
                    ✓ <?= htmlspecialchars($step['tag']) ?>
                </span>

            </article>

        <?php endforeach; ?>

    </div>

</section>


<!-- ================= PRICE NEGOTIATION ================= -->

<section class="pricing-section" id="pricing">

    <div class="pricing-container">

        <div class="pricing-content">

            <span class="dark-badge">
                TRANSPARANSI KESEPAKATAN
            </span>

            <h2>
                Your Price. Your Choice.
            </h2>

            <p>
                Bukan sekadar mengikuti tarif. Kamu punya kesempatan
                untuk mengajukan harga dan mencapai kesepakatan
                langsung dengan driver.
            </p>

            <div class="pricing-stats">

                <div class="pricing-stat">
                    <strong>~15 Detik</strong>
                    <span>Rata-rata waktu kesepakatan</span>
                </div>

                <div class="pricing-stat">
                    <strong>100%</strong>
                    <span>Bebas lonjakan tersembunyi</span>
                </div>

            </div>

          <div class="pricing-note">
    <?= icon($ICON['cash']) ?> Metode pembayaran tunai murni tanpa sistem koin aplikasi.
</div>

        </div>


        <!-- SIMULATION CARD -->

        <div class="bidding-card">

            <div class="bidding-header">

                <div>
                    <span class="live-dot"></span>
                    <strong>LIVE DRIVER BIDDING</strong>
                </div>

                <span class="offer-count">3 Penawaran Masuk</span>

            </div>

            <div class="route-info">
<strong><?= icon($ICON['pin']) ?> SBCD - Pondok Indah</strong>
                <small>Tawaran Awal: <b>Rp25.000</b></small>
            </div>


            <!-- DRIVER 1 -->

            <div class="driver-offer active-offer">

                <div class="driver-avatar">PH</div>

                <div class="driver-details">
                    <strong>Pak Hendra <small>★ 4.9 (1.2k)</small></strong>
                    <span>VOLTARA EV · 3 mnt (450m)</span>
<button class="accept-button"><?= icon($ICON['check'], '2.5') ?> Disepakati</button>
                </div>

                <div class="driver-price">
                    <strong>Rp28.000</strong>
                    <span>DEAL</span>
                </div>

            </div>


            <!-- DRIVER 2 -->

            <div class="driver-offer">

                <div class="driver-avatar gray">PB</div>

                <div class="driver-details">
                    <strong>Pak Bayu <small>★ 4.8</small></strong>
                    <span>VOLTARA EV · 6 mnt</span>
                    <button class="offer-button">Terima</button>
                </div>

                <div class="driver-price">
                    <strong>Rp30.000</strong>
                </div>

            </div>


            <!-- DRIVER 3 -->

            <div class="driver-offer">

                <div class="driver-avatar gray">IR</div>

                <div class="driver-details">
                    <strong>Ibu Rina <small>★ 5.0</small></strong>
                    <span>VOLTARA EV · 8 mnt</span>
                    <button class="offer-button">Terima</button>
                </div>

                <div class="driver-price">
                    <strong>Rp26.000</strong>
                </div>

            </div>

            <div class="final-price">
    <?= icon($ICON['check'], '2.5') ?> Tarif disepakati langsung: Rp28.000 (Bayar Tunai saat sampai)
            </div>

        </div>

    </div>

</section>


<!-- ================= VEHICLE SECTION ================= -->

<section class="vehicle-section" id="keunggulan">

    <div class="vehicle-heading">

        <div>
            <span class="section-badge">KABIN MODERN & BERSIH</span>

            <h2>
                More Than a Ride. A Cleaner Way
                <br>
                to Move.
            </h2>
        </div>

        <p>
            Rasakan pengalaman perjalanan dengan mobil listrik
            yang nyaman, modern, dan lebih ramah lingkungan.
        </p>

    </div>


    <div class="vehicle-card">

        <div class="vehicle-image">

            <img
                src="<?= $base ?>/public/images/mobil voltara.png"
                alt=""
            >

            <div class="vehicle-overlay">

                <span class="vehicle-badge">
                    UNIT ARMADA RESMI VOLTARA
                </span>

                <h2>
                    Kabin Luas, Senyap, dan Berenergi Bersih
                </h2>

            </div>

            <div class="emission-badge">
<strong><?= icon($ICON['circle']) ?> 0 g/km CO₂</strong>                <small>Emisi Langsung di Rute Perkotaan</small>
            </div>

        </div>


        <div class="benefits-grid">

            <?php foreach ($benefits as $benefit): ?>

                <div class="benefit-item">

                    <div class="benefit-icon">
    <?= $benefit['icon'] ?>
</div>

                    <div>
                        <h4><?= htmlspecialchars($benefit['title']) ?></h4>
                        <p><?= htmlspecialchars($benefit['description']) ?></p>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- ================= CALL TO ACTION ================= -->

<section class="cta-section">

    <div class="cta-content">

        <span class="cta-badge">SIAP MENGASPAL BERSIH?</span>

        <h2>
            Deal Harganya, Clean Jalannya
            <br>
            Sekarang Juga!
        </h2>

        <p>
            Gunakan platform VOLTARA tanpa ribet untuk berangkat.
            Cukup masukkan tujuan dan tentukan harga pertama kamu!
        </p>

    </div>

    <div class="cta-buttons">

        <a href="<?= $loggedInUser ? $base . '/views/pages/public/pesan-kendaraan.php' : $base . '/views/pages/public/login.php' ?>" class="cta-primary">
            Pesan Perjalanan
        </a>

        <a href="<?= $loggedInUser ? $base . '/views/pages/driver/driver.php' : $base . '/views/pages/driver/driver-daftar.php' ?>" class="cta-secondary">
            Daftar Mitra Driver
        </a>

    </div>

</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>

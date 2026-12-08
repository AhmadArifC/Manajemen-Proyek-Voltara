
<?php
/**
 * views/pages/driver/driver-bantuan.php
 * Halaman Pusat Bantuan Mitra VOLTARA
 */

require_once __DIR__ . '/../../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = BASE_URL;

// ========================================
// HALAMAN KHUSUS DRIVER
// ========================================

if (
    empty($_SESSION['user']) ||
    ($_SESSION['user']['role'] ?? '') !== 'driver'
) {
    header('Location: ' . $base . '/views/pages/driver/driver-daftar.php');
    exit;
}

$user = $_SESSION['user'];

$driverName = $user['name'] ?? 'Pak Hendra Gunawan';
$vehicleName = $_SESSION['driver_vehicle_name'] ?? 'Innova Zenix EV';
$vehiclePlate = $_SESSION['driver_plate'] ?? 'B 1928 VOL';

$driverInitial = strtoupper(substr($driverName, 0, 1));

// ========================================
// DATA DASHBOARD DRIVER
// ========================================

$todayIncome = '348.000';
$battery = 82;

// Nomor kontak resmi VOLTARA
$supportWhatsapp = '';
$emergencyPhone = '';

// ========================================
// KONFIGURASI LAYOUT
// ========================================

$pageTitle = 'VOLTARA - Bantuan Mitra';
$pageCss = 'driver-bantuan.css';
$pageJs = 'driver/driver-bantuan.js';

$activePage = '';
$isLoginPage = false;
$isPublicPage = false;

// Jangan panggil header global.
// Halaman ini memiliki sidebar dan topbar sendiri.
$showHeader = false;
$showFooter = true;

// ========================================
// DATA TOPIK PANDUAN
// ========================================

$topics = [
    [
        'icon' => '▣',
        'badge' => '0% Komisi',
        'title' => 'Pembayaran & Uang Tunai',
        'description' => 'Semua ongkos 100% masuk kantong Anda di tempat. Panduan jika penumpang tidak menyiapkan uang pas, etika meminta uang kecil, dan aturan mutlak tanpa QRIS pribadi.',
        'link' => 'Buka Panduan Tunai Lengkap',
        'content' => 'VOLTARA menggunakan pembayaran tunai langsung kepada driver di lokasi tujuan. Pastikan nominal tarif sesuai kesepakatan di aplikasi. Siapkan uang kembalian secukupnya dan hitung uang bersama penumpang sebelum perjalanan berakhir. Jangan meminta transfer ke rekening pribadi atau pembayaran melalui QRIS pribadi.'
    ],
    [
        'icon' => '▥',
        'badge' => 'Diskon 15%',
        'title' => 'Pengisian Daya & SPKLU Rekanan',
        'description' => 'Akses stasiun fast charging Surabaya (MERR, Gubeng, Pakuwon, Bandara T2 Juanda). Tata cara klaim potongan kWh khusus mobil Innova Zenix EV & IonIQ 5.',
        'link' => 'Cek Peta SPKLU & Kupon',
        'content' => 'Gunakan stasiun pengisian daya yang menjadi rekanan VOLTARA. Periksa kompatibilitas konektor dan biaya sebelum mengisi daya. Simpan bukti transaksi untuk keperluan klaim promo apabila program sedang tersedia.'
    ],
    [
        'icon' => '▧',
        'badge' => 'Deal Harganya',
        'title' => 'Sistem Tawar & Kesepakatan Tarif',
        'description' => 'Bebas tawar tanpa algoritma sepihak. Panduan mengajukan harga tandingan (counter-offer) yang realistis saat jam sibuk dan perlindungan rating tanpa penalti penolakan.',
        'link' => 'Kalkulator Rekomendasi Tarif',
        'content' => 'Driver dapat memberikan penawaran tarif sesuai jarak, waktu tempuh, dan kondisi perjalanan. Sampaikan penawaran dengan sopan. Perjalanan hanya dimulai setelah penumpang dan driver menyetujui tarif yang sama.'
    ],
    [
        'icon' => '◉',
        'badge' => 'Bengkel Mitra',
        'title' => 'Perawatan Mobil Listrik',
        'description' => 'Ketahui jadwal inspeksi pendingin baterai pack, rotasi ban khusus EV bersertifikasi, dan klaim garansi servis berkala di bengkel resmi rekanan VOLTARA.',
        'link' => 'Jadwal & Bengkel Resmi',
        'content' => 'Lakukan pemeriksaan kendaraan secara berkala sesuai panduan pabrikan. Perhatikan kondisi ban, rem, sistem pendingin baterai, kabel pengisian, dan indikator kendaraan. Untuk servis, gunakan bengkel resmi atau bengkel rekanan yang telah ditentukan.'
    ],
    [
        'icon' => '▣',
        'badge' => 'Verifikasi 1x',
        'title' => 'Akun, Dokumen & Plat Hijau/Biru',
        'description' => 'Panduan perpanjangan masa berlaku SIM A Umum, pembaruan STNK khusus kendaraan listrik murni (garis biru), dan perubahan data rekening darurat pengemudi.',
        'link' => 'Perbarui Data Berkas',
        'content' => 'Pastikan data akun, SIM, STNK, dan identitas kendaraan selalu sesuai serta masih berlaku. Jika ada perubahan nomor telepon, kendaraan, atau dokumen, lakukan pembaruan melalui proses pengajuan data mitra.'
    ],
    [
        'icon' => '‹',
        'badge' => 'Eco Hospitality',
        'title' => 'Standar Kabin Bersih & Eco Ride',
        'description' => 'Kiat menjaga AC kabin tetap sejuk tanpa boros baterai, penanganan barang penumpang yang tertinggal di baris ke-2/3, serta etika ramah bintang lima.',
        'link' => 'SOP Interior Kabin Prima',
        'content' => 'Jaga kabin tetap bersih, bebas bau, dan nyaman. Gunakan AC secara efisien, bantu penumpang dengan barang bawaan, periksa kembali kabin setelah perjalanan, serta jaga komunikasi yang sopan dan profesional.'
    ],
];

// ========================================
// DATA FAQ
// ========================================

$faqs = [
    [
        'question' => 'Bagaimana jika penumpang mendesak ingin transfer padahal VOLTARA menganut tunai langsung?',
        'answer' => 'Sampaikan dengan sopan bahwa pembayaran perjalanan VOLTARA dilakukan secara tunai langsung kepada driver di tujuan. Jangan memberikan rekening pribadi atau meminta penumpang melakukan transfer ke rekening yang tidak resmi.'
    ],
    [
        'question' => 'Apa yang harus saya lakukan jika sisa baterai berada di bawah 15% saat membawa order?',
        'answer' => 'Utamakan keselamatan perjalanan. Periksa jarak ke tujuan dan lokasi SPKLU terdekat. Beri tahu penumpang apabila diperlukan penyesuaian perjalanan, lalu hubungi bantuan mitra jika kondisi kendaraan tidak memungkinkan untuk melanjutkan perjalanan.'
    ],
    [
        'question' => 'Apakah menolak tawaran harga dari penumpang akan menurunkan Akurasi Performa mitra?',
        'answer' => 'Jangan menyetujui tarif yang tidak sesuai dengan kesepakatan Anda. Sampaikan penawaran balik dengan jelas. Kebijakan penilaian performa mengikuti ketentuan mitra yang berlaku.'
    ],
    [
        'question' => 'Bagaimana jika saya tidak memiliki uang kembalian pecahan kecil?',
        'answer' => 'Sebaiknya siapkan uang pecahan sebelum mulai menerima order. Jika tidak tersedia, komunikasikan kondisi tersebut kepada penumpang dan sepakati solusi pembayaran tunai sebelum perjalanan diselesaikan.'
    ],
    [
        'question' => 'Kapan jadwal servis gratis fluida baterai untuk armada Innova Zenix EV & EV Rekanan?',
        'answer' => 'Jadwal servis mengikuti ketentuan program dan bengkel rekanan. Hubungi bantuan mitra untuk memeriksa ketersediaan jadwal dan persyaratan kendaraan.'
    ],
];

// ========================================
// MULAI BUFFER KONTEN
// ========================================

ob_start();
?>

<div class="db-shell">

    <!-- SIDEBAR -->
    <aside class="db-sidebar" id="dbSidebar">

        <a
            href="<?= htmlspecialchars($base) ?>/views/pages/public/landing.php"
            class="db-logo"
        >
            VOLT<span>ARA</span>
        </a>

        <nav class="db-sidebar-nav">

            <a
                href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
                class="db-nav-link"
            >
                <span>◉</span>
                Order Aktif
            </a>

            <a
                href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-pendapatan.php"
                class="db-nav-link"
            >
                <span>▣</span>
                Pendapatan & Tunai
            </a>

            <a
                href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-bantuan.php"
                class="db-nav-link active"
            >
                <span>♧</span>
                Bantuan Mitra
            </a>

            <a
                href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver-dashboard.php"
                class="db-mode-link"
            >
                Mode Penumpang
            </a>

        </nav>

        <div class="db-battery-card">

            <div class="db-battery-heading">
                <strong>SISA BATERAI EV</strong>
                <strong><?= $battery ?>%</strong>
            </div>

            <div class="db-battery-track">
                <span style="width: <?= $battery ?>%"></span>
            </div>

            <p>Est. Jarak Tempuh: 260 km</p>

        </div>

    </aside>

    <!-- AREA UTAMA -->
    <main class="db-main">

        <!-- TOPBAR -->
        <header class="db-topbar">

            <button
                type="button"
                class="db-mobile-menu"
                id="dbMobileMenu"
                aria-label="Buka menu"
            >
                ☰
            </button>

            <div class="db-online">
                <span class="db-online-dot"></span>
                <strong>ONLINE</strong>
                <span class="db-online-check">✓</span>
            </div>

            <div class="db-today-income">
                <span>▣</span>

                <div>
                    <small>TUNAI HARI INI</small>
                    <strong>Rp <?= htmlspecialchars($todayIncome) ?></strong>
                </div>
            </div>

            <div class="db-topbar-spacer"></div>

            <button
                type="button"
                class="db-notification"
                id="dbNotification"
                aria-label="Notifikasi"
            >
                ♧
                <i></i>
            </button>

            <div class="db-profile">

                <div>
                    <strong><?= htmlspecialchars($driverName) ?></strong>

                    <span>
                        <?= htmlspecialchars($vehicleName) ?>
                        • <?= htmlspecialchars($vehiclePlate) ?>
                    </span>
                </div>

                <span class="db-profile-avatar">
                    <?= htmlspecialchars($driverInitial) ?>
                </span>

            </div>

        </header>

        <div class="db-content">

            <!-- HERO BANTUAN -->
            <section class="db-hero">

                <span class="db-hero-label">
                    ◉ PUSAT BANTUAN & PANDUAN MITRA VOLTARA
                </span>

                <h1>
                    Ada yang Bisa Kami Bantu,
                    <?= htmlspecialchars($driverName) ?>?
                </h1>

                <p>
                    Layanan dukungan operasional 24/7 khusus mitra pengemudi
                    mobil listrik VOLTARA RIDE.
                    <br>
                    Temukan panduan praktis transaksi tunai, bantuan jalan raya
                    gratis, atau hubungi komando lapangan kami.
                </p>

                <form class="db-search-form" id="dbSearchForm">

                    <span>⌕</span>

                    <input
                        type="search"
                        id="dbSearchInput"
                        placeholder="Cari topik bantuan (cth: uang pas, SPKLU darurat, klaim kode promo, tarif...)"
                        autocomplete="off"
                    >

                    <button type="submit">
                        Cari Solusi
                    </button>

                </form>

                <div class="db-hot-topics">

                    <strong>TOPIK HANGAT:</strong>

                    <button type="button" data-search="#UangKembalian">
                        #UangKembalian
                    </button>

                    <button type="button" data-search="#SPKLUDarurat">
                        #SPKLUDarurat
                    </button>

                    <button type="button" data-search="#TarifAdil">
                        #TarifAdil
                    </button>

                    <button type="button" data-search="#DerekGratis">
                        #DerekGratis
                    </button>

                </div>

            </section>

            <!-- KARTU BANTUAN UTAMA -->
            <section class="db-support-grid">

                <!-- WHATSAPP -->
                <article class="db-support-card">

                    <div class="db-support-card-top">
                        <span class="db-support-icon green">▤</span>
                        <span class="db-small-badge">● Online 24 Jam</span>
                    </div>

                    <h2>WhatsApp Onboarding & Tim Operasional</h2>

                    <p>
                        Respon cepat kurang dari 3 menit untuk kendala akun,
                        validasi tawar order, dan arahan patroli bandara.
                    </p>

                    <?php if (!empty($supportWhatsapp)): ?>

                        <a
                            class="db-support-button"
                            target="_blank"
                            rel="noopener"
                            href="https://wa.me/<?= htmlspecialchars($supportWhatsapp) ?>"
                        >
                            ▣ Chat WhatsApp Resmi
                        </a>

                    <?php else: ?>

                        <button
                            type="button"
                            class="db-support-button"
                            data-message="Nomor WhatsApp resmi belum diatur."
                        >
                            ▣ Chat WhatsApp Resmi
                        </button>

                    <?php endif; ?>

                    <small class="db-contact-note">
                        Nomor Resmi Hotline Mitra: Hubungi admin VOLTARA
                    </small>

                </article>

                <!-- DARURAT EV -->
                <article class="db-support-card db-emergency-card">

                    <div class="db-support-card-top">
                        <span class="db-support-icon red">◆</span>
                        <span class="db-small-badge dark">
                            100% GRATIS REKANAN
                        </span>
                    </div>

                    <h2>Roadside EV Assist & Derek</h2>

                    <p>
                        Baterai habis di bawah 5%? Ban kempis atau kendala
                        motor elektrik? Unit darurat mobile charger segera
                        luncur ke koordinat Anda.
                    </p>

                    <?php if (!empty($emergencyPhone)): ?>

                        <a
                            class="db-emergency-button"
                            href="tel:<?= htmlspecialchars($emergencyPhone) ?>"
                        >
                            SOS Panggil Unit Darurat EV
                        </a>

                    <?php else: ?>

                        <button
                            type="button"
                            class="db-emergency-button"
                            data-message="Nomor layanan darurat belum diatur."
                        >
                            SOS Panggil Unit Darurat EV
                        </button>

                    <?php endif; ?>

                    <div class="db-emergency-meta">
                        <span>Area Surabaya & Sidoarjo</span>
                        <span>Est. Tiba 12–18 Menit</span>
                    </div>

                </article>

                <!-- TIKET BANTUAN -->
                <article class="db-support-card db-ticket-card">

                    <div class="db-support-card-top">
                        <span class="db-support-icon gray">▧</span>
                        <span class="db-small-badge">ID: VLT-HDR-8812</span>
                    </div>

                    <h2>Tiket Bantuan Saya</h2>

                    <p>
                        Pantau status laporan penyesuaian argo tunai,
                        aduan perilaku penumpang, atau validasi dokumen unit mobil.
                    </p>

                    <div class="db-ticket-status">

                        <div>
                            <span>●</span>
                            <strong>Klaim Insentif SPKLU</strong>
                            <small>0 Tiket Aktif Berjalan</small>
                        </div>

                        <div>
                            <b>Selesai</b>
                            <small>1 Riwayat Selesai</small>
                        </div>

                    </div>

                    <button
                        type="button"
                        class="db-ticket-button"
                        id="dbCreateTicket"
                    >
                        ⊕ Buat Tiket Bantuan Baru
                    </button>

                </article>

            </section>

            <!-- KATEGORI PANDUAN -->
            <section class="db-guide-section">

                <div class="db-section-heading">

                    <div>
                        <span class="db-section-eyebrow">
                            ● KATEGORI PANDUAN & REGULASI
                        </span>

                        <h2>Pilih Topik Penanganan Cepat</h2>
                    </div>

                    <small>
                        Pembaruan SOP Mitra: Januari 2025
                        • Kebijakan 0% Potongan Komisi
                    </small>

                </div>

                <div class="db-guide-grid" id="dbGuideGrid">

                    <?php foreach ($topics as $index => $topic): ?>

                        <article
                            class="db-guide-card"
                            data-search="<?= htmlspecialchars(
                                strtolower(
                                    $topic['title'] . ' ' .
                                    $topic['description'] . ' ' .
                                    $topic['content']
                                )
                            ) ?>"
                        >

                            <div class="db-guide-card-top">

                                <span class="db-guide-icon icon-<?= $index ?>">
                                    <?= htmlspecialchars($topic['icon']) ?>
                                </span>

                                <span class="db-guide-badge">
                                    <?= htmlspecialchars($topic['badge']) ?>
                                </span>

                            </div>

                            <h3>
                                <?= htmlspecialchars($topic['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($topic['description']) ?>
                            </p>

                            <button
                                type="button"
                                class="db-guide-link"
                                data-topic="<?= $index ?>"
                            >
                                <?= htmlspecialchars($topic['link']) ?> ›
                            </button>

                            <div class="db-topic-content" hidden>
                                <?= htmlspecialchars($topic['content']) ?>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <div class="db-empty-search" id="dbEmptySearch" hidden>
                    Topik bantuan tidak ditemukan. Coba kata kunci lainnya.
                </div>

            </section>

            <!-- FAQ DAN KANTOR MITRA -->
            <section class="db-bottom-grid">

                <!-- FAQ -->
                <div class="db-faq-section">

                    <span class="db-section-eyebrow">
                        TANYA JAWAB TERVERIFIKASI
                    </span>

                    <h2>Pertanyaan Sering Diajukan Mitra</h2>

                    <div class="db-faq-list">

                        <?php foreach ($faqs as $faq): ?>

                            <article class="db-faq-item">

                                <button
                                    type="button"
                                    class="db-faq-question"
                                    aria-expanded="false"
                                >
                                    <span>
                                        <?= htmlspecialchars($faq['question']) ?>
                                    </span>

                                    <span class="db-faq-arrow">⌄</span>
                                </button>

                                <div class="db-faq-answer" hidden>
                                    <p>
                                        <?= htmlspecialchars($faq['answer']) ?>
                                    </p>
                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- KANTOR MITRA -->
                <aside class="db-office-section">

                    <div class="db-office-heading">

                        <div>
                            <span class="db-section-eyebrow">
                                KUNJUNGAN TATAP MUKA
                            </span>

                            <h2>Kantor Mitra Surabaya</h2>
                        </div>

                        <span class="db-open-badge">
                            Buka Hari Ini
                        </span>

                    </div>

                    <div class="db-map-preview">

                        <div class="db-map-road road-one"></div>
                        <div class="db-map-road road-two"></div>
                        <div class="db-map-road road-three"></div>

                        <span class="db-map-label label-one">
                            SURABAYA
                        </span>

                        <span class="db-map-label label-two">
                            Gubeng
                        </span>

                        <span class="db-map-label label-three">
                            Wonokromo
                        </span>

                        <span class="db-map-pin">●</span>

                        <div class="db-map-caption">
                            ◉ VOLTARA Hub Surabaya (Mayjen Sungkono)
                        </div>

                    </div>

                    <div class="db-office-info">

                        <h3>VOLTARA Partner Hub & Green Care</h3>

                        <p>
                            Jl. Mayjen Sungkono No. 88, Dukuh Pakis,
                            Surabaya, Jawa Timur 60225
                            (Samping Gerbang Tol Satelit)
                        </p>

                        <div class="db-office-hours">

                            <div>
                                <small>JAM OPERASIONAL</small>
                                <strong>Senin - Sabtu</strong>
                                <b>08.00 - 18.00 WIB</b>
                            </div>

                            <div>
                                <small>LAYANAN TERSEDIA</small>
                                <strong>Merchandise & Alat</strong>
                                <b>Fast Charger 60kW</b>
                            </div>

                        </div>

                        <ul class="db-office-benefits">
                            <li>
                                Pengambilan seragam polo driver, kartu e-toll
                                & tumbler resmi
                            </li>

                            <li>
                                Kalibrasi telematika baterai OBD & aktivasi
                                stiker emblem lis biru
                            </li>

                            <li>
                                Lounge driver gratis: kopi, WiFi pita lebar,
                                dan kursi pijat istirahat
                            </li>
                        </ul>

                        <a
                            href="https://www.google.com/maps/search/?api=1&query=Jl.+Mayjen+Sungkono+Surabaya"
                            target="_blank"
                            rel="noopener"
                            class="db-directions-button"
                        >
                            ◈ Buka Petunjuk Arah
                        </a>

                    </div>

                </aside>

            </section>

            <!-- BANNER PERLINDUNGAN -->
            <section class="db-protection-banner">

                <span class="db-protection-icon">⬡</span>

                <div>
                    <h3>Jaminan Perlindungan Ekosistem Pengemudi</h3>

                    <p>
                        Asuransi kecelakaan otomatis aktif selama membawa
                        penumpang, santunan medis tanpa potongan, serta
                        perlindungan hukum 24 jam untuk setiap perjalanan
                        VOLTARA RIDE yang sah.
                    </p>
                </div>

                <button
                    type="button"
                    id="dbPrintSop"
                >
                    ⇩ Unduh SOP Mitra (PDF)
                </button>

            </section>

        </div>

    </main>

</div>

<!-- ========================================
     MODAL DETAIL TOPIK
========================================= -->

<div class="db-modal" id="dbTopicModal" hidden>

    <div
        class="db-modal-backdrop"
        data-close-modal
    ></div>

    <div class="db-modal-content">

        <button
            type="button"
            class="db-modal-close"
            data-close-modal
        >
            ×
        </button>

        <span class="db-section-eyebrow">
            PANDUAN MITRA VOLTARA
        </span>

        <h2 id="dbModalTitle"></h2>

        <p id="dbModalDescription"></p>

        <button
            type="button"
            class="db-modal-ok"
            data-close-modal
        >
            Mengerti
        </button>

    </div>

</div>

<!-- ========================================
     MODAL TIKET BANTUAN
========================================= -->

<div class="db-modal" id="dbTicketModal" hidden>

    <div
        class="db-modal-backdrop"
        data-close-modal
    ></div>

    <div class="db-modal-content">

        <button
            type="button"
            class="db-modal-close"
            data-close-modal
        >
            ×
        </button>

        <span class="db-section-eyebrow">
            PUSAT BANTUAN MITRA
        </span>

        <h2>Buat Tiket Bantuan</h2>

        <form id="dbTicketForm">

            <label for="dbTicketCategory">
                Kategori bantuan
            </label>

            <select id="dbTicketCategory" required>
                <option value="">Pilih kategori</option>
                <option>Kendala akun</option>
                <option>Pembayaran tunai</option>
                <option>Kendala kendaraan EV</option>
                <option>Dokumen dan verifikasi</option>
                <option>Keluhan penumpang</option>
                <option>Lainnya</option>
            </select>

            <label for="dbTicketDescription">
                Ceritakan kendala Anda
            </label>

            <textarea
                id="dbTicketDescription"
                rows="4"
                placeholder="Tuliskan kendala yang dialami..."
                required
            ></textarea>

            <button
                type="submit"
                class="db-modal-ok"
            >
                Kirim Tiket
            </button>

        </form>

        <p class="db-modal-note">
            Demo frontend: tiket belum disimpan ke database atau dikirim ke admin.
        </p>

    </div>

</div>

<!-- NOTIFIKASI TOAST -->
<div class="db-toast" id="dbToast"></div>

<?php
// ========================================
// SELESAIKAN BUFFER DAN PANGGIL LAYOUT
// ========================================

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

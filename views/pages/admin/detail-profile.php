
<?php
require_once __DIR__ . '/../../../bootstrap.php';
$adminUser = requireAdminPage();
$base = BASE_URL;

// ======================================================
// VOLTARA - DETAIL PROFILE DRIVER
// PHP NATIVE - FRONTEND
// ======================================================

$driver = [
    "initial"       => "HG",
    "name"          => "Hendra Gunawan",
    "id"            => "VLT-202502-0488",
    "queue"         => "04",
    "total_queue"   => "18",
    "date"          => "Selasa, 18 Feb 2025",
    "time"          => "09:20 WIB",
    "region"        => "Surabaya Selatan & Rungkut",
    "score"         => "98.4%",
    "whatsapp"      => "0812-3498-1120",
    "email"         => "hendra.gunawan89@email.com",
    "base"          => "Kecamatan Wonokromo, Kota Surabaya",
    "vehicle"       => "Toyota Innova Zenix EV (2024)",
    "plate"         => "B 1024 EV",
    "payment"       => "Tunai Langsung ke Driver",
    "age"           => "35 Tahun",
    "sim_expiry"    => "12 April 2028"
];

$documents = [
    [
        "number" => "1",
        "name" => "KTP",
        "subtitle" => "e-KTP",
        "icon" => "fa-id-card",
        "active" => true
    ],
    [
        "number" => "2",
        "name" => "SIM A",
        "subtitle" => "Umum",
        "icon" => "fa-car",
        "active" => false
    ],
    [
        "number" => "3",
        "name" => "STNK & EV",
        "subtitle" => "Plat Lis Biru",
        "icon" => "fa-car-side",
        "active" => false
    ],
    [
        "number" => "4",
        "name" => "Foto Profil",
        "subtitle" => "& Selfie",
        "icon" => "fa-circle-user",
        "active" => false
    ]
];

$verificationData = [
    [
        "field" => "Nomor Induk Kependudukan (NIK)",
        "ocr" => "3578012304890001",
        "input" => "3578012304890001",
        "status" => "Cocok 100%",
        "type" => "success"
    ],
    [
        "field" => "Nama Lengkap Pemohon",
        "ocr" => "Hendra Gunawan",
        "input" => "Hendra Gunawan",
        "status" => "Cocok 100%",
        "type" => "success"
    ],
    [
        "field" => "Masa Berlaku SIM A Umum",
        "ocr" => "12 April 2028",
        "input" => "12-04-2028",
        "status" => "Aktif Valid",
        "type" => "valid"
    ],
    [
        "field" => "Nomor Registrasi EV (Plat Biru)",
        "ocr" => "B 1024 EV",
        "input" => "B 1024 EV",
        "status" => "EV Resmi",
        "type" => "success"
    ],
    [
        "field" => "Spesifikasi Armada Listrik",
        "ocr" => "Toyota Innova Zenix EV (2024)",
        "input" => "Innova Zenix EV White 2024",
        "status" => "Standar Car",
        "type" => "success"
    ]
];

$requirements = [
    [
        "title" => "Usia Memenuhi Syarat (21 - 55 Tahun)",
        "description" => "Calon mitra berusia 35 tahun pada saat pendaftaran."
    ],
    [
        "title" => "SIM A Umum Aktif > 1 Tahun",
        "description" => "Masa aktif lisensi mengemudi masih hingga April 2028."
    ],
    [
        "title" => "100% Mobil Listrik Plat Lis Biru",
        "description" => "Armada Innova Zenix EV telah terverifikasi nomor rangka STNK."
    ],
    [
        "title" => "Persetujuan Transaksi Tunai (Cash-Only)",
        "description" => "Mitra telah menandatangani pakta integritas penerimaan kas tunai."
    ]
];

$internalNote = "Dokumen KTP dan SIM jelas terbaca, plat lis biru EV sesuai standar armada VOLTARA Car. Biometrik liveness test telah diverifikasi manual.";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$currentPage = basename($_SERVER['PHP_SELF']);

function activeMenu($file, $currentPage) {
    return $file === $currentPage ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VOLTARA | Detail Profile Driver</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/public/css/admin/detail-profile.css">
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a href="beranda.php" class="brand">
            <span class="brand-mark">V</span>
            <span>
                OLTARA
                <small>Admin Panel</small>
            </span>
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

        <!-- TOPBAR -->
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

            <!-- ACTION BAR -->
            <div class="detail-action-bar">

                <a href="verifikasi-driver.php" class="back-button">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Antrean
                </a>


            </div>


            <!-- DRIVER PROFILE HEADER -->
            <section class="driver-profile-header">

                <div class="profile-main">

                    <div class="driver-avatar">
                        <?= e($driver["initial"]) ?>
                        <span class="verified-mini">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    </div>

                    <div class="driver-heading">

                        <div class="driver-name-row">
                            <h1><?= e($driver["name"]) ?></h1>

                            <span class="vehicle-badge">
                                VOLTARA CAR (EV)
                            </span>

                        </div>

                        <div class="driver-meta">
                            <span>
                                <i class="fa-regular fa-clock"></i>
                                Diajukan: <?= e($driver["date"]) ?> • <?= e($driver["time"]) ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-location-dot"></i>
                                Wilayah: <?= e($driver["region"]) ?>
                            </span>
                        </div>

                        <div class="registration-id">
                            <i class="fa-regular fa-id-card"></i>
                            Reg ID: <?= e($driver["id"]) ?>
                        </div>

                    </div>

                </div>

                <div class="score-card">
                    <span>SKOR KESESUAIAN OCR</span>

                    <strong><?= e($driver["score"]) ?></strong>

                    <small>Sesuai</small>

                    <div class="score-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                </div>

            </section>


            <!-- MAIN GRID -->
            <div class="detail-grid">

                <!-- LEFT COLUMN -->
                <div class="detail-left">

                    <!-- DOCUMENT TABS -->
                    <div class="document-tabs">

                        <?php foreach ($documents as $document): ?>

                            <button
                                type="button"
                                class="document-tab <?= $document["active"] ? 'active' : '' ?>"
                                data-document="<?= e($document["number"]) ?>">

                                <i class="fa-solid <?= e($document["icon"]) ?>"></i>

                                <span>
                                    <?= e($document["number"]) ?>.
                                    <?= e($document["name"]) ?>
                                    <small><?= e($document["subtitle"]) ?></small>
                                </span>

                            </button>

                        <?php endforeach; ?>

                    </div>


                    <!-- DOCUMENT REVIEW -->
                    <section class="content-card document-review">

                        <div class="section-heading">
                            <h2>Pemeriksaan Berkas: e-KTP Asli</h2>

                            <span class="clarity-badge">
                                Tampak Depan Jelas
                            </span>

                            <div class="document-tools">
                                <button type="button" title="Perbesar">
                                    <i class="fa-solid fa-magnifying-glass-plus"></i>
                                </button>

                                <button type="button" title="Putar">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>

                                <button type="button" title="Unduh">
                                    <i class="fa-solid fa-download"></i>
                                </button>
                            </div>
                        </div>

                        <div class="document-preview">

                            <div class="ktp-placeholder">
                                <div class="ktp-header">
                                    REPUBLIK INDONESIA
                                    <br>
                                    PROVINSI JAWA TIMUR
                                    <br>
                                    KOTA SURABAYA
                                </div>

                                <div class="ktp-body">
                                    <div class="ktp-photo">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div class="ktp-data">
                                        <strong>HENDRA GUNAWAN</strong>
                                        <span>NIK: 3578012304890001</span>
                                        <span>Surabaya, 12-04-1989</span>
                                        <span>Laki-laki</span>
                                        <span>WNI</span>
                                    </div>
                                </div>

                                <div class="ktp-watermark">
                                    VOLTARA VERIFIED COPY
                                </div>
                            </div>

                            <div class="ocr-results">

                                <div class="ocr-heading">
                                    <strong>OCR RECOGNITION STATUS</strong>
                                    <span>Confidence 99%</span>
                                </div>

                                <div class="ocr-item">
                                    <small>NIK TERBACA</small>
                                    <strong>3578012304890001</strong>
                                </div>

                                <div class="ocr-item">
                                    <small>NAMA SESUAI KTP</small>
                                    <strong>HENDRA GUNAWAN</strong>
                                </div>

                                <div class="ocr-item">
                                    <small>TGL LAHIR / USIA</small>
                                    <strong>Surabaya, 12-04-1989 (35 Tahun)</strong>
                                </div>

                            </div>

                        </div>

                    </section>


                    <!-- AI VALIDATION -->
                    <section class="content-card validation-card">

                        <div class="validation-heading">
                            <h2>Validasi AI & Input Driver</h2>
                            <span>Semua 7 Entri Lolos Pemeriksaan Awal</span>
                        </div>

                        <div class="validation-table-wrapper">

                            <table class="validation-table">

                                <thead>
                                    <tr>
                                        <th>BIDANG VERIFIKASI</th>
                                        <th>DATA HASIL OCR AI</th>
                                        <th>INPUT FORMULIR MITRA</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($verificationData as $item): ?>

                                        <tr>
                                            <td>
                                                <strong><?= e($item["field"]) ?></strong>
                                            </td>

                                            <td>
                                                <span class="ocr-value">
                                                    <?= e($item["ocr"]) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= e($item["input"]) ?>
                                            </td>

                                            <td>
                                                <span class="validation-status <?= e($item["type"]) ?>">
                                                    <i class="fa-solid fa-check"></i>
                                                    <?= e($item["status"]) ?>
                                                </span>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    </section>


                    <!-- INTERNAL NOTE -->
                    <section class="internal-note-section">

                        <div class="note-heading">
                            <h3>
                                <i class="fa-regular fa-message"></i>
                                Catatan Internal Admin (Ops Team)
                            </h3>

                            <span>Tersimpan dalam log audit driver</span>
                        </div>

                        <textarea
                            id="internalNote"
                            class="internal-note"
                            placeholder="Tambahkan catatan internal admin..."
                        ><?= e($internalNote) ?></textarea>

                        <div class="note-footer">
                            <span>
                                Terakhir disunting oleh Firandita Yunia R. (Super Admin)
                            </span>

                            <button type="button" id="saveNoteBtn">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Catatan
                            </button>
                        </div>

                    </section>

                </div>


                <!-- RIGHT COLUMN -->
                <aside class="detail-right">

                    <!-- APPLICANT PROFILE -->
                    <section class="content-card applicant-card">

                        <div class="right-card-heading">
                            <h2>Profil Pemohon</h2>
                            <span>0% Komisi Tetap</span>
                        </div>

                        <div class="applicant-info">

                            <div class="info-icon">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>

                            <div>
                                <small>WHATSAPP TERDAFTAR</small>
                                <strong><?= e($driver["whatsapp"]) ?></strong>
                                <a href="https://wa.me/<?= e(preg_replace('/\D/', '', $driver["whatsapp"])) ?>" target="_blank">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    Buka Chat WhatsApp
                                </a>
                            </div>

                        </div>

                        <div class="applicant-info">

                            <div class="info-icon">
                                <i class="fa-regular fa-envelope"></i>
                            </div>

                            <div>
                                <small>ALAMAT EMAIL</small>
                                <strong><?= e($driver["email"]) ?></strong>
                            </div>

                        </div>

                        <div class="applicant-info">

                            <div class="info-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <div>
                                <small>SISTEM PEMBAYARAN</small>
                                <strong><?= e($driver["payment"]) ?></strong>
                                <p>Tidak ada potongan komisi atau escrow dompet digital.</p>
                            </div>

                        </div>

                        <div class="applicant-info">

                            <div class="info-icon">
                                <i class="fa-solid fa-house"></i>
                            </div>

                            <div>
                                <small>DOMISILI PANGKALAN</small>
                                <strong><?= e($driver["base"]) ?></strong>
                            </div>

                        </div>

                    </section>


                    <!-- REQUIREMENTS -->
                    <section class="content-card requirement-card">

                        <div class="right-card-heading">
                            <h2>Syarat Kemitraan</h2>
                            <span>4 / 4 Lolos</span>
                        </div>

                        <?php foreach ($requirements as $requirement): ?>

                            <div class="requirement-item">

                                <div class="requirement-check">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <div>
                                    <strong><?= e($requirement["title"]) ?></strong>
                                    <p><?= e($requirement["description"]) ?></p>
                                </div>

                            </div>

                        <?php endforeach; ?>

                    </section>


            

                </aside>

            </div>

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


<!-- TOAST NOTIFICATION -->
<div class="toast" id="toast"></div>


<!-- JAVASCRIPT -->
<script src="<?= htmlspecialchars($base) ?>/public/js/admin/detail-profile.js"></script>

</body>
</html>

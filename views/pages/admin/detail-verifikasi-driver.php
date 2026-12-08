
<?php
// ======================================================
// VOLTARA - DETAIL VERIFIKASI DRIVER
// DATA SEMENTARA SAMA DENGAN VERIFIKASI DRIVER
// ======================================================

$drivers = [
    [
        "04/18", "HG", "Hendra Gunawan", "0812-3498-1120",
        "Toyota Innova Zenix EV", "B 1024 EV",
        ["KTP", "SIM A", "STNK EV", "Biometrik"],
        "98.4%", "Cocok Sempurna", "pending"
    ],
    [
        "05/18", "RP", "Rizky Pratama", "0857-1129-4401",
        "BYD M6 Electric", "L 1882 EV",
        ["KTP", "Cek SIM", "STNK EV"],
        "89.2%", "Cek SIM Manual", "revision"
    ],
    [
        "06/18", "SA", "Siti Aminah", "0813-8820-9943",
        "Hyundai Ioniq 5", "W 1402 EV",
        ["KTP", "SIM A", "STNK EV", "Surat Sewa"],
        "97.6%", "Valid Sesuai", "pending"
    ],
    [
        "07/18", "BS", "Budi Santoso", "0811-9234-8812",
        "Wuling Binguo EV", "L 1904 EV",
        ["KTP", "SIM A", "STNK EV"],
        "95.8%", "Siap Terbit Akun", "pending"
    ],
    [
        "08/18", "AW", "Agus Wijaya", "0852-7711-2309",
        "BYD Seal Electric", "L 1102 EV",
        ["KTP Buram", "SIM A", "STNK EV"],
        "78.4%", "NIK Tidak Terbaca", "revision"
    ],
    [
        "09/18", "FS", "Farhan Syahputra", "0819-3324-5510",
        "Hyundai Kona Electric", "W 1650 EV",
        ["KTP", "SIM A", "STNK EV"],
        "96.2%", "Cocok Akurat", "pending"
    ],
    [
        "10/18", "DW", "Dimas Wahyu", "0878-4450-9911",
        "Chery Omoda E5", "B 2045 EV",
        ["KTP", "SIM A", "STNK Proses"],
        "82.0%", "Cek STNK Fisik", "pending"
    ],
    [
        "11/18", "NA", "Nadia Putri", "0821-7788-1122",
        "BYD Dolphin", "L 1980 EV",
        ["KTP", "SIM A", "STNK EV"],
        "99.1%", "Cocok Sempurna", "approved"
    ],
    [
        "12/18", "AR", "Andi Ramadhan", "0812-7788-3344",
        "Wuling Air EV", "L 1770 EV",
        ["KTP", "SIM A", "STNK EV"],
        "91.5%", "Valid Sesuai", "rejected"
    ],
    [
        "13/18", "DP", "Dewi Permata", "0856-7788-1122",
        "Hyundai Kona", "W 1772 EV",
        ["KTP", "SIM A", "STNK EV"],
        "97.2%", "Cocok Akurat", "pending"
    ]
];

// Fungsi keamanan output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Label status
function statusLabel($status) {
    $labels = [
        'pending'  => 'Menunggu Persetujuan Admin',
        'revision' => 'Perlu Revisi Berkas',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak'
    ];

    return $labels[$status] ?? 'Menunggu Persetujuan Admin';
}

// Ambil ID antrean dari URL
$id = $_GET['id'] ?? '';

// Cari driver berdasarkan ID
$currentIndex = null;
$driver = null;

foreach ($drivers as $index => $item) {
    if ($item[0] === $id) {
        $currentIndex = $index;
        $driver = $item;
        break;
    }
}

// Jika ID tidak ditemukan
if (!$driver) {
    http_response_code(404);
    exit('Data driver tidak ditemukan.');
}

// Driver berikutnya dan sebelumnya
$nextDriver = $drivers[$currentIndex + 1] ?? null;
$previousDriver = $drivers[$currentIndex - 1] ?? null;

// Ambil data driver
$name = $driver[2];
$initials = $driver[1];
$phone = $driver[3];
$vehicle = $driver[4];
$plate = $driver[5];
$documents = $driver[6];
$ocrScore = $driver[7];
$ocrResult = $driver[8];
$status = $driver[9];

// Class status
$statusClass = [
    'pending' => 'pending',
    'revision' => 'revision',
    'approved' => 'approved',
    'rejected' => 'rejected'
][$status] ?? 'pending';

// Hitung skor OCR
$score = (float) str_replace('%', '', $ocrScore);

// Data tambahan sementara
$additionalData = [
    'nik' => null,
    'birth_date' => null,
    'email' => null,
    'address' => null,
    'sim_expiry' => null,
    'registration_date' => null
];

// Periksa dokumen
$hasKtp = false;
$hasSim = false;
$hasStnk = false;
$hasPhoto = false;

foreach ($documents as $document) {
    $doc = strtolower($document);

    if (strpos($doc, 'ktp') !== false) {
        $hasKtp = true;
    }

    if (strpos($doc, 'sim') !== false) {
        $hasSim = true;
    }

    if (strpos($doc, 'stnk') !== false) {
        $hasStnk = true;
    }

    if (
        strpos($doc, 'foto') !== false ||
        strpos($doc, 'biometrik') !== false
    ) {
        $hasPhoto = true;
    }
}

// Menampilkan data tambahan
function availableValue($value) {
    return ($value !== null && $value !== '')
        ? e($value)
        : 'Belum tersedia';
}
?>



<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>VOLTARA | Detail Verifikasi Driver</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<link rel="stylesheet"
      href="/public/css/admin/verifikasi-driver.css">

<style>

:root {
    --detail-green: #003f2e;
    --detail-lime: #d2ef55;
    --detail-bg: #f2faf3;
}

.detail-page {
    max-width: 1500px;
    width: 100%;
    margin: auto;
    padding: 25px 26px;
}

.detail-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 14px;
    background: #e9f1e9;
    border-radius: 10px;
    color: var(--detail-green);
    font-weight: 800;
    text-decoration: none;
    font-size: 11px;
}

.detail-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.detail-actions button {
    min-height: 36px;
    padding: 0 13px;
    border: 0;
    border-radius: 9px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.request-revision {
    background: #fff0df;
    color: #98600b;
}

.reject-driver {
    background: #ffe2e2;
    color: #ae2525;
}

.approve-driver {
    background: var(--detail-green);
    color: white;
}

.detail-actions button:hover {
    filter: brightness(.96);
}

.driver-summary {
    background: white;
    border-radius: 17px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 19px;
    border: 1px solid #edf1ed;
}

.driver-summary-left {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.driver-avatar {
    width: 54px;
    height: 54px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 13px;
    background: var(--detail-green);
    color: white;
    font-size: 18px;
    font-weight: 800;
}

.driver-summary h1 {
    margin: 0;
    font-size: 23px;
    color: var(--detail-green);
    letter-spacing: -.7px;
}

.summary-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 7px 14px;
    margin-top: 9px;
    font-size: 10px;
    color: #68736b;
}

.summary-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.ev-label {
    display: inline-block;
    background: #d9f46d;
    color: #334d17;
    border-radius: 20px;
    padding: 4px 8px;
    font-size: 9px;
    font-weight: 800;
    vertical-align: middle;
}

.status-label {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 9px;
    font-weight: 800;
}

.status-label.pending {
    background: #fff1c8;
    color: #92630d;
}

.status-label.revision {
    background: #ffe0e0;
    color: #ae2424;
}

.status-label.approved {
    background: #d7f3df;
    color: #145638;
}

.status-label.rejected {
    background: #ffe0e0;
    color: #ae2424;
}

.ocr-summary {
    min-width: 150px;
    padding: 13px 17px;
    background: #edf6ed;
    border-radius: 12px;
    text-align: center;
}

.ocr-summary small {
    display: block;
    color: #66736a;
    font-size: 9px;
    font-weight: 800;
}

.ocr-summary strong {
    display: block;
    color: var(--detail-green);
    font-size: 25px;
    margin-top: 3px;
}

.ocr-summary span {
    color: #376148;
    font-size: 11px;
    font-weight: 800;
}

.detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(250px, .9fr);
    gap: 18px;
    align-items: start;
}

.detail-main,
.detail-sidebar {
    display: grid;
    gap: 16px;
    min-width: 0;
}

.detail-card {
    background: white;
    border-radius: 16px;
    padding: 18px;
    border: 1px solid #edf1ed;
    box-shadow: 0 2px 12px rgba(20,55,39,.035);
}

.detail-card h2 {
    margin: 0;
    color: var(--detail-green);
    font-size: 16px;
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.clear-label {
    background: #e3f3e8;
    color: #28583d;
    border-radius: 20px;
    padding: 5px 9px;
    font-size: 9px;
    font-weight: 800;
}

.document-tabs {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 7px;
    margin-bottom: 15px;
}

.document-tab {
    min-height: 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 7px;
    border: 0;
    border-radius: 10px;
    background: #eff5ef;
    color: #536057;
    font-size: 10px;
    font-family: inherit;
    font-weight: 800;
    cursor: pointer;
}

.document-tab.active {
    background: var(--detail-green);
    color: white;
}

.document-tab:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.document-viewer {
    display: grid;
    grid-template-columns: minmax(0,1fr) minmax(0,1fr);
    gap: 16px;
    background: #e9eeea;
    border-radius: 14px;
    padding: 14px;
}

.document-preview {
    min-height: 235px;
    background: white;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
    color: #87928a;
}

.document-preview i {
    font-size: 45px;
    color: #8fa497;
    margin-bottom: 13px;
}

.document-preview strong {
    font-size: 12px;
    color: var(--detail-green);
}

.document-preview p {
    font-size: 10px;
    line-height: 1.6;
}

.ocr-data {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.ocr-data-card {
    background: white;
    padding: 12px;
    border-radius: 9px;
}

.ocr-data-card small {
    display: block;
    color: #818b84;
    font-size: 9px;
    font-weight: 800;
    margin-bottom: 6px;
}

.ocr-data-card strong {
    display: block;
    color: var(--detail-green);
    font-size: 12px;
    overflow-wrap: anywhere;
}

.ocr-data-card p {
    margin: 0;
    color: #37433b;
    font-size: 11px;
}

.document-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid #eef1ee;
    padding: 10px 0;
    font-size: 11px;
}

.document-item:last-child {
    border-bottom: 0;
}

.document-item strong {
    color: #35433a;
}

.document-state {
    padding: 5px 8px;
    background: #e7f3e9;
    color: #285b3b;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.document-state.warning {
    background: #fff0d3;
    color: #956400;
}

.document-state.danger {
    background: #ffe0e0;
    color: #a92b2b;
}

.validation-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    min-width: 450px;
}

.validation-table th {
    text-align: left;
    padding: 10px;
    background: #eaf2e9;
    color: #59665d;
    font-size: 9px;
    text-transform: uppercase;
}

.validation-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #edf1ed;
    font-size: 10px;
    vertical-align: top;
}

.validation-table td:first-child {
    font-weight: 700;
}

.validation-table td:nth-child(2) {
    color: var(--detail-green);
    font-weight: 800;
}

.match-status {
    display: inline-block;
    padding: 5px 8px;
    background: #e3f36c;
    color: #4d5c0c;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.table-responsive {
    overflow-x: auto;
}

.internal-note {
    width: 100%;
    min-height: 95px;
    border: 1px solid #e5eee5;
    background: #eff7ef;
    border-radius: 10px;
    padding: 12px;
    font: 11px/1.7 "DM Sans",sans-serif;
    resize: vertical;
    outline-color: #9ac34b;
}

.note-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    font-size: 9px;
    color: #78827b;
}

.save-note {
    border: 0;
    background: none;
    color: var(--detail-green);
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.profile-item {
    padding: 12px;
    margin-bottom: 9px;
    border-radius: 10px;
    background: #eff6ef;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.profile-item:last-child {
    margin-bottom: 0;
}

.profile-item i {
    color: var(--detail-green);
    font-size: 14px;
    margin-top: 3px;
}

.profile-item small {
    display: block;
    font-size: 9px;
    font-weight: 800;
    color: #707b73;
    margin-bottom: 4px;
}

.profile-item strong {
    display: block;
    color: #26352c;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.requirement {
    padding: 12px 10px;
    background: #f1f7f1;
    border-radius: 10px;
    display: flex;
    gap: 10px;
    margin-bottom: 9px;
}

.requirement i {
    color: #17603d;
    margin-top: 2px;
}

.requirement strong {
    display: block;
    color: #29372e;
    font-size: 10px;
}

.requirement small {
    display: block;
    color: #69746d;
    font-size: 9px;
    line-height: 1.5;
    margin-top: 4px;
}

.next-driver {
    background: var(--detail-green);
    color: white;
    border-radius: 15px;
    padding: 18px;
}

.next-driver small {
    font-size: 9px;
    color: #d2ef55;
    font-weight: 800;
}

.next-driver h3 {
    font-size: 14px;
    margin: 12px 0 5px;
}

.next-driver p {
    color: #c7e2d0;
    font-size: 10px;
    margin: 0;
}

.next-driver a {
    display: block;
    text-align: center;
    text-decoration: none;
    margin-top: 16px;
    padding: 11px;
    background: var(--detail-lime);
    color: var(--detail-green);
    border-radius: 9px;
    font-size: 10px;
    font-weight: 800;
}

.detail-footer {
    margin-top: 20px;
}

.detail-toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    padding: 13px 18px;
    border-radius: 10px;
    background: var(--detail-green);
    color: white;
    font-size: 11px;
    z-index: 999;
    display: none;
}

.detail-toast.show {
    display: block;
}

@media(max-width:1050px) {
    .detail-layout {
        grid-template-columns: 1fr;
    }

    .detail-sidebar {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .next-driver {
        grid-column: 1/-1;
    }
}

@media(max-width:650px) {
    .detail-page {
        padding: 16px 12px;
    }

    .driver-summary {
        align-items: flex-start;
        flex-direction: column;
    }

    .driver-summary h1 {
        font-size: 19px;
    }

    .ocr-summary {
        width: 100%;
    }

    .detail-actions {
        width: 100%;
    }

    .detail-actions button {
        flex: 1;
    }

    .document-tabs {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .document-viewer {
        grid-template-columns: 1fr;
    }

    .detail-sidebar {
        grid-template-columns: 1fr;
    }

    .note-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}

</style>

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

            <a class="nav-link" href="beranda.php">
                <i class="fa-solid fa-border-all"></i>
                Ringkasan
            </a>

            <a class="nav-link active" href="verifikasi-driver.php">
                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver
                <b class="count">18</b>
            </a>

            <a class="nav-link" href="daftar-driver.php">
                <i class="fa-solid fa-users"></i>
                Daftar Driver
            </a>

            <a class="nav-link" href="keuangan.php">
                <i class="fa-solid fa-money-bill-transfer"></i>
                Keuangan & Kas Tunai
            </a>

            <a class="nav-link" href="pengaturan.php">
                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem
            </a>

        </nav>

        <button class="logout" onclick="history.back()">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar Sistem
        </button>

    </aside>


    <!-- MAIN -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <button class="mobile-menu" id="menuBtn">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"
                       placeholder="Cari driver, ID trip, atau plat EV...">

            </div>

            <div class="top-actions">

                <button class="icon-button notification">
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


        <!-- DETAIL PAGE -->

        <section class="detail-page">

            <!-- TOOLBAR -->

            <div class="detail-toolbar">

                <a href="verifikasi-driver.php"
                   class="back-btn">

                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Antrean

                </a>

                <div class="detail-actions">

                    <button class="request-revision"
                            data-action="revision">

                        <i class="fa-solid fa-rotate"></i>
                        Minta Revisi

                    </button>

                    <button class="reject-driver"
                            data-action="rejected">

                        <i class="fa-solid fa-circle-xmark"></i>
                        Tolak Pengajuan

                    </button>

                    <button class="approve-driver"
                            data-action="approved">

                        <i class="fa-solid fa-circle-check"></i>
                        Setujui & Aktifkan Akun Driver

                    </button>

                </div>

            </div>


            <!-- DRIVER SUMMARY -->

            <section class="driver-summary">

                <div class="driver-summary-left">

                    <div class="driver-avatar">
                        <?= e($initials) ?>
                    </div>

                    <div>

                        <h1>
                            <?= e($name) ?>

                            <span class="ev-label">
                                VOLTARA CAR (EV)
                            </span>
                        </h1>

                        <div class="summary-meta">

                            <span>
                                <i class="fa-regular fa-clock"></i>
                                Antrean <?= e($driver[0]) ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-car"></i>
                                <?= e($vehicle) ?>
                            </span>

                            <span>
                                <i class="fa-solid fa-id-card"></i>
                                Plat <?= e($plate) ?>
                            </span>

                            <span>
                                <span class="status-label <?= e($statusClass) ?>">
                                    <?= e(statusLabel($status)) ?>
                                </span>
                            </span>

                        </div>

                    </div>

                </div>

                <div class="ocr-summary">

                    <small>SKOR KESESUAIAN OCR</small>

                    <strong><?= e($ocrScore) ?></strong>

                    <span>
                        <?= $score >= 95 ? 'Sesuai' : 'Perlu Pemeriksaan' ?>
                    </span>

                </div>

            </section>


            <!-- CONTENT GRID -->

            <div class="detail-layout">


                <!-- LEFT CONTENT -->

                <div class="detail-main">


                    <!-- DOCUMENT CHECK -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>
                                Pemeriksaan Berkas: e-KTP Asli
                            </h2>

                            <span class="clear-label">
                                <?= $hasKtp ? 'Dokumen Terdaftar' : 'Dokumen Belum Tersedia' ?>
                            </span>

                        </div>


                        <!-- DOCUMENT TABS -->

                        <div class="document-tabs">

                            <button class="document-tab active"
                                    data-document="ktp"
                                    <?= !$hasKtp ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-id-card"></i>
                                1. KTP

                            </button>

                            <button class="document-tab"
                                    data-document="sim"
                                    <?= !$hasSim ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-car"></i>
                                2. SIM A

                            </button>

                            <button class="document-tab"
                                    data-document="stnk"
                                    <?= !$hasStnk ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-car-side"></i>
                                3. STNK EV

                            </button>

                            <button class="document-tab"
                                    data-document="foto"
                                    <?= !$hasPhoto ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-camera"></i>
                                4. Foto Profil

                            </button>

                        </div>


                        <!-- DOCUMENT VIEWER -->

                            <div class="document-viewer">

                                <div class="document-preview" id="documentPreview">

    <?php if (!empty($cvFile) && file_exists($cvFile)): ?>

        <iframe
            src="<?= htmlspecialchars($cvFile) ?>"
            width="100%"
            height="600px"
            style="border: none; border-radius: 8px;"
            title="Preview Dokumen CV">
        </iframe>

    <?php else: ?>

        <i class="fa-regular fa-file-pdf"></i>

        <strong>Preview Dokumen</strong>

        <p>File belum tersedia.</p>

    <?php endif; ?>

</div>


                            <!-- OCR DATA -->

                            <div class="ocr-data">

                                <div class="ocr-data-card">

                                    <small>OCR RECOGNITION STATUS</small>

                                    <strong>
                                        <?= $score >= 95 ? 'Confidence Tinggi' : 'Perlu Pemeriksaan' ?>
                                    </strong>

                                </div>

                                <div class="ocr-data-card">

                                    <small>NOMOR INDUK KEPENDUDUKAN</small>

                                    <strong>
                                        <?= availableValue($additionalData['nik']) ?>
                                    </strong>

                                </div>

                                <div class="ocr-data-card">

                                    <small>NAMA SESUAI KTP</small>

                                    <strong>
                                        <?= e($name) ?>
                                    </strong>

                                </div>

                                <div class="ocr-data-card">

                                    <small>TANGGAL LAHIR / USIA</small>

                                    <strong>
                                        <?= availableValue($additionalData['birth_date']) ?>
                                    </strong>

                                </div>

                                <div class="ocr-data-card">

                                    <small>HASIL PEMERIKSAAN AI</small>

                                    <strong>
                                        <?= e($ocrResult) ?>
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </section>


                    <!-- DOCUMENT COMPLETENESS -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>
                                Kelengkapan Dokumen Driver
                            </h2>

                            <span class="clear-label">
                                <?= count($documents) ?> Dokumen Terdaftar
                            </span>

                        </div>

                        <?php foreach ($documents as $document): ?>

                            <?php

                            $docLower = strtolower($document);

                            $bad = strpos($docLower, 'buram') !== false;

                            $warning =
                                strpos($docLower, 'cek') !== false ||
                                strpos($docLower, 'proses') !== false ||
                                strpos($docLower, 'sewa') !== false;

                            ?>

                            <div class="document-item">

                                <strong>
                                    <i class="fa-regular fa-file-lines"></i>
                                    <?= e($document) ?>
                                </strong>

                                <span class="document-state <?= $bad ? 'danger' : ($warning ? 'warning' : '') ?>">

                                    <?= $bad ? 'Tidak Jelas' : ($warning ? 'Perlu Pemeriksaan' : 'Terdaftar') ?>

                                </span>

                            </div>

                        <?php endforeach; ?>

                    </section>


                    <!-- AI VALIDATION -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>
                                Validasi AI & Input Driver
                            </h2>

                            <span class="clear-label">
                                Hasil pemeriksaan awal
                            </span>

                        </div>

                        <div class="table-responsive">

                            <table class="validation-table">

                                <thead>

                                    <tr>
                                        <th>Bidang Verifikasi</th>
                                        <th>Data Hasil OCR AI</th>
                                        <th>Input Formulir Mitra</th>
                                        <th>Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>

                                        <td>Nama Lengkap Pemohon</td>

                                        <td>
                                            <?= e($name) ?>
                                        </td>

                                        <td>
                                            <?= e($name) ?>
                                        </td>

                                        <td>
                                            <span class="match-status">
                                                <i class="fa-solid fa-check"></i>
                                                Sesuai
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>Nomor Plat Kendaraan EV</td>

                                        <td>
                                            <?= e($plate) ?>
                                        </td>

                                        <td>
                                            <?= e($plate) ?>
                                        </td>

                                        <td>
                                            <span class="match-status">
                                                <i class="fa-solid fa-check"></i>
                                                Sesuai
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>Spesifikasi Armada Listrik</td>

                                        <td>
                                            <?= e($vehicle) ?>
                                        </td>

                                        <td>
                                            <?= e($vehicle) ?>
                                        </td>

                                        <td>
                                            <span class="match-status">
                                                <i class="fa-solid fa-check"></i>
                                                Terdaftar
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>Nomor Handphone</td>

                                        <td>
                                            <?= e($phone) ?>
                                        </td>

                                        <td>
                                            <?= e($phone) ?>
                                        </td>

                                        <td>
                                            <span class="match-status">
                                                <i class="fa-solid fa-check"></i>
                                                Sesuai
                                            </span>
                                        </td>

                                    </tr>

                                    <tr>

                                        <td>Skor OCR AI</td>

                                        <td colspan="2">
                                            <?= e($ocrScore) ?> - <?= e($ocrResult) ?>
                                        </td>

                                        <td>
                                            <span class="match-status">
                                                <?= $score >= 95 ? 'Tinggi' : 'Periksa' ?>
                                            </span>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>


                    <!-- ADMIN NOTE -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>
                                <i class="fa-regular fa-comment-dots"></i>
                                Catatan Internal Admin (Ops Team)
                            </h2>

                        </div>

                        <textarea class="internal-note"
                                  id="adminNote"
                                  placeholder="Masukkan catatan pemeriksaan driver..."></textarea>

                        <div class="note-footer">

                            <span>
                                Catatan pemeriksaan internal
                            </span>

                            <button type="button"
                                    class="save-note"
                                    id="saveNote">

                                <i class="fa-solid fa-floppy-disk"></i>
                                Simpan Catatan

                            </button>

                        </div>

                    </section>


                </div>


                <!-- RIGHT SIDEBAR -->

                <aside class="detail-sidebar">


                    <!-- PROFILE -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>Profil Pemohon</h2>

                            <span class="clear-label">
                                VOLTARA EV
                            </span>

                        </div>


                        <div class="profile-item">

                            <i class="fa-solid fa-phone"></i>

                            <div>

                                <small>WHATSAPP TERDAFTAR</small>

                                <strong><?= e($phone) ?></strong>

                            </div>

                        </div>


                        <div class="profile-item">

                            <i class="fa-regular fa-envelope"></i>

                            <div>

                                <small>ALAMAT EMAIL</small>

                                <strong>
                                    <?= availableValue($additionalData['email']) ?>
                                </strong>

                            </div>

                        </div>


                        <div class="profile-item">

                            <i class="fa-solid fa-car"></i>

                            <div>

                                <small>ARMADA KENDARAAN</small>

                                <strong><?= e($vehicle) ?></strong>

                            </div>

                        </div>


                        <div class="profile-item">

                            <i class="fa-solid fa-location-dot"></i>

                            <div>

                                <small>DOMISILI</small>

                                <strong>
                                    <?= availableValue($additionalData['address']) ?>
                                </strong>

                            </div>

                        </div>

                    </section>


                    <!-- REQUIREMENTS -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>Syarat Kemitraan</h2>

                            <span class="clear-label">
                                <?= count($documents) ?> Dokumen
                            </span>

                        </div>


                        <div class="requirement">

                            <i class="fa-solid fa-circle-check"></i>

                            <div>

                                <strong>Identitas Driver</strong>

                                <small>
                                    <?= $hasKtp ? 'Dokumen KTP terdaftar.' : 'Dokumen KTP belum tersedia.' ?>
                                </small>

                            </div>

                        </div>


                        <div class="requirement">

                            <i class="fa-solid fa-circle-check"></i>

                            <div>

                                <strong>SIM A Umum</strong>

                                <small>
                                    <?= $hasSim ? 'Dokumen SIM tercatat.' : 'Dokumen SIM belum tersedia.' ?>
                                </small>

                            </div>

                        </div>


                        <div class="requirement">

                            <i class="fa-solid fa-circle-check"></i>

                            <div>

                                <strong>STNK Kendaraan EV</strong>

                                <small>
                                    <?= $hasStnk ? 'Dokumen STNK tercatat.' : 'Dokumen STNK belum tersedia.' ?>
                                </small>

                            </div>

                        </div>


                        <div class="requirement">

                            <i class="fa-solid fa-circle-check"></i>

                            <div>

                                <strong>Foto Profil / Biometrik</strong>

                                <small>
                                    <?= $hasPhoto ? 'Dokumen foto atau biometrik tercatat.' : 'Data foto belum tersedia.' ?>
                                </small>

                            </div>

                        </div>

                    </section>


                    <!-- NEXT DRIVER -->

                    <section class="next-driver">

                        <small>
                            ANTREAN BERIKUTNYA
                        </small>

                        <?php if ($nextDriver): ?>

                            <h3>
                                <?= e($nextDriver[2]) ?>
                            </h3>

                            <p>
                                <?= e($nextDriver[4]) ?>
                                • <?= e($nextDriver[5]) ?>
                            </p>

                            <p>
                                Antrean <?= e($nextDriver[0]) ?>
                            </p>

                            <a href="detail-verifikasi-driver.php?id=<?= urlencode($nextDriver[0]) ?>">

                                Tinjau Pendaftar Berikutnya
                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        <?php else: ?>

                            <h3>Tidak Ada Antrean Berikutnya</h3>

                            <p>Semua data yang tersedia sudah ditinjau.</p>

                            <a href="verifikasi-driver.php">
                                Kembali ke Antrean
                            </a>

                        <?php endif; ?>

                    </section>


                </aside>

            </div>

        </section>


        <!-- FOOTER -->

        <footer class="footer detail-footer">

            <div>

                <strong class="footer-brand">
                    VOLTARA
                    <span>CLEAN JALANNYA</span>
                </strong>

                <p>
                    Kemitraan adil 100% listrik dengan kepastian
                    penghasilan tanpa potongan komisi tersembunyi.
                </p>

            </div>

            <strong class="footer-promise">
                JAMINAN KEMITRAAN ADIL &
                <br>
                TRANSPARAN
            </strong>

            <span class="copyright">
                © 2024 VOLTARA Clean Mobility.
                <br>
                All rights reserved.
            </span>

        </footer>

    </main>

</div>


<div class="detail-toast" id="detailToast"></div>


<script>

// ================================================
// DOCUMENT TABS
// ================================================

const documentTabs = document.querySelectorAll('.document-tab');

const preview = document.getElementById('documentPreview');

const documentNames = {
    ktp: 'e-KTP Asli',
    sim: 'SIM A Umum',
    stnk: 'STNK EV Plat Lis Biru',
    foto: 'Foto Profil & Selfie'
};

documentTabs.forEach(function(tab) {

    tab.addEventListener('click', function() {

        if (this.disabled) return;

        documentTabs.forEach(function(item) {
            item.classList.remove('active');
        });

        this.classList.add('active');

        const type = this.dataset.document;

        preview.innerHTML = `
            <i class="fa-regular fa-image"></i>
            <strong>${documentNames[type]}</strong>
            <p>
                File ${documentNames[type]} belum tersedia.
                Hubungkan dengan data upload dokumen driver
                untuk menampilkan gambar sebenarnya.
            </p>
        `;

    });

});


// ================================================
// TOAST
// ================================================

function showDetailToast(message) {

    const toast = document.getElementById('detailToast');

    toast.textContent = message;
    toast.classList.add('show');

    setTimeout(function() {
        toast.classList.remove('show');
    }, 2800);

}


// ================================================
// SIMULASI AKSI VERIFIKASI
// ================================================

document.querySelectorAll('[data-action]').forEach(function(button) {

    button.addEventListener('click', function() {

        const action = this.dataset.action;

        const messages = {
            revision: 'Permintaan revisi dipilih.',
            rejected: 'Pengajuan ditolak.',
            approved: 'Driver disetujui.'
        };

        if (!confirm('Lanjutkan tindakan ini?')) {
            return;
        }

        showDetailToast(
            messages[action] +
            ' Hubungkan dengan proses penyimpanan PHP/database.'
        );

    });

});


// ================================================
// SIMPAN CATATAN (SIMULASI)
// ================================================

document.getElementById('saveNote').addEventListener('click', function() {

    const note = document.getElementById('adminNote').value.trim();

    if (!note) {
        showDetailToast('Catatan tidak boleh kosong.');
        return;
    }

    showDetailToast('Catatan siap disimpan ke database.');

});


// ================================================
// MOBILE SIDEBAR
// ================================================

const menuBtn = document.getElementById('menuBtn');

const sidebar = document.getElementById('sidebar');

if (menuBtn && sidebar) {

    menuBtn.addEventListener('click', function() {
        sidebar.classList.toggle('open');
    });

}

</script>

</body>
</html>

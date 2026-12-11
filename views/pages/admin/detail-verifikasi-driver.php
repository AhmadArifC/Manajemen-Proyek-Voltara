
<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/admin_controller.php';
$adminUser = requireAdminPage();
$base = BASE_URL;

// ======================================================
// VOLTARA - DETAIL VERIFIKASI DRIVER (DATA REAL DB)
// ======================================================

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusLabel($status) {
    $labels = [
        'pending'  => 'Menunggu Persetujuan Admin',
        'revision' => 'Perlu Revisi Berkas',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak'
    ];

    return $labels[$status] ?? 'Menunggu Persetujuan Admin';
}

function availableValue($value) {
    return ($value !== null && $value !== '')
        ? e($value)
        : 'Belum tersedia';
}

$idDrivers = (int) ($_GET['id'] ?? 0);
if ($idDrivers <= 0) {
    $all = adminAllDriversForVerification();
    $idDrivers = !empty($all) ? (int) $all[0]['id_drivers'] : 0;
}

$driverData = $idDrivers > 0 ? adminDriverDetail($idDrivers) : null;
if (!$driverData) {
    http_response_code(404);
    exit('Data driver tidak ditemukan.');
}

$name     = $driverData['nama'] ?: '(Tanpa Nama)';
$words    = preg_split('/\s+/', trim($name));
$initials = count($words) >= 2
    ? strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
    : strtoupper(mb_substr($name, 0, 2));

$phone    = $driverData['no_hp'];
$vehicle  = $driverData['merek_tipe'];
$plate    = $driverData['plat_nomor'];
$docsMap  = $driverData['dokumen_map'];
$docsList = $driverData['dokumen'];

$dbStatus = $driverData['status_verifikasi'];
$status   = $dbStatus === 'disetujui' ? 'approved' : ($dbStatus === 'ditolak' ? 'rejected' : 'pending');
$statusClass = $status;

$ktpDoc   = $docsMap['ktp'] ?? null;
$simDoc   = $docsMap['sim'] ?? null;
$stnkDoc  = $docsMap['stnk'] ?? null;
$photoDoc = $docsMap['foto_selfie'] ?? ($docsMap['foto_kendaraan'] ?? null);

$hasKtp   = (bool) $ktpDoc;
$hasSim   = (bool) $simDoc;
$hasStnk  = (bool) $stnkDoc;
$hasPhoto = (bool) $photoDoc;

$nextDriver = $driverData['next_driver'];

$uploadRoot = realpath(config('upload.root'));
$docPayload = [];
$docDefs = [
    'ktp'  => ['doc' => $ktpDoc,   'title' => 'e-KTP Asli'],
    'sim'  => ['doc' => $simDoc,   'title' => 'SIM A Umum'],
    'stnk' => ['doc' => $stnkDoc,  'title' => 'STNK EV Plat Lis Biru'],
    'foto' => ['doc' => $photoDoc, 'title' => 'Foto Profil & Selfie'],
];
foreach ($docDefs as $key => $info) {
    $d = $info['doc'];
    $hasFile = false;
    if ($d && $uploadRoot && !empty($d['file_path'])) {
        $full = realpath($uploadRoot . '/' . $d['file_path']);
        $hasFile = $full && strpos($full, $uploadRoot . DIRECTORY_SEPARATOR) === 0 && is_file($full);
    }
    $docPayload[$key] = [
        'id_driver_dokumen' => $d ? (int) $d['id_driver_dokumen'] : 0,
        'title'             => $info['title'],
        'nomor_dokumen'     => $d['nomor_dokumen'] ?? '',
        'masa_berlaku'      => $d['masa_berlaku'] ?? '',
        'status'            => $d['status'] ?? 'belum',
        'catatan_admin'     => $d['catatan_admin'] ?? '',
        'has_file'          => $hasFile,
        'file_url'          => ($d && $hasFile)
            ? $base . '/api/index.php?r=admin/document-file&id_driver_dokumen=' . (int) $d['id_driver_dokumen']
            : '',
    ];
}

$firstDocKey = 'ktp';
foreach (['ktp', 'sim', 'stnk', 'foto'] as $k) {
    if ($docPayload[$k]['id_driver_dokumen'] > 0) {
        $firstDocKey = $k;
        break;
    }
}
$firstDoc = $docPayload[$firstDocKey];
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
      href="<?= htmlspecialchars($base) ?>/public/css/admin/verifikasi-driver.css">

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

        <button class="logout" type="button" onclick="window.location.href='logout.php'">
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
                        <strong><?= e($adminUser['name'] ?: 'Admin Voltara') ?></strong>
                        <small>Admin Panel</small>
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
                                ID Driver #<?= (int) $driverData['id_drivers'] ?>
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
                                <span class="status-label <?= e($statusClass) ?>" id="driverMainStatusLabel">
                                    <?= e(statusLabel($status)) ?>
                                </span>
                            </span>

                        </div>

                    </div>

                </div>

                <div class="ocr-summary">

                    <small>DOKUMEN WAJIB</small>

                    <strong><?= (int) (($hasKtp ? 1 : 0) + ($hasSim ? 1 : 0) + ($hasStnk ? 1 : 0)) ?> / 3</strong>

                    <span>
                        <?= ($hasKtp && $hasSim && $hasStnk) ? 'Berkas Lengkap' : 'Belum Lengkap' ?>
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

                            <h2 id="docViewerHeading">
                                Pemeriksaan Berkas: <?= e($firstDoc['title']) ?>
                            </h2>

                            <span class="clear-label" id="docViewerStatusBadge">
                                <?= $firstDoc['id_driver_dokumen'] > 0 ? 'Status: ' . e(ucfirst($firstDoc['status'])) : 'Dokumen Belum Tersedia' ?>
                            </span>

                        </div>


                        <!-- DOCUMENT TABS -->

                        <div class="document-tabs">

                            <button class="document-tab <?= $firstDocKey === 'ktp' ? 'active' : '' ?>"
                                    data-document="ktp"
                                    <?= !$hasKtp ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-id-card"></i>
                                1. KTP

                            </button>

                            <button class="document-tab <?= $firstDocKey === 'sim' ? 'active' : '' ?>"
                                    data-document="sim"
                                    <?= !$hasSim ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-car"></i>
                                2. SIM A

                            </button>

                            <button class="document-tab <?= $firstDocKey === 'stnk' ? 'active' : '' ?>"
                                    data-document="stnk"
                                    <?= !$hasStnk ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-car-side"></i>
                                3. STNK EV

                            </button>

                            <button class="document-tab <?= $firstDocKey === 'foto' ? 'active' : '' ?>"
                                    data-document="foto"
                                    <?= !$hasPhoto ? 'disabled' : '' ?>>

                                <i class="fa-solid fa-camera"></i>
                                4. Foto Profil

                            </button>

                        </div>


                        <!-- DOCUMENT VIEWER -->

                            <div class="document-viewer">

                                <div class="document-preview" id="documentPreview">

    <?php if (!empty($firstDoc['file_url'])): ?>

        <img
            src="<?= e($firstDoc['file_url']) ?>"
            alt="Preview <?= e($firstDoc['title']) ?>"
            style="max-width:100%;max-height:360px;object-fit:contain;border-radius:8px;"
        >

    <?php else: ?>

        <i class="fa-regular fa-image"></i>

        <strong><?= e($firstDoc['title']) ?></strong>

        <p><?= $firstDoc['id_driver_dokumen'] > 0 ? 'File gambar fisik belum ada di folder storage.' : 'Driver belum mengunggah dokumen ini.' ?></p>

    <?php endif; ?>

</div>


                            <!-- DETAIL DATA DOKUMEN -->

                            <div class="ocr-data">

                                <div class="ocr-data-card">
                                    <small>NOMOR DOKUMEN / NIK / SIM</small>
                                    <strong id="docFieldNumber"><?= availableValue($firstDoc['nomor_dokumen']) ?></strong>
                                </div>

                                <div class="ocr-data-card">
                                    <small>MASA BERLAKU</small>
                                    <strong id="docFieldExpiry"><?= availableValue($firstDoc['masa_berlaku']) ?></strong>
                                </div>

                                <div class="ocr-data-card">
                                    <small>STATUS VERIFIKASI DOKUMEN</small>
                                    <strong id="docFieldStatus"><?= e(ucfirst($firstDoc['status'])) ?></strong>
                                </div>

                                <div class="ocr-data-card">
                                    <small>CATATAN ADMIN</small>
                                    <p id="docFieldNote"><?= availableValue($firstDoc['catatan_admin']) ?></p>
                                </div>

                                <div class="ocr-data-card" id="docReviewActions" <?= $firstDoc['id_driver_dokumen'] > 0 && $firstDoc['status'] === 'menunggu' ? '' : 'style="display:none;"' ?>>
                                    <small>AKSI DOKUMEN INI</small>
                                    <div class="detail-actions" style="margin-top:6px;">
                                        <button type="button" class="approve-driver" id="btnApproveSingleDoc">
                                            <i class="fa-solid fa-check"></i> Setujui Dokumen
                                        </button>
                                        <button type="button" class="reject-driver" id="btnRejectSingleDoc">
                                            <i class="fa-solid fa-xmark"></i> Tolak Dokumen
                                        </button>
                                    </div>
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
                                <?= count($docsList) ?> Dokumen Terdaftar
                            </span>

                        </div>

                        <?php if (empty($docsList)): ?>
                            <p style="font-size:12px;color:#68736b;">Driver belum mengunggah berkas dokumen.</p>
                        <?php else: ?>
                            <?php foreach ($docsList as $docRow): ?>
                                <?php
                                $bad = $docRow['status'] === 'ditolak';
                                $warning = $docRow['status'] === 'menunggu';
                                ?>
                                <div class="document-item">
                                    <strong>
                                        <i class="fa-regular fa-file-lines"></i>
                                        <?= e(strtoupper($docRow['jenis_dokumen'])) ?>
                                        <?= $docRow['nomor_dokumen'] ? '(' . e($docRow['nomor_dokumen']) . ')' : '' ?>
                                    </strong>

                                    <span class="document-state <?= $bad ? 'danger' : ($warning ? 'warning' : '') ?>">
                                        <?= $bad ? 'Ditolak' : ($warning ? 'Menunggu' : 'Disetujui') ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </section>


                    <!-- AI VALIDATION -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>
                                Ringkasan Data Pendaftaran
                            </h2>

                            <span class="clear-label">
                                Data Database
                            </span>

                        </div>

                        <div class="table-responsive">

                            <table class="validation-table">

                                <thead>

                                    <tr>
                                        <th>Bidang Verifikasi</th>
                                        <th>Data Tercatat</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>
                                        <td>Nama Lengkap Pemohon</td>
                                        <td><?= e($name) ?></td>
                                        <td>Profil Akun</td>
                                        <td><span class="match-status"><i class="fa-solid fa-check"></i> Tercatat</span></td>
                                    </tr>

                                    <tr>
                                        <td>Nomor Plat Kendaraan EV</td>
                                        <td><?= e($plate) ?></td>
                                        <td>STNK / Armada</td>
                                        <td><span class="match-status"><i class="fa-solid fa-check"></i> Tercatat</span></td>
                                    </tr>

                                    <tr>
                                        <td>Spesifikasi Armada Listrik</td>
                                        <td><?= e($vehicle) ?></td>
                                        <td>Kendaraan Driver</td>
                                        <td><span class="match-status"><i class="fa-solid fa-check"></i> Terdaftar</span></td>
                                    </tr>

                                    <tr>
                                        <td>Nomor Handphone</td>
                                        <td><?= e($phone) ?></td>
                                        <td>Terverifikasi OTP</td>
                                        <td><span class="match-status"><i class="fa-solid fa-check"></i> Aktif</span></td>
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
                                    <?= availableValue($driverData['email'] ?? null) ?>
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

                            <i class="fa-solid fa-calendar-check"></i>

                            <div>

                                <small>TERDAFTAR SEJAK</small>

                                <strong>
                                    <?= e(date('d M Y, H:i', strtotime($driverData['user_created_at']))) ?> WIB
                                </strong>

                            </div>

                        </div>

                    </section>


                    <!-- REQUIREMENTS -->

                    <section class="detail-card">

                        <div class="card-heading">

                            <h2>Syarat Kemitraan</h2>

                            <span class="clear-label">
                                <?= count($docsList) ?> Dokumen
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
                                <?= e($nextDriver['nama'] ?: '(Tanpa Nama)') ?>
                            </h3>

                            <p>
                                <?= e($nextDriver['merek_tipe']) ?>
                                • <?= e($nextDriver['plat_nomor']) ?>
                            </p>

                            <p>
                                ID Driver #<?= (int) $nextDriver['id_drivers'] ?>
                            </p>

                            <a href="detail-verifikasi-driver.php?id=<?= (int) $nextDriver['id_drivers'] ?>">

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
// DATA DOKUMEN & KONFIGURASI API
// ================================================

const API = <?= json_encode($base . '/api/index.php', JSON_UNESCAPED_SLASHES) ?>;
const DRIVER_ID = <?= (int) $driverData['id_drivers'] ?>;
const DOC_DATA = <?= json_encode($docPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
let currentDocKey = <?= json_encode($firstDocKey) ?>;

const documentTabs = document.querySelectorAll('.document-tab');
const preview = document.getElementById('documentPreview');
const viewerHeading = document.getElementById('docViewerHeading');
const viewerStatusBadge = document.getElementById('docViewerStatusBadge');
const fieldNumber = document.getElementById('docFieldNumber');
const fieldExpiry = document.getElementById('docFieldExpiry');
const fieldStatus = document.getElementById('docFieldStatus');
const fieldNote = document.getElementById('docFieldNote');
const docReviewActions = document.getElementById('docReviewActions');

function renderDocTab(key) {
    const info = DOC_DATA[key];
    if (!info) return;
    currentDocKey = key;

    if (viewerHeading) viewerHeading.textContent = 'Pemeriksaan Berkas: ' + info.title;
    if (viewerStatusBadge) {
        viewerStatusBadge.textContent = info.id_driver_dokumen > 0
            ? 'Status: ' + info.status.charAt(0).toUpperCase() + info.status.slice(1)
            : 'Dokumen Belum Tersedia';
    }
    if (fieldNumber) fieldNumber.textContent = info.nomor_dokumen || 'Belum tersedia';
    if (fieldExpiry) fieldExpiry.textContent = info.masa_berlaku || 'Belum tersedia';
    if (fieldStatus) fieldStatus.textContent = info.status.charAt(0).toUpperCase() + info.status.slice(1);
    if (fieldNote) fieldNote.textContent = info.catatan_admin || 'Belum tersedia';

    if (docReviewActions) {
        docReviewActions.style.display = (info.id_driver_dokumen > 0 && info.status === 'menunggu') ? '' : 'none';
    }

    if (preview) {
        if (info.file_url) {
            preview.innerHTML = `<img src="${info.file_url}" alt="Preview ${info.title}" style="max-width:100%;max-height:360px;object-fit:contain;border-radius:8px;">`;
        } else {
            preview.innerHTML = `
                <i class="fa-regular fa-image"></i>
                <strong>${info.title}</strong>
                <p>${info.id_driver_dokumen > 0 ? 'File gambar fisik belum ada di folder storage.' : 'Driver belum mengunggah dokumen ini.'}</p>
            `;
        }
    }
}

documentTabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
        if (this.disabled) return;
        documentTabs.forEach(function(item) { item.classList.remove('active'); });
        this.classList.add('active');
        renderDocTab(this.dataset.document);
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
// AKSI VERIFIKASI DRIVER KESELURUHAN VIA API
// ================================================

document.querySelectorAll('[data-action]').forEach(function(button) {
    button.addEventListener('click', async function() {
        const action = this.dataset.action;
        const keputusan = action === 'approved' ? 'disetujui' : 'ditolak';
        let catatan = (document.getElementById('adminNote')?.value || '').trim();

        if (keputusan === 'ditolak' && !catatan) {
            const input = prompt('Masukkan alasan penolakan / revisi untuk driver:');
            if (input === null) return;
            catatan = input.trim();
            if (!catatan) {
                showDetailToast('Alasan penolakan atau revisi wajib diisi.');
                return;
            }
        }

        if (!confirm(keputusan === 'disetujui' ? 'Setujui & aktifkan akun driver ini?' : 'Tolak / minta revisi pengajuan driver ini?')) {
            return;
        }

        this.disabled = true;
        try {
            const res = await fetch(API + '?r=admin/review-driver', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id_drivers: DRIVER_ID,
                    keputusan: keputusan,
                    catatan: catatan
                })
            });
            const json = await res.json();
            if (!json.ok) throw new Error(json.message || 'Gagal memproses verifikasi.');

            showDetailToast(keputusan === 'disetujui' ? 'Driver disetujui & akun diaktifkan!' : 'Status driver diperbarui.');
            setTimeout(function() { window.location.reload(); }, 900);
        } catch (err) {
            showDetailToast(err.message);
            this.disabled = false;
        }
    });
});


// ================================================
// AKSI VERIFIKASI PER DOKUMEN VIA API
// ================================================

async function reviewCurrentDoc(keputusan) {
    const info = DOC_DATA[currentDocKey];
    if (!info || !info.id_driver_dokumen) return;

    let catatan = (document.getElementById('adminNote')?.value || '').trim();
    if (keputusan === 'ditolak' && !catatan) {
        const input = prompt('Masukkan alasan penolakan dokumen ' + info.title + ':');
        if (input === null) return;
        catatan = input.trim();
        if (!catatan) {
            showDetailToast('Alasan penolakan wajib diisi.');
            return;
        }
    }

    try {
        const res = await fetch(API + '?r=admin/review-document', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id_driver_dokumen: info.id_driver_dokumen,
                keputusan: keputusan,
                catatan: catatan
            })
        });
        const json = await res.json();
        if (!json.ok) throw new Error(json.message || 'Gagal memeriksa dokumen.');

        showDetailToast('Dokumen ' + info.title + ' ' + keputusan + '.');
        setTimeout(function() { window.location.reload(); }, 800);
    } catch (err) {
        showDetailToast(err.message);
    }
}

document.getElementById('btnApproveSingleDoc')?.addEventListener('click', function() {
    reviewCurrentDoc('disetujui');
});
document.getElementById('btnRejectSingleDoc')?.addEventListener('click', function() {
    reviewCurrentDoc('ditolak');
});


// ================================================
// SIMPAN CATATAN (HELPER KE TEXTAREA)
// ================================================

document.getElementById('saveNote').addEventListener('click', function() {
    const note = document.getElementById('adminNote').value.trim();
    if (!note) {
        showDetailToast('Catatan tidak boleh kosong.');
        return;
    }
    showDetailToast('Catatan siap dikirim saat menekan Setujui/Tolak/Revisi.');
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

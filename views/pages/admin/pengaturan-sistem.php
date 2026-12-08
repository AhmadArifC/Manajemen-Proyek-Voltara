
<?php
session_start();

/*
|--------------------------------------------------------------------------
| VOLTARA - PENGATURAN SISTEM
|--------------------------------------------------------------------------
| Penyimpanan menggunakan JSON.
| Pastikan folder storage memiliki izin tulis untuk PHP.
*/

$storageDir = __DIR__ . '/storage';
$storageFile = $storageDir . '/pengaturan-sistem.json';

if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

if (empty($_SESSION['volt_csrf'])) {
    $_SESSION['volt_csrf'] = bin2hex(random_bytes(32));
}

$defaults = [
    'min_bid' => 25000,
    'max_counter' => 3,
    'tolerance_min' => -15,
    'tolerance_max' => 35,
    'ocr_threshold' => 90,
    'mandatory_plate' => true,
    'selfie_verification' => true,
    'max_vehicle_age' => 6,
    'otp_provider' => 'whatsapp',
    'otp_expiry' => 120,
    'otp_attempts' => 5,
    'two_factor' => true,
    'idle_logout' => 30
];

function loadSettings($file, $defaults) {
    if (!file_exists($file)) {
        return $defaults;
    }

    $data = json_decode(file_get_contents($file), true);

    if (!is_array($data)) {
        return $defaults;
    }

    return array_merge($defaults, $data);
}

function jsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| AJAX HANDLER
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $request = json_decode(file_get_contents('php://input'), true);

    if (!is_array($request)) {
        jsonResponse(false, 'Format permintaan tidak valid.');
    }

    $csrf = $request['csrf'] ?? '';

    if (!hash_equals($_SESSION['volt_csrf'], $csrf)) {
        jsonResponse(false, 'Sesi keamanan tidak valid. Silakan muat ulang halaman.');
    }

    $action = $request['action'] ?? '';

    if ($action === 'reset') {
        $settings = $defaults;
    } elseif ($action === 'save') {

        $input = $request['settings'] ?? [];

        $current = loadSettings($storageFile, $defaults);

        $settings = [
            'min_bid' => max(1000, min(100000000, (int)($input['min_bid'] ?? $current['min_bid']))),

            'max_counter' => max(1, min(10, (int)($input['max_counter'] ?? $current['max_counter']))),

            'tolerance_min' => max(-100, min(0, (int)($input['tolerance_min'] ?? $current['tolerance_min']))),

            'tolerance_max' => max(0, min(100, (int)($input['tolerance_max'] ?? $current['tolerance_max']))),

            'ocr_threshold' => max(50, min(100, (int)($input['ocr_threshold'] ?? $current['ocr_threshold']))),

            'mandatory_plate' => filter_var($input['mandatory_plate'] ?? false, FILTER_VALIDATE_BOOLEAN),

            'selfie_verification' => filter_var($input['selfie_verification'] ?? false, FILTER_VALIDATE_BOOLEAN),

            'max_vehicle_age' => max(1, min(20, (int)($input['max_vehicle_age'] ?? $current['max_vehicle_age']))),

            'otp_provider' => in_array(($input['otp_provider'] ?? ''), ['whatsapp', 'sms'], true)
                ? $input['otp_provider']
                : $current['otp_provider'],

            'otp_expiry' => in_array((int)($input['otp_expiry'] ?? 120), [60, 120, 180, 300], true)
                ? (int)$input['otp_expiry']
                : $current['otp_expiry'],

            'otp_attempts' => max(1, min(10, (int)($input['otp_attempts'] ?? $current['otp_attempts']))),

            'two_factor' => filter_var($input['two_factor'] ?? false, FILTER_VALIDATE_BOOLEAN),

            'idle_logout' => in_array((int)($input['idle_logout'] ?? 30), [15, 30, 60, 120], true)
                ? (int)$input['idle_logout']
                : $current['idle_logout']
        ];

    } else {
        jsonResponse(false, 'Aksi tidak dikenali.');
    }

    $saved = file_put_contents(
        $storageFile,
        json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    if ($saved === false) {
        jsonResponse(false, 'Gagal menyimpan pengaturan. Periksa izin folder storage.');
    }

    jsonResponse(true, 'Pengaturan berhasil disimpan.', $settings);
}

$settings = loadSettings($storageFile, $defaults);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Sistem - VOLTARA Admin</title>

    <link rel="stylesheet" href="/public/css/admin/pengaturan-sistem.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <a href="dashboard.php" class="brand">
            <span class="brand-mark">V</span>
            VOLTARA
            <small>Admin Panel</small>
        </a>

        <nav class="side-nav">

            <a href="dashboard.php" class="nav-link">
                <i class="fa-solid fa-border-all"></i>
                Ringkasan
            </a>

            <a href="verifikasi-driver.php" class="nav-link">
                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver
                <span class="count">18</span>
            </a>

            <a href="daftar-driver.php" class="nav-link">
                <i class="fa-solid fa-user-gear"></i>
                Daftar Driver
            </a>

            <a href="keuangan.php" class="nav-link">
                <i class="fa-solid fa-money-bill-wave"></i>
                Keuangan & Kas Tunai
            </a>

            <a href="pengaturan-sistem.php" class="nav-link active">
                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem
            </a>

        </nav>

        <a href="logout.php" class="logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            Keluar Sistem
        </a>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <button class="mobile-menu" id="mobileMenu" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari driver, ID trip, atau plat EV...">
            </div>

            <div class="top-actions">

                <button class="icon-button notification" aria-label="Notifikasi">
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

            <div class="breadcrumb">
                <span>VOLTARA OPS</span>
                <span>/</span>
                <span>MANAJEMEN SISTEM</span>
                <span>/</span>
                <span class="breadcrumb-active">PENGATURAN SISTEM</span>
            </div>


            <!-- PAGE HEADER -->

            <div class="page-heading">

                <div class="heading-info">

                    <div class="version-label">
                        <span><i class="fa-solid fa-sliders"></i> KONFIGURASI CORE V2.4</span>
                        <span class="cluster-label">
                            <i class="fa-solid fa-circle"></i>
                            Cluster ID-JKT-01
                        </span>
                    </div>

                    <h1>Pengaturan Sistem & Operasional</h1>

                    <p>
                        Konfigurasi aturan kemitraan driver, batas tarif tawar regional,
                        notifikasi OTP, dan manajemen akses admin Volt​​ara.
                    </p>

                </div>

                <div class="heading-actions">

                    <button type="button" class="btn-reset" id="resetSettings">
                        <i class="fa-solid fa-rotate"></i>
                        Reset Default
                    </button>

                    <button type="button" class="btn-save" id="saveSettings">
                        <i class="fa-solid fa-gear"></i>
                        Simpan Semua Perubahan
                    </button>

                </div>

            </div>


            <!-- TABS -->

            <div class="settings-tabs">

                <button class="tab-button active" data-tab="tarif">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Umum & Kebijakan Tarif
                </button>

                <button class="tab-button" data-tab="verifikasi">
                    <i class="fa-solid fa-id-card"></i>
                    Verifikasi Driver & AI OCR
                </button>

                <button class="tab-button" data-tab="otp">
                    <i class="fa-regular fa-message"></i>
                    Notifikasi & Gateway SMS/WA
                </button>

                <button class="tab-button" data-tab="keamanan">
                    <i class="fa-solid fa-shield-halved"></i>
                    Keamanan & Akses Akun
                </button>

            </div>


            <!-- SETTINGS GRID -->

            <div class="settings-grid">

                <!-- LEFT COLUMN -->

                <div class="settings-left">


                    <!-- TARIF -->

                    <section class="settings-panel tab-content active" id="tab-tarif">

                        <div class="panel-heading">

                            <div class="panel-icon lime">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <div>
                                <h2>Kebijakan Tarif & Tawar-Menawar</h2>
                                <small>Model Negosiasi Terbuka (P2P Bargaining Engine)</small>
                            </div>

                            <span class="panel-badge">
                                <i class="fa-solid fa-lock"></i> 0% Potongan
                            </span>

                        </div>


                        <div class="policy-banner">

                            <div class="policy-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <strong>0% Komisi Tetap (Cash Direct to Driver)</strong>

                                <p>
                                    Nilai komisi platform dikunci permanen pada smart contract
                                    database. 100% uang tunai untuk mitra.
                                </p>
                            </div>

                            <span class="locked-label">TERKUNCI PERMANEN</span>

                        </div>


                        <div class="form-grid">

                            <div class="form-group">

                                <label for="min_bid">Batas Minimal Tawar (BasePer Order)</label>

                                <div class="input-money">
                                    <span>Rp</span>

                                    <input
                                        type="number"
                                        id="min_bid"
                                        min="1000"
                                        value="<?= e($settings['min_bid']) ?>"
                                    >
                                </div>

                                <small>Penumpang tidak dapat menawarkan di bawah angka dasar ini.</small>

                            </div>


                            <div class="form-group">

                                <label for="max_counter">Maksimal Penawaran Balik</label>

                                <select id="max_counter">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?= $i ?>" <?= $settings['max_counter'] == $i ? 'selected' : '' ?>>
                                            <?= $i ?> Kali Counter-Offer per Transaksi
                                        </option>
                                    <?php endfor; ?>
                                </select>

                                <small>Mencegah spam tawar berkepanjangan pada aplikasi driver.</small>

                            </div>

                        </div>


                        <div class="tolerance-card">

                            <div class="tolerance-heading">
                                <div>
                                    <strong>Rentang Toleransi Counter-Offer Driver</strong>
                                    <p>Persentase maksimum deviasi driver terhadap estimasi sistem.</p>
                                </div>

                                <span class="tolerance-value" id="toleranceValue">
                                    <?= e($settings['tolerance_min']) ?>% s/d +<?= e($settings['tolerance_max']) ?>%
                                </span>
                            </div>

                            <div class="range-grid">

                                <div>
                                    <label>Minimum</label>
                                    <input
                                        type="range"
                                        id="tolerance_min"
                                        min="-50"
                                        max="0"
                                        value="<?= e($settings['tolerance_min']) ?>"
                                    >
                                    <strong id="minToleranceText"><?= e($settings['tolerance_min']) ?>%</strong>
                                </div>

                                <div>
                                    <label>Maksimum</label>
                                    <input
                                        type="range"
                                        id="tolerance_max"
                                        min="0"
                                        max="60"
                                        value="<?= e($settings['tolerance_max']) ?>"
                                    >
                                    <strong id="maxToleranceText">+<?= e($settings['tolerance_max']) ?>%</strong>
                                </div>

                            </div>

                            <div class="recommendation">
                                <span>Rekomendasi Jakarta Raya: +25% s/d +35% saat jam sibuk (Rush Hour)</span>
                                <strong>Optimal Speed</strong>
                            </div>

                        </div>

                    </section>


                    <!-- VERIFIKASI -->

                    <section class="settings-panel tab-content" id="tab-verifikasi">

                        <div class="panel-heading">

                            <div class="panel-icon dark">
                                <i class="fa-solid fa-id-card"></i>
                            </div>

                            <div>
                                <h2>Standar Validasi Otomatis Mitra Pengemudi</h2>
                                <small>Konfigurasi AI Vision OCR & Syarat Wajib EV</small>
                            </div>

                            <span class="version-badge">v3.1 Engine</span>

                        </div>


                        <div class="ocr-setting">

                            <div class="ocr-heading">
                                <div>
                                    <strong>Ambang Batas Skor OCR (AI Verification Threshold)</strong>
                                    <p>
                                        Dokumen KTP & STNK dengan skor di bawah nilai ini
                                        dialihkan ke antrean manual admin.
                                    </p>
                                </div>

                                <span class="ocr-value" id="ocrValue">
                                    <?= e($settings['ocr_threshold']) ?>%
                                </span>
                            </div>

                            <input
                                type="range"
                                id="ocr_threshold"
                                min="50"
                                max="100"
                                value="<?= e($settings['ocr_threshold']) ?>"
                            >

                            <div class="range-labels">
                                <span>50%</span>
                                <span>100%</span>
                            </div>

                            <small class="ocr-note">
                                Batas 90% saat ini menyaring 94.2% berkas palsu tanpa menghambat driver asli.
                            </small>

                        </div>


                        <div class="toggle-card">

                            <div class="toggle-icon">
                                <i class="fa-solid fa-car"></i>
                            </div>

                            <div class="toggle-info">
                                <strong>Wajib Plat Lis Biru EV (RI Official)</strong>
                                <p>
                                    Hanya izinkan STNK motor & mobil listrik berlisensi
                                    lis biru resmi Kor​​lantas RI.
                                    Menolak otomatis kendaraan hybrid atau bensin.
                                </p>
                            </div>

                            <label class="switch">
                                <input type="checkbox" id="mandatory_plate"
                                    <?= $settings['mandatory_plate'] ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>

                        </div>


                        <div class="toggle-card">

                            <div class="toggle-icon">
                                <i class="fa-solid fa-face-smile"></i>
                            </div>

                            <div class="toggle-info">
                                <strong>Verifikasi Biometrik Selfie (Liveness Test)</strong>
                                <p>
                                    Deteksi kedipan mata dan gerakan kepala saat calon
                                    mitra mengambil foto selfie onboarding.
                                </p>
                            </div>

                            <label class="switch">
                                <input type="checkbox" id="selfie_verification"
                                    <?= $settings['selfie_verification'] ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>

                        </div>


                        <div class="toggle-card vehicle-age-card">

                            <div class="toggle-icon">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>

                            <div class="toggle-info">
                                <strong>Batas Usia Kendaraan EV</strong>
                                <p>Menjaga efisiensi baterai & kelayakan armada di jalan raya.</p>
                            </div>

                            <select id="max_vehicle_age">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?= $i ?>" <?= $settings['max_vehicle_age'] == $i ? 'selected' : '' ?>>
                                        Maksimal <?= $i ?> Tahun
                                    </option>
                                <?php endfor; ?>
                            </select>

                        </div>

                    </section>


                    <!-- OTP -->

                    <section class="settings-panel tab-content" id="tab-otp">

                        <div class="panel-heading">

                            <div class="panel-icon mint">
                                <i class="fa-solid fa-mobile-screen"></i>
                            </div>

                            <div>
                                <h2>Notifikasi & Gateway OTP</h2>
                                <small>Autentikasi Driver & User</small>
                            </div>

                        </div>


                        <div class="gateway-status">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>
                                <strong>Konfigurasi Gateway</strong>
                                <small>Pengaturan kanal pengiriman OTP</small>
                            </div>
                            <span>Konfigurasi</span>
                        </div>


                        <div class="form-group">

                            <label for="otp_provider">Rute Pengiriman Utama</label>

                            <select id="otp_provider">
                                <option value="whatsapp" <?= $settings['otp_provider'] === 'whatsapp' ? 'selected' : '' ?>>
                                    WhatsApp Official API (Prioritas 1)
                                </option>

                                <option value="sms" <?= $settings['otp_provider'] === 'sms' ? 'selected' : '' ?>>
                                    SMS Telco Direct Gateway (Failover Backup)
                                </option>
                            </select>

                            <small>Pilihan ini menyimpan preferensi kanal, bukan mengaktifkan gateway secara otomatis.</small>

                        </div>


                        <div class="form-grid">

                            <div class="form-group">
                                <label for="otp_expiry">Masa Berlaku Kode</label>

                                <select id="otp_expiry">
                                    <option value="60" <?= $settings['otp_expiry'] == 60 ? 'selected' : '' ?>>60 Detik (1 Menit)</option>
                                    <option value="120" <?= $settings['otp_expiry'] == 120 ? 'selected' : '' ?>>120 Detik (2 Menit)</option>
                                    <option value="180" <?= $settings['otp_expiry'] == 180 ? 'selected' : '' ?>>180 Detik (3 Menit)</option>
                                    <option value="300" <?= $settings['otp_expiry'] == 300 ? 'selected' : '' ?>>300 Detik (5 Menit)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="otp_attempts">Batas Percobaan</label>

                                <select id="otp_attempts">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?= $i ?>" <?= $settings['otp_attempts'] == $i ? 'selected' : '' ?>>
                                            <?= $i ?> Percobaan
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                        </div>

                        <div class="info-note">
                            <i class="fa-solid fa-circle-info"></i>
                            Cooldown otomatis 15 menit jika batas percobaan terlampaui.
                        </div>

                    </section>


                    <!-- KEAMANAN -->

                    <section class="settings-panel tab-content" id="tab-keamanan">

                        <div class="panel-heading">

                            <div class="panel-icon dark">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <h2>Keamanan & Akses Admin</h2>
                                <small>Proteksi Sesi & Multi-Factor Authentication</small>
                            </div>

                        </div>


                        <div class="toggle-card">

                            <div class="toggle-icon">
                                <i class="fa-solid fa-lock"></i>
                            </div>

                            <div class="toggle-info">
                                <strong>Enforce 2FA untuk Super Admin</strong>
                                <p>Wajib Authenticator App saat login ke console.</p>
                            </div>

                            <label class="switch">
                                <input type="checkbox" id="two_factor"
                                    <?= $settings['two_factor'] ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>

                        </div>


                        <div class="toggle-card">

                            <div class="toggle-icon">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                            <div class="toggle-info">
                                <strong>Auto-Logout Sesi Idle</strong>
                                <p>Durasi sebelum admin dikeluarkan otomatis.</p>
                            </div>

                            <select id="idle_logout">
                                <option value="15" <?= $settings['idle_logout'] == 15 ? 'selected' : '' ?>>15 Menit</option>
                                <option value="30" <?= $settings['idle_logout'] == 30 ? 'selected' : '' ?>>30 Menit</option>
                                <option value="60" <?= $settings['idle_logout'] == 60 ? 'selected' : '' ?>>60 Menit</option>
                                <option value="120" <?= $settings['idle_logout'] == 120 ? 'selected' : '' ?>>120 Menit</option>
                            </select>

                        </div>


                        <div class="admin-list-heading">
                            <strong>ADMIN TERDAFTAR (2 AKUN)</strong>
                            <button type="button" id="addAdmin">
                                + Tambah Akun
                            </button>
                        </div>


                        <div class="admin-item">
                            <div class="admin-avatar">FY</div>
                            <div class="admin-info">
                                <strong>Firandita Yunia R.</strong>
                                <small>Super Admin Ops (Anda)</small>
                            </div>
                            <span class="admin-active">AKTIF</span>
                        </div>


                        <div class="admin-item">
                            <div class="admin-avatar gray">BW</div>
                            <div class="admin-info">
                                <strong>Budi Wicaksono</strong>
                                <small>IT Lead & Infrastructure</small>
                            </div>
                            <button type="button" class="manage-admin">Kelola Akses</button>
                        </div>

                    </section>

                </div>


                <!-- RIGHT COLUMN -->

                <div class="settings-right">


                    <!-- OTP GATEWAY CARD -->

                    <section class="side-panel">

                        <div class="panel-heading">

                            <div class="panel-icon mint">
                                <i class="fa-solid fa-mobile-screen"></i>
                            </div>

                            <div>
                                <h2>Saluran OTP & Gateway</h2>
                                <small>Autentikasi Driver & User</small>
                            </div>

                            <span class="latency">140ms</span>

                        </div>


                        <div class="connection-status">
                            <i class="fa-solid fa-circle-check"></i>
                            <strong>WhatsApp Business Cloud API</strong>
                            <span><i class="fa-solid fa-circle"></i> Terhubung*</span>
                        </div>


                        <label class="section-label">RUTE PENGIRIMAN UTAMA</label>


                        <div class="route-option selected">
                            <i class="fa-solid fa-circle-dot"></i>

                            <div>
                                <strong>WhatsApp Official API (Prioritas 1)</strong>
                                <p>Tingkat keberhasilan 99.4%, hemat biaya SMS</p>
                            </div>

                        </div>


                        <div class="route-option">
                            <i class="fa-regular fa-circle"></i>

                            <div>
                                <strong>SMS Telco Direct Gateway (Failover Backup)</strong>
                                <p>Aktif otomatis jika WhatsApp tidak terkirim</p>
                            </div>

                        </div>

                        <small class="gateway-disclaimer">
                            *Status koneksi pada tampilan ini merupakan contoh UI, bukan pemeriksaan koneksi API.
                        </small>

                    </section>


                    <!-- SECURITY CARD -->

                    <section class="side-panel">

                        <div class="panel-heading">

                            <div class="panel-icon mint">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <h2>Keamanan & Akses Admin</h2>
                                <small>Proteksi Sesi & Multi-Factor</small>
                            </div>

                        </div>


                        <div class="security-summary">
                            <div>
                                <strong>Enforce 2FA</strong>
                                <small>Untuk akun Super Admin</small>
                            </div>

                            <span class="summary-status">Aktif</span>
                        </div>


                        <div class="admin-list-heading">
                            <strong>ADMIN TERDAFTAR (2 AKUN)</strong>
                            <span>+ Tambah Akun</span>
                        </div>


                        <div class="admin-item">
                            <div class="admin-avatar">FY</div>
                            <div class="admin-info">
                                <strong>Firandita Yunia R.</strong>
                                <small>Super Admin Ops</small>
                            </div>
                            <span class="admin-active">AKTIF</span>
                        </div>


                        <div class="admin-item">
                            <div class="admin-avatar gray">BW</div>
                            <div class="admin-info">
                                <strong>Budi Wicaksono</strong>
                                <small>IT Lead</small>
                            </div>
                        </div>

                    </section>


                    <!-- MAINTENANCE -->

                    <section class="side-panel maintenance-panel">

                        <div class="maintenance-heading">
                            <div class="panel-icon mint">
                                <i class="fa-solid fa-database"></i>
                            </div>

                            <div>
                                <strong>Cadangan Data & Pemeliharaan</strong>
                                <p>Backup otomatis tiap pukul 00:00 WIB ke storage terenkripsi SHA-256.</p>
                            </div>
                        </div>


                        <div class="maintenance-actions">

                            <button type="button" id="exportLog">
                                <i class="fa-solid fa-download"></i>
                                Ekspor Log (.CSV)
                            </button>

                            <button type="button" id="clearCache">
                                <i class="fa-solid fa-broom"></i>
                                Bersihkan Cache
                            </button>

                        </div>

                    </section>

                </div>

            </div>

        </section>


        <!-- FOOTER -->

        <footer class="footer">

            <div class="footer-brand">
                <strong>VOLTARA <span>CLEAN JALANNYA</span></strong>
                <p>
                    Kemitraan adil 100% listrik dengan kepastian penghasilan
                    tanpa potongan komisi tersembunyi.
                </p>
            </div>

            <div class="footer-guarantee">
                JAMINAN KEMITRAAN ADIL & TRANSPARAN
            </div>

            <div class="footer-copy">
                © 2024 VOLTARA Clean Mobility.<br>
                All rights reserved.
            </div>

        </footer>

    </main>

</div>


<!-- TOAST -->

<div class="toast" id="toast">
    <i class="fa-solid fa-circle-check"></i>
    <span id="toastMessage">Pengaturan berhasil disimpan.</span>
</div>


<!-- CSRF -->

<script>
    window.VOLTARA_CSRF = <?= json_encode($_SESSION['volt_csrf']) ?>;
</script>

<script src="pengaturan-sistem.js"></script>

</body>
</html>

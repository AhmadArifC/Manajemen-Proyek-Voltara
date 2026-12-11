<?php
require_once __DIR__ . '/../../../bootstrap.php';
$adminUser = requireAdminPage();
$base = BASE_URL;

// VOLTARA Admin Dashboard - PHP Native
$drivers = [
  ["HG","Hendra Gunawan","Surabaya Selatan • 0812-3498-1120","B 1024 EV","Innova Zenix","ok","ok","ok"],
  ["RP","Rizky Pratama","Surabaya Timur • 0857-1129-4401","L 1882 EV","BYD M6","ok","warn","ok"],
  ["SA","Siti Aminah","Sidoarjo • 0813-8820-9943","W 1402 EV","Hyundai Ioniq 5","ok","ok","ok"],
];
$transactions = [
  ["#VLT-8912","Pak Hendra","Innova Zenix EV","Bandara Juanda → Pakuwon Mall","Rp 95.000","Lunas Tunai","paid"],
  ["#VLT-8913","Budi Santoso","Wuling Binguo","Stasiun Gubeng → Kopi Kenangan MERR","Rp 38.000","Dalam Trip","pending"],
  ["#VLT-8914","Agus Wijaya","BYD Seal","Tunjungan Plaza → Galaxy Mall 3","Rp 52.000","Lunas Tunai","paid"],
  ["#VLT-8915","Farhan Syahputra","Hyundai Kona","Grand City Surabaya → Rungkut Industri","Rp 45.000","Lunas Tunai","paid"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VOLTARA | Admin Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars($base) ?>/public/css/admin/beranda.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="app-shell">

    <aside class="sidebar" id="sidebar">

        <a href="beranda.php" class="brand">
            <span class="brand-mark">V</span>
            <span>
                OLTARA
                <small>Admin Panel</small>
            </span>
        </a>

        <nav class="side-nav">

            <!-- RINGKASAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'beranda.php' ? 'active' : '' ?>"
               href="beranda.php">

                <i class="fa-solid fa-border-all"></i>
                Ringkasan

            </a>


            <!-- VERIFIKASI DRIVER -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'verifikasi-driver.php' ? 'active' : '' ?>"
               href="verifikasi-driver.php">

                <i class="fa-solid fa-user-check"></i>
                Verifikasi Driver

                <b class="count">18</b>

            </a>


            <!-- DAFTAR DRIVER -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'daftar-driver.php' ? 'active' : '' ?>"
               href="daftar-driver.php">

                <i class="fa-solid fa-users"></i>
                Daftar Driver

                <b class="count">18</b>

            </a>


            <!-- KEUANGAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'keuangan.php' ? 'active' : '' ?>"
               href="keuangan.php">

                <i class="fa-solid fa-money-bill-transfer"></i>
                Keuangan & Kas Tunai

            </a>


            <!-- PENGATURAN -->
            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'pengaturan-sistem.php' ? 'active' : '' ?>"
               href="pengaturan-sistem.php">

                <i class="fa-solid fa-sliders"></i>
                Pengaturan Sistem

            </a>

        </nav>


        <button class="logout" id="logoutBtn">

            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar Sistem

        </button>

    </aside>

  <main class="main-content">
    <header class="topbar">
      <button class="mobile-menu" id="menuBtn" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
      <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="globalSearch" placeholder="Cari driver, ID trip, atau plat EV..."></div>
      <div class="top-actions">
        <button class="icon-button notification" aria-label="Notifikasi"><i class="fa-regular fa-bell"></i><span></span></button>
        <div class="profile"><div><strong><?= htmlspecialchars($adminUser['name'] ?: 'Admin') ?></strong><small>Admin Panel</small></div><div class="avatar-admin"><i class="fa-solid fa-user"></i></div></div>
      </div>
    </header>

    <section class="page-content">
      <div class="welcome-row">
        <div><h1>Selamat Datang, Firandita <span class="wave">👋</span></h1><p>Ringkasan operasional mitra pengemudi dan transaksi kas harian</p><strong class="date-label">Selasa, 18 Februari 2025</strong></div>
        <div class="header-controls">
          <div class="tabs" role="tablist"><button class="tab active" data-range="Hari Ini">Hari Ini</button><button class="tab" data-range="7 Hari">7 Hari</button><button class="tab" data-range="Bulan Ini">Bulan Ini</button></div>
          <button class="export-btn" id="exportBtn"><i class="fa-solid fa-download"></i> Ekspor Rekap</button>
        </div>
      </div>

      <section class="stats-grid">
        <article class="stat-card"><div class="stat-top"><span>TOTAL DRIVER AKTIF</span><span class="stat-icon mint"><i class="fa-solid fa-id-card-clip"></i></span></div><div class="stat-value">342 <small class="positive">↑ +14 Pendaftar Baru</small></div><div class="stat-foot"><span><i class="dot lime-dot"></i> 28 <em>Sedang Naik</em></span><span>314 <em>Status Siap</em></span></div></article>
        <article class="stat-card"><div class="stat-top"><span>VERIFIKASI AKUN<br>MENUNGGU</span><span class="stat-icon pink"><i class="fa-regular fa-clipboard"></i></span></div><div class="stat-value">18 <small class="danger-pill">Perlu Tindakan</small></div><div class="stat-foot single">KTP, SIM A & STNK</div></article>
        <article class="stat-card"><div class="stat-top"><span>TRANSAKSI TUNAI<br>DRIVER</span><span class="stat-icon lime"><i class="fa-solid fa-money-bill-wave"></i></span></div><div class="stat-value currency">Rp 48.250.000</div><div class="stat-foot"><span>100% Kas Diterima Driver</span><span class="commission">0%<small>KOMISI</small></span></div></article>
        <article class="stat-card"><div class="stat-top"><span>TRIP SELESAI HARI INI</span><span class="stat-icon gray"><i class="fa-solid fa-car"></i></span></div><div class="stat-value">1.240 <small class="positive">↑ 22% vs pekan lalu</small></div><div class="stat-foot"><span>Rata-rata Tarif:</span><strong>Rp 38.500 <em>/ perjalanan</em></strong></div></article>
      </section>

      <section class="analytics-grid">
        <article class="panel trend-panel">
          <div class="panel-heading"><div><h2>Tren Transaksi & Perjalanan</h2><p>Aktivitas volume trip harian dan nominal perputaran uang tunai<br class="desktop-only"> 7 hari terakhir</p></div><div class="legend"><span><i class="legend-dot dark"></i> Volume Trip</span><span><i class="legend-dot chart-lime"></i> Uang Tunai (Juta Rp)</span></div></div>
          <div class="chart-wrap"><canvas id="trendChart"></canvas></div>
          <div class="chart-labels"><span>Rab (12 Feb)</span><span>Kam (13 Feb)</span><span>Jum (14 Feb)</span><span>Sab (15 Feb)</span><span>Min (16 Feb)</span><span>Sen (17 Feb)</span><strong>Hari Ini</strong></div>
        </article>
        <article class="panel status-panel">
          <div class="panel-heading"><div><h2>Status Mitra Driver</h2><p>Sebaran 360 total data pengemudi</p></div></div>
          <div class="donut-wrap"><canvas id="statusChart"></canvas><div class="donut-center"><strong>360</strong><small>Total Mitra</small></div></div>
          <div class="status-legend"><div><span><i class="legend-dot dark"></i> Siap / Standby</span><strong>314</strong></div><div><span><i class="legend-dot chart-lime"></i> Sedang On-Trip</span><strong>28</strong></div><div><span><i class="legend-dot red"></i> Menunggu Verifikasi</span><strong class="red-text">18</strong></div></div>
        </article>
      </section>

      <section class="panel table-panel verification-panel">
        <div class="section-heading"><div><h2><i class="fa-solid fa-user-check"></i> Antrean Verifikasi Akun Pengemudi</h2><p>Pemeriksaan berkas pendaftaran mitra baru untuk aktivasi akun langsung</p></div><span class="waiting-badge">18 Pengajuan Menunggu</span></div>
        <div class="table-scroll"><table id="driverTable"><thead><tr><th>NAMA DRIVER</th><th>NO. REGISTRASI / PLAT</th><th>TIPE MOBIL</th><th>STATUS DOKUMEN</th><th class="align-right">AKSI CEPAT</th></tr></thead><tbody>
        <?php foreach ($drivers as $d): ?>
          <tr><td><div class="driver-cell"><span class="initials"><?= htmlspecialchars($d[0]) ?></span><div><strong><?= htmlspecialchars($d[1]) ?></strong><small><?= htmlspecialchars($d[2]) ?></small></div></div></td><td><span class="plate"><?= htmlspecialchars($d[3]) ?></span></td><td><?= htmlspecialchars($d[4]) ?></td><td><div class="doc-tags"><span class="doc ok"><i class="fa-solid fa-check"></i> KTP</span><span class="doc <?= $d[6] ?>"><i class="fa-solid <?= $d[6] === 'warn' ? 'fa-triangle-exclamation' : 'fa-check' ?>"></i> SIM A</span><span class="doc <?= $d[7] ?>"><i class="fa-solid fa-check"></i> STNK</span></div></td><td><div class="actions"><button class="btn-muted reject-btn">Tolak</button><button class="btn-dark approve-btn">Setujui</button></div></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <div class="table-footer"><span>Menampilkan 3 dari 18 akun driver yang perlu verifikasi</span><a href="verifikasi-driver.php">Lihat Semua Antrean Verifikasi <i class="fa-solid fa-arrow-right"></i></a></div>
      </section>

      <section class="panel table-panel finance-panel">
        <div class="section-heading"><div><h2><i class="fa-solid fa-money-bill-wave"></i> Ringkasan Arus Keuangan & Transaksi Tunai Terakhir</h2><p>Pencatatan riil penerimaan uang kas pengemudi dengan verifikasi status pembayaran</p></div><span class="commission-badge">0% KOMISI DIAMBIL</span></div>
        <div class="table-scroll"><table id="transactionTable"><thead><tr><th>ID TRIP</th><th>MITRA DRIVER</th><th>RUTE PERJALANAN</th><th class="align-right">NOMINAL TUNAI</th><th class="align-right">STATUS KAS</th></tr></thead><tbody>
        <?php foreach ($transactions as $t): ?>
          <tr><td><strong class="trip-id"><?= htmlspecialchars($t[0]) ?></strong></td><td><strong><?= htmlspecialchars($t[1]) ?></strong><small class="sub-cell"><?= htmlspecialchars($t[2]) ?></small></td><td><?= htmlspecialchars($t[3]) ?></td><td class="amount"><?= htmlspecialchars($t[4]) ?></td><td class="align-right"><span class="cash-status <?= $t[6] ?>"><?= $t[6] === 'paid' ? '● ' : '● ' ?><?= htmlspecialchars($t[5]) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <div class="table-footer"><span>Total 1.240 transaksi tercatat hari ini</span><a href="keuangan.php">Lihat Seluruh Riwayat Transaksi <i class="fa-solid fa-arrow-right"></i></a></div>
      </section>
    </section>
    <footer class="footer"><div><strong class="footer-brand">VOLTARA <span>CLEAN JALANNYA</span></strong><p>Kemitraan adil 100% listrik dengan kepastian penghasilan tanpa<br class="desktop-only"> potongan komisi tersembunyi.</p></div><strong class="footer-promise">JAMINAN KEMITRAAN ADIL &<br> TRANSPARAN</strong><span class="copyright">© 2024 VOLTARA Clean Mobility.<br>All rights reserved.</span></footer>
  </main>
</div>
<div class="toast" id="toast"></div>
<script src="<?= htmlspecialchars($base) ?>/public/js/admin/beranda.js"></script>
</body>
</html>

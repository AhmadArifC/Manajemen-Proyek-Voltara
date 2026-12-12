<?php
require_once __DIR__ . '/../../../bootstrap.php';

$user = requirePageLogin('/views/pages/public/login.php');
setActiveMode('penumpang');

$pageTitle  = 'VOLTARA - Pemesanan Selesai';
$pageCss    = 'pemesanan-selesai.css';
$pageJs     = 'public/pemesanan-selesai.js';
$activePage = 'pesan';

$showHeader = true;
$showFooter = true;
$includeMap = false;

$passengerName = htmlspecialchars(
    $user['name'] ?? 'Dimas Pratama',
    ENT_QUOTES,
    'UTF-8'
);

ob_start();
?>

<main class="completed-page" data-passenger-name="<?= $passengerName ?>">

    <!-- BANNER ATAS: PERJALANAN BERHASIL SELESAI -->
    <section class="completed-hero-banner">
        <div class="completed-hero-left">
            <div class="completed-hero-check" aria-hidden="true">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</div>

            <div class="completed-hero-copy">
                <div class="completed-hero-eyebrow">
                    <span class="completed-pill-badge">PERJALANAN BERHASIL SELESAI</span>
                    <span>• Tahap 8 &amp; 9 (Struk Resmi)</span>
                </div>

                <h1>Terima kasih telah memilih mobilitas bersih bebas emisi!</h1>
                <p>
                    Transaksimu tercatat sah. Dana tunai telah diterima mitra driver tanpa biaya potongan admin.
                </p>
            </div>
        </div>

       <a href="pesan-kendaraan.php" class="completed-new-order-btn">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 5v14"/><path d="M5 12h14"/>
    </svg>
    Pesan Kendaraan Baru
</a>
    </section>

    <!-- GRID KONTEN UTAMA (STRUK KIRI + RIWAYAT KANAN) -->
    <section class="completed-grid">

        <!-- KARTU KIRI: STRUK RESMI & RINCIAN TRANSAKSI -->
        <article class="receipt-card">
            <div class="receipt-top-accent" aria-hidden="true"></div>

            <div class="receipt-body">
                <!-- HEADER STRUK -->
                <div class="receipt-header">
                    <div>
                        <div class="receipt-brand-row">
                            <span class="receipt-brand">VOLTARA</span>
                            <span class="receipt-car-badge">CAR EV</span>
                        </div>
                        <div class="receipt-meta-line">
                            <span>NO. STRUK: <strong id="receiptNumber">VOL-20251113-882</strong></span>
                            <span class="receipt-dot">•</span>
                            <span id="receiptPickupTimeBadge">10:30 WIB</span>
                        </div>
                    </div>

                    <div class="receipt-status-right">
                       <span class="receipt-paid-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>
    </svg>
    STATUS: LUNAS (TUNAI)
</span>
                        <small id="receiptDateTime">13 Nov 2025 • 11:45 WIB</small>
                    </div>
                </div>

                <!-- BLOK DETAIL PERJALANAN -->
                <div class="receipt-trip-panel">
                    <div class="receipt-trip-panel-head">
                        <span>DETAIL PERJALANAN ANTAR-KOTA</span>
                        <span class="receipt-vehicle-pill">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
    </svg>
    <strong id="receiptVehicleName">Toyota Innova Zenix EV</strong>
    <span class="receipt-plate-mini" id="receiptPlateNumber">B 3552 EV</span>
</span>
                    </div>

                    <div class="receipt-route-list">
                        <div class="receipt-route-row">
                            <span class="receipt-node pickup-node" aria-hidden="true"></span>
                            <div class="receipt-route-info">
                                <small id="receiptPickupLabel">TITIK JEMPUT (10:30 WIB)</small>
                                <strong id="receiptPickupTitle">Kopi Kenangan Merr</strong>
                                <p id="receiptPickupAddress">Jl. Diponegoro No. 1, Kaliwungu, Kec. Jombang</p>
                            </div>
                        </div>

                        <div class="receipt-route-row">
                           <span class="receipt-node dest-node" aria-hidden="true">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>
    </svg>
</span>
                            <div class="receipt-route-info">
                                <small id="receiptDestLabel">TITIK ANTAR (11:45 WIB)</small>
                                <strong id="receiptDestTitle">UPN Veteran Jawa Timur</strong>
                                <p id="receiptDestAddress">Jl. Rungkut Madya No. 1, Gunung Anyar, Surabaya</p>
                            </div>
                        </div>
                    </div>

                    <div class="receipt-stats-row">
                        <div class="receipt-stat-col">
                            <small>Jarak Total</small>
                            <strong id="receiptDistance">72.4 km</strong>
                        </div>

                        <div class="receipt-stat-col">
                            <small>Durasi Perjalanan</small>
                            <strong id="receiptDuration">1j 15m</strong>
                        </div>

                        <div class="receipt-stat-col">
                            <small>Mitra Pengemudi</small>
                            <strong id="receiptDriverName">Pak Hendra</strong>
                        </div>
                    </div>
                </div>

                <!-- RINCIAN TRANSAKSI TRANSPARAN -->
                <div class="receipt-breakdown">
                    <h2>Rincian Transaksi Transparan</h2>

                    <div class="receipt-line-item">
                        <span class="receipt-line-label">
                            Kesepakatan Tarif Nego Awal (VOLTARA Car)
<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7"/><path d="M12 17h.01"/>
</svg>
                        </span>
                        <strong id="receiptNegotiatedFare">Rp38.000</strong>
                    </div>

                    <div class="receipt-line-item">
                        <span class="receipt-line-label">
                            Biaya Layanan &amp; Pemesanan Platform
                            <span class="receipt-free-tag">GRATIS 100%</span>
                        </span>
                        <span class="receipt-zero-fee">Rp0</span>
                    </div>

                    <div class="receipt-total-box">
                        <div class="receipt-total-left">
                            <strong>TOTAL AKHIR DIBAYAR TUNAI</strong>
                            <p id="receiptCashNote">Dibayarkan langsung ke Pak Hendra di lokasi</p>
                        </div>

                        <div class="receipt-total-right">
                            <strong id="receiptFinalTotal">Rp38.000</strong>
                            <span>TANPA BIAYA TERSEMBUNYI</span>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL AKSI STRUK -->
                <div class="receipt-actions">
                    <div class="receipt-actions-left">
                        <button type="button" class="receipt-secondary-btn" id="downloadPdfBtn">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 4v11"/><path d="M7 11l5 5 5-5"/><path d="M5 20h14"/>
    </svg>
    Unduh Struk PDF
</button>

                       <button type="button" class="receipt-secondary-btn" id="sendEmailBtn">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
    </svg>
    Kirim ke Email
</button>
                    </div>

                    <a href="pesan-kendaraan.php" class="receipt-primary-btn">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
    Pesan Perjalanan Baru
</a>
                </div>
            </div>
        </article>

        <!-- KARTU KANAN: RIWAYAT PERJALANAN TERKINI -->
        <aside class="recent-history-card">
            <div class="recent-history-head">
                <h2>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/><path d="M12 7v5l3 2"/>
    </svg>
    Riwayat Perjalanan Terkini
</h2>
                <a href="riwayat-pemesanan.php" class="recent-history-link">Lihat Semua</a>
            </div>

            <div class="recent-history-list" id="recentHistoryList">
                <!-- Diisi dinamis oleh pemesanan-selesai.js (dengan fallback bawaan) -->
                <div class="history-item-card is-current">
                    <div class="history-item-icon" aria-hidden="true">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</div>
                    <div class="history-item-info">
                        <strong>Kopi Kenangan Merr &rarr; UPN Veteran Jatim</strong>
                        <p>Hari Ini, 10:30 WIB • VOLTARA Car</p>
<span class="history-status-text"><i class="status-dot"></i> SELESAI (TUNAI)</span>                    </div>
                    <strong class="history-item-price">Rp38.000</strong>
                </div>

                <div class="history-item-card">
                    <div class="history-item-icon" aria-hidden="true">
                        <i class="fa-solid fa-car-side"></i>
                    </div>
                    <div class="history-item-info">
                        <strong>SCBD Jakarta &rarr; Pondok Indah</strong>
                        <p>10 Nov 2025, 17:15 WIB • VOLTARA Car</p>
                        <span class="history-status-text">● SELESAI</span>
                    </div>
                    <strong class="history-item-price">Rp35.000</strong>
                </div>
            </div>
        </aside>

    </section>

</main>

<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';
?>
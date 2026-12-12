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

require_once BASE_PATH . '/helpers/trip_data.php';

// Struk diambil dari database. ?id=... untuk struk tertentu, tanpa id = perjalanan selesai terakhir.
$receipt = passengerReceipt((int) $user['id'], (int) ($_GET['id'] ?? 0));
if (!$receipt) {
    header('Location: riwayat-pemesanan.php');
    exit;
}

$recent = [];
foreach (passengerRecentTrips((int) $user['id'], 4) as $row) {
    $recent[] = [
        'route'   => $row['alamat_jemput'] . ' → ' . $row['alamat_tujuan'],
        'meta'    => tripDate($row['waktu_selesai'] ?: $row['created_at']) . ', ' . tripTime($row['waktu_selesai'] ?: $row['created_at']) . ' • VOLTARA Car',
        'status'  => '● SELESAI (' . strtoupper(tripMethodLabel($row['metode_bayar'])) . ')',
        'price'   => rupiah((int) $row['harga_sepakat']),
        'current' => (int) $row['id_pesanan'] === $receipt['id_pesanan'],
    ];
}

// Aman disisipkan ke dalam <script>
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;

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
                <i class="fa-solid fa-check"></i>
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
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-leaf" aria-hidden="true"></i>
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
                                <i class="fa-solid fa-location-dot"></i>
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
                            <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-download" aria-hidden="true"></i>
                            Unduh Struk PDF
                        </button>

                        <button type="button" class="receipt-secondary-btn" id="sendEmailBtn">
                            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                            Kirim ke Email
                        </button>
                    </div>

                    <a href="pesan-kendaraan.php" class="receipt-primary-btn">
                        <i class="fa-solid fa-car" aria-hidden="true"></i>
                        Pesan Perjalanan Baru
                    </a>
                </div>
            </div>
        </article>

        <!-- KARTU KANAN: RIWAYAT PERJALANAN TERKINI -->
        <aside class="recent-history-card">
            <div class="recent-history-head">
                <h2>
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                    Riwayat Perjalanan Terkini
                </h2>
                <a href="riwayat-pemesanan.php" class="recent-history-link">Lihat Semua</a>
            </div>

            <div class="recent-history-list" id="recentHistoryList">
                <!-- Diisi dinamis oleh pemesanan-selesai.js (dengan fallback bawaan) -->
                <div class="history-item-card is-current">
                    <div class="history-item-icon" aria-hidden="true">
                        <i class="fa-solid fa-car"></i>
                    </div>
                    <div class="history-item-info">
                        <strong>Kopi Kenangan Merr &rarr; UPN Veteran Jatim</strong>
                        <p>Hari Ini, 10:30 WIB • VOLTARA Car</p>
                        <span class="history-status-text">● SELESAI (TUNAI)</span>
                    </div>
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

    <!-- ULASAN DRIVER -->
    <section class="review-card" id="reviewCard">
        <?php if ($receipt['reviewed']): ?>
            <h2>Ulasanmu sudah tersimpan</h2>
            <p>Terima kasih sudah membantu menjaga kualitas mitra VOLTARA.</p>
        <?php else: ?>
            <h2>Beri ulasan untuk <?= htmlspecialchars($receipt['driverName']) ?></h2>
            <p>Bagaimana perjalananmu tadi? Ulasan tampil di profil driver.</p>
            <div class="review-stars" id="reviewStars" role="radiogroup" aria-label="Rating">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <button type="button" class="review-star" data-value="<?= $i ?>" aria-label="<?= $i ?> bintang">★</button>
                <?php endfor; ?>
            </div>
            <textarea id="reviewComment" maxlength="500" rows="3" placeholder="Tulis komentar (opsional)"></textarea>
            <button type="button" id="reviewSubmit" class="review-submit" disabled>Kirim Ulasan</button>
            <p class="review-message" id="reviewMessage" role="status"></p>
        <?php endif; ?>
    </section>

</main>

<script>
    window.VOLTARA_RECEIPT = <?= json_encode($receipt, $jsonFlags) ?>;
    window.VOLTARA_RECENT  = <?= json_encode($recent, $jsonFlags) ?>;
</script>

<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';
?>
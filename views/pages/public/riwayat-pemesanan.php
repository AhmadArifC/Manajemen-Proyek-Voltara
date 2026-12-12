<?php
/**
 * views/pages/public/riwayat-pemesanan.php
 * Halaman Riwayat Pemesanan VOLTARA
 * Data diambil dari database lewat helpers/trip_data.php
 */

require_once __DIR__ . '/../../../bootstrap.php';

$user = requirePageLogin('/views/pages/public/login.php');
setActiveMode('penumpang');

$pageTitle = 'VOLTARA - Riwayat Pemesanan';
$pageCss   = 'riwayat-pemesanan.css';
$pageJs    = 'public/riwayat-pemesanan.js';
$activePage = 'riwayat';

// ========================================
// DATA RIWAYAT DARI DATABASE
// ========================================

require_once BASE_PATH . '/helpers/trip_data.php';

$trips   = passengerTrips((int) $user['id']);
$riwayat = $trips['items'];
$active  = $trips['active'];
$count   = $trips['count'];
$months  = $trips['months'];
$total   = count($riwayat);

// ========================================
// RENDER HALAMAN
// ========================================

ob_start();
?>

<main class="history-page">

    <!-- PAGE HEADING -->
    <section class="history-heading">

        <div class="history-label">
            <span>⚡</span>
            100% ARMADA LISTRIK MURNI
        </div>

        <h1>Riwayat Pemesanan &amp; Perjalanan EV</h1>

        <p>
            Catatan seluruh perjalanan ramah lingkunganmu bersama armada
            mobil listrik <strong>VOLTARA CAR.</strong><br>
            Semua transaksi langsung tunai/QRIS ke pengemudi tanpa potongan tersembunyi.
        </p>

    </section>


    <!-- SUMMARY CARDS -->
    <section class="history-summary">

        <div class="summary-card">

            <div class="summary-information">
                <span class="summary-caption">TOTAL PERJALANAN</span>

                <div class="summary-value">
                    <?= (int) $count['selesai'] ?> <small>Trip</small>
                </div>

                <span class="summary-note">
                    <span class="green-dot"></span>
                    100% Mobil Listrik Murni
                </span>
            </div>

            <div class="summary-icon">
                <i class="icon-car">▣</i>
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-information">
                <span class="summary-caption">KESEPAKATAN TARIF</span>

                <div class="summary-value">
                    <?= (int) $trips['avg_saving'] ?>% <small>Rata-rata Lebih Hemat</small>
                </div>

                <span class="summary-note">
                    Deal langsung tanpa<br>
                    markup dinamis
                </span>
            </div>

            <div class="summary-icon">
                <i class="icon-money">⇄</i>
            </div>

        </div>

    </section>


    <?php
    $activeLabels = ['diterima' => 'PERJALANAN AKTIF • DRIVER MENUJU JEMPUT', 'tiba' => 'PERJALANAN AKTIF • DRIVER SUDAH TIBA', 'berjalan' => 'PERJALANAN AKTIF • MENUJU TUJUAN'];
    $activeLabel  = $active ? ($activeLabels[$active['status']] ?? 'PERJALANAN AKTIF') : '';
    ?>
    <?php if ($active): ?>
    <!-- ACTIVE TRIP -->
    <section class="active-trip-card">

        <div class="active-trip-header">

            <div class="active-trip-status">
                <span class="green-dot"></span>

                <span class="active-status-pill">
                    <?= htmlspecialchars($activeLabel) ?>
                </span>

                <span class="active-time">
                    <?= htmlspecialchars(tripDate($active['created_at']) . ', ' . tripTime($active['created_at'])) ?>
                </span>
            </div>

            <div class="active-trip-id">
                <span>ID: #<?= htmlspecialchars(tripReceiptNumber($active)) ?></span>
                <span class="deal-badge">Deal Mandiri</span>
            </div>

        </div>


        <div class="active-trip-content">

            <!-- DRIVER INFORMATION -->
            <div class="active-driver">

                <div class="driver-photo"><span class="driver-photo-initial"><?= htmlspecialchars(tripInitials($active['nama_driver'])) ?></span></div>

                <div class="driver-information">
                    <h3><?= htmlspecialchars($active['nama_driver']) ?></h3>
                    <span>(<?= (int) $active['jumlah_trip'] ?> Trip EV)</span>

                    <div class="driver-vehicle">
                        <?= htmlspecialchars($active['merek_tipe']) ?>
                        <span><?= htmlspecialchars($active['plat_nomor']) ?></span>
                    </div>
                </div>

            </div>


            <!-- ROUTE INFORMATION -->
            <div class="active-route">

                <div class="route-item">
                    <span class="route-marker pickup-marker"></span>

                    <div>
                        <small>TITIK JEMPUT</small>
                        <strong><?= htmlspecialchars($active['alamat_jemput']) ?></strong>
                    </div>
                </div>


                <div class="route-item">
                    <span class="route-marker destination-marker"></span>

                    <div>
                        <small>TUJUAN ANTAR</small>
                        <strong><?= htmlspecialchars($active['alamat_tujuan']) ?></strong>
                    </div>
                </div>


                <div class="route-distance">
                    <span>♧ <?= number_format((float) $active['jarak_km'], 1, ',', '.') ?> km</span>
                    <span>•</span>
                    <span>◷ Status: <?= htmlspecialchars($activeLabel) ?></span>
                </div>

            </div>


            <!-- PRICE AND ACTION -->
            <div class="active-trip-payment">

                <span class="payment-caption">
                    KESEPAKATAN TARIF (DEAL)
                </span>

                <strong class="active-price"><?= rupiah((int) $active['harga_sepakat']) ?></strong>

                <small>▣ Tunai Pas Saat Sampai</small>

                <a href="pesan-kendaraan.php" class="btn-live-map">▣ Pantau di Peta Live</a>

                <?php $hp = preg_replace('/\D/', '', (string) $active['hp_driver']); ?>
                <a href="<?= $hp ? 'https://wa.me/' . htmlspecialchars($hp) : '#' ?>" class="btn-whatsapp" target="_blank" rel="noopener">▤ WhatsApp Driver</a>

            </div>

        </div>

    </section>
    <?php endif; ?>

    <!-- FILTER AND SEARCH -->
    <section class="history-toolbar">

        <div class="history-tabs">

            <button class="history-tab active" data-filter="Semua">
                Semua Status (<?= (int) $count['semua'] ?>)
            </button>

            <button class="history-tab" data-filter="Selesai">
                Selesai (<?= (int) $count['selesai'] ?>)
            </button>

            <button class="history-tab" data-filter="Dibatalkan">
                Dibatalkan (<?= (int) $count['dibatalkan'] ?>)
            </button>

        </div>


        <div class="history-search-area">

            <select id="historyDateFilter" class="history-date-filter">
                <option value="all">Semua Waktu</option>
                <?php foreach ($months as $key => $label): ?>
                    <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="history-search">

                <span>⌕</span>

                <input
                    type="text"
                    id="historySearch"
                    placeholder="Cari rute, tujuan, atau driver..."
                >

            </div>

        </div>

    </section>


    <!-- HISTORY LIST -->
    <section class="history-list" id="historyList">

        <?php foreach ($riwayat as $index => $item): ?>

            <article
                class="history-item"
                data-status="<?= htmlspecialchars($item['status']) ?>"
                data-month="<?= htmlspecialchars($item['bulan']) ?>"
                data-search="<?= htmlspecialchars(
                    strtolower(
                        $item['jemput'] . ' ' .
                        $item['tujuan'] . ' ' .
                        $item['driver'] . ' ' .
                        $item['id']
                    )
                ) ?>"
            >

                <!-- ITEM HEADER -->
                <div class="history-item-header">

                    <div class="history-date">

                        <span class="history-car-icon">▣</span>

                        <div>
                            <strong>
                                <?= htmlspecialchars($item['tanggal']) ?>
                                • <?= htmlspecialchars($item['waktu']) ?>
                            </strong>

                            <small>
                                ID: <?= htmlspecialchars($item['id']) ?>
                            </small>
                        </div>

                    </div>


                    <div class="history-payment-status">

                        <?php if ($item['status'] === 'Selesai'): ?>

                            <span class="status-badge completed">
                                ✓ Selesai
                            </span>

                        <?php else: ?>

                            <span class="status-badge cancelled">
                                × Dibatalkan Pengguna
                            </span>

                        <?php endif; ?>


                        <span class="payment-badge">
                            <?= htmlspecialchars($item['pembayaran']) ?>
                        </span>

                    </div>

                </div>


                <!-- ITEM BODY -->
                <div class="history-item-body">

                    <?php if ($item['status'] === 'Selesai'): ?>

                        <!-- ROUTE -->
                        <div class="history-route">

                            <div class="history-route-line">

                                <div class="history-route-point pickup-point"></div>

                                <div class="history-route-text">
                                    <span>Jemput:</span>
                                    <strong>
                                        <?= htmlspecialchars($item['jemput']) ?>
                                    </strong>
                                </div>

                            </div>


                            <div class="history-route-line">

                                <div class="history-route-point destination-point"></div>

                                <div class="history-route-text">
                                    <span>Tujuan:</span>
                                    <strong>
                                        <?= htmlspecialchars($item['tujuan']) ?>
                                    </strong>
                                </div>

                            </div>

                        </div>


                        <!-- DRIVER -->
                        <div class="history-driver">

                            <div class="driver-avatar">
                                <?= htmlspecialchars($item['inisial']) ?>
                            </div>

                            <div>
                                <strong>
                                    <?= htmlspecialchars($item['driver']) ?>
                                </strong>

                                <small>
                                    <?= htmlspecialchars($item['kendaraan']) ?>
                                </small>
                            </div>

                        </div>


                        <!-- ACTION BUTTONS -->
                        <div class="history-actions">

                            <a
                                href="pesan-kendaraan.php"
                                class="btn-book-again"
                            >
                                ↻ Pesan Lagi
                            </a>

                            <a href="pemesanan-selesai.php?id=<?= (int) $item['id_pesanan'] ?>" class="btn-receipt">▤ E-Receipt</a>

                        </div>


                    <?php else: ?>

                        <!-- CANCELLED TRIP -->
                        <div class="cancelled-information">

                            <div class="cancelled-route">

                                <p>
                                    <span class="cancelled-dot"></span>
                                    Rute Semula:
                                    <strong>
                                        <?= htmlspecialchars($item['jemput']) ?>
                                        → <?= htmlspecialchars($item['tujuan']) ?>
                                    </strong>
                                </p>

                                <p>
                                    <span class="cancelled-dot"></span>
                                    Alasan:
                                    <?= htmlspecialchars($item['alasan']) ?>
                                </p>

                            </div>


                            <div class="cancelled-emission">
                                Tidak ada emisi dihitung untuk trip ini.
                            </div>


                            <button
                                type="button"
                                class="btn-retry"
                                onclick="showHistoryMessage('Silakan masukkan kembali lokasi jemput dan tujuan untuk mencari pengemudi.')"
                            >
                                ↻ Cari Ulang Rute
                            </button>

                        </div>

                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>


        <div class="history-empty" id="historyEmpty" style="display:none;">
            <span>⌕</span>
            <h3>Riwayat tidak ditemukan</h3>
            <p>Coba gunakan kata kunci atau status yang berbeda.</p>
        </div>

    </section>


    <!-- RINGKASAN JUMLAH -->
    <section class="history-pagination">
        <span id="historyCount" data-total="<?= (int) $total ?>">
            <?= $total > 0
                ? 'Menampilkan ' . $total . ' dari total ' . $total . ' riwayat perjalanan'
                : 'Belum ada riwayat perjalanan' ?>
        </span>
    </section>

    <!-- VOLTARA INFORMATION -->
    <section class="history-principle">

        <div class="principle-icon">
        ✓
        </div>

        <div>
            <strong>PRINSIP KESEPAKATAN NYATA VOLTARA</strong>

            <p>
                Tarif yang Anda sepakati 100% langsung diserahkan kepada
                Mitra Pengemudi EV tanpa potongan komisi yang memberatkan.
                Bersih udaranya, adil rezekinya!
            </p>
        </div>

    </section>

</main>


<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';
?>
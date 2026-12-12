
<?php
/**
 * views/pages/public/riwayat-pemesanan.php
 * Halaman Riwayat Pemesanan VOLTARA
 * Front-end only - PHP Native
 */

require_once __DIR__ . '/../../../bootstrap.php';

$user = requirePageLogin('/views/pages/public/login.php');
setActiveMode('penumpang');

$pageTitle = 'VOLTARA - Riwayat Pemesanan';
$pageCss   = 'riwayat-pemesanan.css';
$pageJs    = 'public/riwayat-pemesanan.js';
$activePage = 'riwayat';

// ========================================
// DATA CONTOH RIWAYAT PERJALANAN
// ========================================

$riwayat = [
    [
        'tanggal' => '16 Nov 2025',
        'waktu' => '08:30 WIB',
        'id' => '#VLT-20251116-44',
        'jemput' => 'Grand City Mall, Gubeng',
        'tujuan' => 'Stasiun Surabaya Gubeng Baru (Pintu Barat)',
        'driver' => 'Pak Joko Santoso',
        'kendaraan' => 'BYD M6 Superior (L 1890 EV)',
        'inisial' => 'JS',
        'status' => 'Selesai',
        'pembayaran' => 'Bayar Tunai Rp35.000',
        'harga' => 'Rp35.000',
        'metode' => 'Tunai'
    ],
    [
        'tanggal' => '12 Nov 2025',
        'waktu' => '17:45 WIB',
        'id' => '#VLT-20251112-18',
        'jemput' => 'Terminal 1 Bandara Internasional Juanda',
        'tujuan' => 'Lobby Pakuwon Mall Surabaya Barat',
        'driver' => 'Ibu Rina Wulandari',
        'kendaraan' => 'Innova Zenix EV (L 1024 EV)',
        'inisial' => 'RW',
        'status' => 'Selesai',
        'pembayaran' => 'QRIS Driver Rp110.000',
        'harga' => 'Rp110.000',
        'metode' => 'QRIS'
    ],
    [
        'tanggal' => '08 Nov 2025',
        'waktu' => '19:15 WIB',
        'id' => '#VLT-20251108-72',
        'jemput' => 'Tunjungan Plaza 4 (Lobby Drop-Off)',
        'tujuan' => 'Graha Family Golf Clubhouse',
        'driver' => 'Pak Dimas Wahyu',
        'kendaraan' => 'Hyundai Ioniq 5 (W 1717 EV)',
        'inisial' => 'DW',
        'status' => 'Selesai',
        'pembayaran' => 'Bayar Tunai Rp52.000',
        'harga' => 'Rp52.000',
        'metode' => 'Tunai'
    ],
    [
        'tanggal' => '02 Nov 2025',
        'waktu' => '11:10 WIB',
        'id' => '#VLT-20251102-05',
        'jemput' => 'Galaxy Mall 1',
        'tujuan' => 'RSUD Dr. Soetomo',
        'driver' => '-',
        'kendaraan' => '-',
        'inisial' => '-',
        'status' => 'Dibatalkan',
        'pembayaran' => 'Biaya Pembatalan: Rp0 (Bebas Denda)',
        'harga' => 'Rp0',
        'metode' => '-',
        'alasan' => 'Tawaran kesepakatan harga dari driver belum cocok dengan estimasi perjalanan.'
    ]
];

// ========================================
// RENDER HALAMAN
// ========================================

ob_start();
?>

<main class="history-page">

    <!-- PAGE HEADING -->
    <section class="history-heading">

        <div class="history-label">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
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
                    28 <small>Trip</small>
                </div>

                <span class="summary-note">
                    <span class="green-dot"></span>
                    100% Mobil Listrik Murni
                </span>
            </div>

            <div class="summary-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</div>

        </div>


        <div class="summary-card">

            <div class="summary-information">
                <span class="summary-caption">KESEPAKATAN TARIF</span>

                <div class="summary-value">
                    18% <small>Rata-rata Lebih Hemat</small>
                </div>

                <span class="summary-note">
                    Deal langsung tanpa<br>
                    markup dinamis
                </span>
            </div>

            <div class="summary-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 8h15"/><path d="M15 4l4 4-4 4"/><path d="M20 16H5"/><path d="M9 12l-4 4 4 4"/>
    </svg>
</div>

        </div>

    </section>


    <!-- ACTIVE TRIP -->
    <section class="active-trip-card">

        <div class="active-trip-header">

            <div class="active-trip-status">
                <span class="green-dot"></span>

                <span class="active-status-pill">
                    PERJALANAN AKTIF • MENUJU TUJUAN
                </span>

                <span class="active-time">
                    Hari ini, 14:20 WIB
                </span>
            </div>

            <div class="active-trip-id">
                <span>ID: #VLT-20251118-09</span>
                <span class="deal-badge">Deal Mandiri</span>
            </div>

        </div>


        <div class="active-trip-content">

            <!-- DRIVER INFORMATION -->
            <div class="active-driver">

                <div class="driver-photo">
                    <img
                        src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&h=150&fit=crop"
                        alt="Foto pengemudi"
                    >
                </div>

                <div class="driver-information">
                    <h3>Pak Hendra Gunawan</h3>
                    <span>(1.240 Trip EV)</span>

                    <div class="driver-vehicle">
                        Toyota Innova Zenix EV
                        <span>B 2042 EV</span>
                    </div>
                </div>

            </div>


            <!-- ROUTE INFORMATION -->
            <div class="active-route">

                <div class="route-item">
                    <span class="route-marker pickup-marker"></span>

                    <div>
                        <small>TITIK JEMPUT</small>
                        <strong>Kopi Kenangan Merr, Surabaya Timur</strong>
                    </div>
                </div>


                <div class="route-item">
                    <span class="route-marker destination-marker"></span>

                    <div>
                        <small>TUJUAN ANTAR</small>
                        <strong>Kampus UPN Veteran Jawa Timur, Rungkut</strong>
                    </div>
                </div>


              <div class="route-distance">
    <span>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6C9.5 14.5 12 13 13 12"/>
        </svg>
        8,4 km
    </span>
    <span>•</span>
    <span>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
        </svg>
        Estimasi Tiba: ~12 Menit
    </span>
</div>

            </div>


            <!-- PRICE AND ACTION -->
            <div class="active-trip-payment">

                <span class="payment-caption">
                    KESEPAKATAN TARIF (DEAL)
                </span>

                <strong class="active-price">Rp38.000</strong>

                <small>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
    Tunai Pas Saat Sampai
</small>

<button type="button" class="btn-live-map" onclick="showHistoryMessage('Fitur peta live akan dihubungkan dengan sistem lokasi pengemudi.')">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>
    </svg>
    Pantau di Peta Live
</button>

<button type="button" class="btn-whatsapp" onclick="showHistoryMessage('Fitur WhatsApp Driver akan dihubungkan dengan nomor pengemudi.')">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.4A9 9 0 1 1 21 12z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8a4 4 0 0 1-2-2l.8-1-1-2z"/>
    </svg>
    WhatsApp Driver
</button>

            </div>

        </div>

    </section>


    <!-- FILTER AND SEARCH -->
    <section class="history-toolbar">

        <div class="history-tabs">

            <button class="history-tab active" data-filter="Semua">
                Semua Status (28)
            </button>

            <button class="history-tab" data-filter="Selesai">
                Selesai (24)
            </button>

            <button class="history-tab" data-filter="Dibatalkan">
                Dibatalkan (3)
            </button>

            <button class="history-tab" data-filter="Dalam Perjalanan">
                <span class="green-dot"></span>
                Dalam Perjalanan (1)
            </button>

        </div>


        <div class="history-search-area">

            <select id="historyDateFilter" class="history-date-filter">
                <option value="all">Semua Waktu</option>
                <option value="november">November 2025</option>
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

<span class="history-car-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M5 17H3v-5l2-5h14l2 5v5h-2"/><path d="M3 12h18"/><circle cx="7.5" cy="17" r="2"/><circle cx="16.5" cy="17" r="2"/><path d="M9.5 17h5"/>
    </svg>
</span>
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
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
    Selesai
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

                           <a href="pesan-kendaraan.php" class="btn-book-again">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4v5h-5"/>
    </svg>
    Pesan Lagi
</a>

<button type="button" class="btn-receipt" onclick="showReceipt(<?= $index ?>)">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6"/><path d="M9 12h6"/>
    </svg>
    E-Receipt
</button>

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


                           <button type="button" class="btn-retry" onclick="showHistoryMessage('Silakan masukkan kembali lokasi jemput dan tujuan untuk mencari pengemudi.')">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4v5h-5"/>
    </svg>
    Cari Ulang Rute
</button>

                        </div>

                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>


        <div class="history-empty" id="historyEmpty" style="display:none;">
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>
    </svg>
</span>            <h3>Riwayat tidak ditemukan</h3>
            <p>Coba gunakan kata kunci atau status yang berbeda.</p>
        </div>

    </section>


    <!-- PAGINATION -->
    <section class="history-pagination">

        <span id="historyCount">
            Menampilkan 1 – 4 dari total 28 riwayat perjalanan
        </span>

        <div class="pagination-buttons">

            <button type="button" disabled>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M15 6l-6 6 6 6"/>
    </svg>
    Sebelumnya
</button>

            <button type="button" class="page-number active">
                1
            </button>

            <button type="button" class="page-number" onclick="showHistoryMessage('Halaman 2 merupakan contoh tampilan front-end.')">
                2
            </button>

            <button type="button" class="page-number" onclick="showHistoryMessage('Halaman 3 merupakan contoh tampilan front-end.')">
                3
            </button>

            <span>...</span>

            <button type="button" class="page-number" onclick="showHistoryMessage('Halaman 7 merupakan contoh tampilan front-end.')">
                7
            </button>

            <button type="button" onclick="showHistoryMessage('Data halaman berikutnya akan tersedia setelah database terhubung.')">
    Berikutnya
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9 6l6 6-6 6"/>
    </svg>
</button>

        </div>

    </section>


    <!-- VOLTARA INFORMATION -->
    <section class="history-principle">

       <div class="principle-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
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

<?php
// helpers/trip_data.php
// Query data nyata untuk halaman PHP: riwayat penumpang, struk, dan pendapatan driver.
// Dipanggil langsung dari view (tanpa lewat api/index.php), jadi tidak perlu fetch tambahan.

require_once BASE_PATH . '/controllers/order_controller.php';   // fareCalculate(), ORDER_ACTIVE

const TRIP_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const TRIP_HARI  = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];   // urutan date('w')

function tripDate(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    $t = strtotime($datetime);
    return date('d', $t) . ' ' . TRIP_BULAN[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
}

function tripTime(?string $datetime): string
{
    return $datetime ? date('H:i', strtotime($datetime)) . ' WIB' : '-';
}

function tripInitials(?string $name): string
{
    $words = preg_split('/\s+/', trim((string) $name));
    if (count($words) >= 2) {
        return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    }
    return $words[0] !== '' ? strtoupper(mb_substr($words[0], 0, 2)) : '-';
}

function tripMethodLabel(?string $method): string
{
    return [
        'tunai'    => 'Tunai',
        'transfer' => 'Transfer',
        'qris'     => 'QRIS',
        'e_wallet' => 'E-Wallet',
    ][$method ?? ''] ?? 'Tunai';
}

function tripReceiptNumber(array $row): string
{
    return 'VOL-' . date('Ymd', strtotime($row['created_at'])) . '-' . str_pad((string) $row['id_pesanan'], 3, '0', STR_PAD_LEFT);
}

/** Riwayat dan pesanan aktif milik penumpang, siap ditampilkan di riwayat-pemesanan.php. */
function passengerTrips(int $userId): array
{
    $s = db()->prepare(
        'SELECT p.*, u.nama AS nama_driver, d.merek_tipe, d.plat_nomor, d.lat AS driver_lat, d.lng AS driver_lng,
                u.no_hp AS hp_driver, dp.waktu_jemput, dp.waktu_selesai, dp.metode_bayar,
                (SELECT COUNT(*) FROM pesanan t WHERE t.id_drivers = d.id_drivers AND t.status = \'selesai\') AS jumlah_trip
         FROM pesanan p
         LEFT JOIN drivers d ON d.id_drivers = p.id_drivers
         LEFT JOIN users u ON u.id_users = d.id_users
         LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
         WHERE p.id_penumpang = ?
         ORDER BY p.id_pesanan DESC
         LIMIT 200'
    );
    $s->execute([$userId]);

    $items  = [];
    $active = null;
    $count  = ['semua' => 0, 'selesai' => 0, 'dibatalkan' => 0, 'berjalan' => 0];
    $saving = [];
    $months = [];

    foreach ($s->fetchAll() as $row) {
        $status = $row['status'];

        // Pesanan yang masih mencari driver belum punya perjalanan, jadi tidak masuk daftar riwayat.
        if (in_array($status, ['mencari', 'menawar'], true)) {
            continue;
        }

        // Pesanan yang sedang berjalan tampil di kartu "Perjalanan Aktif", bukan di daftar riwayat.
        if (in_array($status, ['diterima', 'tiba', 'berjalan'], true)) {
            $active = $row;
            $count['berjalan']++;
            continue;
        }

        if ($status === 'selesai') {
            $label = 'Selesai';
            $count['selesai']++;
            $rec = fareCalculate((float) $row['jarak_km'])['rekomendasi'];
            if ($rec > 0 && $row['harga_sepakat']) {
                $saving[] = ($rec - (int) $row['harga_sepakat']) / $rec * 100;
            }
        } else {
            $label = 'Dibatalkan';
            $count['dibatalkan']++;
        }
        $count['semua']++;

        $waktu = $row['waktu_jemput'] ?: $row['created_at'];
        $month = date('Y-m', strtotime($row['created_at']));
        $months[$month] = TRIP_BULAN[(int) date('n', strtotime($row['created_at'])) - 1] . ' ' . date('Y', strtotime($row['created_at']));

        $harga = (int) ($row['harga_sepakat'] ?? 0);
        $metode = tripMethodLabel($row['metode_bayar']);

        if ($label === 'Dibatalkan') {
            $pembayaran = 'Biaya Pembatalan: Rp0 (Bebas Denda)';
            $alasan = $row['id_drivers']
                ? 'Pesanan dibatalkan setelah driver dipilih.'
                : 'Pesanan dibatalkan saat masih mencari driver.';
        } else {
            $pembayaran = ($metode === 'Tunai' ? 'Bayar Tunai ' : $metode . ' ') . rupiah($harga);
            $alasan = '';
        }

        $items[] = [
            'id_pesanan' => (int) $row['id_pesanan'],
            'tanggal'    => tripDate($row['created_at']),
            'waktu'      => tripTime($waktu),
            'bulan'      => $month,
            'id'         => '#' . tripReceiptNumber($row),
            'jemput'     => $row['alamat_jemput'],
            'tujuan'     => $row['alamat_tujuan'],
            'driver'     => $row['nama_driver'] ?: '-',
            'kendaraan'  => $row['nama_driver'] ? $row['merek_tipe'] . ' (' . $row['plat_nomor'] . ')' : '-',
            'inisial'    => $row['nama_driver'] ? tripInitials($row['nama_driver']) : '-',
            'status'     => $label,
            'pembayaran' => $pembayaran,
            'harga'      => rupiah($harga),
            'metode'     => $row['nama_driver'] ? $metode : '-',
            'alasan'     => $alasan,
        ];
    }

    $avgSaving = $saving ? max(0, (int) round(array_sum($saving) / count($saving))) : 0;
    krsort($months);

    return [
        'items'      => $items,
        'active'     => $active,
        'count'      => $count,
        'avg_saving' => $avgSaving,
        'months'     => $months,
    ];
}

/**
 * Data struk satu pesanan selesai milik penumpang.
 * $idPesanan = 0 berarti pesanan selesai terakhir.
 */
function passengerReceipt(int $userId, int $idPesanan = 0): ?array
{
    $sql = 'SELECT p.*, u.nama AS nama_driver, d.merek_tipe, d.plat_nomor,
                   dp.waktu_jemput, dp.waktu_selesai, dp.total_bayar, dp.metode_bayar,
                   (SELECT 1 FROM ulasan r WHERE r.id_pesanan = p.id_pesanan LIMIT 1) AS sudah_ulasan
            FROM pesanan p
            LEFT JOIN drivers d ON d.id_drivers = p.id_drivers
            LEFT JOIN users u ON u.id_users = d.id_users
            LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
            WHERE p.id_penumpang = ? AND p.status = \'selesai\'';
    $args = [$userId];

    if ($idPesanan > 0) {
        $sql   .= ' AND p.id_pesanan = ?';
        $args[] = $idPesanan;
    }
    $s = db()->prepare($sql . ' ORDER BY p.id_pesanan DESC LIMIT 1');
    $s->execute($args);
    $row = $s->fetch();

    if (!$row) {
        return null;
    }

    $mulai   = $row['waktu_jemput'] ? strtotime($row['waktu_jemput']) : null;
    $selesai = $row['waktu_selesai'] ? strtotime($row['waktu_selesai']) : null;
    $menit   = ($mulai && $selesai) ? max(1, (int) round(($selesai - $mulai) / 60)) : null;
    $durasi  = $menit === null ? '-' : ($menit >= 60 ? intdiv($menit, 60) . 'j ' . ($menit % 60) . 'm' : $menit . ' menit');

    $total = (int) ($row['total_bayar'] ?? $row['harga_sepakat']);

    return [
        'id_pesanan'    => (int) $row['id_pesanan'],
        'receiptNumber' => tripReceiptNumber($row),
        'dateLabel'     => tripDate($row['waktu_selesai'] ?: $row['created_at']),
        'pickupTime'    => tripTime($row['waktu_jemput']),
        'finishTime'    => tripTime($row['waktu_selesai']),
        'vehicle'       => $row['merek_tipe'] ?: 'Kendaraan VOLTARA',
        'plate'         => $row['plat_nomor'] ?: '-',
        'pickup'        => $row['alamat_jemput'],
        'dest'          => $row['alamat_tujuan'],
        'distance'      => number_format((float) $row['jarak_km'], 1, ',', '.') . ' km',
        'duration'      => $durasi,
        'driverName'    => $row['nama_driver'] ?: 'Driver VOLTARA',
        'price'         => $total,
        'method'        => tripMethodLabel($row['metode_bayar']),
        'reviewed'      => (bool) $row['sudah_ulasan'],
    ];
}

/** Beberapa perjalanan selesai terakhir untuk panel "Riwayat Terkini" di halaman struk. */
function passengerRecentTrips(int $userId, int $limit = 4): array
{
    $s = db()->prepare(
        'SELECT p.id_pesanan, p.alamat_jemput, p.alamat_tujuan, p.harga_sepakat, p.created_at, dp.waktu_selesai, dp.metode_bayar
         FROM pesanan p LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
         WHERE p.id_penumpang = ? AND p.status = \'selesai\'
         ORDER BY p.id_pesanan DESC LIMIT ' . (int) $limit
    );
    $s->execute([$userId]);
    return $s->fetchAll();
}

/** Ringkasan pendapatan driver: hari ini, 7 hari terakhir, dan daftar transaksi. */
function driverEarnings(int $idDrivers): array
{
    $s = db()->prepare(
        'SELECT p.id_pesanan, p.alamat_jemput, p.alamat_tujuan, p.jarak_km, p.harga_awal, p.harga_sepakat,
                u.nama AS nama_penumpang, dp.waktu_selesai, dp.metode_bayar
         FROM pesanan p
         JOIN users u ON u.id_users = p.id_penumpang
         JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
         WHERE p.id_drivers = ? AND p.status = \'selesai\' AND dp.waktu_selesai >= ?
         ORDER BY dp.waktu_selesai DESC'
    );
    $s->execute([$idDrivers, date('Y-m-d 00:00:00', strtotime('-29 days'))]);

    $today     = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    $perDay = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $perDay[$d] = ['day' => TRIP_HARI[(int) date('w', strtotime($d))], 'amount' => 0];
    }

    $todayTotal = 0;
    $todayTrips = 0;
    $yesterdayTotal = 0;
    $transactions = [];

    foreach ($s->fetchAll() as $row) {
        $day   = date('Y-m-d', strtotime($row['waktu_selesai']));
        $fare  = (int) $row['harga_sepakat'];

        if (isset($perDay[$day])) {
            $perDay[$day]['amount'] += $fare;
        }
        if ($day === $today) {
            $todayTotal += $fare;
            $todayTrips++;
        }
        if ($day === $yesterday) {
            $yesterdayTotal += $fare;
        }

        $rec = fareCalculate((float) $row['jarak_km'])['rekomendasi'];
        $isRecommended = $fare === $rec;

        $transactions[] = [
            'initials'    => tripInitials($row['nama_penumpang']),
            'name'        => $row['nama_penumpang'],
            'distance'    => number_format((float) $row['jarak_km'], 1, ',', '.') . ' km',
            'pickup'      => $row['alamat_jemput'],
            'destination' => $row['alamat_tujuan'],
            'fare'        => $fare,
            'type'        => $isRecommended ? 'cash' : 'deal',
            'category'    => $isRecommended ? 'rekomendasi' : 'tawar',
            'time'        => tripDate($row['waktu_selesai']) . ', ' . tripTime($row['waktu_selesai']),
            'is_today'    => $day === $today,
        ];
    }

    $growth = $yesterdayTotal > 0 ? (int) round(($todayTotal - $yesterdayTotal) / $yesterdayTotal * 100) : null;

    return [
        'today_total'  => $todayTotal,
        'today_trips'  => $todayTrips,
        'today_avg'    => $todayTrips ? (int) round($todayTotal / $todayTrips) : 0,
        'growth'       => $growth,
        'weekly'       => array_values($perDay),
        'transactions' => $transactions,
    ];
}
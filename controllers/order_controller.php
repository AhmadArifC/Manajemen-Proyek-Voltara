<?php
// controllers/order_controller.php
// Sisi penumpang: buat pesanan, pantau tawaran, pilih driver, batalkan.

const ORDER_ACTIVE = ['mencari', 'menawar', 'diterima', 'tiba', 'berjalan'];

/** Rumus sama dengan pesan-kendaraan.js. Server yang menjadi acuan resmi. */
function fareCalculate(float $distanceKm): array
{
    $f    = config('fare');
    $step = $f['step'];

    $recommended = max($f['minimum'], (int) ceil(($distanceKm * $f['rate_per_km']) / $step) * $step);
    $min = (int) ceil(($recommended * $f['floor_ratio']) / $step) * $step;
    $max = (int) ceil(($recommended * $f['ceil_ratio']) / $step) * $step;

    return ['rekomendasi' => $recommended, 'tarif_min' => $min, 'tarif_max' => $max];
}

/**
 * POST JSON. Input: alamat_jemput, jemput_lat, jemput_lng, alamat_tujuan, tujuan_lat, tujuan_lng,
 * jarak_km (hasil OSRM dari browser), harga_awal.
 */
function orderCreate(array $in): array
{
    $user = requireRole('penumpang');

    $alamatJemput = inputString($in, 'alamat_jemput');
    $alamatTujuan = inputString($in, 'alamat_tujuan');
    $jLat = inputFloat($in, 'jemput_lat');
    $jLng = inputFloat($in, 'jemput_lng');
    $tLat = inputFloat($in, 'tujuan_lat');
    $tLng = inputFloat($in, 'tujuan_lng');
    $jarak = inputFloat($in, 'jarak_km');

    if (mb_strlen($alamatJemput) < 3 || mb_strlen($alamatTujuan) < 3) {
        throw new ApiException('Alamat jemput dan tujuan wajib diisi.', 422);
    }
    if (!validCoordinate($jLat, $jLng) || !validCoordinate($tLat, $tLng)) {
        throw new ApiException('Koordinat lokasi tidak valid.', 422);
    }
    if ($jarak === null || $jarak <= 0 || $jarak > 150) {
        throw new ApiException('Jarak perjalanan tidak valid.', 422);
    }

    // Pemeriksaan kewajaran: jarak jalan tidak mungkin jauh lebih pendek atau lebih panjang dari garis lurus.
    $lurus = haversineKm($jLat, $jLng, $tLat, $tLng);
    if ($lurus < 0.1) {
        throw new ApiException('Lokasi jemput dan tujuan terlalu dekat.', 422);
    }
    if ($jarak < $lurus * 0.9 || $jarak > $lurus * 3 + 2) {
        throw new ApiException('Jarak perjalanan tidak sesuai dengan lokasi yang dipilih.', 422);
    }

    $fare  = fareCalculate($jarak);
    $harga = inputInt($in, 'harga_awal');

    if ($harga < $fare['tarif_min'] || $harga > $fare['tarif_max']) {
        throw new ApiException(
            'Tawaran harus antara ' . rupiah($fare['tarif_min']) . ' dan ' . rupiah($fare['tarif_max']) . '.',
            422
        );
    }

    $active = db()->prepare('SELECT id_pesanan FROM pesanan WHERE id_penumpang = ? AND status IN (' . sqlList(ORDER_ACTIVE) . ') LIMIT 1');
    $active->execute([$user['id']]);
    if ($active->fetchColumn()) {
        throw new ApiException('Kamu masih punya pesanan yang berjalan. Selesaikan atau batalkan dulu.', 409);
    }

    $stmt = db()->prepare(
        'INSERT INTO pesanan
            (id_penumpang, alamat_jemput, jemput_lat, jemput_lng, alamat_tujuan, tujuan_lat, tujuan_lng,
             jarak_km, tarif_min, tarif_max, harga_awal)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $user['id'], $alamatJemput, $jLat, $jLng, $alamatTujuan, $tLat, $tLng,
        round($jarak, 2), $fare['tarif_min'], $fare['tarif_max'], $harga,
    ]);

    return ['id_pesanan' => (int) db()->lastInsertId()] + $fare;
}

/**
 * GET. Input opsional: id_pesanan (kosong = pesanan aktif terakhir).
 * Dipanggil berulang (polling 3 sampai 5 detik) untuk menampilkan tawaran masuk.
 */
function orderStatus(array $in): array
{
    $user = requireRole('penumpang');
    $id   = inputInt($in, 'id_pesanan');

    if ($id === 0) {
        $s = db()->prepare('SELECT id_pesanan FROM pesanan WHERE id_penumpang = ? AND status IN (' . sqlList(ORDER_ACTIVE) . ') ORDER BY id_pesanan DESC LIMIT 1');
        $s->execute([$user['id']]);
        $id = (int) $s->fetchColumn();

        if ($id === 0) {
            return ['order' => null, 'offers' => [], 'driver' => null];
        }
    }

    $s = db()->prepare('SELECT * FROM pesanan WHERE id_pesanan = ? AND id_penumpang = ?');
    $s->execute([$id, $user['id']]);
    $order = $s->fetch();

    if (!$order) {
        throw new ApiException('Pesanan tidak ditemukan.', 404);
    }

    $offers = [];
    if (in_array($order['status'], ['mencari', 'menawar'], true)) {
        $s = db()->prepare(
            'SELECT o.id_penawaran, o.harga_tawar, o.jarak_jemput_km, d.merek_tipe, d.plat_nomor, u.nama AS nama_driver,
                    (SELECT ROUND(AVG(r.rating), 1) FROM ulasan r WHERE r.id_drivers = d.id_drivers) AS rating,
                    (SELECT COUNT(*) FROM ulasan r WHERE r.id_drivers = d.id_drivers) AS jumlah_ulasan
             FROM penawaran o
             JOIN drivers d ON d.id_drivers = o.id_drivers
             JOIN users u ON u.id_users = d.id_users
             WHERE o.id_pesanan = ? AND o.status = \'menunggu\'
             ORDER BY o.harga_tawar ASC, o.jarak_jemput_km ASC'
        );
        $s->execute([$id]);
        $offers = $s->fetchAll();
    }

    $driver = null;
    if ($order['id_drivers'] && in_array($order['status'], ['diterima', 'tiba', 'berjalan', 'selesai'], true)) {
        $s = db()->prepare(
            'SELECT u.nama, u.no_hp, d.merek_tipe, d.plat_nomor, d.lat, d.lng, d.updated_at,
                    (SELECT ROUND(AVG(r.rating), 1) FROM ulasan r WHERE r.id_drivers = d.id_drivers) AS rating,
                    (SELECT COUNT(*) FROM ulasan r WHERE r.id_drivers = d.id_drivers) AS jumlah_ulasan,
                    (SELECT COUNT(*) FROM pesanan t WHERE t.id_drivers = d.id_drivers AND t.status = \'selesai\') AS jumlah_trip
             FROM drivers d JOIN users u ON u.id_users = d.id_users
             WHERE d.id_drivers = ?'
        );
        $s->execute([$order['id_drivers']]);
        $driver = $s->fetch() ?: null;
    }

    // Data tambahan setelah perjalanan selesai: waktu, metode bayar, dan status ulasan.
    $detail      = null;
    $sudahUlasan = false;
    if ($order['status'] === 'selesai') {
        $s = db()->prepare('SELECT waktu_jemput, waktu_selesai, total_bayar, metode_bayar FROM detail_pesanan WHERE id_pesanan = ?');
        $s->execute([$id]);
        $detail = $s->fetch() ?: null;

        $s = db()->prepare('SELECT 1 FROM ulasan WHERE id_pesanan = ? LIMIT 1');
        $s->execute([$id]);
        $sudahUlasan = (bool) $s->fetchColumn();
    }

    return [
        'order'        => $order,
        'offers'       => $offers,
        'driver'       => $driver,
        'detail'       => $detail,
        'sudah_ulasan' => $sudahUlasan,
    ];
}

/** POST. Input: id_pesanan, id_penawaran. */
function orderChooseOffer(array $in): array
{
    $user        = requireRole('penumpang');
    $idPesanan   = inputInt($in, 'id_pesanan');
    $idPenawaran = inputInt($in, 'id_penawaran');

    dbTransaction(function (PDO $pdo) use ($user, $idPesanan, $idPenawaran) {
        $s = $pdo->prepare('SELECT * FROM pesanan WHERE id_pesanan = ? AND id_penumpang = ? FOR UPDATE');
        $s->execute([$idPesanan, $user['id']]);
        $order = $s->fetch();

        if (!$order) {
            throw new ApiException('Pesanan tidak ditemukan.', 404);
        }
        if (!in_array($order['status'], ['mencari', 'menawar'], true)) {
            throw new ApiException('Pesanan ini sudah tidak menerima tawaran.', 409);
        }

        $s = $pdo->prepare("SELECT * FROM penawaran WHERE id_penawaran = ? AND id_pesanan = ? AND status = 'menunggu' FOR UPDATE");
        $s->execute([$idPenawaran, $idPesanan]);
        $offer = $s->fetch();

        if (!$offer) {
            throw new ApiException('Tawaran tidak tersedia lagi.', 404);
        }
        if (driverIsBusy($pdo, (int) $offer['id_drivers'])) {
            throw new ApiException('Driver ini baru saja menerima pesanan lain. Pilih tawaran yang lain.', 409);
        }

        $pdo->prepare("UPDATE penawaran SET status = 'dipilih' WHERE id_penawaran = ?")->execute([$idPenawaran]);
        $pdo->prepare("UPDATE penawaran SET status = 'ditolak' WHERE id_pesanan = ? AND id_penawaran <> ? AND status = 'menunggu'")
            ->execute([$idPesanan, $idPenawaran]);
        $pdo->prepare("UPDATE pesanan SET id_drivers = ?, harga_sepakat = ?, status = 'diterima' WHERE id_pesanan = ?")
            ->execute([$offer['id_drivers'], $offer['harga_tawar'], $idPesanan]);
    });

    return ['message' => 'Driver dipilih. Tunggu penjemputan.'];
}

/** POST. Input: id_pesanan. Bisa dibatalkan sampai driver tiba, tidak setelah perjalanan berjalan. */
function orderCancel(array $in): array
{
    $user = requireRole('penumpang');
    $id   = inputInt($in, 'id_pesanan');

    dbTransaction(function (PDO $pdo) use ($user, $id) {
        $s = $pdo->prepare(
            "UPDATE pesanan SET status = 'dibatalkan'
             WHERE id_pesanan = ? AND id_penumpang = ? AND status IN ('mencari','menawar','diterima','tiba')"
        );
        $s->execute([$id, $user['id']]);

        if ($s->rowCount() === 0) {
            throw new ApiException('Pesanan ini tidak bisa dibatalkan.', 409);
        }

        $pdo->prepare("UPDATE penawaran SET status = 'ditolak' WHERE id_pesanan = ? AND status = 'menunggu'")->execute([$id]);
    });

    return ['message' => 'Pesanan dibatalkan.'];
}
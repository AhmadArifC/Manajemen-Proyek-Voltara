<?php
// controllers/driver_controller.php
// Sisi driver: data kendaraan, dokumen, online/offline, lokasi, tawaran, dan status perjalanan.

const DRIVER_BUSY      = ['diterima', 'tiba', 'berjalan'];
const DRIVER_REQUIRED_DOCS = ['ktp', 'sim', 'stnk'];

// ---------- Fungsi internal ----------

function driverRow(int $userId): ?array
{
    $s = db()->prepare('SELECT * FROM drivers WHERE id_users = ? LIMIT 1');
    $s->execute([$userId]);
    return $s->fetch() ?: null;
}

function driverRequireApproved(int $userId): array
{
    $driver = driverRow($userId);

    if (!$driver) {
        throw new ApiException('Data kendaraan belum diisi.', 404);
    }
    if ($driver['status_verifikasi'] !== 'disetujui') {
        throw new ApiException('Akun driver belum disetujui admin.', 403);
    }
    return $driver;
}

function driverIsBusy(PDO $pdo, int $idDrivers): bool
{
    $s = $pdo->prepare('SELECT 1 FROM pesanan WHERE id_drivers = ? AND status IN (' . sqlList(DRIVER_BUSY) . ') LIMIT 1');
    $s->execute([$idDrivers]);
    return (bool) $s->fetchColumn();
}

/**
 * Hitung ulang status verifikasi driver dari dokumen wajib (KTP, SIM, STNK):
 * ada yang ditolak = ditolak, semuanya disetujui = disetujui, selain itu menunggu.
 * Dipanggil setelah driver unggah dokumen dan setelah admin memeriksa dokumen.
 */
function driverRecalcVerification(int $idDrivers): string
{
    $s = db()->prepare('SELECT jenis_dokumen, status FROM driver_dokumen WHERE id_drivers = ?');
    $s->execute([$idDrivers]);

    $status = [];
    foreach ($s->fetchAll() as $row) {
        $status[$row['jenis_dokumen']] = $row['status'];
    }

    $result   = 'menunggu';
    $approved = 0;
    foreach (DRIVER_REQUIRED_DOCS as $jenis) {
        if (($status[$jenis] ?? null) === 'ditolak') {
            $result = 'ditolak';
            break;
        }
        if (($status[$jenis] ?? null) === 'disetujui') {
            $approved++;
        }
    }
    if ($result !== 'ditolak' && $approved === count(DRIVER_REQUIRED_DOCS)) {
        $result = 'disetujui';
    }

    // Driver yang tidak lagi disetujui otomatis offline.
    db()->prepare(
        "UPDATE drivers SET status_verifikasi = ?,
                status_online = IF(? = 'disetujui', status_online, 'offline')
         WHERE id_drivers = ?"
    )->execute([$result, $result, $idDrivers]);

    return $result;
}

// ---------- Endpoint ----------

/** POST. Input: merek_tipe, plat_nomor. Membuat atau memperbarui data kendaraan. */
function driverRegister(array $in): array
{
    $user = requireRole('driver');

    $merek = inputString($in, 'merek_tipe', 100);
    $plat  = strtoupper(preg_replace('/\s+/', ' ', inputString($in, 'plat_nomor', 15)));

    if (mb_strlen($merek) < 3) {
        throw new ApiException('Merek dan tipe kendaraan wajib diisi.', 422);
    }
    if (!preg_match('/^[A-Z]{1,2} ?\d{1,4} ?[A-Z]{1,3}$/', $plat)) {
        throw new ApiException('Format plat nomor tidak valid. Contoh: L 1234 AB.', 422);
    }

    $dup = db()->prepare('SELECT 1 FROM drivers WHERE plat_nomor = ? AND id_users <> ? LIMIT 1');
    $dup->execute([$plat, $user['id']]);
    if ($dup->fetchColumn()) {
        throw new ApiException('Plat nomor ini sudah terdaftar.', 409);
    }

    $driver = driverRow($user['id']);

    if ($driver) {
        if ($driver['status_verifikasi'] === 'disetujui') {
            throw new ApiException('Data kendaraan yang sudah disetujui tidak bisa diubah sendiri. Hubungi admin.', 409);
        }
        db()->prepare('UPDATE drivers SET merek_tipe = ?, plat_nomor = ? WHERE id_drivers = ?')
            ->execute([$merek, $plat, $driver['id_drivers']]);
        return ['id_drivers' => (int) $driver['id_drivers']];
    }

    db()->prepare('INSERT INTO drivers (id_users, merek_tipe, plat_nomor) VALUES (?, ?, ?)')
        ->execute([$user['id'], $merek, $plat]);

    return ['id_drivers' => (int) db()->lastInsertId()];
}

/** POST multipart. Input: jenis_dokumen, nomor_dokumen, masa_berlaku (Y-m-d, untuk sim/stnk), file. */
function driverUploadDocument(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRow($user['id']);

    if (!$driver) {
        throw new ApiException('Isi data kendaraan dulu sebelum mengunggah dokumen.', 409);
    }

    $jenis = $in['jenis_dokumen'] ?? '';
    if (!in_array($jenis, ['ktp', 'sim', 'stnk', 'foto_kendaraan', 'foto_selfie'], true)) {
        throw new ApiException('Jenis dokumen tidak valid.', 422);
    }

    $nomor = inputString($in, 'nomor_dokumen', 50);
    if (in_array($jenis, DRIVER_REQUIRED_DOCS, true) && $nomor === '') {
        throw new ApiException('Nomor dokumen wajib diisi.', 422);
    }
    if ($jenis === 'ktp' && !preg_match('/^\d{16}$/', $nomor)) {
        throw new ApiException('Nomor KTP harus 16 digit.', 422);
    }

    $berlaku = inputString($in, 'masa_berlaku', 10);
    if ($berlaku !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $berlaku);
        if (!$d || $d->format('Y-m-d') !== $berlaku) {
            throw new ApiException('Format masa berlaku harus YYYY-MM-DD.', 422);
        }
        if ($berlaku < date('Y-m-d')) {
            throw new ApiException('Dokumen sudah kedaluwarsa.', 422);
        }
    } else {
        $berlaku = null;
    }

    $s = db()->prepare('SELECT * FROM driver_dokumen WHERE id_drivers = ? AND jenis_dokumen = ? ORDER BY id_driver_dokumen DESC LIMIT 1');
    $s->execute([$driver['id_drivers'], $jenis]);
    $old = $s->fetch();

    if ($old && $old['status'] === 'disetujui') {
        throw new ApiException('Dokumen ini sudah disetujui dan tidak bisa diganti.', 409);
    }

    $path = saveUploadedImage($_FILES['file'] ?? null, 'dokumen', 'driver' . $driver['id_drivers'] . '_' . $jenis);

    if ($old) {
        db()->prepare(
            "UPDATE driver_dokumen
             SET nomor_dokumen = ?, file_path = ?, masa_berlaku = ?, status = 'menunggu',
                 catatan_admin = NULL, diverifikasi_oleh = NULL, diverifikasi_at = NULL, created_at = ?
             WHERE id_driver_dokumen = ?"
        )->execute([$nomor ?: null, $path, $berlaku, date('Y-m-d H:i:s'), $old['id_driver_dokumen']]);
        deleteStoredFile($old['file_path']);
    } else {
        db()->prepare(
            'INSERT INTO driver_dokumen (id_drivers, jenis_dokumen, nomor_dokumen, file_path, masa_berlaku) VALUES (?, ?, ?, ?, ?)'
        )->execute([$driver['id_drivers'], $jenis, $nomor ?: null, $path, $berlaku]);
    }

    return ['status_verifikasi' => driverRecalcVerification((int) $driver['id_drivers'])];
}

/** GET. Ringkasan akun driver: kendaraan, status dokumen, dan pesanan aktif. */
function driverStatus(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRow($user['id']);

    if (!$driver) {
        return ['driver' => null, 'dokumen' => [], 'pesanan_aktif' => null];
    }

    $s = db()->prepare('SELECT jenis_dokumen, nomor_dokumen, masa_berlaku, status, catatan_admin FROM driver_dokumen WHERE id_drivers = ?');
    $s->execute([$driver['id_drivers']]);

    return [
        'driver'        => $driver,
        'dokumen'       => $s->fetchAll(),
        'pesanan_aktif' => driverActiveJob($driver),
    ];
}

function driverActiveJob(array $driver): ?array
{
    $s = db()->prepare(
        'SELECT p.*, u.nama AS nama_penumpang, u.no_hp AS hp_penumpang
         FROM pesanan p JOIN users u ON u.id_users = p.id_penumpang
         WHERE p.id_drivers = ? AND p.status IN (' . sqlList(DRIVER_BUSY) . ')
         LIMIT 1'
    );
    $s->execute([$driver['id_drivers']]);
    return $s->fetch() ?: null;
}

/** POST. Input: online (true|false), lat, lng. */
function driverSetOnline(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRequireApproved($user['id']);
    $online = filter_var($in['online'] ?? false, FILTER_VALIDATE_BOOLEAN);

    if ($online) {
        $lat = inputFloat($in, 'lat');
        $lng = inputFloat($in, 'lng');

        if ($lat === null && $lng === null) {
            $lat = $driver['lat'] !== null ? (float) $driver['lat'] : null;
            $lng = $driver['lng'] !== null ? (float) $driver['lng'] : null;
        }
        if (!validCoordinate($lat, $lng)) {
            throw new ApiException('Lokasi belum tersedia. Izinkan akses GPS lalu coba lagi.', 422);
        }

        db()->prepare("UPDATE drivers SET status_online = 'online', lat = ?, lng = ? WHERE id_drivers = ?")
            ->execute([$lat, $lng, $driver['id_drivers']]);
    } else {
        if (driverIsBusy(db(), (int) $driver['id_drivers'])) {
            throw new ApiException('Selesaikan perjalanan yang sedang berjalan sebelum offline.', 409);
        }
        db()->prepare("UPDATE drivers SET status_online = 'offline' WHERE id_drivers = ?")
            ->execute([$driver['id_drivers']]);
    }

    return ['status_online' => $online ? 'online' : 'offline'];
}

/** POST. Input: lat, lng. Dipanggil berkala (misalnya tiap 10 detik) saat driver online. */
function driverUpdateLocation(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRequireApproved($user['id']);

    $lat = inputFloat($in, 'lat');
    $lng = inputFloat($in, 'lng');
    if (!validCoordinate($lat, $lng)) {
        throw new ApiException('Koordinat tidak valid.', 422);
    }

    db()->prepare('UPDATE drivers SET lat = ?, lng = ? WHERE id_drivers = ?')
        ->execute([$lat, $lng, $driver['id_drivers']]);

    return ['message' => 'Lokasi diperbarui.'];
}

/** GET. Pesanan terbuka dalam radius jangkauan driver, diurutkan dari yang terdekat. */
function driverNearbyOrders(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRequireApproved($user['id']);

    if ($driver['status_online'] !== 'online' || $driver['lat'] === null) {
        return ['orders' => [], 'message' => 'Aktifkan status online untuk melihat pesanan.'];
    }
    if (driverIsBusy(db(), (int) $driver['id_drivers'])) {
        return ['orders' => [], 'message' => 'Kamu sedang menjalankan pesanan.'];
    }

    $lat    = (float) $driver['lat'];
    $lng    = (float) $driver['lng'];
    $radius = (float) config('nearby_radius_km');

    // Kotak pembatas di SQL (cepat), jarak sebenarnya dihitung di PHP.
    $dLat = $radius / 111.0;
    $dLng = $radius / (111.0 * max(0.01, cos(deg2rad($lat))));

    $s = db()->prepare(
        'SELECT p.id_pesanan, p.alamat_jemput, p.jemput_lat, p.jemput_lng, p.alamat_tujuan, p.jarak_km,
                p.tarif_min, p.tarif_max, p.harga_awal, p.status, p.created_at, u.nama AS nama_penumpang,
                (SELECT o.harga_tawar FROM penawaran o WHERE o.id_pesanan = p.id_pesanan AND o.id_drivers = ? LIMIT 1) AS tawaran_saya
         FROM pesanan p
         JOIN users u ON u.id_users = p.id_penumpang
         WHERE p.status IN (\'mencari\', \'menawar\')
           AND p.id_penumpang <> ?
           AND p.jemput_lat BETWEEN ? AND ?
           AND p.jemput_lng BETWEEN ? AND ?
         ORDER BY p.created_at DESC
         LIMIT 100'
    );
    $s->execute([$driver['id_drivers'], $user['id'], $lat - $dLat, $lat + $dLat, $lng - $dLng, $lng + $dLng]);

    $orders = [];
    foreach ($s->fetchAll() as $row) {
        $jarak = haversineKm($lat, $lng, (float) $row['jemput_lat'], (float) $row['jemput_lng']);
        if ($jarak <= $radius) {
            $row['jarak_jemput_km'] = round($jarak, 2);
            $orders[] = $row;
        }
    }
    usort($orders, fn($a, $b) => $a['jarak_jemput_km'] <=> $b['jarak_jemput_km']);

    return ['orders' => array_slice($orders, 0, 20)];
}

/** POST. Input: id_pesanan, harga_tawar. Mengirim atau memperbarui tawaran driver. */
function driverSubmitOffer(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRequireApproved($user['id']);

    if ($driver['status_online'] !== 'online' || $driver['lat'] === null) {
        throw new ApiException('Aktifkan status online dulu.', 403);
    }

    $idPesanan = inputInt($in, 'id_pesanan');
    $harga     = inputInt($in, 'harga_tawar');

    dbTransaction(function (PDO $pdo) use ($user, $driver, $idPesanan, $harga) {
        $s = $pdo->prepare('SELECT * FROM pesanan WHERE id_pesanan = ? FOR UPDATE');
        $s->execute([$idPesanan]);
        $order = $s->fetch();

        if (!$order || !in_array($order['status'], ['mencari', 'menawar'], true)) {
            throw new ApiException('Pesanan sudah tidak tersedia.', 409);
        }
        if ((int) $order['id_penumpang'] === (int) $user['id']) {
            throw new ApiException('Kamu tidak bisa menawar pesanan milikmu sendiri.', 403);
        }
        if (driverIsBusy($pdo, (int) $driver['id_drivers'])) {
            throw new ApiException('Selesaikan pesananmu yang sedang berjalan dulu.', 409);
        }
        if ($harga < (int) $order['tarif_min'] || $harga > (int) $order['tarif_max']) {
            throw new ApiException(
                'Tawaran harus antara ' . rupiah((int) $order['tarif_min']) . ' dan ' . rupiah((int) $order['tarif_max']) . '.',
                422
            );
        }

        $jarak = round(haversineKm(
            (float) $driver['lat'], (float) $driver['lng'],
            (float) $order['jemput_lat'], (float) $order['jemput_lng']
        ), 2);

        if ($jarak > (float) config('nearby_radius_km')) {
            throw new ApiException('Lokasi jemput di luar jangkauanmu.', 422);
        }

        $s = $pdo->prepare('SELECT id_penawaran, status FROM penawaran WHERE id_pesanan = ? AND id_drivers = ? FOR UPDATE');
        $s->execute([$idPesanan, $driver['id_drivers']]);
        $existing = $s->fetch();

        if ($existing) {
            if ($existing['status'] !== 'menunggu') {
                throw new ApiException('Tawaranmu untuk pesanan ini sudah diproses.', 409);
            }
            $pdo->prepare('UPDATE penawaran SET harga_tawar = ?, jarak_jemput_km = ? WHERE id_penawaran = ?')
                ->execute([$harga, $jarak, $existing['id_penawaran']]);
        } else {
            $pdo->prepare('INSERT INTO penawaran (id_pesanan, id_drivers, harga_tawar, jarak_jemput_km) VALUES (?, ?, ?, ?)')
                ->execute([$idPesanan, $driver['id_drivers'], $harga, $jarak]);
        }

        $pdo->prepare("UPDATE pesanan SET status = 'menawar' WHERE id_pesanan = ? AND status = 'mencari'")
            ->execute([$idPesanan]);
    });

    return ['message' => 'Tawaran terkirim. Tunggu penumpang memilih.'];
}

/**
 * POST. Input: id_pesanan, aksi (tiba | mulai | selesai), metode_bayar (opsional, saat selesai).
 * diterima -> tiba -> berjalan -> selesai
 */
function driverUpdateTrip(array $in): array
{
    $user   = requireRole('driver');
    $driver = driverRequireApproved($user['id']);

    $transitions = [
        'tiba'    => ['diterima', 'tiba'],
        'mulai'   => ['tiba', 'berjalan'],
        'selesai' => ['berjalan', 'selesai'],
    ];

    $aksi = $in['aksi'] ?? '';
    if (!isset($transitions[$aksi])) {
        throw new ApiException('Aksi tidak valid.', 422);
    }
    [$from, $to] = $transitions[$aksi];

    $idPesanan = inputInt($in, 'id_pesanan');
    $metode    = in_array($in['metode_bayar'] ?? '', ['tunai', 'transfer', 'qris', 'e_wallet'], true)
        ? $in['metode_bayar'] : 'tunai';

    dbTransaction(function (PDO $pdo) use ($driver, $idPesanan, $aksi, $from, $to, $metode) {
        $s = $pdo->prepare('SELECT * FROM pesanan WHERE id_pesanan = ? AND id_drivers = ? FOR UPDATE');
        $s->execute([$idPesanan, $driver['id_drivers']]);
        $order = $s->fetch();

        if (!$order) {
            throw new ApiException('Pesanan tidak ditemukan.', 404);
        }
        if ($order['status'] !== $from) {
            throw new ApiException('Status pesanan tidak sesuai untuk aksi ini.', 409);
        }

        $pdo->prepare('UPDATE pesanan SET status = ? WHERE id_pesanan = ?')->execute([$to, $idPesanan]);

        if ($aksi === 'mulai') {
            $pdo->prepare('INSERT INTO detail_pesanan (id_pesanan, waktu_jemput, total_bayar, metode_bayar) VALUES (?, ?, ?, ?)')
                ->execute([$idPesanan, date('Y-m-d H:i:s'), $order['harga_sepakat'], 'tunai']);
        }

        if ($aksi === 'selesai') {
            $pdo->prepare('UPDATE detail_pesanan SET waktu_selesai = ?, metode_bayar = ? WHERE id_pesanan = ?')
                ->execute([date('Y-m-d H:i:s'), $metode, $idPesanan]);
        }
    });

    return ['status' => $to];
}
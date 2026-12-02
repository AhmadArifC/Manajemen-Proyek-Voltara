<?php
// controllers/review_controller.php
// Ulasan penumpang dan riwayat perjalanan (penumpang maupun driver).

/** POST. Input: id_pesanan, rating (1 sampai 5), komentar. */
function reviewCreate(array $in): array
{
    $user = requireRole('penumpang');

    $idPesanan = inputInt($in, 'id_pesanan');
    $rating    = inputInt($in, 'rating');
    $komentar  = inputString($in, 'komentar', 500);

    if ($rating < 1 || $rating > 5) {
        throw new ApiException('Rating harus antara 1 sampai 5.', 422);
    }

    $s = db()->prepare('SELECT id_drivers, status FROM pesanan WHERE id_pesanan = ? AND id_penumpang = ?');
    $s->execute([$idPesanan, $user['id']]);
    $order = $s->fetch();

    if (!$order) {
        throw new ApiException('Pesanan tidak ditemukan.', 404);
    }
    if ($order['status'] !== 'selesai' || !$order['id_drivers']) {
        throw new ApiException('Ulasan hanya bisa diberikan setelah perjalanan selesai.', 409);
    }

    try {
        db()->prepare('INSERT INTO ulasan (id_pesanan, id_penumpang, id_drivers, rating, komentar) VALUES (?, ?, ?, ?, ?)')
            ->execute([$idPesanan, $user['id'], $order['id_drivers'], $rating, $komentar !== '' ? $komentar : null]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            throw new ApiException('Kamu sudah memberi ulasan untuk perjalanan ini.', 409);
        }
        throw $e;
    }

    return ['message' => 'Terima kasih atas ulasanmu.'];
}

/** GET. Input opsional: page. Riwayat pesanan selesai atau dibatalkan milik pengguna yang login. */
function historyList(array $in): array
{
    $user    = requireRole('penumpang', 'driver');
    $page    = max(1, inputInt($in, 'page'));
    $perPage = 20;
    $offset  = ($page - 1) * $perPage;

    if ($user['role'] === 'penumpang') {
        $sql = 'SELECT p.id_pesanan, p.alamat_jemput, p.alamat_tujuan, p.jarak_km, p.harga_sepakat, p.status, p.created_at,
                       dp.waktu_selesai, dp.metode_bayar,
                       u.nama AS nama_driver, d.plat_nomor, r.rating, r.komentar
                FROM pesanan p
                LEFT JOIN drivers d ON d.id_drivers = p.id_drivers
                LEFT JOIN users u ON u.id_users = d.id_users
                LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                LEFT JOIN ulasan r ON r.id_pesanan = p.id_pesanan
                WHERE p.id_penumpang = ? AND p.status IN (\'selesai\', \'dibatalkan\')';
        $param = $user['id'];
    } else {
        $driver = driverRow($user['id']);
        if (!$driver) {
            return ['items' => [], 'page' => $page];
        }
        $sql = 'SELECT p.id_pesanan, p.alamat_jemput, p.alamat_tujuan, p.jarak_km, p.harga_sepakat, p.status, p.created_at,
                       dp.waktu_selesai, dp.metode_bayar,
                       u.nama AS nama_penumpang, r.rating, r.komentar
                FROM pesanan p
                JOIN users u ON u.id_users = p.id_penumpang
                LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                LEFT JOIN ulasan r ON r.id_pesanan = p.id_pesanan
                WHERE p.id_drivers = ? AND p.status IN (\'selesai\', \'dibatalkan\')';
        $param = $driver['id_drivers'];
    }

    // LIMIT dan OFFSET dari integer yang sudah dipaksa (int), aman untuk disisipkan langsung.
    $s = db()->prepare($sql . ' ORDER BY p.id_pesanan DESC LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset);
    $s->execute([$param]);

    return ['items' => $s->fetchAll(), 'page' => $page];
}

<?php
// controllers/admin_controller.php
// Verifikasi dokumen dan persetujuan driver oleh admin.

require_once BASE_PATH . '/controllers/driver_controller.php';

/** Ambil seluruh data driver beserta dokumennya untuk halaman antrean verifikasi admin. */
function adminAllDriversForVerification(): array
{
    $drivers = db()->query(
        "SELECT d.id_drivers, d.id_users, d.merek_tipe, d.plat_nomor, d.status_verifikasi, d.status_online, d.updated_at,
                u.nama, u.email, u.no_hp, u.created_at AS user_created_at
         FROM drivers d
         JOIN users u ON u.id_users = d.id_users
         ORDER BY FIELD(d.status_verifikasi, 'menunggu', 'ditolak', 'disetujui'), d.updated_at DESC"
    )->fetchAll();

    $docsStmt = db()->prepare(
        'SELECT id_driver_dokumen, jenis_dokumen, nomor_dokumen, file_path, masa_berlaku, status, catatan_admin, diverifikasi_at, created_at
         FROM driver_dokumen
         WHERE id_drivers = ?
         ORDER BY id_driver_dokumen ASC'
    );

    foreach ($drivers as &$driver) {
        $docsStmt->execute([$driver['id_drivers']]);
        $docs = $docsStmt->fetchAll();
        $driver['dokumen'] = $docs;

        $byType = [];
        foreach ($docs as $doc) {
            $byType[$doc['jenis_dokumen']] = $doc;
        }
        $driver['dokumen_map'] = $byType;
    }
    unset($driver);

    return $drivers;
}

/** Ambil detail satu driver beserta dokumen & ID antrean berikutnya. */
function adminDriverDetail(int $idDrivers): ?array
{
    $s = db()->prepare(
        "SELECT d.*, u.nama, u.email, u.no_hp, u.foto, u.created_at AS user_created_at
         FROM drivers d
         JOIN users u ON u.id_users = d.id_users
         WHERE d.id_drivers = ?
         LIMIT 1"
    );
    $s->execute([$idDrivers]);
    $driver = $s->fetch();
    if (!$driver) {
        return null;
    }

    $docsStmt = db()->prepare(
        'SELECT id_driver_dokumen, jenis_dokumen, nomor_dokumen, file_path, masa_berlaku, status, catatan_admin, diverifikasi_at, created_at
         FROM driver_dokumen
         WHERE id_drivers = ?
         ORDER BY id_driver_dokumen ASC'
    );
    $docsStmt->execute([$idDrivers]);
    $docs = $docsStmt->fetchAll();

    $byType = [];
    foreach ($docs as $doc) {
        $byType[$doc['jenis_dokumen']] = $doc;
    }

    $nextStmt = db()->prepare(
        "SELECT d.id_drivers, d.merek_tipe, d.plat_nomor, u.nama
         FROM drivers d
         JOIN users u ON u.id_users = d.id_users
         WHERE d.id_drivers <> ? AND d.status_verifikasi IN ('menunggu', 'ditolak')
         ORDER BY d.updated_at ASC
         LIMIT 1"
    );
    $nextStmt->execute([$idDrivers]);
    $next = $nextStmt->fetch() ?: null;

    $driver['dokumen'] = $docs;
    $driver['dokumen_map'] = $byType;
    $driver['next_driver'] = $next;

    return $driver;
}

/** GET. Driver yang punya dokumen berstatus menunggu, beserta seluruh dokumennya. */
function adminPendingDrivers(array $in): array
{
    requireRole('admin');

    $drivers = db()->query(
        "SELECT d.id_drivers, d.merek_tipe, d.plat_nomor, d.status_verifikasi, u.nama, u.no_hp
         FROM drivers d JOIN users u ON u.id_users = d.id_users
         WHERE EXISTS (SELECT 1 FROM driver_dokumen x WHERE x.id_drivers = d.id_drivers AND x.status = 'menunggu')
         ORDER BY d.updated_at ASC"
    )->fetchAll();

    $docs = db()->prepare(
        'SELECT id_driver_dokumen, jenis_dokumen, nomor_dokumen, masa_berlaku, status, catatan_admin, created_at
         FROM driver_dokumen WHERE id_drivers = ? ORDER BY id_driver_dokumen'
    );

    foreach ($drivers as &$driver) {
        $docs->execute([$driver['id_drivers']]);
        $driver['dokumen'] = $docs->fetchAll();
    }
    unset($driver);

    return ['drivers' => $drivers];
}

/** POST. Input: id_driver_dokumen, keputusan (disetujui | ditolak), catatan (wajib jika ditolak). */
function adminReviewDocument(array $in): array
{
    $admin = requireRole('admin');

    $id        = inputInt($in, 'id_driver_dokumen');
    $keputusan = $in['keputusan'] ?? '';
    $catatan   = inputString($in, 'catatan', 500);

    if (!in_array($keputusan, ['disetujui', 'ditolak'], true)) {
        throw new ApiException('Keputusan tidak valid.', 422);
    }
    if ($keputusan === 'ditolak' && $catatan === '') {
        throw new ApiException('Alasan penolakan wajib diisi supaya driver tahu apa yang diperbaiki.', 422);
    }

    $s = db()->prepare("SELECT id_drivers FROM driver_dokumen WHERE id_driver_dokumen = ? AND status = 'menunggu'");
    $s->execute([$id]);
    $idDrivers = $s->fetchColumn();

    if (!$idDrivers) {
        throw new ApiException('Dokumen tidak ditemukan atau sudah diperiksa.', 404);
    }

    db()->prepare(
        'UPDATE driver_dokumen
         SET status = ?, catatan_admin = ?, diverifikasi_oleh = ?, diverifikasi_at = ?
         WHERE id_driver_dokumen = ?'
    )->execute([$keputusan, $catatan !== '' ? $catatan : null, $admin['id'], date('Y-m-d H:i:s'), $id]);

    return ['status_verifikasi_driver' => driverRecalcVerification((int) $idDrivers)];
}

/** POST. Input: id_drivers, keputusan (disetujui | ditolak), catatan (wajib jika ditolak). */
function adminReviewDriver(array $in): array
{
    $admin = requireRole('admin');

    $idDrivers = inputInt($in, 'id_drivers');
    $keputusan = $in['keputusan'] ?? '';
    $catatan   = inputString($in, 'catatan', 500);

    if ($idDrivers <= 0) {
        throw new ApiException('ID driver tidak valid.', 422);
    }
    if (!in_array($keputusan, ['disetujui', 'ditolak'], true)) {
        throw new ApiException('Keputusan tidak valid.', 422);
    }
    if ($keputusan === 'ditolak' && $catatan === '') {
        throw new ApiException('Alasan penolakan atau revisi wajib diisi.', 422);
    }

    $driverStmt = db()->prepare('SELECT * FROM drivers WHERE id_drivers = ? LIMIT 1');
    $driverStmt->execute([$idDrivers]);
    $driver = $driverStmt->fetch();
    if (!$driver) {
        throw new ApiException('Data driver tidak ditemukan.', 404);
    }

    $now = date('Y-m-d H:i:s');

    dbTransaction(function (PDO $pdo) use ($idDrivers, $keputusan, $catatan, $admin, $now) {
        $docStmt = $pdo->prepare('SELECT jenis_dokumen FROM driver_dokumen WHERE id_drivers = ?');
        $docStmt->execute([$idDrivers]);
        $jenisList = $docStmt->fetchAll(PDO::FETCH_COLUMN);

        if ($keputusan === 'disetujui') {
            $missing = array_diff(DRIVER_REQUIRED_DOCS, $jenisList);
            if (!empty($missing)) {
                throw new ApiException(
                    'Driver belum melengkapi dokumen wajib (' . strtoupper(implode(', ', $missing)) . ').',
                    409
                );
            }

            $pdo->prepare(
                "UPDATE driver_dokumen
                 SET status = 'disetujui', catatan_admin = NULL, diverifikasi_oleh = ?, diverifikasi_at = ?
                 WHERE id_drivers = ?"
            )->execute([$admin['id'], $now, $idDrivers]);

            $pdo->prepare(
                "UPDATE drivers SET status_verifikasi = 'disetujui' WHERE id_drivers = ?"
            )->execute([$idDrivers]);
        } else {
            $pdo->prepare(
                "UPDATE driver_dokumen
                 SET status = 'ditolak', catatan_admin = ?, diverifikasi_oleh = ?, diverifikasi_at = ?
                 WHERE id_drivers = ? AND status <> 'disetujui'"
            )->execute([$catatan, $admin['id'], $now, $idDrivers]);

            $pdo->prepare(
                "UPDATE drivers SET status_verifikasi = 'ditolak', status_online = 'offline' WHERE id_drivers = ?"
            )->execute([$idDrivers]);
        }
    });

    return ['status_verifikasi_driver' => $keputusan];
}

/** GET. Input: id_driver_dokumen. Menampilkan gambar dokumen langsung ke browser admin. */
function adminDocumentFile(array $in): array
{
    requireRole('admin');

    $s = db()->prepare('SELECT file_path FROM driver_dokumen WHERE id_driver_dokumen = ?');
    $s->execute([inputInt($in, 'id_driver_dokumen')]);
    $path = $s->fetchColumn();

    $root = realpath(config('upload.root'));
    $full = $path ? realpath($root . '/' . $path) : false;

    if (!$full || strpos($full, $root . DIRECTORY_SEPARATOR) !== 0 || !is_file($full)) {
        throw new ApiException('Berkas tidak ditemukan.', 404);
    }

    header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($full));
    header('Content-Length: ' . filesize($full));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    readfile($full);
    exit;
}

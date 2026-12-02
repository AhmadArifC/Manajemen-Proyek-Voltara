<?php
// controllers/admin_controller.php
// Verifikasi dokumen driver oleh admin.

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

<?php
// helpers/db.php
// Satu koneksi PDO yang dipakai bersama. Pengaturan ada di config/database.php.

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $c = require BASE_PATH . '/config/database.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $c['host'], $c['port'], $c['dbname'], $c['charset']
        );

        $pdo = new PDO($dsn, $c['username'], $c['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        // Samakan zona waktu MySQL dengan PHP (WIB) supaya NOW() dan date() konsisten.
        $pdo->exec("SET time_zone = '+07:00'");
    }

    return $pdo;
}

/** Jalankan beberapa query sebagai satu transaksi. Rollback otomatis jika ada error. */
function dbTransaction(callable $work)
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $result = $work($pdo);
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

/** Ubah daftar konstanta menjadi 'a','b','c' untuk klausa IN. Hanya untuk nilai tetap, bukan input pengguna. */
function sqlList(array $constants): string
{
    return implode(',', array_map(fn($v) => "'" . $v . "'", $constants));
}

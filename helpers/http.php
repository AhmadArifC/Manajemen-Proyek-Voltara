<?php
// helpers/http.php
// Request, respons JSON, validasi input, dan unggah berkas.

/** Error yang aman ditampilkan ke pengguna. */
class ApiException extends Exception
{
    public int $status;

    public function __construct(string $message, int $status = 400)
    {
        parent::__construct($message);
        $this->status = $status;
    }
}

/** Ambil nilai konfigurasi dengan notasi titik, contoh: config('fare.minimum'). */
function config(string $path, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require BASE_PATH . '/config/app.php';
    }

    $value = $cfg;
    foreach (explode('.', $path) as $key) {
        if (!is_array($value) || !array_key_exists($key, $value)) {
            return $default;
        }
        $value = $value[$key];
    }
    return $value;
}

/** Gabungan $_POST dan body JSON. */
function requestData(): array
{
    $data = $_POST;

    $type = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($type, 'application/json') !== false) {
        $json = json_decode(file_get_contents('php://input'), true);
        if (is_array($json)) {
            $data = array_merge($data, $json);
        }
    }
    return $data;
}

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Perlindungan CSRF sederhana: permintaan POST dari browser harus berasal dari host yang sama.
 * Dipadukan dengan cookie sesi SameSite=Lax (lihat bootstrap.php).
 */
function verifyOrigin(): void
{
    $source = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
    if ($source === '') {
        return; // klien non-browser, misalnya Postman
    }

    $host = (string) parse_url($source, PHP_URL_HOST);
    $port = parse_url($source, PHP_URL_PORT);
    $from = $host . ($port ? ':' . $port : '');

    if (strcasecmp($from, $_SERVER['HTTP_HOST'] ?? '') !== 0) {
        throw new ApiException('Asal permintaan tidak diizinkan.', 403);
    }
}

// ---------- Pembaca input ----------

function inputString(array $in, string $key, int $max = 255): string
{
    $v = $in[$key] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}

function inputInt(array $in, string $key): int
{
    $v = filter_var($in[$key] ?? 0, FILTER_VALIDATE_INT);
    return $v === false ? 0 : (int) $v;
}

function inputFloat(array $in, string $key): ?float
{
    $v = $in[$key] ?? null;
    return is_numeric($v) ? (float) $v : null;
}

function validCoordinate(?float $lat, ?float $lng): bool
{
    return $lat !== null && $lng !== null
        && $lat >= -90 && $lat <= 90
        && $lng >= -180 && $lng <= 180;
}

function rupiah(int $amount): string
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}

// ---------- Nomor HP & jarak ----------

/**
 * Ubah input menjadi format tersimpan di database, contoh: 6281200000001.
 * "0812...", "812..." dan "62812..." semuanya menghasilkan nilai yang sama.
 */
function normalizePhone(string $countryCode, string $phone): string
{
    $cc  = preg_replace('/\D/', '', $countryCode) ?: '62';
    $num = ltrim(preg_replace('/\D/', '', $phone), '0');

    if ($num === '') {
        throw new ApiException('Nomor HP wajib diisi.', 422);
    }

    if (strpos($num, $cc) === 0) {
        $num = ltrim(substr($num, strlen($cc)), '0');
    }

    $full = $cc . $num;
    if (strlen($full) < 10 || strlen($full) > 15) {
        throw new ApiException('Format nomor HP tidak valid.', 422);
    }
    return $full;
}

/** Jarak garis lurus dalam km (rumus Haversine). */
function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);

    $a = sin($dLat / 2) ** 2
       + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

    return 6371.0 * 2 * asin(min(1.0, sqrt($a)));
}

// ---------- Unggah gambar ----------

/**
 * Simpan satu gambar ke storage/uploads/<subDir>/ dan kembalikan path relatif
 * terhadap folder storage, contoh: uploads/dokumen/driver1_ktp_ab12.jpg
 */
function saveUploadedImage(?array $file, string $subDir, string $prefix): string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new ApiException('Berkas gagal diunggah. Pilih file lalu coba lagi.', 422);
    }

    if ($file['size'] > config('upload.max_bytes')) {
        throw new ApiException('Ukuran berkas maksimal 2 MB.', 422);
    }

    $mime    = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed = config('upload.mimes');

    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        throw new ApiException('Berkas harus berupa gambar JPG, PNG, atau WEBP.', 422);
    }

    $dir = config('upload.root') . '/uploads/' . $subDir;
    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        throw new ApiException('Folder penyimpanan tidak bisa dibuat.', 500);
    }

    $name = $prefix . '_' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new ApiException('Berkas gagal disimpan.', 500);
    }

    return 'uploads/' . $subDir . '/' . $name;
}

/** Hapus berkas lama dengan aman (hanya di dalam folder storage). */
function deleteStoredFile(?string $relativePath): void
{
    if (!$relativePath) {
        return;
    }
    $root = realpath(config('upload.root'));
    $full = realpath($root . '/' . $relativePath);

    if ($full && $root && strpos($full, $root . DIRECTORY_SEPARATOR) === 0 && is_file($full)) {
        @unlink($full);
    }
}

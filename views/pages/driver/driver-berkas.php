
<?php

require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/driver_controller.php';

$base = BASE_URL;

// Opsi 1: setiap pengguna yang sudah login (penumpang maupun calon driver) bisa melengkapi berkas driver.
$user = requirePageLogin('/views/pages/driver/driver.php');

$driver = driverRow($user['id']);
if ($driver && $driver['status_verifikasi'] === 'disetujui') {
    setActiveMode('driver');
    header('Location: ' . $base . '/views/pages/driver/driver-dashboard.php');
    exit;
}

$existingDocs = [];
if ($driver) {
    $s = db()->prepare('SELECT * FROM driver_dokumen WHERE id_drivers = ?');
    $s->execute([$driver['id_drivers']]);
    foreach ($s->fetchAll() as $doc) {
        $existingDocs[$doc['jenis_dokumen']] = $doc;
    }
}

$error = $_SESSION['driver_document_error'] ?? '';
$success = $_SESSION['driver_document_success'] ?? '';

unset(
    $_SESSION['driver_document_error'],
    $_SESSION['driver_document_success']
);

// PROSES SIMPAN KENDARAAN & UNGGAH DOKUMEN KE DATABASE
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'save_documents'
) {
    try {
        $nik          = preg_replace('/\D/', '', $_POST['nik'] ?? '');
        $ktpName      = trim($_POST['ktp_name'] ?? '');
        $simNumber    = trim($_POST['sim_number'] ?? '');
        $simExpiry    = trim($_POST['sim_expiry'] ?? '');
        $plateNumber  = strtoupper(preg_replace('/\s+/', ' ', trim($_POST['plate_number'] ?? '')));
        $vehicleModel = trim($_POST['vehicle_model'] ?? '');

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            throw new ApiException('NIK harus terdiri dari 16 digit angka.', 422);
        }
        if ($ktpName === '') {
            throw new ApiException('Nama sesuai KTP wajib diisi.', 422);
        }
        if ($simNumber === '') {
            throw new ApiException('Nomor registrasi SIM wajib diisi.', 422);
        }
        if ($simExpiry === '') {
            throw new ApiException('Masa berlaku SIM wajib diisi.', 422);
        }
        if ($plateNumber === '') {
            throw new ApiException('Nomor plat mobil wajib diisi.', 422);
        }
        if ($vehicleModel === '') {
            throw new ApiException('Model mobil listrik wajib dipilih.', 422);
        }

        driverRegister([
            'merek_tipe' => $vehicleModel,
            'plat_nomor' => $plateNumber,
        ]);

        $docMap = [
            'ktp_file'   => ['jenis' => 'ktp',         'label' => 'KTP',      'nomor' => $nik,         'expiry' => '',         'required' => true],
            'sim_file'   => ['jenis' => 'sim',         'label' => 'SIM',      'nomor' => $simNumber,   'expiry' => $simExpiry, 'required' => true],
            'stnk_file'  => ['jenis' => 'stnk',        'label' => 'STNK',     'nomor' => $plateNumber, 'expiry' => '',         'required' => true],
            'photo_file' => ['jenis' => 'foto_selfie', 'label' => 'Pasfoto',  'nomor' => '',           'expiry' => '',         'required' => false],
        ];

        foreach ($docMap as $field => $meta) {
            $hasUpload = isset($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
            $alreadyInDb = !empty($existingDocs[$meta['jenis']]);

            if (!$hasUpload) {
                if ($meta['required'] && !$alreadyInDb) {
                    throw new ApiException('Foto ' . $meta['label'] . ' wajib diunggah (JPG, PNG, atau WEBP, maks. 2MB).', 422);
                }
                continue;
            }

            $_FILES['file'] = $_FILES[$field];
            driverUploadDocument([
                'jenis_dokumen' => $meta['jenis'],
                'nomor_dokumen' => $meta['nomor'],
                'masa_berlaku'  => $meta['expiry'],
            ]);
        }

        $_SESSION['driver_document_data'] = [
            'nik'           => $nik,
            'ktp_name'      => $ktpName,
            'sim_number'    => $simNumber,
            'sim_expiry'    => $simExpiry,
            'plate_number'  => $plateNumber,
            'vehicle_model' => $vehicleModel,
        ];

        refreshCurrentUser();
        header('Location: ' . $base . '/views/pages/driver/driver-aktivasi.php');
        exit;
    } catch (Throwable $exception) {
        $_SESSION['driver_document_error'] = $exception->getMessage();
        $_SESSION['driver_document_data'] = [
            'nik'           => $_POST['nik'] ?? '',
            'ktp_name'      => $_POST['ktp_name'] ?? '',
            'sim_number'    => $_POST['sim_number'] ?? '',
            'sim_expiry'    => $_POST['sim_expiry'] ?? '',
            'plate_number'  => $_POST['plate_number'] ?? '',
            'vehicle_model' => $_POST['vehicle_model'] ?? '',
        ];
        header('Location: ' . $base . '/views/pages/driver/driver-berkas.php');
        exit;
    }
}

// DATA FORM (gabungkan session input terakhir dengan data dari DB)
$sessionForm = $_SESSION['driver_document_data'] ?? [];
$formData = [
    'nik'           => $sessionForm['nik'] ?? ($existingDocs['ktp']['nomor_dokumen'] ?? ''),
    'ktp_name'      => $sessionForm['ktp_name'] ?? ($user['name'] ?: ($_SESSION['driver_name'] ?? '')),
    'sim_number'    => $sessionForm['sim_number'] ?? ($existingDocs['sim']['nomor_dokumen'] ?? ''),
    'sim_expiry'    => $sessionForm['sim_expiry'] ?? ($existingDocs['sim']['masa_berlaku'] ?? ''),
    'plate_number'  => $sessionForm['plate_number'] ?? ($driver['plat_nomor'] ?? ''),
    'vehicle_model' => $sessionForm['vehicle_model'] ?? ($driver['merek_tipe'] ?? ''),
];

$pageTitle = 'VOLTARA - Unggah Dokumen Kemitraan';
$pageCss = 'driver-berkas.css';
$pageJs = 'driver/driver-berkas.js';
$activePage = '';

$isLoginPage = false;
$isPublicPage = true;

$showHeader = true;
$showFooter = true;

ob_start();

?>

<div class="driver-doc-page">

    <!-- PROGRESS -->
    <div class="doc-progress">

        <div class="doc-progress-step completed">
            <span class="doc-step-number">✓</span>
            <div>
                <strong>LANGKAH 1</strong>
                <p>Data Diri & Kontak</p>
            </div>
        </div>

        <div class="doc-progress-divider"></div>

        <div class="doc-progress-step active">
            <span class="doc-step-number">2</span>
            <div>
                <strong>AKTIF • 66% SELESAI</strong>
                <p>Unggah Dokumen Wajib</p>
            </div>
        </div>

        <div class="doc-progress-divider"></div>

        <div class="doc-progress-step">
            <span class="doc-step-number">3</span>
            <div>
                <strong>LANGKAH 3</strong>
                <p>Verifikasi & Aktivasi</p>
            </div>
        </div>

    </div>

    <!-- PAGE HEADING -->
    <div class="doc-page-heading">

        <div class="doc-heading-label">
            <span>DOKUMEN RESMI EV</span>
            <small>VERIFIKASI KILAT 1X24 JAM</small>
        </div>

        <h1>Unggah Dokumen Verifikasi Kemitraan</h1>

        <p>
            Pastikan foto dokumen asli terlihat jelas, tidak buram,
            dan tidak terpotong untuk mempercepat proses persetujuan
            verifikasi instan dalam 1x24 jam kerja.
        </p>

    </div>

    <!-- MAIN GRID -->
    <div class="doc-main-grid">

        <!-- LEFT COLUMN -->
        <aside class="doc-sidebar">

            <div class="doc-tips-card">

                <h2>⚙ Tips Foto Lolos Seketika</h2>

                <div class="doc-tip">
                    <strong>☼ Pencahayaan Alami Optimal</strong>
                    <p>
                        Hindari pantulan lampu flash atau bayangan gelap
                        di atas tulisan identitas.
                    </p>
                </div>

                <div class="doc-tip">
                    <strong>▣ Empat Sudut Utuh</strong>
                    <p>
                        Pastikan seluruh tepi KTP, SIM, dan STNK terlihat
                        utuh tanpa terpotong bingkai.
                    </p>
                </div>

                <div class="doc-tip">
                    <strong>▤ Teks Tajam & Terbaca</strong>
                    <p>
                        Nama, NIK, tanggal kedaluwarsa, dan plat EV
                        nomor polisi harus tajam.
                    </p>
                </div>

                <div class="doc-tip">
                    <strong>♧ Format & Ukuran</strong>
                    <p>
                        Format berkas: JPG, PNG, atau PDF jernih
                        (Maks. 10MB per unggahan).
                    </p>
                </div>

            </div>

            <div class="doc-security-card">
                <strong>♧ ENKRIPSI 256-BIT SSL</strong>

                <h3>Data Pribadi Anda Aman Bersama Kami</h3>

                <p>
                    Dokumen Anda hanya digunakan untuk verifikasi
                    legalitas, keselamatan penumpang, dan sinkronisasi
                    kepolisian. VOLTARA menjamin kerahasiaan tanpa
                    disebarluaskan ke pihak ketiga non-otoritas.
                </p>
            </div>

            <div class="doc-car-card">

                <img
                    src="<?= $base ?>/public/images/driver-ev.jpg"
                    alt="Armada mobil listrik VOLTARA"
                >

                <div class="doc-car-label">
                    ⚡ ARMADA RODA 4 BEV RESMI
                </div>

                <div class="doc-car-caption">
                    <span>Kendaraan terdaftar prioritas garansi tarif</span>
                    <strong>100% Bebas Emisi</strong>
                </div>

            </div>

            <div class="doc-help-card">
                <span class="doc-help-icon">◉</span>

                <div>
                    <small>KENDALA BERKAS?</small>
                    <strong>Hotline WhatsApp Onboarding</strong>
                    <p>0811-VOLT-CAR (0811-8658-227)</p>
                </div>

                <a href="https://wa.me/628118658227" target="_blank">
                    Chat CS
                </a>
            </div>

        </aside>

        <!-- RIGHT COLUMN -->
        <section class="doc-form-column">

            <?php if ($error !== ''): ?>
                <div class="doc-alert error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ''): ?>
                <div class="doc-alert success">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form
    method="POST"
    action="<?= $base ?>/views/pages/driver/driver-berkas.php"
    enctype="multipart/form-data"
    id="driverDocumentForm"
>
                 <input type="hidden" name="action" value="save_documents">

                <!-- KTP -->
                <div class="doc-section">

                    <div class="doc-section-heading">
                        <h2>♙ 1. KTP Elektronik Asli <span class="required-tag">Wajib</span></h2>
                        <small>Syarat: WNI, Min. 21 Tahun</small>
                    </div>

                    <label class="document-upload-box" for="ktpFile">

                        <span class="upload-check">✓</span>

                        <span class="upload-info">
                            <strong id="ktpFileName">
                                <?= !empty($existingDocs['ktp'])
                                    ? 'Sudah diunggah (' . htmlspecialchars($existingDocs['ktp']['status']) . ')'
                                    : 'Klik untuk Unggah Foto KTP' ?>
                            </strong>
                            <small>JPG, PNG atau WEBP (Maks. 2MB)</small>
                        </span>

                        <span class="upload-action">Pilih Berkas</span>

<input
    type="file"
    id="ktpFile"
    name="ktp_file"
    accept=".jpg,.jpeg,.png,.webp"
>

                    </label>

                    <div class="doc-input-grid">

                        <div>
                            <label for="nik">Nomor Induk Kependudukan (NIK)</label>
                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                maxlength="16"
                                inputmode="numeric"
                                placeholder="3174092408920004"
                                value="<?= htmlspecialchars($formData['nik'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div>
                            <label for="ktpName">Nama Sesuai KTP</label>
                            <input
                                type="text"
                                id="ktpName"
                                name="ktp_name"
                                placeholder="Hendra Gunawan"
                                value="<?= htmlspecialchars($formData['ktp_name'] ?? ($_SESSION['driver_name'] ?? '')) ?>"
                                required
                            >
                        </div>

                    </div>

                </div>

                <!-- SIM -->
                <div class="doc-section">

                    <div class="doc-section-heading">
                        <h2>▣ 2. SIM A / SIM A Umum Aktif <span class="required-tag">Wajib</span></h2>
                        <small>Berlaku Min. 3 Bulan ke Depan</small>
                    </div>

                    <label class="document-dropzone" for="simFile">

                        <span class="dropzone-icon">☁</span>

                        <strong id="simFileName">
                            <?= !empty($existingDocs['sim'])
                                ? 'Sudah diunggah (' . htmlspecialchars($existingDocs['sim']['status']) . ')'
                                : 'Klik untuk Unggah atau Tarik Berkas SIM' ?>
                        </strong>

                        <small>Format JPG, PNG atau WEBP (Maks. 2MB)</small>

                        <input
    type="file"
    id="simFile"
    name="sim_file"
    accept=".jpg,.jpeg,.png,.webp"
>

                    </label>

                    <div class="doc-input-grid">

                        <div>
                            <label for="simNumber">Nomor Registrasi SIM A</label>
                            <input
                                type="text"
                                id="simNumber"
                                name="sim_number"
                                placeholder="Contoh: 9208-1209-000321"
                                value="<?= htmlspecialchars($formData['sim_number'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div>
                            <label for="simExpiry">Masa Berlaku Kedaluwarsa</label>
                            <input
                                type="date"
                                id="simExpiry"
                                name="sim_expiry"
                                value="<?= htmlspecialchars($formData['sim_expiry'] ?? '') ?>"
                                required
                            >
                        </div>

                    </div>

                </div>

                <!-- STNK -->
                <div class="doc-section">

                    <div class="doc-section-heading">
                        <h2>▣ 3. STNK EV Roda 4 / Surat Rental <span class="required-tag">Wajib</span></h2>
                        <small class="ev-tag">Plat Lis Biru EV</small>
                    </div>

                    <div class="doc-input-grid">

                        <div>
                            <label for="plateNumber">Nomor Plat Mobil Listrik (Lis Biru)</label>
                            <input
                                type="text"
                                id="plateNumber"
                                name="plate_number"
                                placeholder="MISAL: B 1024 EV"
                                value="<?= htmlspecialchars($formData['plate_number'] ?? '') ?>"
                                required
                            >
                        </div>

                        <div>
                            <label for="vehicleModel">Model / Tipe Mobil EV</label>
                            <select id="vehicleModel" name="vehicle_model" required>
                                <option value="">Pilih Model Mobil Listrik...</option>

                                <?php
                                $models = [
                                    'BYD M6',
                                    'BYD Atto 3',
                                    'BYD Dolphin',
                                    'Wuling Air EV',
                                    'Wuling Binguo EV',
                                    'Wuling Cloud EV',
                                    'Hyundai IONIQ 5',
                                    'Hyundai Kona Electric',
                                    'Nissan Leaf',
                                    'Tesla Model 3',
                                    'Lainnya'
                                ];

                                foreach ($models as $model):
                                ?>
                                    <option
                                        value="<?= htmlspecialchars($model) ?>"
                                        <?= ($formData['vehicle_model'] ?? '') === $model ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($model) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                    </div>

                    <label class="document-dropzone stnk-dropzone" for="stnkFile">

                        <span class="dropzone-icon">▤</span>

                        <strong id="stnkFileName">
                            <?= !empty($existingDocs['stnk'])
                                ? 'Sudah diunggah (' . htmlspecialchars($existingDocs['stnk']['status']) . ')'
                                : 'Unggah Foto STNK Sisi Lembar Pajak Aktif' ?>
                        </strong>

                        <small>
                            Pastikan nominal pajak tertera & nomor rangka cocok (JPG/PNG/WEBP, Maks. 2MB)
                        </small>
<input
    type="file"
    id="stnkFile"
    name="stnk_file"
    accept=".jpg,.jpeg,.png,.webp"
>

                    </label>

                </div>

                <!-- PHOTO AND SKCK -->
                <div class="doc-section">

                    <div class="doc-section-heading">
                        <h2>♙ 4. Pasfoto & SKCK Kepolisian <span class="recommended-tag">Rekomendasi</span></h2>
                        <small>Mempercepat Prioritas Akun</small>
                    </div>

                    <div class="optional-doc-grid">

                        <div class="optional-doc-card">

                            <strong>Pasfoto Profil Aplikasi</strong>

                            <p>
                                Latar belakang polos, berpakaian sopan
                                berkerah, tanpa kacamata hitam.
                            </p>

                            <label class="optional-upload" for="photoFile">
                                ♙ <span id="photoFileName">Pilih / Ambil Foto</span>
                            </label>

                            <input
                                type="file"
                                id="photoFile"
                                name="photo_file"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                        </div>

                        <div class="optional-doc-card">

                            <strong>SKCK Masih Berlaku</strong>
                            <small>Bisa menyusul 7 hari</small>

                            <p>
                                Surat Keterangan Catatan Kepolisian asli
                                atau fotokopi legalisir.
                            </p>

                            <label class="optional-upload" for="skckFile">
                                ▤ <span id="skckFileName">Unggah Lembar SKCK</span>
                            </label>

                            <input
                                type="file"
                                id="skckFile"
                                name="skck_file"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >

                        </div>

                    </div>

                </div>

                <!-- FORM ACTIONS -->
                <div class="doc-form-actions">

                    <a
                        href="<?= $base ?>/views/pages/landing.php"
                        class="doc-back-button"
                    >
                        Kembali
                    </a>

                    <button type="submit" class="doc-submit-button">
                        Simpan & Lanjutkan ke langkah 3
                    </button>

                </div>

            </form>

        </section>

    </div>

</div>

<?php

$content = ob_get_clean();

require __DIR__ . '/../../layouts/main.php';

?>

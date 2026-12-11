<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once BASE_PATH . '/controllers/auth_controller.php';

$base = BASE_URL;
$user = requirePageLogin('/views/pages/public/login.php');
$dbRow = authFindUserById((int) $user['id']);

$error = $_SESSION['profil_error'] ?? '';
$success = $_SESSION['profil_success'] ?? '';
unset($_SESSION['profil_error'], $_SESSION['profil_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $hasil = authUpdateProfile($_POST, $_FILES);
        $_SESSION['profil_success'] = $hasil['message'];
    } catch (ApiException $e) {
        $_SESSION['profil_error'] = $e->getMessage();
    }
    header('Location: ' . $base . '/views/pages/public/profil.php');
    exit;
}

$pageTitle = 'VOLTARA - Profil Saya';
$pageCss = 'register-profile.css';
$activePage = '';
$showHeader = true;
$showFooter = true;

ob_start();
?>

<div class="register-profile-page">

    <div class="register-profile-grid">

        <section class="profile-form-card">

            <div class="profile-heading">
                <span class="new-user-badge">
                    ◈ MANAJEMEN PROFIL AKUN
                </span>
                <span class="last-step">· <?= htmlspecialchars($user['status']) ?></span>

                <h1>Profil Akun VOLTARA</h1>

                <p>
                    Perbarui nama, email, foto profil, dan preferensi kenyamanan
                    perjalananmu kapan saja.
                </p>
            </div>

            <?php if ($error): ?>
                <div class="register-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background:#dcfce7;color:#166534;padding:12px 14px;border-radius:10px;margin-bottom:14px;font-size:14px;font-weight:600;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="profile-form" enctype="multipart/form-data">

                <div class="field-heading">
                    <label>Nomor Handphone</label>
                    <span class="verified-label">◉ Terverifikasi OTP</span>
                </div>

                <div class="verified-phone">
                    <span>▯</span>
                    <strong><?= htmlspecialchars($user['phone']) ?></strong>
                    <span class="verified-check">✓</span>
                </div>

                <div class="profile-field">
                    <label for="name">
                        Nama Lengkap / Panggilan
                        <span>*</span>
                    </label>
                    <div class="name-input">
                        <span>♙</span>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?= htmlspecialchars($dbRow['nama'] ?? $user['name']) ?>"
                            maxlength="100"
                            required
                        >
                    </div>
                </div>

                <div class="profile-field">
                    <label for="email">
                        Alamat Email <small style="font-weight:400;color:#64748b;">(Opsional, untuk struk perjalanan)</small>
                    </label>
                    <div class="name-input">
                        <span>✉</span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            value="<?= htmlspecialchars($dbRow['email'] ?? '') ?>"
                            maxlength="100"
                        >
                    </div>
                </div>

                <div class="avatar-section">
                    <div class="avatar-heading">
                        <label>Perbarui Foto Profil</label>
                        <small>JPG, PNG, WEBP (Maks. 2MB)</small>
                    </div>

                    <label for="avatar" class="avatar-upload">
                        <span class="camera-icon">▧</span>
                        <span id="avatarLabel"><?= !empty($dbRow['foto']) ? 'Ganti Foto' : 'Unggah Foto' ?></span>
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept=".jpg,.jpeg,.png,.webp"
                        hidden
                    >
                </div>

                <div class="preference-section">
                    <label class="preference-title">
                        Preferensi Kenyamanan EV
                    </label>

                    <label class="quiet-option">
                        <span class="quiet-icon">◉</span>
                        <span class="quiet-description">
                            <strong>Mode Perjalanan Tenang (Quiet Ride)</strong>
                            <small>
                                Driver hanya berbicara untuk hal konfirmasi rute penting.
                            </small>
                        </span>
                        <input
                            type="checkbox"
                            name="quiet_ride"
                            value="1"
                            <?= !empty($dbRow['quiet_ride']) ? 'checked' : '' ?>
                        >
                    </label>
                </div>

                <button type="submit" class="profile-submit">
                    Simpan Perubahan Profil <span>✓</span>
                </button>

            </form>
        </section>

        <aside class="register-side">

            <section class="cash-promo">
                <span class="cash-promo-badge">
                    ⚡ STATUS KEMITRAAN DRIVER
                </span>

                <h2>
                    <?php if (!$user['is_driver']): ?>
                        Ingin Daftar Mode Pengemudi?
                    <?php elseif ($user['driver_status'] === 'disetujui'): ?>
                        Akun Mitra Driver Aktif
                    <?php elseif ($user['driver_status'] === 'ditolak'): ?>
                        Berkas Driver Perlu Revisi
                    <?php else: ?>
                        Pengajuan Driver Sedang Diverifikasi
                    <?php endif; ?>
                </h2>

                <p>
                    <?php if (!$user['is_driver']): ?>
                        Satu akun VOLTARA bisa dipakai sebagai penumpang maupun mitra pengemudi EV tanpa perlu daftar nomor HP baru.
                    <?php elseif ($user['driver_status'] === 'disetujui'): ?>
                        Armada <?= htmlspecialchars($user['vehicle_name'] ?: '-') ?> (<?= htmlspecialchars($user['vehicle_plate'] ?: '-') ?>) sudah aktif dan siap menerima order.
                    <?php elseif ($user['driver_status'] === 'ditolak'): ?>
                        Periksa catatan admin dan unggah ulang dokumen yang diminta untuk mengaktifkan Mode Pengemudi.
                    <?php else: ?>
                        Tim admin sedang memeriksa berkas KTP, SIM, dan STNK EV kamu.
                    <?php endif; ?>
                </p>

                <div style="margin-top:18px;">
                    <a
                        href="<?= htmlspecialchars($base) ?>/views/pages/driver/driver.php"
                        class="profile-submit"
                        style="text-decoration:none;display:inline-flex;justify-content:center;"
                    >
                        <?php if (!$user['is_driver']): ?>
                            Daftar Jadi Mitra Driver →
                        <?php elseif ($user['driver_status'] === 'disetujui'): ?>
                            Buka Dashboard Driver →
                        <?php else: ?>
                            Lihat Status Verifikasi Driver →
                        <?php endif; ?>
                    </a>
                </div>
            </section>

        </aside>

    </div>
</div>

<script>
document.getElementById('avatar')?.addEventListener('change', function () {
    const label = document.getElementById('avatarLabel');
    if (label && this.files && this.files[0]) {
        label.textContent = this.files[0].name;
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/main.php';
?>

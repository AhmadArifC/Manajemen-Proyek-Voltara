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
$pageJs = 'public/profil.js';$pageCss = 'register-profile.css';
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
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
    </svg>
    MANAJEMEN PROFIL AKUN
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
<span class="verified-label">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>
    </svg>
    Terverifikasi OTP
</span>                </div>

                <?php
$rawPhone = preg_replace('/\D/', '', (string) $user['phone']);
$rawPhone = preg_replace('/^(62|0)/', '', $rawPhone);
?>

<div class="verified-phone">

    <span class="country-code">
        <svg class="flag-id" viewBox="0 0 24 16" aria-hidden="true">
            <rect width="24" height="8" fill="#e70011"/>
            <rect y="8" width="24" height="8" fill="#ffffff"/>
            <rect x="0.5" y="0.5" width="23" height="15" rx="2" fill="none" stroke="rgba(0,0,0,.15)"/>
        </svg>
        <strong>+62</strong>
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </span>

    <strong class="phone-number"><?= htmlspecialchars($rawPhone) ?></strong>

    <span class="verified-check">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6L9 17l-5-5"/>
        </svg>
    </span>

</div>

                <div class="profile-field">
                    <label for="name">
                        Nama Lengkap / Panggilan
                        <span>*</span>
                    </label>
                    <div class="name-input">
                        <span> <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg></span>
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
<span>
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>
    </svg>
</span>                        <input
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
<span class="camera-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>
    </svg>
</span>                        <span id="avatarLabel"><?= !empty($dbRow['foto']) ? 'Ganti Foto' : 'Unggah Foto' ?></span>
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
<span class="quiet-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M11 5L6 9H3v6h3l5 4z"/><path d="M16 9l5 6"/><path d="M21 9l-5 6"/>
    </svg>
</span>                        <span class="quiet-description">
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
    Simpan Perubahan Profil
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20 6L9 17l-5-5"/>
    </svg>
</button>

            </form>
        </section>

        <aside class="register-side">

            <section class="cash-promo">
                <span class="cash-promo-badge">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>
    </svg>
    STATUS KEMITRAAN DRIVER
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

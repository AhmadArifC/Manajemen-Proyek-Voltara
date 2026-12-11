
<?php
/**
 * views/layouts/main.php
 * Kerangka HTML untuk semua halaman VOLTARA.
 */

// ========================================
// SESSION
// ========================================

require_once __DIR__ . '/../../bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========================================
// KONFIGURASI DASAR
// ========================================

$base       = BASE_URL;

$pageTitle = $pageTitle ?? 'VOLTARA';

$pageCss = $pageCss ?? 'landing.css';
$pageJs = $pageJs ?? '';

$headerCss = $headerCss ?? '';
$headerJs = $headerJs ?? '';

$activePage = $activePage ?? '';

$content = $content ?? '';

$showHeader = $showHeader ?? true;
$showFooter = $showFooter ?? true;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- GOOGLE FONT -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- CSS GLOBAL -->

    <link
        rel="stylesheet"
        href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/css/layout.css"
    >

    <!-- CSS KHUSUS HALAMAN -->

    <?php if (!empty($pageCss)): ?>

        <link
            rel="stylesheet"
            href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/css/<?= htmlspecialchars($pageCss, ENT_QUOTES, 'UTF-8') ?>"
        >

    <?php endif; ?>

    <!-- CSS KHUSUS DRIVER HEADER -->

    <?php if (!empty($headerCss)): ?>

        <link
            rel="stylesheet"
            href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/css/<?= htmlspecialchars($headerCss, ENT_QUOTES, 'UTF-8') ?>"
        >

    <?php endif; ?>

    <!-- LEAFLET CSS KHUSUS HALAMAN PETA -->

    <?php if (!empty($includeMap)): ?>

        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        >

    <?php endif; ?>

</head>

<body>

<!-- ========================================
     HEADER PUBLIK
========================================= -->

<?php if ($showHeader): ?>

    <?php require __DIR__ . '/../components/header.php'; ?>

<?php endif; ?>


<!-- ========================================
     KONTEN UTAMA
========================================= -->

<?= $content ?>


<!-- ========================================
     FOOTER PUBLIK
========================================= -->

<?php if ($showFooter): ?>

    <?php require __DIR__ . '/../components/footer.php'; ?>

<?php endif; ?>


<!-- ========================================
     LEAFLET JAVASCRIPT
========================================= -->

<?php if (!empty($includeMap)): ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<?php endif; ?>


<!-- ========================================
     JAVASCRIPT GLOBAL
========================================= -->

<script>
    window.VOLTARA_BASE = <?= json_encode($base, JSON_UNESCAPED_SLASHES) ?>;
</script>

<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/js/profile-menu.js"></script>

<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/js/navigation.js"></script>

<script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/js/otp-method.js"></script>


<!-- ========================================
     JAVASCRIPT DRIVER HEADER
========================================= -->

<?php if (!empty($headerJs)): ?>

    <script
        src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/js/<?= htmlspecialchars($headerJs, ENT_QUOTES, 'UTF-8') ?>"
        defer
    ></script>

<?php endif; ?>


<!-- ========================================
     JAVASCRIPT KHUSUS HALAMAN
========================================= -->

<?php if (!empty($pageJs)): ?>

    <script
        src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/public/js/<?= htmlspecialchars($pageJs, ENT_QUOTES, 'UTF-8') ?>"
        defer
    ></script>

<?php endif; ?>


</body>
</html>

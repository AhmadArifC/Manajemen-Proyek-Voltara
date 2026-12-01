
<?php
/**
 * views/layouts/main.php
 * Kerangka HTML untuk semua halaman VOLTARA.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========================================
// KONFIGURASI DASAR
// ========================================

$base       = '/voltara-app';

$pageTitle  = $pageTitle  ?? 'VOLTARA';
$pageCss    = $pageCss    ?? 'landing.css';
$pageJs     = $pageJs     ?? '';
$activePage = $activePage ?? '';

$content    = $content    ?? '';

$showHeader = $showHeader ?? true;
$showFooter = $showFooter ?? true;

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- CSS GLOBAL -->
    <link rel="stylesheet"
          href="<?= $base ?>/public/css/layout.css">

    <!-- CSS KHUSUS HALAMAN -->
    <link rel="stylesheet"
          href="<?= $base ?>/public/css/<?= htmlspecialchars($pageCss) ?>">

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
     HEADER
========================================= -->

<?php

if ($showHeader) {
    require __DIR__ . '/../components/header.php';
}

?>

<!-- ========================================
     KONTEN UTAMA
========================================= -->

<?= $content ?>


<!-- ========================================
     FOOTER
========================================= -->

<?php if ($showFooter) require __DIR__ . '/../components/footer.php'; ?>


<!-- ========================================
     LEAFLET JAVASCRIPT
========================================= -->

<?php if (!empty($includeMap)): ?>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<?php endif; ?>


<!-- ========================================
     JAVASCRIPT GLOBAL
========================================= -->

<script src="<?= $base ?>/public/js/profile-menu.js"></script>

<script src="<?= $base ?>/public/js/navigation.js"></script>

<script src="<?= $base ?>/public/js/otp-method.js"></script>


<!-- ========================================
     JAVASCRIPT KHUSUS HALAMAN
========================================= -->

<?php if (!empty($pageJs)): ?>

<script src="<?= $base ?>/public/js/<?= htmlspecialchars($pageJs) ?>"></script>

<?php endif; ?>


</body>
</html>

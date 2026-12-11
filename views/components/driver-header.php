<?php
/**
 * views/components/driver-header.php
 * Topbar bersama untuk halaman operasional driver.
 */
$driverName   = $driverName ?? ($user['name'] ?? 'Mitra Driver');
$vehicleName  = $vehicleName ?? ($user['vehicle_name'] ?? 'EV');
$vehiclePlate = $vehiclePlate ?? ($user['vehicle_plate'] ?? '-');
$initials     = $initials ?? 'DR';
?>
<header class="dd-topbar">

    <button type="button"
            class="dd-mobile-menu"
            id="ddMobileMenu"
            aria-label="Buka menu">
        ☰
    </button>

    <div class="dd-online-area">
        <span class="dd-online-dot"></span>
        <strong id="ddOnlineText">ONLINE</strong>

        <button type="button"
                class="dd-online-switch is-on"
                id="ddOnlineSwitch"
                aria-label="Ubah status online"
                aria-pressed="true">
            <span></span>
        </button>
    </div>

    <div class="dd-top-income" id="pendapatan">
        <span class="dd-income-icon">▣</span>
        <div>
            <small>TUNAI HARI INI</small>
            <strong>Rp 348.000</strong>
        </div>
    </div>

    <div class="dd-top-spacer"></div>

    <button type="button"
            class="dd-notification"
            id="ddNotification"
            aria-label="Notifikasi">
        ♧
        <i></i>
    </button>

    <div class="dd-top-profile">
        <div class="dd-top-profile-text">
            <strong><?= htmlspecialchars($driverName) ?></strong>
            <span><?= htmlspecialchars($vehicleName) ?> • <?= htmlspecialchars($vehiclePlate) ?></span>
        </div>

        <div class="dd-top-avatar">
            <?= htmlspecialchars($initials) ?>
        </div>
    </div>

</header>

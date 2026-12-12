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
<span class="dd-income-icon">
    <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01"/><path d="M18 12h.01"/>
    </svg>
</span>             <div>
            <small>TUNAI HARI INI</small>
            <strong>Rp 348.000</strong>
        </div>
    </div>

    <div class="dd-top-spacer"></div>

       <button type="button"
            class="dd-notification"
            id="ddNotification"
            aria-label="Notifikasi">
        <svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8z"/><path d="M10 20a2 2 0 0 0 4 0"/>
        </svg>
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

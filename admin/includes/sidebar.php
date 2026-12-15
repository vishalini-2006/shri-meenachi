<?php
/**
 * ============================================================
 *  Sidebar (collapsible) - relies on $base and $activeMenu
 *  set by header.php
 * ============================================================
 */
function sidebar_item($activeMenu, $match, $base, $href, $icon, $label)
{
    $active = ($activeMenu === $match) ? ' active' : '';
    return '<a class="sidebar-link' . $active . '" href="' . $base . $href . '">
                <span class="sidebar-icon"><i class="fa-solid ' . $icon . '"></i></span>
                <span class="sidebar-text">' . $label . '</span>
            </a>';
}

$bookingsOpen = in_array($activeMenu, ['bookings', 'taxi', 'catering']);
$company = get_setting('company_name', 'Shri Kamachi Catering & Call Taxi');
?>
<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-overlay" data-sidebar-close></div>

    <div class="sidebar-inner">
        <div class="sidebar-brand">
            <img src="<?= $base ?>assets/logo.png" alt="Logo" class="sidebar-logo">
            <div class="sidebar-brand-text">
                <strong>Shri Kamachi</strong>
                <small>Catering &amp; Taxi</small>
            </div>
            <button type="button" class="sidebar-toggler d-lg-none" data-sidebar-close aria-label="Close sidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="sidebar-section">MAIN MENU</div>

        <nav class="sidebar-nav">
            <?= sidebar_item($activeMenu, 'dashboard', $base, 'dashboard.php', 'fa-gauge-high', 'Dashboard') ?>

            <div class="sidebar-group <?= $bookingsOpen ? 'open' : '' ?>">
                <button type="button" class="sidebar-link sidebar-group-toggle">
                    <span class="sidebar-icon"><i class="fa-solid fa-calendar-check"></i></span>
                    <span class="sidebar-text">Bookings</span>
                    <i class="fa-solid fa-chevron-down sidebar-caret"></i>
                </button>
                <div class="sidebar-submenu">
                    <a class="sidebar-link <?= $activeMenu === 'bookings' ? 'active' : '' ?>" href="<?= $base ?>bookings/index.php">
                        <i class="fa-solid fa-layer-group"></i><span>All Bookings</span>
                    </a>
                    <a class="sidebar-link <?= $activeMenu === 'taxi' ? 'active' : '' ?>" href="<?= $base ?>bookings/index.php?service=taxi">
                        <i class="fa-solid fa-car"></i><span>Taxi Bookings</span>
                    </a>
                    <a class="sidebar-link <?= $activeMenu === 'catering' ? 'active' : '' ?>" href="<?= $base ?>bookings/index.php?service=catering">
                        <i class="fa-solid fa-utensils"></i><span>Catering Bookings</span>
                    </a>
                </div>
            </div>

            <?= sidebar_item($activeMenu, 'reports', $base, 'reports.php', 'fa-chart-pie', 'Reports') ?>
            <?= sidebar_item($activeMenu, 'settings', $base, 'settings.php', 'fa-gear', 'Settings') ?>
            <?= sidebar_item($activeMenu, 'profile', $base, 'profile.php', 'fa-user-gear', 'Profile') ?>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-footer-card">
                <i class="fa-solid fa-headset fa-xl text-teal"></i>
                <div>
                    <strong>Need Help?</strong>
                    <small><?= e(get_setting('phone_catering', 'Support 24/7')) ?></small>
                </div>
            </div>
            <a class="sidebar-logout" href="<?= $base ?>logout.php">
                <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
            </a>
            <div class="sidebar-copyright">© <?= date('Y') ?> <?= e($company) ?></div>
        </div>
    </div>
</aside>

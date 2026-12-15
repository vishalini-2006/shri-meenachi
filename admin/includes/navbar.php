<?php
/**
 * ============================================================
 *  Top Navbar - search, notifications, profile, date & time
 *  Relies on $base, $admin, $adminPhoto set by header.php
 * ============================================================
 *
 * @var PDO $pdo
 */
// Notification count = pending + today's bookings
$notifCount = 0;
try {
    $notifCount = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE LOWER(status) = 'pending'")->fetchColumn();
} catch (Exception $e) {
    $notifCount = 0;
}
?>
<header class="app-navbar">
    <div class="navbar-inner">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="navbar-toggler-btn" data-sidebar-toggle aria-label="Toggle sidebar">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>

            <!-- Search -->
            <div class="navbar-search d-none d-md-flex" id="globalSearch">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="form-control" placeholder="Search bookings…" autocomplete="off">
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-sm-3">

            <!-- Date & Time -->
            <div class="navbar-clock d-none d-lg-block text-end me-1">
                <div class="navbar-time" id="navTime">--:--:--</div>
                <div class="navbar-date" id="navDate">--</div>
            </div>

            <!-- Notifications -->
            <div class="dropdown">
                <button class="navbar-icon-btn position-relative" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <?php if ($notifCount > 0): ?>
                        <span class="notification-dot"><?= min($notifCount, 99) ?></span>
                    <?php endif; ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end notification-menu p-0">
                    <div class="notification-header">
                        <strong>Notifications</strong>
                        <span class="badge text-bg-teal"><?= $notifCount ?> pending</span>
                    </div>
                    <div class="notification-body">
                        <?php if ($notifCount > 0): ?>
                            <a class="notification-item" href="<?= $base ?>bookings/index.php?status=pending">
                                <div class="notification-icon bg-teal-soft text-teal"><i class="fa-solid fa-clock"></i></div>
                                <div>
                                    <strong><?= $notifCount ?> booking<?= $notifCount > 1 ? 's' : '' ?> awaiting approval</strong>
                                    <small>Click to review pending bookings</small>
                                </div>
                            </a>
                        <?php else: ?>
                            <div class="notification-empty">
                                <i class="fa-regular fa-bell-slash"></i>
                                <p>You're all caught up!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <a class="notification-footer" href="<?= $base ?>bookings/index.php?status=pending">View all notifications</a>
                </div>
            </div>

            <!-- Profile -->
            <div class="dropdown">
                <button class="navbar-profile" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?= e($adminPhoto) ?>" alt="Admin" class="navbar-avatar">
                    <div class="d-none d-sm-block text-start me-1">
                        <div class="navbar-profile-name"><?= e($admin['name']) ?></div>
                        <div class="navbar-profile-role">Administrator</div>
                    </div>
                    <i class="fa-solid fa-chevron-down small d-none d-sm-block text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end profile-menu p-2">
                    <li>
                        <div class="d-flex align-items-center gap-3 px-2 py-2 mb-1 rounded-3 bg-light">
                            <img src="<?= e($adminPhoto) ?>" alt="Admin" class="navbar-avatar lg">
                            <div>
                                <strong class="d-block"><?= e($admin['name']) ?></strong>
                                <small class="text-muted"><?= e($admin['email']) ?></small>
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= $base ?>profile.php"><i class="fa-regular fa-user me-2 text-teal"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="<?= $base ?>settings.php"><i class="fa-solid fa-gear me-2 text-teal"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= $base ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

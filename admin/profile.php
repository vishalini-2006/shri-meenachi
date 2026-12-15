<?php
/**
 * ============================================================
 *  Admin Profile  (admin/profile.php)
 * ============================================================
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'My Profile';
$pageIcon   = 'fa-user-gear';
$activeMenu = 'profile';
$base       = admin_base();

$admin    = current_admin();
$adminRow = $pdo->prepare('SELECT * FROM admins WHERE id = :id');
$adminRow->execute([':id' => $admin['id']]);
$adminRow = $adminRow->fetch();

$joinedAt = date('d M Y', strtotime($adminRow['created_at']));

$photoSrc = '';
if (!empty($adminRow['photo']) && file_exists(__DIR__ . '/' . $adminRow['photo'])) {
    $photoSrc = $base . $adminRow['photo'];
} else {
    $photoSrc = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="140" height="140"><rect width="140" height="140" rx="70" fill="#0F766E"/><text x="70" y="92" font-size="64" font-family="Arial" fill="#ffffff" text-anchor="middle">' . strtoupper(substr($adminRow['name'] ?: 'A', 0, 1)) . '</text></svg>');
}

// Stats for the sidebar of the profile
$myStats = [
    'total'     => (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'taxi'      => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE LOWER(service)='taxi'")->fetchColumn(),
    'catering'  => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE LOWER(service)='catering'")->fetchColumn(),
];

require __DIR__ . '/includes/header.php';
?>

<div class="row g-3 g-lg-4">
    <!-- Left: profile card -->
    <div class="col-lg-4">
        <div class="panel-card text-center mb-4">
            <div class="card-body pb-0">
                <div class="profile-avatar-wrap">
                    <img src="<?= e($photoSrc) ?>" alt="<?= e($admin['name']) ?>" class="profile-avatar">
                    <span class="profile-status" title="Online"><i class="fa-solid fa-circle"></i></span>
                </div>
                <h4 class="mt-3 mb-0"><?= e($admin['name']) ?></h4>
                <p class="text-muted small mb-1"><i class="fa-solid fa-at me-1 text-teal"></i><?= e($admin['username']) ?></p>
                <span class="badge text-bg-teal"><i class="fa-solid fa-user-shield me-1"></i>Administrator</span>
            </div>
            <div class="card-body border-top mt-3">
                <div class="d-flex justify-content-between py-2 small border-bottom"><span class="text-muted">Joined On</span><strong><?= $joinedAt ?></strong></div>
                <div class="d-flex justify-content-between py-2 small border-bottom"><span class="text-muted">Last Login</span><strong>—</strong></div>
                <div class="d-flex justify-content-between py-2 small"><span class="text-muted">Email</span><strong class="text-break"><?= e($admin['email']) ?></strong></div>
            </div>
            <div class="card-body pt-0 d-grid gap-2">
                <a href="settings.php?tab=profile" class="btn btn-soft-teal"><i class="fa-solid fa-user-pen me-2"></i>Edit Profile</a>
                <a href="settings.php?tab=password" class="btn btn-light border"><i class="fa-solid fa-key me-2"></i>Change Password</a>
            </div>
        </div>

        <!-- Mini stats -->
        <div class="row g-3">
            <div class="col-4">
                <div class="panel-card text-center p-3 h-100">
                    <div class="fs-4 fw-bold text-teal count-up" data-count="<?= $myStats['total'] ?>">0</div>
                    <small class="text-muted">Bookings</small>
                </div>
            </div>
            <div class="col-4">
                <div class="panel-card text-center p-3 h-100">
                    <div class="fs-4 fw-bold" style="color:#3B82F6"><?= $myStats['taxi'] ?></div>
                    <small class="text-muted">Taxi</small>
                </div>
            </div>
            <div class="col-4">
                <div class="panel-card text-center p-3 h-100">
                    <div class="fs-4 fw-bold" style="color:#8B5CF6"><?= $myStats['catering'] ?></div>
                    <small class="text-muted">Catering</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: info panel -->
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-regular fa-id-card text-teal me-2"></i>Account Information</h5>
                    <small class="text-muted">Your administrator account details</small>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-regular fa-user me-1 text-teal"></i>Full Name</div>
                            <div class="detail-value"><?= e($admin['name']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-solid fa-at me-1 text-teal"></i>Username</div>
                            <div class="detail-value"><?= e($admin['username']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-regular fa-envelope me-1 text-teal"></i>Email Address</div>
                            <div class="detail-value"><?= e($admin['email']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-solid fa-phone me-1 text-teal"></i>Phone</div>
                            <div class="detail-value"><?= e($admin['phone'] ?: '—') ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-solid fa-calendar-days me-1 text-teal"></i>Account Created</div>
                            <div class="detail-value"><?= $joinedAt ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-col">
                            <div class="detail-label"><i class="fa-solid fa-shield-halved me-1 text-teal"></i>Role</div>
                            <div class="detail-value"><span class="badge text-bg-teal">Administrator</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel-card mt-4">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-bell text-teal me-2"></i>Security</h5>
                    <small class="text-muted">Recommended security actions</small>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                    <div class="avatar avatar-sm bg-teal-soft text-teal"><i class="fa-solid fa-key"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Change your password regularly</div>
                        <small class="text-muted">Use a strong password with a mix of letters, numbers and symbols.</small>
                    </div>
                    <a href="settings.php?tab=password" class="btn btn-sm btn-soft-teal">Update</a>
                </div>
                <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                    <div class="avatar avatar-sm bg-warning-soft text-warning"><i class="fa-solid fa-shield"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Keep your contact details updated</div>
                        <small class="text-muted">A valid email &amp; phone helps with account recovery.</small>
                    </div>
                    <a href="settings.php?tab=profile" class="btn btn-sm btn-soft-teal">Update</a>
                </div>
                <div class="d-flex align-items-center gap-3 py-2">
                    <div class="avatar avatar-sm bg-success-soft text-success"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Logout from unused devices</div>
                        <small class="text-muted">Sign out safely when you are done.</small>
                    </div>
                    <a href="logout.php" class="btn btn-sm btn-soft-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

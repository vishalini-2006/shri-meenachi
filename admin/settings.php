<?php
/**
 * ============================================================
 *  Settings  (admin/settings.php)
 *  Tabs: profile · password · company
 * ============================================================
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Settings';
$pageIcon   = 'fa-gear';
$activeMenu = 'settings';
$base       = admin_base();

$tab        = isset($_GET['tab']) ? $_GET['tab'] : (isset($_POST['tab']) ? $_POST['tab'] : 'profile');
$tab        = in_array($tab, ['profile', 'password', 'company'], true) ? $tab : 'profile';

$admin   = current_admin();
$msg     = null;   // ['type' => success|error, 'text' => ...]

// ---------------- Profile update ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'profile') {
    $name  = trim(isset($_POST['name']) ? $_POST['name'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $errors = [];

    if ($name === '') $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';

    $photo = isset($_FILES['photo']) ? $_FILES['photo'] : null;
    $photoPath = null;
    if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $photo['tmp_name']);
        finfo_close($finfo);
        if (!isset($allowed[$mime])) {
            $errors[] = 'Photo must be JPG, PNG, WEBP or GIF.';
        } elseif ($photo['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Photo must be smaller than 2 MB.';
        } else {
            $photoPath = 'assets/images/admin_' . $admin['id'] . '_' . time() . '.' . $allowed[$mime];
            move_uploaded_file($photo['tmp_name'], __DIR__ . '/' . $photoPath);
            // Clean up old photo
            $old = $pdo->prepare('SELECT photo FROM admins WHERE id = :id');
            $old->execute([':id' => $admin['id']]);
            $oldPhoto = $old->fetchColumn();
            if ($oldPhoto && $oldPhoto !== $photoPath && file_exists(__DIR__ . '/' . $oldPhoto)) {
                @unlink(__DIR__ . '/' . $oldPhoto);
            }
        }
    }

    if (empty($errors)) {
        $sql = 'UPDATE admins SET name = :name, email = :email, phone = :phone' . ($photoPath ? ', photo = :photo' : '') . ' WHERE id = :id';
        $params = [':name' => $name, ':email' => $email, ':phone' => $phone, ':id' => $admin['id']];
        if ($photoPath) $params[':photo'] = $photoPath;
        $pdo->prepare($sql)->execute($params);

        $_SESSION['admin_name']  = $name;
        $_SESSION['admin_email'] = $email;
        $_SESSION['admin_phone'] = $phone;
        if ($photoPath) $_SESSION['admin_photo'] = $photoPath;

        $msg = ['type' => 'success', 'text' => 'Profile updated successfully.'];
        $admin = current_admin();
    } else {
        $msg = ['type' => 'error', 'text' => implode(' ', $errors)];
    }
}

// ---------------- Password update ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'password') {
    $current = (string)(isset($_POST['current_password']) ? $_POST['current_password'] : '');
    $new     = (string)(isset($_POST['new_password']) ? $_POST['new_password'] : '');
    $confirm = (string)(isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '');

    $row = $pdo->prepare('SELECT password FROM admins WHERE id = :id');
    $row->execute([':id' => $admin['id']]);
    $hash = $row->fetchColumn();

    if (!password_verify($current, $hash) && md5($current) !== $hash) {
        $msg = ['type' => 'error', 'text' => 'Current password is incorrect.'];
    } elseif (strlen($new) < 8) {
        $msg = ['type' => 'error', 'text' => 'New password must be at least 8 characters long.'];
    } elseif (!preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) {
        $msg = ['type' => 'error', 'text' => 'Password must contain at least one letter and one number.'];
    } elseif ($new !== $confirm) {
        $msg = ['type' => 'error', 'text' => 'New password and confirmation do not match.'];
    } else {
        $pdo->prepare('UPDATE admins SET password = :p WHERE id = :id')
            ->execute([':p' => password_hash($new, PASSWORD_BCRYPT), ':id' => $admin['id']]);
        $msg = ['type' => 'success', 'text' => 'Password changed successfully.'];
    }
}

// ---------------- Company settings ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) ? $_POST['action'] : '') === 'company') {
    $fields = [
        'company_name', 'company_tagline', 'phone_catering', 'phone_taxi',
        'email', 'address', 'bank_name', 'account_name', 'account_number', 'ifsc', 'upi',
    ];
    $upd = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v1)
                          ON DUPLICATE KEY UPDATE setting_value = :v2');
    foreach ($fields as $f) {
        $upd->execute([':k' => $f, ':v1' => trim(isset($_POST[$f]) ? $_POST[$f] : ''), ':v2' => trim(isset($_POST[$f]) ? $_POST[$f] : '')]);
    }
    $msg = ['type' => 'success', 'text' => 'Company details saved.'];
}

// Values for company form
$comp = [
    'company_name'    => get_setting('company_name'),
    'company_tagline' => get_setting('company_tagline'),
    'phone_catering'  => get_setting('phone_catering'),
    'phone_taxi'      => get_setting('phone_taxi'),
    'email'           => get_setting('email'),
    'address'         => get_setting('address'),
    'bank_name'       => get_setting('bank_name'),
    'account_name'    => get_setting('account_name'),
    'account_number'  => get_setting('account_number'),
    'ifsc'            => get_setting('ifsc'),
    'upi'             => get_setting('upi'),
];

require __DIR__ . '/includes/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-<?= $msg['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-<?= $msg['type'] === 'success' ? 'circle-check' : 'triangle-exclamation' ?> me-2"></i><?= e($msg['text']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Settings tabs -->
<ul class="nav settings-tabs gap-2 mb-4" role="tablist">
    <li class="nav-item">
        <a class="settings-tab <?= $tab === 'profile' ? 'active' : '' ?>" href="settings.php?tab=profile">
            <i class="fa-regular fa-user me-1"></i>Profile
        </a>
    </li>
    <li class="nav-item">
        <a class="settings-tab <?= $tab === 'password' ? 'active' : '' ?>" href="settings.php?tab=password">
            <i class="fa-solid fa-key me-1"></i>Password
        </a>
    </li>
    <li class="nav-item">
        <a class="settings-tab <?= $tab === 'company' ? 'active' : '' ?>" href="settings.php?tab=company">
            <i class="fa-solid fa-building me-1"></i>Company Details
        </a>
    </li>
</ul>

<?php if ($tab === 'profile'): ?>
<div class="row g-3 g-lg-4">
    <div class="col-lg-5">
        <div class="panel-card text-center">
            <div class="card-body">
                <?php
                $sPhoto = $admin['photo'] && file_exists(__DIR__ . '/' . $admin['photo'])
                    ? $base . $admin['photo']
                    : 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"><rect width="120" height="120" rx="60" fill="#0F766E"/><text x="60" y="80" font-size="56" font-family="Arial" fill="#fff" text-anchor="middle">' . strtoupper(substr($admin['name'] ?: 'A', 0, 1)) . '</text></svg>');
                ?>
                <img src="<?= e($sPhoto) ?>" alt="Avatar" class="profile-avatar mb-3">
                <h5 class="mb-0"><?= e($admin['name']) ?></h5>
                <small class="text-muted"><?= e($admin['email']) ?></small>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="profile">
            <input type="hidden" name="tab" value="profile">
            <div class="panel-card">
                <div class="card-head">
                    <div><h5 class="card-title"><i class="fa-regular fa-user text-teal me-2"></i>Edit Profile</h5></div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?= e($admin['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" value="<?= e($admin['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" value="<?= e($admin['phone']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-muted">(read-only)</span></label>
                            <input type="text" class="form-control" value="<?= e($admin['username']) ?>" disabled>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Profile Photo <small class="text-muted">(JPG / PNG / WEBP, max 2 MB)</small></label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn btn-teal"><i class="fa-solid fa-floppy-disk me-2"></i>Save Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php elseif ($tab === 'password'): ?>
<div class="row g-3 g-lg-4">
    <div class="col-lg-6 col-xl-5">
        <div class="panel-card">
            <div class="card-head">
                <div><h5 class="card-title"><i class="fa-solid fa-key text-teal me-2"></i>Change Password</h5></div>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="password">
                <input type="hidden" name="tab" value="password">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <div class="input-group input-icon-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" name="current_password" required>
                            <button type="button" class="input-group-text password-toggle" data-toggle-password="input[name=current_password]"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <div class="input-group input-icon-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock-open"></i></span>
                            <input type="password" class="form-control" name="new_password" required>
                            <button type="button" class="input-group-text password-toggle" data-toggle-password="input[name=new_password]"><i class="fa-regular fa-eye"></i></button>
                        </div>
                        <div class="form-text">Minimum 8 characters with at least one letter and one number.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group input-icon-group">
                            <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                            <input type="password" class="form-control" name="confirm_password" required>
                            <button type="button" class="input-group-text password-toggle" data-toggle-password="input[name=confirm_password]"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="pwBar"></div>
                        <small class="text-muted" id="pwText"></small>
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn btn-teal"><i class="fa-solid fa-key me-2"></i>Update Password</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-6 col-xl-7">
        <div class="panel-card h-100">
            <div class="card-head">
                <div><h5 class="card-title"><i class="fa-solid fa-shield-halved text-teal me-2"></i>Password Tips</h5></div>
            </div>
            <div class="card-body">
                <ul class="list-checked">
                    <li><i class="fa-solid fa-circle-check text-success"></i> Use at least <strong>8 characters</strong>.</li>
                    <li><i class="fa-solid fa-circle-check text-success"></i> Combine uppercase, lowercase, numbers &amp; symbols.</li>
                    <li><i class="fa-solid fa-circle-check text-success"></i> Avoid using your name, phone or common words.</li>
                    <li><i class="fa-solid fa-circle-check text-success"></i> Use a unique password for the admin panel.</li>
                    <li><i class="fa-solid fa-circle-check text-success"></i> Change your password periodically.</li>
                </ul>
                <div class="info-box mt-3">
                    <i class="fa-solid fa-lightbulb text-warning me-2"></i>
                    Tip: A passphrase like <code>Kamachi@2026Taxi</code> is strong and easy to remember.
                </div>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<form method="post">
    <input type="hidden" name="action" value="company">
    <input type="hidden" name="tab" value="company">
    <div class="row g-3 g-lg-4">
        <div class="col-lg-7">
            <div class="panel-card mb-4">
                <div class="card-head">
                    <div><h5 class="card-title"><i class="fa-solid fa-building text-teal me-2"></i>Company Information</h5></div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="company_name" value="<?= e($comp['company_name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tagline</label>
                            <input type="text" class="form-control" name="company_tagline" value="<?= e($comp['company_tagline']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catering Phone</label>
                            <input type="text" class="form-control" name="phone_catering" value="<?= e($comp['phone_catering']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Taxi Phone</label>
                            <input type="text" class="form-control" name="phone_taxi" value="<?= e($comp['phone_taxi']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= e($comp['email']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="<?= e($comp['address']) ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div class="card-head">
                    <div><h5 class="card-title"><i class="fa-solid fa-building-columns text-teal me-2"></i>Payment / Bank Details</h5></div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Bank Name</label>
                            <input type="text" class="form-control" name="bank_name" value="<?= e($comp['bank_name']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" class="form-control" name="account_name" value="<?= e($comp['account_name']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Account Number</label>
                            <input type="text" class="form-control mono" name="account_number" value="<?= e($comp['account_number']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" class="form-control mono" name="ifsc" value="<?= e($comp['ifsc']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">UPI ID</label>
                            <input type="text" class="form-control mono" name="upi" value="<?= e($comp['upi']) ?>">
                        </div>
                    </div>
                </div>
                <div class="card-body border-top pt-3">
                    <button type="submit" class="btn btn-teal"><i class="fa-solid fa-floppy-disk me-2"></i>Save Company Details</button>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel-card">
                <div class="card-head">
                    <div><h5 class="card-title"><i class="fa-solid fa-eye text-teal me-2"></i>Preview</h5></div>
                </div>
                <div class="card-body">
                    <div class="company-preview text-center">
                        <img src="<?= $base ?>assets/logo.png" alt="Logo" style="width:76px;height:76px;object-fit:contain;border-radius:14px;box-shadow:0 6px 18px rgba(15,118,110,.25)">
                        <h5 class="mt-3 mb-0" id="pvName"><?= e($comp['company_name']) ?></h5>
                        <p class="text-muted small" id="pvTagline"><?= e($comp['company_tagline']) ?></p>
                        <hr>
                        <div class="text-start small">
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">Catering</span><span id="pvCat"><?= e($comp['phone_catering']) ?></span></div>
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">Taxi</span><span id="pvTaxi"><?= e($comp['phone_taxi']) ?></span></div>
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">Email</span><span id="pvMail"><?= e($comp['email']) ?></span></div>
                            <div class="d-flex justify-content-between py-1 gap-2"><span class="text-muted">Bank</span><span id="pvBank" class="text-end"><?= e($comp['bank_name']) ?></span></div>
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">UPI</span><span id="pvUpi" class="mono"><?= e($comp['upi']) ?></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * ============================================================
 *  Login Page  (admin/index.php)
 * ============================================================
 */
require_once __DIR__ . '/includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$company    = get_setting('company_name', 'Shri Kamachi Catering & Call Taxi');
$tagline    = get_setting('company_tagline', 'Event Catering & 24/7 Call Taxi Services');
$error      = '';
$showLogin  = true;

// Already logged in? Straight to dashboard.
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

// --- Remember-me auto login (token cookie) ---
if (empty($_SESSION['admin_id']) && !empty($_COOKIE['sk_remember'])) {
    $token = preg_replace('/[^a-zA-Z0-9]/', '', $_COOKIE['sk_remember']);
    if (strlen($token) === 64) {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE remember_token = :t LIMIT 1');
        $stmt->execute([':t' => $token]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['admin_id']       = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name']     = isset($user['name']) ? $user['name'] : $user['username'];
            $_SESSION['admin_email']    = isset($user['email']) ? $user['email'] : '';
            $_SESSION['admin_phone']    = isset($user['phone']) ? $user['phone'] : '';
            $_SESSION['admin_photo']    = isset($user['photo']) ? $user['photo'] : '';
            header('Location: dashboard.php');
            exit;
        }
    }
}

// --- Handle login POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
    $password = (string)(isset($_POST['password']) ? $_POST['password'] : '');
    $remember = !empty($_POST['remember']);
    $token    = isset($_POST['_token']) ? $_POST['_token'] : '';
    $expected = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';

    if (!hash_equals($expected, $token)) {
        $error = 'Session expired. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();

        $valid = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $valid = true;
            } elseif (md5($password) === $user['password']) {
                // Legacy md5 seed → auto-upgrade to bcrypt on first login
                $valid = true;
                $upd = $pdo->prepare('UPDATE admins SET password = :p WHERE id = :id');
                $upd->execute([':p' => password_hash($password, PASSWORD_BCRYPT), ':id' => $user['id']]);
            }
        }

        if ($valid) {
            session_regenerate_id(true);
            $_SESSION['admin_id']       = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_name']     = isset($user['name']) ? $user['name'] : $user['username'];
            $_SESSION['admin_email']    = isset($user['email']) ? $user['email'] : '';
            $_SESSION['admin_phone']    = isset($user['phone']) ? $user['phone'] : '';
            $_SESSION['admin_photo']    = isset($user['photo']) ? $user['photo'] : '';

            // Remember me: 30-day token
            setcookie('sk_remember', '', time() - 3600, '/');
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $upd = $pdo->prepare('UPDATE admins SET remember_token = :t WHERE id = :id');
                $upd->execute([':t' => $token, ':id' => $user['id']]);
                setcookie('sk_remember', $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
            } else {
                $upd = $pdo->prepare('UPDATE admins SET remember_token = NULL WHERE id = :id');
                $upd->execute([':id' => $user['id']]);
            }

            header('Location: dashboard.php');
            exit;
        }

        // Small delay to slow brute force
        usleep(350000);
        $error = 'Invalid username or password.';
    }
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | <?= e($company) ?></title>
    <link rel="icon" type="image/png" href="assets/logo.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-page">

    <div class="login-bg" style="background-image:url('assets/images/bg-login.jpg')"></div>
    <div class="login-overlay"></div>

    <div class="login-wrap">
        <div class="login-card glass">

            <div class="login-brand">
                <img src="assets/logo.png" alt="<?= e($company) ?>" class="login-logo">
                <h1 class="login-title"><?= e($company) ?></h1>
                <p class="login-sub"><?= e($tagline) ?></p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger login-alert" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="" autocomplete="off" novalidate>
                <input type="hidden" name="_token" value="<?= e($csrf) ?>">

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <div class="input-group input-icon-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" name="username"
                               placeholder="Enter username" value="<?= e(isset($_POST['username']) ? $_POST['username'] : '') ?>" required autofocus>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="form-label">Password</label>
                    <div class="input-group input-icon-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" id="loginPassword"
                               placeholder="Enter password" required>
                        <button type="button" class="input-group-text password-toggle"
                                data-toggle-password="#loginPassword" aria-label="Show password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mt-3 form-options">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" <?= !empty($_POST['remember']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                    <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#forgotModal">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-login w-100 mt-4" id="loginBtn">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard
                </button>
            </form>

            <div class="login-footer">
                <i class="fa-solid fa-shield-halved me-1"></i> Secured Admin Access
            </div>
        </div>
    </div>

    <!-- Forgot password modal -->
    <div class="modal fade" id="forgotModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title"><i class="fa-solid fa-key text-teal me-2"></i>Forgot Password?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Contact the system administrator or site owner to reset your password.
                    </p>
                    <div class="info-box">
                        <i class="fa-solid fa-envelope me-2 text-teal"></i>
                        <?= e(get_setting('email', 'admin@shrikamachi.in')) ?>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-soft-teal" data-bs-dismiss="modal">Got it</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show / hide password
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.querySelector(btn.dataset.togglePassword);
                var icon  = btn.querySelector('i');
                var show  = input.type === 'password';
                input.type = show ? 'text' : 'password';
                icon.className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            });
        });
    </script>
</body>
</html>

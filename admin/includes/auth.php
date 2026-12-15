<?php
/**
 * ============================================================
 *  Authentication Guard
 *  Include on EVERY protected page (after db.php).
 *  Redirects to the login page when the session is missing.
 * ============================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    // Compute the relative path back to admin/index.php
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $adminDir  = str_replace('\\', '/', dirname(__DIR__)); // .../admin (includes -> admin)
    $rel       = trim(substr($scriptDir, strlen($adminDir)), '/');
    $back      = ($rel === '') ? '' : str_repeat('../', count(explode('/', $rel)));
    header('Location: ' . $back . 'index.php');
    exit;
}

/** Returns the currently logged-in admin. */
function current_admin()
{
    return [
        'id'       => (int)$_SESSION['admin_id'],
        'username' => $_SESSION['admin_username'],
        'name'     => $_SESSION['admin_name'],
        'email'    => $_SESSION['admin_email'],
        'phone'    => isset($_SESSION['admin_phone']) ? $_SESSION['admin_phone'] : '',
        'photo'    => isset($_SESSION['admin_photo']) ? $_SESSION['admin_photo'] : '',
    ];
}

/**
 * Returns the relative path prefix from the current page back to the
 * admin root, e.g. '' on dashboard.php or '../' inside admin/bookings/.
 * Use it for every asset and link in the shared includes:
 *     <?= admin_base() ?>css/style.css
 */
function admin_base()
{
    static $base = null;
    if ($base === null) {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $adminDir  = str_replace('\\', '/', dirname(__DIR__));
        $rel       = trim(substr($scriptDir, strlen($adminDir)), '/');
        $base      = ($rel === '') ? '' : str_repeat('../', count(explode('/', $rel)));
    }
    return $base;
}

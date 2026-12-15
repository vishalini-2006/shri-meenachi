<?php
/**
 * Logout - destroy session + remember-me cookie, back to login.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/db.php';

if (!empty($_SESSION['admin_id'])) {
    try {
        $pdo->prepare('UPDATE admins SET remember_token = NULL WHERE id = :id')
            ->execute([':id' => $_SESSION['admin_id']]);
    } catch (Exception $e) {
        // ignore
    }
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

setcookie('sk_remember', '', time() - 3600, '/');

header('Location: index.php');
exit;

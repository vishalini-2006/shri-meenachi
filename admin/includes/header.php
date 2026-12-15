<?php
/**
 * ============================================================
 *  Shared HTML Header + Layout Opener
 *  Usage on every protected page:
 *      $pageTitle  = 'Dashboard';
 *      $pageIcon   = 'fa-gauge-high';
 *      $activeMenu = 'dashboard';
 *      require __DIR__ . '/includes/header.php';
 * ============================================================
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

$admin      = current_admin();
$company    = get_setting('company_name', 'Shri Kamachi Catering & Call Taxi');
$pageTitle  = isset($pageTitle)  ? $pageTitle  : 'Dashboard';
$pageIcon   = isset($pageIcon)   ? $pageIcon   : 'fa-gauge-high';
$activeMenu = isset($activeMenu) ? $activeMenu : '';
$base       = admin_base();

if (!empty($admin['photo']) && file_exists(dirname(__DIR__) . '/' . $admin['photo'])) {
    $adminPhoto = $base . $admin['photo'];
} else {
    $adminPhoto = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"><rect width="80" height="80" rx="40" fill="#0F766E"/><text x="40" y="52" font-size="36" font-family="Arial" fill="#ffffff" text-anchor="middle">' . strtoupper(substr($admin['name'] ?: 'A', 0, 1)) . '</text></svg>');
}

// Flash messages set by redirect flows (e.g. delete.php)
$flashMsg      = isset($_SESSION['flash']) ? $_SESSION['flash'] : '';
$flashMsgError = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : '';
unset($_SESSION['flash'], $_SESSION['flash_error']);

// CSRF token for AJAX forms
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?= e($csrfToken) ?>">
    <title><?= e($pageTitle) ?> | <?= e($company) ?> Admin</title>
    <link rel="icon" type="image/png" href="<?= $base ?>assets/logo.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Panel styles -->
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
    <link rel="stylesheet" href="<?= $base ?>css/dashboard.css">
</head>
<body class="layout-fixed" data-admin-base="<?= e($base) ?>" <?= $flashMsg ? 'data-flash="' . e($flashMsg) . '"' : '' ?> <?= $flashMsgError ? 'data-flash-error="' . e($flashMsgError) . '"' : '' ?>>

<?php require __DIR__ . '/sidebar.php'; ?>

<div class="layout-wrapper">

<?php require __DIR__ . '/navbar.php'; ?>

    <main class="layout-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
            <div class="page-heading d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <div class="page-kicker">Admin Panel</div>
                    <h1 class="page-title mb-0"><i class="fa-solid <?= e($pageIcon) ?> text-teal me-2"></i><?= e($pageTitle) ?></h1>
                </div>
                <div class="d-none d-sm-flex align-items-center gap-2 text-muted small">
                    <i class="fa-solid fa-calendar-days text-teal"></i>
                    <span id="headerDate"></span>
                </div>
            </div>

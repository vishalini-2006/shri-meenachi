<?php
/**
 * ============================================================
 *  Delete Booking  (admin/bookings/delete.php)
 *  Accepts:  POST delete.php?id=5            → redirect back
 *            POST delete.php?id=5&ajax=1     → JSON response
 * ============================================================
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

$id   = (int)(isset($_POST['id']) ? $_POST['id'] : (isset($_GET['id']) ? $_GET['id'] : 0));
$ajax = ((isset($_POST['ajax']) ? $_POST['ajax'] : (isset($_GET['ajax']) ? $_GET['ajax'] : '')) === '1');

// CSRF check (from our own form/JS)
$tokenOk = false;
$token   = isset($_POST['_token']) ? $_POST['_token'] : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
if (isset($_SESSION['csrf_token'])) {
    $tokenOk = hash_equals($_SESSION['csrf_token'], (string)$token);
}

$response = ['ok' => false, 'message' => 'Invalid request.'];

if ($id <= 0) {
    $response['message'] = 'Invalid booking ID.';
} elseif (!$tokenOk) {
    $response['message'] = 'Security token mismatch. Please refresh and try again.';
} else {
    $stmt = $pdo->prepare('SELECT id FROM bookings WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    if (!$stmt->fetch()) {
        $response['message'] = 'Booking not found.';
    } else {
        $pdo->prepare('DELETE FROM bookings WHERE id = :id')->execute([':id' => $id]);
        $response = ['ok' => true, 'message' => 'Booking #' . $id . ' has been deleted.', 'id' => $id];
    }
}

if ($ajax) {
    echo json_encode($response);
    exit;
}

// Non-AJAX: flash + redirect back
if ($response['ok']) {
    $_SESSION['flash'] = $response['message'];
} else {
    $_SESSION['flash_error'] = $response['message'];
}
header('Location: ' . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php'));
exit;

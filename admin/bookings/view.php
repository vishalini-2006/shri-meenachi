<?php
/**
 * ============================================================
 *  Booking Details  (admin/bookings/view.php)
 *  - Standalone page (with layout)
 *  - Renders clean detail markup that can be loaded into the
 *    modal on index.php (fetch with ?modal=1 returns no wrapper)
 * ============================================================
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id  = (int)(isset($_GET['id']) ? $_GET['id'] : 0);
$modalOnly = (isset($_GET['modal']) ? $_GET['modal'] : '') === '1';
$printNow  = (isset($_GET['print']) ? $_GET['print'] : '') === '1';

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$b = $stmt->fetch();

if (!$b) {
    if ($modalOnly) {
        http_response_code(404);
        echo '<div class="text-center py-5"><i class="fa-regular fa-circle-xmark fa-3x text-danger mb-3"></i><h5>Booking not found</h5></div>';
        exit;
    }
    header('Location: index.php');
    exit;
}

$svcKey     = strtolower($b['service']);
$pageTitle  = 'Booking #' . $b['id'];
$pageIcon   = 'fa-eye';
$activeMenu = $svcKey === 'taxi' ? 'taxi' : 'catering';
$base       = admin_base();

$statusLabels = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
$statusColors = ['pending' => 'warning', 'confirmed' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
$statusKey    = strtolower($b['status']);

/**
 * Detail-row helper
 */
function detail($label, $value)
{
    return '<div class="detail-col"><div class="detail-label">' . $label . '</div><div class="detail-value">' . ($value !== '' && $value !== null ? $value : '<span class="text-muted">—</span>') . '</div></div>';
}

if ($modalOnly) {
    // ---------- Modal content only ----------
    ?>
    <div class="booking-detail-grid">
        <div class="detail-header">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar avatar-md bg-teal-soft text-teal"><?= e(strtoupper(substr($b['name'], 0, 1))) ?></div>
                <div>
                    <h5 class="mb-0"><?= e($b['name']) ?></h5>
                    <span class="text-muted small">Booking ID: <b>#<?= (int)$b['id'] ?></b></span>
                </div>
            </div>
            <span class="badge status-badge <?= isset($statusColors[$statusKey]) ? $statusColors[$statusKey] : 'secondary' ?>">
                <i class="fa-solid fa-circle fa-2xs me-1"></i><?= isset($statusLabels[$statusKey]) ? $statusLabels[$statusKey] : ucfirst($statusKey) ?>
            </span>
        </div>

        <div class="detail-grid">
            <?php
            echo detail('Customer Name', e($b['name']));
            echo detail('Phone', e($b['phone']));
            echo detail('Email', e($b['email']));
            echo detail('Service', '<span class="badge service-badge ' . $svcKey . '"><i class="fa-solid ' . ($svcKey === 'taxi' ? 'fa-car' : 'fa-utensils') . ' me-1"></i>' . ucfirst($svcKey) . '</span>');
            if ($svcKey === 'taxi') {
                echo detail('Pickup Location', e($b['pickup_location']));
                echo detail('Drop Location', e($b['drop_location']));
            } else {
                echo detail('Guests', $b['guests'] ? (int)$b['guests'] . ' pax' : '');
            }
            echo detail('Event Date', $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '');
            ?>
        </div>

        <div class="detail-section-title">Payment Details</div>
        <div class="detail-grid">
            <?php
            echo detail('Bank Name', e($b['bank_name']));
            echo detail('Account Number', '<span class="mono">' . e($b['bank_account']) . '</span>');
            echo detail('IFSC Code', '<span class="mono">' . e($b['bank_ifsc']) . '</span>');
            echo detail('UPI ID', e($b['bank_upi']));
            ?>
        </div>

        <div class="detail-section-title">Message</div>
        <div class="detail-notes"><?= e($b['message'] ?: 'No message added.') ?></div>

        <div class="detail-footer">
            <small class="text-muted">Created: <?= date('d M Y h:i A', strtotime($b['created_at'])) ?></small>
            <div class="d-flex gap-2">
                <a href="edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-soft-primary btn-sm"><i class="fa-regular fa-pen-to-square me-1"></i>Edit</a>
                <a href="view.php?id=<?= (int)$b['id'] ?>&print=1" target="_blank" class="btn btn-outline-teal btn-sm"><i class="fa-solid fa-print me-1"></i>Print</a>
            </div>
        </div>
    </div>
    <?php
    exit;
}

require __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 g-lg-4">
    <div class="col-lg-8">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-regular fa-circle-check text-teal me-2"></i>Booking Information</h5>
                    <small class="text-muted">Full details of booking #<?= (int)$b['id'] ?></small>
                </div>
            </div>
            <div class="card-body">
                <div class="detail-header mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-lg bg-teal-soft text-teal"><?= e(strtoupper(substr($b['name'], 0, 1))) ?></div>
                        <div>
                            <h4 class="mb-0"><?= e($b['name']) ?></h4>
                            <span class="text-muted small">Booking ID: <b>#<?= (int)$b['id'] ?></b></span>
                        </div>
                    </div>
                    <span class="badge status-badge <?= isset($statusColors[$statusKey]) ? $statusColors[$statusKey] : 'secondary' ?>">
                        <i class="fa-solid fa-circle fa-2xs me-1"></i><?= isset($statusLabels[$statusKey]) ? $statusLabels[$statusKey] : ucfirst($statusKey) ?>
                    </span>
                </div>

                <div class="detail-grid">
                    <?php
                    echo detail('Customer Name', e($b['name']));
                    echo detail('Phone', '<a href="tel:' . e($b['phone']) . '">' . e($b['phone']) . '</a>');
                    echo detail('Email', e($b['email']));
                    echo detail('Service', '<span class="badge service-badge ' . $svcKey . '"><i class="fa-solid ' . ($svcKey === 'taxi' ? 'fa-car' : 'fa-utensils') . ' me-1"></i>' . ucfirst($svcKey) . '</span>');
                    if ($svcKey === 'taxi') {
                        echo detail('Pickup Location', e($b['pickup_location']));
                        echo detail('Drop Location', e($b['drop_location']));
                    } else {
                        echo detail('Guests', $b['guests'] ? (int)$b['guests'] . ' pax' : '');
                    }
                    echo detail('Event Date', $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '');
                    echo detail('Created On', date('d M Y h:i A', strtotime($b['created_at'])));
                    echo detail('Status', isset($statusLabels[$statusKey]) ? $statusLabels[$statusKey] : ucfirst($statusKey));
                    ?>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-building-columns text-teal me-2"></i>Payment Details</h6>
                <div class="detail-grid">
                    <?php
                    echo detail('Bank Name', e($b['bank_name']));
                    echo detail('Account Number', '<span class="mono">' . e($b['bank_account']) . '</span>');
                    echo detail('IFSC Code', '<span class="mono">' . e($b['bank_ifsc']) . '</span>');
                    echo detail('UPI ID', e($b['bank_upi']));
                    ?>
                </div>

                <hr class="my-4">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-note-sticky text-teal me-2"></i>Message</h6>
                <div class="detail-notes"><?= e($b['message'] ?: 'No message added.') ?></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card mb-4">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-bolt text-teal me-2"></i>Quick Actions</h5>
                </div>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-teal"><i class="fa-regular fa-pen-to-square me-2"></i>Edit Booking</a>
                <a href="view.php?id=<?= (int)$b['id'] ?>&print=1" target="_blank" class="btn btn-soft-teal"><i class="fa-solid fa-print me-2"></i>Print Receipt</a>
                <button type="button" class="btn btn-soft-danger" data-delete-booking="<?= (int)$b['id'] ?>" data-name="<?= e($b['name']) ?>"><i class="fa-regular fa-trash-can me-2"></i>Delete Booking</button>
                <a href="index.php" class="btn btn-light border"><i class="fa-solid fa-arrow-left me-2"></i>Back to List</a>
            </div>
        </div>

        <div class="panel-card">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-shield-halved text-teal me-2"></i>Booking Summary</h5>
                </div>
            </div>
            <div class="card-body small">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Service</span><strong><?= ucfirst($svcKey) ?></strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Status</span><strong><?= isset($statusLabels[$statusKey]) ? $statusLabels[$statusKey] : ucfirst($statusKey) ?></strong></div>
                <div class="d-flex justify-content-between py-2"><span class="text-muted">Event Date</span><strong><?= $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '—' ?></strong></div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

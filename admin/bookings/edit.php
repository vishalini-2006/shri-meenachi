<?php
/**
 * ============================================================
 *  Edit Booking  (admin/bookings/edit.php)
 * ============================================================
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int)(isset($_GET['id']) ? $_GET['id'] : 0);

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$b = $stmt->fetch();

if (!$b) {
    header('Location: index.php');
    exit;
}

$base = admin_base();
$pageTitle = 'Edit Booking #' . $b['id'];
$pageIcon  = 'fa-pen-to-square';
$activeMenu = strtolower($b['service']) === 'taxi' ? 'taxi' : 'catering';

$errors   = [];
$saved    = false;

// ---------- Handle save ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfOk = isset($_POST['_token'], $_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['_token']);

    $service = (isset($_POST['service']) ? $_POST['service'] : 'taxi') === 'catering' ? 'Catering' : 'Taxi';
    $status  = ucfirst(strtolower(isset($_POST['status']) ? $_POST['status'] : 'Pending'));
    if (!in_array($status, ['Pending', 'Confirmed', 'Completed', 'Cancelled'], true)) {
        $status = 'Pending';
    }

    $eventDate = trim(isset($_POST['event_date']) ? $_POST['event_date'] : '');
    if ($eventDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $eventDate)) {
        $errors[] = 'Please enter a valid event date.';
        $eventDate = '';
    }
    if ($eventDate === '') {
        $eventDate = null;
    }

    $data = [
        'name'            => trim(isset($_POST['name']) ? $_POST['name'] : ''),
        'phone'           => trim(isset($_POST['phone']) ? $_POST['phone'] : ''),
        'email'           => trim(isset($_POST['email']) ? $_POST['email'] : ''),
        'service'         => $service,
        'pickup_location' => trim(isset($_POST['pickup_location']) ? $_POST['pickup_location'] : ''),
        'drop_location'   => trim(isset($_POST['drop_location']) ? $_POST['drop_location'] : ''),
        'guests'          => max(0, (int)(isset($_POST['guests']) ? $_POST['guests'] : 0)),
        'bank_name'       => trim(isset($_POST['bank_name']) ? $_POST['bank_name'] : ''),
        'bank_account'    => trim(isset($_POST['bank_account']) ? $_POST['bank_account'] : ''),
        'bank_ifsc'       => trim(isset($_POST['bank_ifsc']) ? $_POST['bank_ifsc'] : ''),
        'bank_upi'        => trim(isset($_POST['bank_upi']) ? $_POST['bank_upi'] : ''),
        'event_date'      => $eventDate,
        'status'          => $status,
        'message'         => trim(isset($_POST['message']) ? $_POST['message'] : ''),
    ];

    if (!$csrfOk) {
        $errors[] = 'Session expired. Please try again.';
    }
    if ($data['name'] === '') {
        $errors[] = 'Customer name is required.';
    }
    if ($data['phone'] === '') {
        $errors[] = 'Phone number is required.';
    }
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        $sql = "UPDATE bookings SET
                    name            = :name,
                    phone           = :phone,
                    email           = :email,
                    service         = :service,
                    pickup_location = :pickup_location,
                    drop_location   = :drop_location,
                    guests          = :guests,
                    bank_name       = :bank_name,
                    bank_account    = :bank_account,
                    bank_ifsc       = :bank_ifsc,
                    bank_upi        = :bank_upi,
                    event_date      = :event_date,
                    status          = :status,
                    message         = :message
                WHERE id = :id";
        $upd = $pdo->prepare($sql);
        $data['id'] = $id;
        $upd->execute($data);

        $saved = true;
        // Re-read for display
        $stmt->execute([':id' => $id]);
        $b = $stmt->fetch();
    }
}

require __DIR__ . '/../includes/header.php';
?>

<?php if ($saved): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ icon: 'success', title: 'Saved!', text: 'Booking updated successfully.', timer: 1800, showConfirmButton: false });
        });
    </script>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong><i class="fa-solid fa-circle-exclamation me-1"></i>Please fix the following:</strong>
        <ul class="mb-0 mt-1">
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="post" action="edit.php?id=<?= (int)$b['id'] ?>" autocomplete="off">
    <input type="hidden" name="_token" value="<?= e(isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '') ?>">

    <div class="row g-3 g-lg-4">
        <div class="col-lg-8">
            <div class="panel-card mb-4">
                <div class="card-head">
                    <div>
                        <h5 class="card-title"><i class="fa-regular fa-user text-teal me-2"></i>Customer & Booking</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Customer Name <span class="text-danger">*</span></label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                <input type="text" class="form-control" name="name" value="<?= e($b['name']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" class="form-control" name="phone" value="<?= e($b['phone']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                <input type="email" class="form-control" name="email" value="<?= e($b['email']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service Type</label>
                            <select name="service" class="form-select" id="serviceType">
                                <option value="taxi" <?= strtolower($b['service']) === 'taxi' ? 'selected' : '' ?>>🚕 Taxi</option>
                                <option value="catering" <?= strtolower($b['service']) === 'catering' ? 'selected' : '' ?>>🍽️ Catering</option>
                            </select>
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <!-- Taxi fields -->
                        <div class="col-md-6 taxi-fields">
                            <label class="form-label">Pickup Location</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                                <input type="text" class="form-control" name="pickup_location" value="<?= e($b['pickup_location']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6 taxi-fields">
                            <label class="form-label">Drop Location</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-solid fa-flag-checkered"></i></span>
                                <input type="text" class="form-control" name="drop_location" value="<?= e($b['drop_location']) ?>">
                            </div>
                        </div>

                        <!-- Catering fields -->
                        <div class="col-md-6 catering-fields">
                            <label class="form-label">Guests</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-solid fa-users"></i></span>
                                <input type="number" class="form-control" name="guests" min="0" value="<?= (int)$b['guests'] ?>">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Event Date</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
                                <input type="date" class="form-control" name="event_date" value="<?= e($b['event_date']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <?php foreach (['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $b['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-card mb-4">
                <div class="card-head">
                    <div>
                        <h5 class="card-title"><i class="fa-solid fa-note-sticky text-teal me-2"></i>Message / Notes</h5>
                    </div>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="message" rows="5" placeholder="Message or additional notes…"><?= e($b['message']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel-card mb-4">
                <div class="card-head">
                    <div>
                        <h5 class="card-title"><i class="fa-solid fa-building-columns text-teal me-2"></i>Payment Details</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Bank Name</label>
                            <input type="text" class="form-control" name="bank_name" value="<?= e($b['bank_name']) ?>" placeholder="e.g. State Bank of India">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Account Number</label>
                            <input type="text" class="form-control mono" name="bank_account" value="<?= e($b['bank_account']) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" class="form-control mono" name="bank_ifsc" value="<?= e($b['bank_ifsc']) ?>" placeholder="e.g. SBIN0001234">
                        </div>
                        <div class="col-12">
                            <label class="form-label">UPI ID</label>
                            <input type="text" class="form-control mono" name="bank_upi" value="<?= e($b['bank_upi']) ?>" placeholder="name@bank">
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <div class="card-head">
                    <div>
                        <h5 class="card-title"><i class="fa-solid fa-circle-check text-teal me-2"></i>Save</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-teal btn-lg"><i class="fa-solid fa-floppy-disk me-2"></i>Save Changes</button>
                        <a href="view.php?id=<?= (int)$b['id'] ?>" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>

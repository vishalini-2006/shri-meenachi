<?php
/**
 * ============================================================
 *  Bookings List  (admin/bookings/index.php)
 *  Search · Filters · Pagination · Export · Actions
 * ============================================================
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle  = 'Bookings';
$pageIcon   = 'fa-calendar-check';
$base       = admin_base();

// ---------- Request params ----------
$q        = trim(isset($_GET['q']) ? $_GET['q'] : '');
$service  = isset($_GET['service']) ? $_GET['service'] : '';
$status   = isset($_GET['status']) ? $_GET['status'] : '';
$filter   = isset($_GET['filter']) ? $_GET['filter'] : '';
$page     = max(1, (int)(isset($_GET['page']) ? $_GET['page'] : 1));
$perPage  = 10;
$export   = isset($_GET['export']) ? $_GET['export'] : '';
$printView = (isset($_GET['print']) ? $_GET['print'] : '') === '1';

$validService = ['taxi', 'catering'];
$validStatus  = ['pending', 'confirmed', 'completed', 'cancelled'];
if (!in_array($service, $validService, true)) $service = '';
if (!in_array($status, $validStatus, true))   $status = '';

if ($service === 'taxi') {
    $pageTitle  = 'Taxi Bookings';
    $pageIcon   = 'fa-car';
    $activeMenu = 'taxi';
} elseif ($service === 'catering') {
    $pageTitle  = 'Catering Bookings';
    $pageIcon   = 'fa-utensils';
    $activeMenu = 'catering';
} else {
    $activeMenu = 'bookings';
}

// ---------- WHERE builder ----------
$where  = [];
$params = [];

if ($q !== '') {
    $where[] = "(name LIKE :q1 OR phone LIKE :q2 OR email LIKE :q3 OR CAST(id AS CHAR) LIKE :q4 OR LOWER(service) LIKE :q5 OR CAST(event_date AS CHAR) LIKE :q6)";
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
    $params[':q3'] = '%' . $q . '%';
    $params[':q4'] = '%' . $q . '%';
    $params[':q5'] = '%' . $q . '%';
    $params[':q6'] = '%' . $q . '%';
}
if ($service !== '') {
    $where[] = 'LOWER(service) = LOWER(:service)';
    $params[':service'] = $service;
}
if ($status !== '') {
    $where[] = 'LOWER(status) = LOWER(:status)';
    $params[':status'] = $status;
}
if ($filter === 'today') {
    $where[] = 'event_date = CURDATE()';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// ---------- Pagination count ----------
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings $whereSql");
$countStmt->execute($params);
$total    = (int)$countStmt->fetchColumn();
$pages    = max(1, ceil($total / $perPage));
$page     = min($page, $pages);
$offset   = ($page - 1) * $perPage;

// ---------- Row query ----------
$rowStmt = $pdo->prepare("SELECT * FROM bookings $whereSql ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET $offset");
$rowStmt->execute($params);
$rows = $rowStmt->fetchAll();

// ---------- Query string helper (preserve filters) ----------
function qs($overrides = array())
{
    $params = array(
        'q'       => isset($_GET['q']) ? $_GET['q'] : '',
        'service' => isset($_GET['service']) ? $_GET['service'] : '',
        'status'  => isset($_GET['status']) ? $_GET['status'] : '',
        'filter'  => isset($_GET['filter']) ? $_GET['filter'] : '',
        'page'    => isset($_GET['page']) ? $_GET['page'] : 1,
    );
    foreach ($overrides as $k => $v) {
        $params[$k] = $v;
    }
    return http_build_query(array_filter($params, function ($v) { return $v !== ''; }));
}

$statusLabels = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
$statusColors = ['pending' => 'warning', 'confirmed' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];

/**
 * ------------------------------------------------
 *  EXPORT: Excel (.xls) - honours current filters
 * ------------------------------------------------
 */
if ($export === 'excel') {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="bookings_' . date('Y-m-d_His') . '.xls"');
    echo "\xEF\xBB\xBF"; // UTF-8 BOM
    echo '<table border="1"><thead><tr>';
    echo '<th>ID</th><th>Customer Name</th><th>Phone</th><th>Email</th><th>Service</th><th>Pickup</th><th>Drop</th><th>Event Date</th><th>Guests</th>';
    echo '<th>Bank Name</th><th>Account Number</th><th>IFSC</th><th>UPI</th><th>Status</th><th>Message</th><th>Created</th></tr></thead><tbody>';
    $exStmt = $pdo->prepare("SELECT * FROM bookings $whereSql ORDER BY created_at DESC");
    $exStmt->execute($params);
    foreach ($exStmt->fetchAll() as $b) {
        echo '<tr>';
        echo '<td>' . (int)$b['id'] . '</td>';
        echo '<td>' . htmlspecialchars($b['name']) . '</td>';
        echo '<td>' . htmlspecialchars($b['phone']) . '</td>';
        echo '<td>' . htmlspecialchars($b['email']) . '</td>';
        echo '<td>' . ucfirst(strtolower($b['service'])) . '</td>';
        echo '<td>' . htmlspecialchars($b['pickup_location']) . '</td>';
        echo '<td>' . htmlspecialchars($b['drop_location']) . '</td>';
        echo '<td>' . $b['event_date'] . '</td>';
        echo '<td>' . (int)$b['guests'] . '</td>';
        echo '<td>' . htmlspecialchars($b['bank_name']) . '</td>';
        echo '<td>' . htmlspecialchars($b['bank_account']) . '</td>';
        echo '<td>' . htmlspecialchars($b['bank_ifsc']) . '</td>';
        echo '<td>' . htmlspecialchars($b['bank_upi']) . '</td>';
        echo '<td>' . ucfirst(strtolower($b['status'])) . '</td>';
        echo '<td>' . htmlspecialchars($b['message']) . '</td>';
        echo '<td>' . $b['created_at'] . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    exit;
}

/**
 * ------------------------------------------------
 *  EXPORT: PDF - clean printable report page
 *  (save / print to PDF from the browser)
 * ------------------------------------------------
 */
if ($export === 'pdf') {
    $company   = get_setting('company_name', 'Shri Kamachi Catering & Call Taxi');
    $address   = get_setting('address', '');
    $pdStmt = $pdo->prepare("SELECT * FROM bookings $whereSql ORDER BY created_at DESC");
    $pdStmt->execute($params);
    $pdRows = $pdStmt->fetchAll();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bookings Report - <?= e($company) ?></title>
<style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #0F172A; margin: 0; padding: 24px; background: #fff; }
    .rep-head { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #0F766E; padding-bottom: 12px; margin-bottom: 16px; }
    .rep-head h1 { font-size: 20px; margin: 0; color: #0F766E; }
    .rep-head .sub { font-size: 12px; color: #64748B; margin-top: 2px; }
    .meta { display: flex; gap: 24px; font-size: 12px; color: #475569; margin-bottom: 16px; flex-wrap: wrap; }
    .meta b { color: #0F172A; }
    table { width: 100%; border-collapse: collapse; font-size: 11px; }
    th { background: #0F766E; color: #fff; padding: 7px 6px; text-align: left; }
    td { border-bottom: 1px solid #E2E8F0; padding: 6px; }
    tr:nth-child(even) td { background: #F8FAFC; }
    .no-print { margin-bottom: 16px; }
    .btn { display: inline-block; padding: 8px 16px; background: #0F766E; color: #fff; text-decoration: none; border-radius: 8px; font-size: 13px; border: 0; cursor: pointer; }
    .btn.gray { background: #64748B; }
    .foot { margin-top: 18px; font-size: 11px; color: #94A3B8; text-align: center; }
    @media print { .no-print { display: none; } body { padding: 8px; } }
</style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Print / Save as PDF</button>
        <a class="btn gray" href="index.php">Back to Bookings</a>
    </div>
    <div class="rep-head">
        <div>
            <h1><?= e($company) ?></h1>
            <div class="sub">Bookings Report · Generated <?= date('d M Y h:i A') ?></div>
        </div>
        <div style="text-align:right">
            <div style="font-size:13px;font-weight:700"><?= e($address) ?></div>
            <div style="font-size:12px;color:#64748B"><?= e(get_setting('phone_catering', '')) ?></div>
        </div>
    </div>
    <div class="meta">
        <span>Total Records: <b><?= count($pdRows) ?></b></span>
        <span>Filter: <b><?= e($q !== '' ? 'Search "' . $q . '"' : ($service !== '' ? ucfirst($service) : 'All')) ?><?= $status ? ' / ' . ucfirst($status) : '' ?></b></span>
    </div>
    <table>
        <thead><tr>
            <th>ID</th><th>Customer</th><th>Phone</th><th>Service</th><th>Pickup / Drop</th>
            <th>Guests</th><th>Bank</th><th>Account No</th><th>IFSC</th><th>UPI</th>
            <th>Event Date</th><th>Status</th>
        </tr></thead>
        <tbody>
        <?php foreach ($pdRows as $b): ?>
            <tr>
                <td>#<?= (int)$b['id'] ?></td>
                <td><?= e($b['name']) ?></td>
                <td><?= e($b['phone']) ?></td>
                <td><?= ucfirst(strtolower($b['service'])) ?></td>
                <td><?= strtolower($b['service']) === 'taxi' ? e($b['pickup_location']) . ' → ' . e($b['drop_location']) : e($b['message']) ?></td>
                <td><?= $b['guests'] ? (int)$b['guests'] : '—' ?></td>
                <td><?= e($b['bank_name']) ?></td>
                <td><?= e($b['bank_account']) ?></td>
                <td><?= e($b['bank_ifsc']) ?></td>
                <td><?= e($b['bank_upi']) ?></td>
                <td><?= $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '—' ?></td>
                <td><?= ucfirst(strtolower($b['status'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="foot"><?= e($company) ?> · Generated by Admin Panel · <?= date('Y') ?></div>
    <script>window.addEventListener('load', function(){ if (!window.__printed) { window.__printed = true; } });</script>
</body>
</html>
    <?php
    exit;
}

// ---------- Print view (same as PDF report, no actions) ----------
if ($printView) {
    header('Location: index.php?' . qs(['export' => 'pdf']));
    exit;
}

// ---------- Page render ----------
require __DIR__ . '/../includes/header.php';
?>

<div class="panel-card">
    <!-- Toolbar -->
    <div class="card-head flex-wrap">
        <div>
            <h5 class="card-title"><i class="fa-solid fa-list-check text-teal me-2"></i>Booking List</h5>
            <small class="text-muted"><?= $total ?> record<?= $total !== 1 ? 's' : '' ?> found</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="index.php?<?= qs(['export' => 'excel']) ?>" class="btn btn-soft-teal btn-sm">
                <i class="fa-solid fa-file-excel me-1"></i>Export Excel
            </a>
            <a href="index.php?<?= qs(['export' => 'pdf']) ?>" class="btn btn-soft-teal btn-sm">
                <i class="fa-solid fa-file-pdf me-1"></i>Export PDF
            </a>
            <button type="button" class="btn btn-outline-teal btn-sm" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i>Print
            </button>
        </div>
    </div>

    <!-- Filter bar -->
    <div class="card-body border-top pt-3 pb-2">
        <form method="get" action="index.php" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Search</label>
                <div class="input-group input-icon-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Name, phone, email or ID"
                           value="<?= e($q) ?>" autocomplete="off">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Service</label>
                <select name="service" class="form-select">
                    <option value="">All Services</option>
                    <option value="taxi" <?= $service === 'taxi' ? 'selected' : '' ?>>Taxi</option>
                    <option value="catering" <?= $service === 'catering' ? 'selected' : '' ?>>Catering</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php foreach ($statusLabels as $k => $l): ?>
                        <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Quick Filter</label>
                <select name="filter" class="form-select">
                    <option value="">None</option>
                    <option value="today" <?= $filter === 'today' ? 'selected' : '' ?>>Today's Bookings</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-teal w-100"><i class="fa-solid fa-filter me-1"></i>Filter</button>
                <a href="index.php" class="btn btn-light border w-100" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>

        <!-- Status chips -->
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="index.php" class="chip <?= ($status === '' && $filter === '' && $service === '') ? 'active' : '' ?>">All</a>
            <a href="index.php?<?= qs(['filter' => 'today', 'status' => '', 'service' => '', 'page' => 1]) ?>" class="chip <?= $filter === 'today' ? 'active' : '' ?>"><i class="fa-solid fa-bolt me-1"></i>Today's</a>
            <a href="index.php?<?= qs(['service' => 'taxi', 'page' => 1]) ?>" class="chip <?= $service === 'taxi' ? 'active' : '' ?>"><i class="fa-solid fa-car me-1"></i>Taxi</a>
            <a href="index.php?<?= qs(['service' => 'catering', 'page' => 1]) ?>" class="chip <?= $service === 'catering' ? 'active' : '' ?>"><i class="fa-solid fa-utensils me-1"></i>Catering</a>
            <a href="index.php?<?= qs(['status' => 'completed', 'page' => 1]) ?>" class="chip <?= $status === 'completed' ? 'active' : '' ?>"><i class="fa-solid fa-circle-check me-1"></i>Completed</a>
            <a href="index.php?<?= qs(['status' => 'pending', 'page' => 1]) ?>" class="chip <?= $status === 'pending' ? 'active' : '' ?>"><i class="fa-solid fa-clock me-1"></i>Pending</a>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-bookings align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Phone</th>
                    <th>Service</th>
                    <th>Bank Name</th>
                    <th>Account No</th>
                    <th>IFSC</th>
                    <th>UPI</th>
                    <th>Event Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="11">
                        <div class="empty-state">
                            <i class="fa-regular fa-folder-open"></i>
                            <h6>No bookings found</h6>
                            <p class="text-muted small">Try changing the search or filter criteria.</p>
                        </div>
                    </td>
                </tr>
            <?php else: foreach ($rows as $b): $svcKey = strtolower($b['service']); $stKey = strtolower($b['status']); ?>
                <tr>
                    <td><span class="badge badge-id">#<?= (int)$b['id'] ?></span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar avatar-sm bg-teal-soft text-teal"><?= e(strtoupper(substr($b['name'], 0, 1))) ?></div>
                            <div>
                                <div class="fw-semibold"><?= e($b['name']) ?></div>
                                <small class="text-muted"><?= e($b['email'] ?: '—') ?></small>
                            </div>
                        </div>
                    </td>
                    <td><a href="tel:<?= e($b['phone']) ?>" class="text-body"><i class="fa-solid fa-phone me-1 text-teal fa-2xs"></i><?= e($b['phone']) ?></a></td>
                    <td>
                        <?php if ($svcKey === 'taxi'): ?>
                            <span class="badge service-badge taxi"><i class="fa-solid fa-car me-1"></i>Taxi</span>
                        <?php else: ?>
                            <span class="badge service-badge catering"><i class="fa-solid fa-utensils me-1"></i>Catering</span>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= e($b['bank_name'] ?: '—') ?></td>
                    <td class="small mono"><?= e($b['bank_account'] ?: '—') ?></td>
                    <td class="small mono"><?= e($b['bank_ifsc'] ?: '—') ?></td>
                    <td class="small"><?= e($b['bank_upi'] ?: '—') ?></td>
                    <td class="small"><?= $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '—' ?></td>
                    <td>
                        <span class="badge status-badge <?= isset($statusColors[$stKey]) ? $statusColors[$stKey] : 'secondary' ?>">
                            <i class="fa-solid fa-circle fa-2xs me-1"></i><?= isset($statusLabels[$stKey]) ? $statusLabels[$stKey] : ucfirst($stKey) ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group-actions">
                            <a href="#" class="btn btn-icon btn-soft-teal" data-view-booking="<?= (int)$b['id'] ?>" title="View"><i class="fa-regular fa-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$b['id'] ?>" class="btn btn-icon btn-soft-primary" title="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="view.php?id=<?= (int)$b['id'] ?>&print=1" target="_blank" class="btn btn-icon btn-soft-warning" title="Print"><i class="fa-solid fa-print"></i></a>
                            <a href="#" class="btn btn-icon btn-soft-danger" data-delete-booking="<?= (int)$b['id'] ?>" data-name="<?= e($b['name']) ?>" title="Delete"><i class="fa-regular fa-trash-can"></i></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
    <div class="card-body border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted">
            Showing <?= $total === 0 ? 0 : $offset + 1 ?>–<?= min($offset + $perPage, $total) ?> of <?= $total ?>
        </small>
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="index.php?<?= qs(['page' => $page - 1]) ?>"><i class="fa-solid fa-chevron-left"></i></a>
                </li>
                <?php
                $start = max(1, $page - 2);
                $end   = min($pages, $page + 2);
                if ($start > 1) echo '<li class="page-item"><a class="page-link" href="index.php?' . qs(['page' => 1]) . '">1</a></li>';
                if ($start > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                for ($i = $start; $i <= $end; $i++):
                ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="index.php?<?= qs(['page' => $i]) ?>"><?= $i ?></a>
                </li>
                <?php endfor;
                if ($end < $pages - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                if ($end < $pages) echo '<li class="page-item"><a class="page-link" href="index.php?' . qs(['page' => $pages]) . '">' . $pages . '</a></li>';
                ?>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="index.php?<?= qs(['page' => $page + 1]) ?>"><i class="fa-solid fa-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- ================= View Booking Modal ================= -->
<div class="modal fade" id="viewBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title"><i class="fa-regular fa-circle-check text-teal me-2"></i>Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewBookingBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-teal" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * ============================================================
 *  Dashboard  (admin/dashboard.php)
 * ============================================================
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Dashboard';
$pageIcon   = 'fa-gauge-high';
$activeMenu = 'dashboard';
$base       = admin_base();

// ---- Stat queries ----
function q1($pdo, $sql)
{
    $st = $pdo->query($sql);
    return (int)$st->fetchColumn();
}

$stats = [
    'total'     => q1($pdo, 'SELECT COUNT(*) FROM bookings'),
    'today'     => q1($pdo, "SELECT COUNT(*) FROM bookings WHERE event_date = CURDATE()"),
    'taxi'      => q1($pdo, "SELECT COUNT(*) FROM bookings WHERE LOWER(service) = 'taxi'"),
    'catering'  => q1($pdo, "SELECT COUNT(*) FROM bookings WHERE LOWER(service) = 'catering'"),
    'pending'   => q1($pdo, "SELECT COUNT(*) FROM bookings WHERE LOWER(status) = 'pending'"),
    'completed' => q1($pdo, "SELECT COUNT(*) FROM bookings WHERE LOWER(status) = 'completed'"),
];

// ---- Monthly booking data (last 12 months) ----
$monthLabels = [];
$monthCounts = [];
for ($i = 11; $i >= 0; $i--) {
    $monthLabels[] = date('M Y', strtotime("first day of -$i months"));
    $monthCounts[] = 0;
}
$mst = $pdo->query(
    "SELECT DATE_FORMAT(event_date, '%Y-%m') AS ym, COUNT(*) AS c
     FROM bookings
     WHERE event_date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
     GROUP BY ym"
);
$monthMap = [];
foreach ($mst->fetchAll() as $row) {
    $monthMap[$row['ym']] = (int)$row['c'];
}
foreach ($monthLabels as $i => $label) {
    $ym = date('Y-m', strtotime("first day of -" . (11 - $i) . " months"));
    $monthCounts[$i] = isset($monthMap[$ym]) ? $monthMap[$ym] : 0;
}

// ---- Service-wise data ----
$serviceData = [
    ['label' => 'Taxi', 'value' => $stats['taxi'], 'color' => '#0F766E'],
    ['label' => 'Catering', 'value' => $stats['catering'], 'color' => '#F59E0B'],
];

// ---- Status breakdown for the ring ----
$statusData = $pdo->query(
    "SELECT status, COUNT(*) AS c FROM bookings GROUP BY status"
)->fetchAll();
$statusMap = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($statusData as $row) {
    $statusMap[strtolower($row['status'])] = (int)$row['c'];
}

// ---- Latest 8 bookings ----
$latest = $pdo->query(
    "SELECT * FROM bookings ORDER BY created_at DESC, id DESC LIMIT 8"
)->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- ============ STAT CARDS ============ -->
<div class="row g-3 g-lg-4 mb-4">
    <?php
    $cards = [
        ['fa-calendar-check', 'Total Bookings', $stats['total'], 'var(--teal)', 'total', 'All time bookings', '#0F766E'],
        ['fa-bolt', 'Today\'s Bookings', $stats['today'], '#F59E0B', 'today', 'Bookings today', '#F59E0B'],
        ['fa-car', 'Taxi Bookings', $stats['taxi'], '#3B82F6', 'taxi', 'Call taxi service', '#3B82F6'],
        ['fa-utensils', 'Catering Bookings', $stats['catering'], '#8B5CF6', 'catering', 'Event catering', '#8B5CF6'],
        ['fa-clock', 'Pending Bookings', $stats['pending'], '#EF4444', 'pending', 'Awaiting approval', '#EF4444'],
        ['fa-circle-check', 'Completed Bookings', $stats['completed'], '#10B981', 'completed', 'Successfully done', '#10B981'],
    ];
    foreach ($cards as $c):
        $target = $c[4] === 'total' ? $base . 'bookings/index.php' : $base . 'bookings/index.php?status=' . $c[4];
        $target = $c[4] === 'today' ? $base . 'bookings/index.php?filter=today' : $target;
        if ($c[4] === 'taxi')   $target = $base . 'bookings/index.php?service=taxi';
        if ($c[4] === 'catering') $target = $base . 'bookings/index.php?service=catering';
    ?>
    <div class="col-6 col-md-4 col-xxl-2">
        <div class="stat-card h-100" style="--accent:<?= $c[5] ?>">
            <div class="stat-icon"><i class="fa-solid <?= $c[0] ?>"></i></div>
            <div class="stat-value count-up" data-count="<?= $c[2] ?>">0</div>
            <div class="stat-label"><?= $c[1] ?></div>
            <div class="stat-foot"><?= $c[3] ?></div>
            <a href="<?= $target ?>" class="stretched-link" aria-label="<?= e($c[1]) ?>"></a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ============ CHARTS ============ -->
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-7">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-chart-column text-teal me-2"></i>Monthly Bookings</h5>
                    <small class="text-muted">Last 12 months</small>
                </div>
                <div class="card-head-actions">
                    <button type="button" class="btn btn-soft-teal btn-sm" onclick="toggleMonthlyType()">
                        <i class="fa-solid fa-arrow-right-arrow-left me-1"></i>Switch</button>
                </div>
            </div>
            <div class="card-body chart-body">
                <canvas id="monthlyChart" height="260"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-chart-pie text-teal me-2"></i>Service Wise</h5>
                    <small class="text-muted">Taxi vs Catering</small>
                </div>
            </div>
            <div class="card-body chart-body d-flex flex-column justify-content-center">
                <canvas id="serviceChart" height="220"></canvas>
                <div class="chart-legend-custom mt-3" id="serviceLegend"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-4">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-chart-simple text-teal me-2"></i>Status Breakdown</h5>
                    <small class="text-muted">All time</small>
                </div>
            </div>
            <div class="card-body">
                <?php
                $statusMeta = [
                    'pending'   => ['Pending', 'text-warning', '#F59E0B'],
                    'confirmed' => ['Confirmed', 'text-primary', '#3B82F6'],
                    'completed' => ['Completed', 'text-success', '#10B981'],
                    'cancelled' => ['Cancelled', 'text-danger', '#EF4444'],
                ];
                $max = max(1, array_sum(array_values($statusMap)));
                foreach ($statusMeta as $key => $meta):
                    $pct = round(($statusMap[$key] / $max) * 100, 1);
                ?>
                <div class="status-bar-row mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-semibold"><span class="<?= $meta[1] ?>"><i class="fa-solid fa-circle fa-2xs me-1"></i></span><?= $meta[0] ?></span>
                        <span class="small fw-bold"><?= $statusMap[$key] ?> <span class="text-muted fw-normal">(<?= $pct ?>%)</span></span>
                    </div>
                    <div class="progress thin" style="height:7px">
                        <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $meta[2] ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <span class="text-muted small">Total bookings</span>
                    <span class="fw-bold"><?= array_sum(array_values($statusMap)) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-clock-rotate-left text-teal me-2"></i>Latest Bookings</h5>
                    <small class="text-muted">Recently created</small>
                </div>
                <a href="<?= $base ?>bookings/index.php" class="btn btn-soft-teal btn-sm">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-dash align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Event Date</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($latest)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
                    <?php else: foreach ($latest as $b): ?>
                        <tr>
                            <td><span class="badge badge-id">#<?= (int)$b['id'] ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= e($b['name']) ?></div>
                                <small class="text-muted"><i class="fa-solid fa-phone fa-2xs me-1"></i><?= e($b['phone']) ?></small>
                            </td>
                            <td>
                                <?php if (strtolower($b['service']) === 'taxi'): ?>
                                    <span class="badge service-badge taxi"><i class="fa-solid fa-car me-1"></i>Taxi</span>
                                <?php else: ?>
                                    <span class="badge service-badge catering"><i class="fa-solid fa-utensils me-1"></i>Catering</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $b['event_date'] ? date('d M Y', strtotime($b['event_date'])) : '—' ?></td>
                            <td>
                                <?php
                                $statusKey = strtolower($b['status']);
                                $statusLabels = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
                                $statusColors = ['pending' => 'warning', 'confirmed' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                ?>
                                <span class="badge status-badge <?= isset($statusColors[$statusKey]) ? $statusColors[$statusKey] : 'secondary' ?>">
                                    <i class="fa-solid fa-circle fa-2xs me-1"></i><?= isset($statusLabels[$statusKey]) ? $statusLabels[$statusKey] : ucfirst($statusKey) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= $base ?>bookings/view.php?id=<?= (int)$b['id'] ?>" class="btn btn-icon btn-soft-teal btn-sm" title="View"><i class="fa-regular fa-eye"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$monthlyJson   = json_encode(['labels' => $monthLabels, 'data' => $monthCounts]);
$serviceJson   = json_encode($serviceData);
$extraScripts  = '<script>window.DASH_DATA = { monthly: ' . $monthlyJson . ', service: ' . $serviceJson . ' };</script>';
$extraScripts .= '<script src="' . $base . 'js/dashboard.js"></script>';
require __DIR__ . '/includes/footer.php';
?>

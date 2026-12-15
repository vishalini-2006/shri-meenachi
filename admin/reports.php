<?php
/**
 * ============================================================
 *  Reports  (admin/reports.php)
 *  Aggregated analytics + exports
 * ============================================================
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle  = 'Reports';
$pageIcon   = 'fa-chart-pie';
$activeMenu = 'reports';
$base       = admin_base();

// ---------- Aggregates ----------
$total    = (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$thisMonth = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE DATE_FORMAT(event_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')")->fetchColumn();
$today    = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE event_date = CURDATE()')->fetchColumn();
$avgMonthly = round($total / max(1, 12), 1);

// ---------- Monthly series (12 months) ----------
$monthLabels = [];
$monthSeries = ['total' => [], 'taxi' => [], 'catering' => []];
for ($i = 11; $i >= 0; $i--) {
    $monthLabels[] = date('M', strtotime("first day of -$i months"));
    $monthSeries['total'][]   = 0;
    $monthSeries['taxi'][]    = 0;
    $monthSeries['catering'][] = 0;
}
$mst = $pdo->query(
    "SELECT LOWER(service) AS service, DATE_FORMAT(event_date, '%Y-%m') AS ym, COUNT(*) c
     FROM bookings
     WHERE event_date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
     GROUP BY service, ym"
)->fetchAll();
foreach ($mst as $r) {
    $idx = array_search(date('M', strtotime($r['ym'] . '-01')), $monthLabels, true);
    if ($idx !== false) {
        $monthSeries['total'][$idx] += (int)$r['c'];
        $monthSeries[$r['service']][$idx] += (int)$r['c'];
    }
}

// ---------- Service split ----------
$serviceSplit = $pdo->query("SELECT LOWER(service) AS service, COUNT(*) c FROM bookings GROUP BY service")->fetchAll();
$sTaxi     = 0;
$sCatering = 0;
foreach ($serviceSplit as $r) {
    if ($r['service'] === 'taxi') $sTaxi = (int)$r['c'];
    else $sCatering = (int)$r['c'];
}

// ---------- Status split ----------
$statusRows = $pdo->query('SELECT status, COUNT(*) c FROM bookings GROUP BY status')->fetchAll();
$statusMap  = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];
foreach ($statusRows as $r) $statusMap[strtolower($r['status'])] = (int)$r['c'];

// ---------- Monthly breakdown table ----------
$breakdown = [];
foreach ($monthLabels as $i => $label) {
    $breakdown[] = [
        'month' => date('F Y', strtotime("first day of -" . (11 - $i) . " months")),
        'taxi'  => $monthSeries['taxi'][$i],
        'catering' => $monthSeries['catering'][$i],
        'total' => $monthSeries['total'][$i],
    ];
}

require __DIR__ . '/includes/header.php';
?>

<!-- Report stat cards -->
<div class="row g-3 g-lg-4 mb-4">
    <?php
    $repCards = [
        ['fa-calendar-check', 'Total Bookings', $total, '#0F766E'],
        ['fa-bolt', 'This Month', $thisMonth, '#F59E0B'],
        ['fa-calendar-day', 'Today\'s Bookings', $today, '#3B82F6'],
        ['fa-arrow-trend-up', 'Avg / Month', $avgMonthly, '#10B981'],
    ];
    foreach ($repCards as $c):
    ?>
    <div class="col-6 col-md-3">
        <div class="stat-card h-100" style="--accent:<?= $c[3] ?>">
            <div class="stat-icon"><i class="fa-solid <?= $c[0] ?>"></i></div>
            <div class="stat-value"><?= $c[2] ?></div>
            <div class="stat-label"><?= $c[1] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 g-lg-4 mb-4">
    <div class="col-lg-7">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-chart-column text-teal me-2"></i>Bookings Trend</h5>
                    <small class="text-muted">Last 12 months · grouped by service</small>
                </div>
            </div>
            <div class="card-body chart-body">
                <canvas id="trendChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel-card h-100">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-chart-pie text-teal me-2"></i>Service Share</h5>
                    <small class="text-muted">All time distribution</small>
                </div>
            </div>
            <div class="card-body chart-body d-flex flex-column justify-content-center">
                <canvas id="reportServiceChart" height="240"></canvas>
                <div class="chart-legend-custom mt-3 d-flex justify-content-center gap-4">
                    <span><i class="fa-solid fa-square me-1" style="color:#0F766E"></i>Taxi <b><?= $sTaxi ?></b></span>
                    <span><i class="fa-solid fa-square me-1" style="color:#F59E0B"></i>Catering <b><?= $sCatering ?></b></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-lg-4">
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="card-head">
                <div>
                    <h5 class="card-title"><i class="fa-solid fa-table text-teal me-2"></i>Monthly Breakdown</h5>
                    <small class="text-muted">Taxi vs Catering per month</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="bookings/index.php?export=excel" class="btn btn-soft-teal btn-sm"><i class="fa-solid fa-file-excel me-1"></i>Excel</a>
                    <a href="bookings/index.php?export=pdf" class="btn btn-soft-teal btn-sm"><i class="fa-solid fa-file-pdf me-1"></i>PDF</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-report align-middle mb-0">
                    <thead>
                        <tr><th>Month</th><th>Taxi</th><th>Catering</th><th>Total</th><th class="text-end">Trend</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($breakdown as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['month']) ?></td>
                            <td><?= $row['taxi'] ?></td>
                            <td><?= $row['catering'] ?></td>
                            <td class="fw-bold"><?= $row['total'] ?></td>
                            <td class="text-end">
                                <?php
                                $pct = $row['total'] > 0 ? min(100, round(($row['total'] / max(1, $total)) * 100, 1)) : 0;
                                ?>
                                <div class="trend-mini"><div class="trend-bar" style="width:<?= $pct ?>%"></div></div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card h-100">
            <div class="card-head">
                <div><h5 class="card-title"><i class="fa-solid fa-chart-simple text-teal me-2"></i>Status Summary</h5></div>
            </div>
            <div class="card-body">
                <?php
                $meta = [
                    'pending'   => ['Pending', '#F59E0B'],
                    'confirmed' => ['Confirmed', '#3B82F6'],
                    'completed' => ['Completed', '#10B981'],
                    'cancelled' => ['Cancelled', '#EF4444'],
                ];
                $max = max(1, $total);
                foreach ($meta as $k => $m):
                    $pct = round(($statusMap[$k] / $max) * 100, 1);
                ?>
                <div class="status-bar-row mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-semibold"><i class="fa-solid fa-circle fa-2xs me-1" style="color:<?= $m[1] ?>"></i><?= $m[0] ?></span>
                        <span class="small fw-bold"><?= $statusMap[$k] ?></span>
                    </div>
                    <div class="progress thin" style="height:7px"><div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $m[1] ?>"></div></div>
                </div>
                <?php endforeach; ?>
                <div class="info-box mt-4">
                    <i class="fa-solid fa-circle-info text-teal me-2"></i>
                    <?= $thisMonth ?> bookings received in the current month.
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts  = '<script>window.DASH_DATA = { monthly: ' . json_encode(['labels' => $monthLabels, 'data' => $monthSeries['total'], 'taxi' => $monthSeries['taxi'], 'catering' => $monthSeries['catering']]) . ', service: ' . json_encode([['label' => 'Taxi', 'value' => $sTaxi, 'color' => '#0F766E'], ['label' => 'Catering', 'value' => $sCatering, 'color' => '#F59E0B']]) . ', report: true };</script>';
$extraScripts .= '<script src="' . $base . 'js/dashboard.js"></script>';
require __DIR__ . '/includes/footer.php';
?>

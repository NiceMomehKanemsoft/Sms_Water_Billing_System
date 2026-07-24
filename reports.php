<?php
require_once 'config.php';
$pageTitle = 'Reports';

// Get date range from form or default to current month
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

// Revenue report
$stmt = $pdo->prepare("
    SELECT 
        SUM(amount_due) as total_billed,
        SUM(CASE WHEN status = 'paid' THEN amount_due ELSE 0 END) as total_collected,
        COUNT(*) as total_bills,
        COUNT(CASE WHEN status = 'paid' THEN 1 END) as paid_bills,
        COUNT(CASE WHEN status = 'unpaid' THEN 1 END) as unpaid_bills,
        COUNT(CASE WHEN status = 'overdue' THEN 1 END) as overdue_bills
    FROM bills 
    WHERE generated_at BETWEEN ? AND ?
");
$stmt->execute([$start_date, $end_date]);
$revenue_report = $stmt->fetch();

// Customer consumption report
$stmt = $pdo->prepare("
    SELECT 
        c.name, c.account_number, m.meter_number,
        SUM(b.consumption) as total_consumption,
        SUM(b.amount_due) as total_amount,
        COUNT(b.bill_id) as bill_count
    FROM bills b
    JOIN customers c ON b.customer_id = c.customer_id
    JOIN meters m ON b.meter_id = m.meter_id
    WHERE b.generated_at BETWEEN ? AND ?
    GROUP BY c.customer_id, m.meter_id
    ORDER BY total_consumption DESC
    LIMIT 10
");
$stmt->execute([$start_date, $end_date]);
$top_consumers = $stmt->fetchAll();

// Monthly trends
$stmt = $pdo->prepare("
    SELECT 
        DATE_FORMAT(generated_at, '%Y-%m') as month,
        SUM(amount_due) as revenue,
        SUM(consumption) as consumption,
        COUNT(*) as bill_count
    FROM bills 
    WHERE generated_at >= DATE_SUB(?, INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(generated_at, '%Y-%m')
    ORDER BY month
");
$stmt->execute([$end_date]);
$monthly_trends = $stmt->fetchAll();

// Payment status distribution
$collection_rate = $revenue_report['total_billed'] > 0 ? 
    ($revenue_report['total_collected'] / $revenue_report['total_billed']) * 100 : 0;

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Report Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="<?= $start_date ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>">
                    </div>
                    <div class="col-md-4" hidden>
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary d-block">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Total Billed</h5>
            <div class="stat-number"><?= formatCurrency($revenue_report['total_billed'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Total Collected</h5>
            <div class="stat-number"><?= formatCurrency($revenue_report['total_collected'] ?? 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Collection Rate</h5>
            <div class="stat-number"><?= number_format($collection_rate, 1) ?>%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Total Bills</h5>
            <div class="stat-number"><?= $revenue_report['total_bills'] ?? 0 ?></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Monthly Revenue Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Payment Status</h5>
            </div>
            <div class="card-body">
                <canvas id="paymentChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Top 10 Water Consumers</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Customer</th>
                                <th>Account #</th>
                                <th>Meter #</th>
                                <th>Total Consumption (m³)</th>
                                <th>Total Amount</th>
                                <th>Bills Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_consumers as $index => $consumer): ?>
                            <tr>
                                <td><strong><?= $index + 1 ?></strong></td>
                                <td><?= $consumer['name'] ?></td>
                                <td><?= $consumer['account_number'] ?></td>
                                <td><?= $consumer['meter_number'] ?></td>
                                <td><?= number_format($consumer['total_consumption']) ?></td>
                                <td><?= formatCurrency($consumer['total_amount']) ?></td>
                                <td><?= $consumer['bill_count'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Summary Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Bill Status Breakdown</h6>
                        <ul class="list-unstyled">
                            <li><span class="badge bg-success me-2"><?= $revenue_report['paid_bills'] ?? 0 ?></span> Paid Bills</li>
                            <li><span class="badge bg-warning me-2"><?= $revenue_report['unpaid_bills'] ?? 0 ?></span> Unpaid Bills</li>
                            <li><span class="badge bg-danger me-2"><?= $revenue_report['overdue_bills'] ?? 0 ?></span> Overdue Bills</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Period Summary</h6>
                        <p><strong>Report Period:</strong> <?= formatDate($start_date) ?> to <?= formatDate($end_date) ?></p>
                        <p><strong>Outstanding Amount:</strong> <?= formatCurrency(($revenue_report['total_billed'] ?? 0) - ($revenue_report['total_collected'] ?? 0)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Trend Chart
const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($monthly_trends, 'month')) ?>,
        datasets: [{
            label: 'Revenue (₦)',
            data: <?= json_encode(array_column($monthly_trends, 'revenue')) ?>,
            borderColor: '#1565c0',
            backgroundColor: 'rgba(21, 101, 192, 0.1)',
            tension: 0.4
        }, {
            label: 'Consumption (m³)',
            data: <?= json_encode(array_column($monthly_trends, 'consumption')) ?>,
            borderColor: '#43a047',
            backgroundColor: 'rgba(67, 160, 71, 0.1)',
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                ticks: {
                    callback: function(value) {
                        return '₦' + value.toLocaleString();
                    }
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                },
                ticks: {
                    callback: function(value) {
                        return value + ' m³';
                    }
                }
            }
        }
    }
});

// Payment Status Chart
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
new Chart(paymentCtx, {
    type: 'doughnut',
    data: {
        labels: ['Paid', 'Unpaid', 'Overdue'],
        datasets: [{
            data: [
                <?= $revenue_report['paid_bills'] ?? 0 ?>,
                <?= $revenue_report['unpaid_bills'] ?? 0 ?>,
                <?= $revenue_report['overdue_bills'] ?? 0 ?>
            ],
            backgroundColor: ['#43a047', '#ff9800', '#f44336']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php include 'includes/footer.php'; ?>
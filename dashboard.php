<?php
require_once 'config.php';
$pageTitle = 'Dashboard';

// Get statistics
$stats = [];

// Total customers
$stmt = $pdo->query("SELECT COUNT(*) as count FROM customers");
$stats['customers'] = $stmt->fetch()['count'];

// Total active meters
$stmt = $pdo->query("SELECT COUNT(*) as count FROM meters WHERE status = 'active'");
$stats['active_meters'] = $stmt->fetch()['count'];

// Total bills generated
$stmt = $pdo->query("SELECT COUNT(*) as count FROM bills");
$stats['total_bills'] = $stmt->fetch()['count'];

// Pending bills
$stmt = $pdo->query("SELECT COUNT(*) as count FROM bills WHERE status = 'unpaid'");
$stats['pending_bills'] = $stmt->fetch()['count'];

// Paid bills
$stmt = $pdo->query("SELECT COUNT(*) as count FROM bills WHERE status = 'paid'");
$stats['paid_bills'] = $stmt->fetch()['count'];

// Recent bills
$stmt = $pdo->query("
    SELECT b.*, c.name, c.account_number 
    FROM bills b 
    JOIN customers c ON b.customer_id = c.customer_id 
    ORDER BY b.generated_at DESC 
    LIMIT 5
");
$recent_bills = $stmt->fetchAll();

// Monthly revenue data for chart
$stmt = $pdo->query("
    SELECT 
        DATE_FORMAT(generated_at, '%Y-%m') as month,
        SUM(amount_due) as revenue,
        COUNT(*) as bill_count
    FROM bills 
    WHERE generated_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(generated_at, '%Y-%m')
    ORDER BY month
");
$monthly_data = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Total Customers</h5>
            <div class="stat-number"><?= $stats['customers'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Active Meters</h5>
            <div class="stat-number"><?= $stats['active_meters'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Pending Bills</h5>
            <div class="stat-number"><?= $stats['pending_bills'] ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Paid Bills</h5>
            <div class="stat-number"><?= $stats['paid_bills'] ?></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Monthly Revenue</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Bill Status Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Recent Bills</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Account</th>
                                <th>Customer</th>
                                <th>Period</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Generated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bills as $bill): ?>
                            <tr>
                                <td><?= $bill['account_number'] ?></td>
                                <td><?= $bill['name'] ?></td>
                                <td><?= formatDate($bill['period_start']) ?> - <?= formatDate($bill['period_end']) ?></td>
                                <td><?= formatCurrency($bill['amount_due']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $bill['status'] == 'paid' ? 'success' : ($bill['status'] == 'overdue' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($bill['status']) ?>
                                    </span>
                                </td>
                                <td><?= formatDate($bill['generated_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($monthly_data, 'month')) ?>,
        datasets: [{
            label: 'Revenue (₦)',
            data: <?= json_encode(array_column($monthly_data, 'revenue')) ?>,
            borderColor: '#1565c0',
            backgroundColor: 'rgba(21, 101, 192, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₦' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Paid', 'Unpaid'],
        datasets: [{
            data: [<?= $stats['paid_bills'] ?>, <?= $stats['pending_bills'] ?>],
            backgroundColor: ['#43a047', '#ff9800']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php include 'includes/footer.php'; ?>
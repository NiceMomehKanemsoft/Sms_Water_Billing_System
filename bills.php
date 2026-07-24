<?php
require_once 'config.php';
$pageTitle = 'Bills Management';

$message = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['generate_bills'])) {
        $period_start = $_POST['period_start'];
        $period_end = $_POST['period_end'];
        
        // Get all active meters with their latest readings
        $stmt = $pdo->query("
            SELECT DISTINCT m.meter_id, m.customer_id, m.meter_number, c.name, c.account_number
            FROM meters m 
            JOIN customers c ON m.customer_id = c.customer_id 
            WHERE m.status = 'active'
        ");
        $meters = $stmt->fetchAll();
        
        $bills_generated = 0;
        
        foreach ($meters as $meter) {
            // Get all readings for this meter
            $stmt = $pdo->prepare("
                SELECT reading_value, reading_date 
                FROM meter_readings 
                WHERE meter_id = ? 
                ORDER BY reading_date ASC
            ");
            $stmt->execute([$meter['meter_id']]);
            $readings = $stmt->fetchAll();
            
            if (count($readings) >= 2) {
                // Use first and last readings as start and end
                $start_reading = $readings[0]['reading_value'];
                $end_reading = end($readings)['reading_value'];
                
                if ($end_reading > $start_reading) {
                    $consumption = $end_reading - $start_reading;
                    $amount_due = $consumption * UNIT_PRICE;
                    $due_date = date('Y-m-d', strtotime($period_end . ' + ' . DUE_DAYS . ' days'));
                    
                    // Check if bill already exists
                    $stmt = $pdo->prepare("
                        SELECT COUNT(*) FROM bills 
                        WHERE customer_id = ? AND meter_id = ? AND period_start = ? AND period_end = ?
                    ");
                    $stmt->execute([$meter['customer_id'], $meter['meter_id'], $period_start, $period_end]);
                    
                    if ($stmt->fetchColumn() == 0) {
                        $stmt = $pdo->prepare("
                            INSERT INTO bills (customer_id, meter_id, period_start, period_end, consumption, amount_due, due_date) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([$meter['customer_id'], $meter['meter_id'], $period_start, $period_end, $consumption, $amount_due, $due_date]);
                        $bills_generated++;
                    }
                }
            }
        }
        
        $message = '<div class="alert alert-success">' . $bills_generated . ' bills generated successfully!</div>';
    }
    
    if (isset($_POST['mark_paid'])) {
        $bill_id = $_POST['bill_id'];
        $stmt = $pdo->prepare("UPDATE bills SET status = 'paid', paid_at = NOW() WHERE bill_id = ?");
        $stmt->execute([$bill_id]);
        $message = '<div class="alert alert-success">Bill marked as paid!</div>';
    }
}

// Update overdue bills
$pdo->query("UPDATE bills SET status = 'overdue' WHERE status = 'unpaid' AND due_date < CURDATE()");

// Get all bills with customer info
$filter = $_GET['filter'] ?? 'all';
$where_clause = '';
if ($filter == 'unpaid') $where_clause = "WHERE b.status = 'unpaid'";
elseif ($filter == 'paid') $where_clause = "WHERE b.status = 'paid'";
elseif ($filter == 'overdue') $where_clause = "WHERE b.status = 'overdue'";

$stmt = $pdo->query("
    SELECT b.*, c.name, c.account_number, c.phone, m.meter_number 
    FROM bills b 
    JOIN customers c ON b.customer_id = c.customer_id 
    JOIN meters m ON b.meter_id = m.meter_id 
    $where_clause
    ORDER BY b.generated_at DESC
");
$bills = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= $message ?>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Generate Bills</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Period Start</label>
                            <input type="date" class="form-control" name="period_start" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Period End</label>
                            <input type="date" class="form-control" name="period_end" required>
                        </div>
                    </div>
                    <button type="submit" name="generate_bills" class="btn btn-success mt-3">Generate Bills</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Filter Bills</h5>
            </div>
            <div class="card-body">
                <div class="btn-group" role="group">
                    <a href="?filter=all" class="btn btn-<?= $filter == 'all' ? 'primary' : 'outline-primary' ?>">All</a>
                    <a href="?filter=unpaid" class="btn btn-<?= $filter == 'unpaid' ? 'warning' : 'outline-warning' ?>">Unpaid</a>
                    <a href="?filter=paid" class="btn btn-<?= $filter == 'paid' ? 'success' : 'outline-success' ?>">Paid</a>
                    <a href="?filter=overdue" class="btn btn-<?= $filter == 'overdue' ? 'danger' : 'outline-danger' ?>">Overdue</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>All Bills (<?= count($bills) ?>)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Account</th>
                        <th>Customer</th>
                        <th>Meter</th>
                        <th>Period</th>
                        <th>Consumption</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bills as $bill): ?>
                    <tr>
                        <td><?= $bill['account_number'] ?></td>
                        <td><?= $bill['name'] ?></td>
                        <td><?= $bill['meter_number'] ?></td>
                        <td><?= formatDate($bill['period_start']) ?> - <?= formatDate($bill['period_end']) ?></td>
                        <td><?= number_format($bill['consumption']) ?> m³</td>
                        <td><?= formatCurrency($bill['amount_due']) ?></td>
                        <td><?= formatDate($bill['due_date']) ?></td>
                        <td>
                            <span class="badge bg-<?= $bill['status'] == 'paid' ? 'success' : ($bill['status'] == 'overdue' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($bill['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($bill['status'] != 'paid'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="bill_id" value="<?= $bill['bill_id'] ?>">
                                <button type="submit" name="mark_paid" class="btn btn-sm btn-success">Mark Paid</button>
                            </form>
                            <?php endif; ?>
                            <a href="sms.php?bill_id=<?= $bill['bill_id'] ?>" class="btn btn-sm btn-primary">Send SMS</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
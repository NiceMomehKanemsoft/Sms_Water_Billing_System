<?php
require_once 'config.php';
$pageTitle = 'Meter Readings';

$message = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['add_reading'])) {
        $meter_id = $_POST['meter_id'];
        $reading_date = $_POST['reading_date'];
        $reading_value = $_POST['reading_value'];
        
        // Check if reading already exists for this meter and date
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM meter_readings WHERE meter_id = ? AND reading_date = ?");
        $stmt->execute([$meter_id, $reading_date]);
        
        if ($stmt->fetchColumn() > 0) {
            $message = '<div class="alert alert-danger">Reading already exists for this meter on this date!</div>';
        } else {
            $stmt = $pdo->prepare("INSERT INTO meter_readings (meter_id, reading_date, reading_value) VALUES (?, ?, ?)");
            $stmt->execute([$meter_id, $reading_date, $reading_value]);
            $message = '<div class="alert alert-success">Meter reading added successfully!</div>';
        }
    }
}

// Get all active meters for dropdown
$stmt = $pdo->query("
    SELECT m.meter_id, m.meter_number, c.name, c.account_number 
    FROM meters m 
    JOIN customers c ON m.customer_id = c.customer_id 
    WHERE m.status = 'active'
    ORDER BY c.name
");
$meters = $stmt->fetchAll();

// Get all readings with meter and customer info
$stmt = $pdo->query("
    SELECT mr.*, m.meter_number, c.name, c.account_number 
    FROM meter_readings mr 
    JOIN meters m ON mr.meter_id = m.meter_id 
    JOIN customers c ON m.customer_id = c.customer_id 
    ORDER BY mr.reading_date DESC, c.name
");
$readings = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= $message ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Add Meter Reading</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Meter</label>
                        <select class="form-select" name="meter_id" required>
                            <option value="">Select Meter</option>
                            <?php foreach ($meters as $meter): ?>
                            <option value="<?= $meter['meter_id'] ?>">
                                <?= $meter['meter_number'] ?> - <?= $meter['name'] ?> (<?= $meter['account_number'] ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reading Date</label>
                        <input type="date" class="form-control" name="reading_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reading Value (m³)</label>
                        <input type="number" class="form-control" name="reading_value" min="0" step="0.01" required>
                    </div>
                    <button type="submit" name="add_reading" class="btn btn-primary">Add Reading</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Recent Readings (<?= count($readings) ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Meter #</th>
                                <th>Customer</th>
                                <th>Account #</th>
                                <th>Reading (m³)</th>
                                <th>Recorded</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($readings as $reading): ?>
                            <tr>
                                <td><?= formatDate($reading['reading_date']) ?></td>
                                <td><strong><?= $reading['meter_number'] ?></strong></td>
                                <td><?= $reading['name'] ?></td>
                                <td><?= $reading['account_number'] ?></td>
                                <td><?= number_format($reading['reading_value'], 2) ?></td>
                                <td><?= formatDate($reading['recorded_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'config.php';
$pageTitle = 'Meters';

$message = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['add_meter'])) {
        $customer_id = $_POST['customer_id'];
        $meter_number = $_POST['meter_number'];
        $installation_date = $_POST['installation_date'];
        $status = $_POST['status'];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO meters (customer_id, meter_number, installation_date, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$customer_id, $meter_number, $installation_date, $status]);
            $message = '<div class="alert alert-success">Meter added successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: Meter number already exists!</div>';
        }
    }
    
    if (isset($_POST['update_status'])) {
        $meter_id = $_POST['meter_id'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE meters SET status = ? WHERE meter_id = ?");
        $stmt->execute([$status, $meter_id]);
        $message = '<div class="alert alert-success">Meter status updated!</div>';
    }
}

// Get all customers for dropdown
$stmt = $pdo->query("SELECT customer_id, account_number, name FROM customers ORDER BY name");
$customers = $stmt->fetchAll();

// Get all meters with customer info
$stmt = $pdo->query("
    SELECT m.*, c.name, c.account_number 
    FROM meters m 
    JOIN customers c ON m.customer_id = c.customer_id 
    ORDER BY m.created_at DESC
");
$meters = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= $message ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Add New Meter</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select class="form-select" name="customer_id" required>
                            <option value="">Select Customer</option>
                            <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['customer_id'] ?>">
                                <?= $customer['account_number'] ?> - <?= $customer['name'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meter Number</label>
                        <input type="text" class="form-control" name="meter_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Installation Date</label>
                        <input type="date" class="form-control" name="installation_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" name="add_meter" class="btn btn-primary">Add Meter</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>All Meters (<?= count($meters) ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Meter #</th>
                                <th>Customer</th>
                                <th>Account #</th>
                                <th>Installation Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($meters as $meter): ?>
                            <tr>
                                <td><strong><?= $meter['meter_number'] ?></strong></td>
                                <td><?= $meter['name'] ?></td>
                                <td><?= $meter['account_number'] ?></td>
                                <td><?= formatDate($meter['installation_date']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $meter['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($meter['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="meter_id" value="<?= $meter['meter_id'] ?>">
                                        <select name="status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                            <option value="active" <?= $meter['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $meter['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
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
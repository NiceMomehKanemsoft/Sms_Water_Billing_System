<?php
require_once 'config.php';
$pageTitle = 'Customers';

$message = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['add_customer'])) {
        $account_number = $_POST['account_number'];
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO customers (account_number, name, phone, address) VALUES (?, ?, ?, ?)");
            $stmt->execute([$account_number, $name, $phone, $address]);
            $message = '<div class="alert alert-success">Customer added successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: Account number already exists!</div>';
        }
    }
    
    if (isset($_POST['delete_customer'])) {
        $customer_id = $_POST['customer_id'];
        $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
        $stmt->execute([$customer_id]);
        $message = '<div class="alert alert-success">Customer deleted successfully!</div>';
    }
}

// Get all customers
$stmt = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC");
$customers = $stmt->fetchAll();

include 'includes/header.php';
?>

<?= $message ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Add New Customer</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Account Number</label>
                        <input type="text" class="form-control" name="account_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="add_customer" class="btn btn-primary">Add Customer</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>All Customers (<?= count($customers) ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Account #</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><strong><?= $customer['account_number'] ?></strong></td>
                                <td><?= $customer['name'] ?></td>
                                <td><?= $customer['phone'] ?></td>
                                <td><?= substr($customer['address'], 0, 30) ?>...</td>
                                <td><?= formatDate($customer['created_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="editCustomer(<?= $customer['customer_id'] ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" class="d-inline" onsubmit="return confirmDelete('Delete this customer?')">
                                        <input type="hidden" name="customer_id" value="<?= $customer['customer_id'] ?>">
                                        <button type="submit" name="delete_customer" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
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

<script>
function editCustomer(id) {
    // Simple edit functionality - in production, use modal
    alert('Edit functionality would open a modal for customer ID: ' + id);
}
</script>

<?php include 'includes/footer.php'; ?>
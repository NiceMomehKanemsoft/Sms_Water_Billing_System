<?php
require_once 'config.php';
$pageTitle = 'Send SMS';

$message = '';

// SMS sending function (using Twilio API)
function sendSMS($phone, $message) {
    // For demo purposes, we'll simulate SMS sending
    // In production, integrate with Twilio or other SMS provider
    
    global $pdo;
    
    // Log SMS attempt
    $stmt = $pdo->prepare("INSERT INTO sms_logs (phone, message, status) VALUES (?, ?, ?)");
    $status = 'Success'; // In production, check actual API response
    $stmt->execute([$phone, $message, $status]);
    
    return true; // Simulate success
}

// Handle form submission
if ($_POST) {
    if (isset($_POST['send_sms'])) {
        $phone = $_POST['phone'];
        $sms_message = $_POST['message'];
        
        if (sendSMS($phone, $sms_message)) {
            $message = '<div class="alert alert-success">SMS sent successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Failed to send SMS!</div>';
        }
    }
    
    if (isset($_POST['send_bill_sms'])) {
        $bill_id = $_POST['bill_id'];
        
        // Get bill details
        $stmt = $pdo->prepare("
            SELECT b.*, c.name, c.phone 
            FROM bills b 
            JOIN customers c ON b.customer_id = c.customer_id 
            WHERE b.bill_id = ?
        ");
        $stmt->execute([$bill_id]);
        $bill = $stmt->fetch();
        
        if ($bill) {
            $sms_message = "Hello {$bill['name']}, your water bill for " . 
                          date('M Y', strtotime($bill['period_end'])) . 
                          " is " . formatCurrency($bill['amount_due']) . 
                          ". Please pay before " . formatDate($bill['due_date']) . ".";
            
            if (sendSMS($bill['phone'], $sms_message)) {
                $message = '<div class="alert alert-success">Bill SMS sent to ' . $bill['name'] . '!</div>';
            } else {
                $message = '<div class="alert alert-danger">Failed to send SMS!</div>';
            }
        }
    }
}

// Get unpaid bills for quick SMS
$stmt = $pdo->query("
    SELECT b.*, c.name, c.phone, c.account_number 
    FROM bills b 
    JOIN customers c ON b.customer_id = c.customer_id 
    WHERE b.status IN ('unpaid', 'overdue')
    ORDER BY b.due_date ASC
");
$unpaid_bills = $stmt->fetchAll();

// Get SMS logs
$stmt = $pdo->query("SELECT * FROM sms_logs ORDER BY sent_at DESC LIMIT 20");
$sms_logs = $stmt->fetchAll();

// Handle specific bill SMS
$selected_bill = null;
if (isset($_GET['bill_id'])) {
    $stmt = $pdo->prepare("
        SELECT b.*, c.name, c.phone 
        FROM bills b 
        JOIN customers c ON b.customer_id = c.customer_id 
        WHERE b.bill_id = ?
    ");
    $stmt->execute([$_GET['bill_id']]);
    $selected_bill = $stmt->fetch();
}

include 'includes/header.php';
?>

<?= $message ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Send Custom SMS</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" 
                               value="<?= $selected_bill['phone'] ?? '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="4" required><?php 
                        if ($selected_bill) {
                            echo "Hello {$selected_bill['name']}, your water bill for " . 
                                 date('M Y', strtotime($selected_bill['period_end'])) . 
                                 " is " . formatCurrency($selected_bill['amount_due']) . 
                                 ". Please pay before " . formatDate($selected_bill['due_date']) . ".";
                        }
                        ?></textarea>
                    </div>
                    <button type="submit" name="send_sms" class="btn btn-primary">Send SMS</button>
                </form>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>SMS Templates</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Bill Reminder:</strong>
                    <p class="text-muted" style="font-size: 13px;">
                        Hello [Name], your water bill for [Month] is ₦[Amount]. Please pay before [Due Date].
                    </p>
                </div>
                <div class="mb-2">
                    <strong>Payment Confirmation:</strong>
                    <p class="text-muted" style="font-size: 13px;">
                        Thank you [Name]! Your payment of ₦[Amount] has been received. Your account is now up to date.
                    </p>
                </div>
                <div class="mb-2">
                    <strong>Overdue Notice:</strong>
                    <p class="text-muted" style="font-size: 13px;">
                        URGENT: Your water bill of ₦[Amount] is overdue. Please pay immediately to avoid service disconnection.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Unpaid Bills - Quick SMS</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($unpaid_bills as $bill): ?>
                            <tr>
                                <td>
                                    <strong><?= $bill['name'] ?></strong><br>
                                    <small class="text-muted"><?= $bill['account_number'] ?></small>
                                </td>
                                <td><?= formatCurrency($bill['amount_due']) ?></td>
                                <td>
                                    <span class="<?= strtotime($bill['due_date']) < time() ? 'text-danger' : '' ?>">
                                        <?= formatDate($bill['due_date']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="bill_id" value="<?= $bill['bill_id'] ?>">
                                        <button type="submit" name="send_bill_sms" class="btn btn-sm btn-primary">
                                            <i class="fas fa-sms"></i>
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

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>SMS Logs</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Sent At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sms_logs as $log): ?>
                            <tr>
                                <td><?= $log['phone'] ?></td>
                                <td><?= substr($log['message'], 0, 50) ?>...</td>
                                <td>
                                    <span class="badge bg-<?= $log['status'] == 'Success' ? 'success' : 'danger' ?>">
                                        <?= $log['status'] ?>
                                    </span>
                                </td>
                                <td><?= formatDate($log['sent_at']) ?></td>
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
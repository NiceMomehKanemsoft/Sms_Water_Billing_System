<?php requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'SMS Water Billing System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href=".logo.png" type="image/png" sizes="16x16">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <div class="p-3">
            <h5 class="text-white mb-4">Water Billing</h5>
            <nav class="nav flex-column">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>" href="customers.php">
                    <i class="fas fa-users me-2"></i> Customers
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'meters.php' ? 'active' : '' ?>" href="meters.php">
                    <i class="fas fa-tint me-2"></i> Meters
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'readings.php' ? 'active' : '' ?>" href="readings.php">
                    <i class="fas fa-chart-line me-2"></i> Meter Readings
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'bills.php' ? 'active' : '' ?>" href="bills.php">
                    <i class="fas fa-file-invoice me-2"></i> Bills
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'sms.php' ? 'active' : '' ?>" href="sms.php">
                    <i class="fas fa-sms me-2"></i> Send SMS
                </a>
                <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>" href="reports.php">
                    <i class="fas fa-chart-bar me-2"></i> Reports
                </a>
                <hr class="text-white-50">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </nav>
        </div>
    </div>
    
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><?= $pageTitle ?? 'Dashboard' ?></h4>
            <span class="text-muted" style="font-size: 14px;">Welcome, <?= $_SESSION['username'] ?></span>
        </div>
<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'sms_water_billing');
define('DB_USER', 'root');
define('DB_PASS', '');

// SMS API configuration (Twilio)
define('TWILIO_SID', 'your_twilio_sid_here');
define('TWILIO_TOKEN', 'your_twilio_token_here');
define('TWILIO_FROM', 'your_twilio_phone_number');

// Application settings
define('UNIT_PRICE', 50); // Price per cubic meter in Naira
define('DUE_DAYS', 14); // Days until bill is due

// Start session
session_start();

// Database connection using PDO
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function formatCurrency($amount) {
    return '₦' . number_format($amount, 2);
}

function formatDate($date) {
    return date('M d, Y', strtotime($date));
}
?>
<?php
// Cron job script to automatically generate monthly bills
// Run this script monthly via cron job or task scheduler

require_once 'config.php';

// Set the billing period (previous month)
$period_start = date('Y-m-01', strtotime('first day of last month'));
$period_end = date('Y-m-t', strtotime('last day of last month'));

echo "Generating bills for period: $period_start to $period_end\n";

// Get all active meters
$stmt = $pdo->query("
    SELECT DISTINCT m.meter_id, m.customer_id, m.meter_number, c.name, c.account_number
    FROM meters m 
    JOIN customers c ON m.customer_id = c.customer_id 
    WHERE m.status = 'active'
");
$meters = $stmt->fetchAll();

$bills_generated = 0;
$errors = 0;

foreach ($meters as $meter) {
    try {
        // Get start reading
        $stmt = $pdo->prepare("
            SELECT reading_value 
            FROM meter_readings 
            WHERE meter_id = ? AND reading_date <= ? 
            ORDER BY reading_date DESC 
            LIMIT 1
        ");
        $stmt->execute([$meter['meter_id'], $period_start]);
        $start_reading = $stmt->fetchColumn();
        
        // Get end reading
        $stmt = $pdo->prepare("
            SELECT reading_value 
            FROM meter_readings 
            WHERE meter_id = ? AND reading_date <= ? 
            ORDER BY reading_date DESC 
            LIMIT 1
        ");
        $stmt->execute([$meter['meter_id'], $period_end]);
        $end_reading = $stmt->fetchColumn();
        
        if ($start_reading && $end_reading && $end_reading > $start_reading) {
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
                echo "Generated bill for {$meter['name']} - Consumption: {$consumption}m³, Amount: ₦{$amount_due}\n";
            }
        } else {
            echo "Skipped {$meter['name']} - No valid readings found\n";
        }
    } catch (Exception $e) {
        $errors++;
        echo "Error generating bill for {$meter['name']}: " . $e->getMessage() . "\n";
    }
}

echo "\nSummary:\n";
echo "Bills generated: $bills_generated\n";
echo "Errors: $errors\n";
echo "Completed at: " . date('Y-m-d H:i:s') . "\n";
?>
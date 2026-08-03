<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$payment_id = (int)($_GET['payment_id'] ?? 0);
$bill_id = (int)($_GET['bill_id'] ?? 0);
$is_admin = ($_SESSION['role'] ?? '') === 'admin';

if ($payment_id > 0) {
    $stmt = $pdo->prepare("
        SELECT p.*, b.billing_start_date, b.billing_end_date, b.due_date, b.units_consumed,
               b.generation_rate, b.system_loss_rate, b.generation_charge, b.system_loss_charge,
               b.total_amount, u.full_name, u.address
        FROM payments p
        JOIN bills b ON p.bill_id = b.id
        JOIN users u ON p.customer_id = u.id
        WHERE p.id = ?
    ");
    $stmt->execute([$payment_id]);
} else {
    $stmt = $pdo->prepare("
        SELECT p.*, b.billing_start_date, b.billing_end_date, b.due_date, b.units_consumed,
               b.generation_rate, b.system_loss_rate, b.generation_charge, b.system_loss_charge,
               b.total_amount, u.full_name, u.address
        FROM payments p
        JOIN bills b ON p.bill_id = b.id
        JOIN users u ON p.customer_id = u.id
        WHERE b.id = ?
        ORDER BY p.id DESC
        LIMIT 1
    ");
    $stmt->execute([$bill_id]);
}

$receipt = $stmt->fetch();

if (!$receipt) {
    die("No receipt found.");
}

if (!$is_admin && (int)$receipt['customer_id'] !== (int)$_SESSION['user_id']) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h2>Meralco Billing</h2>
            <p>Official Receipt #<?php echo h($receipt['id']); ?></p>
        </div>

        <p><strong>Customer:</strong> <?php echo h($receipt['full_name']); ?></p>
        <p><strong>Address:</strong> <?php echo h($receipt['address']); ?></p>
        <p><strong>Billing Period:</strong> <?php echo h($receipt['billing_start_date']); ?> to <?php echo h($receipt['billing_end_date']); ?></p>
        <p><strong>Due Date:</strong> <?php echo h($receipt['due_date']); ?></p>
        <p><strong>Units:</strong> <?php echo h($receipt['units_consumed']); ?> kWh</p>
        <p><strong>Generation:</strong> PHP <?php echo number_format($receipt['generation_charge'], 2); ?> at <?php echo number_format($receipt['generation_rate'], 4); ?>/kWh</p>
        <p><strong>System Loss:</strong> PHP <?php echo number_format($receipt['system_loss_charge'], 2); ?> at <?php echo number_format($receipt['system_loss_rate'], 4); ?>/kWh</p>
        <p><strong>Total Due:</strong> PHP <?php echo number_format($receipt['total_amount'], 2); ?></p>
        <p><strong>Amount Paid:</strong> PHP <?php echo number_format($receipt['amount_paid'], 2); ?></p>
        <?php if($receipt['change_amount'] > 0): ?>
            <p><strong>Change:</strong> PHP <?php echo number_format($receipt['change_amount'], 2); ?></p>
        <?php endif; ?>
        <p><strong>Date Paid:</strong> <?php echo h($receipt['created_at']); ?></p>

        <div class="receipt-total">
            STATUS: PAID
        </div>

        <div class="actions" style="text-align:center;">
            <button class="btn" onclick="window.print()">Print</button>
            <a class="btn secondary" href="customer_dashboard.php">Back</a>
        </div>
    </div>
</body>
</html>

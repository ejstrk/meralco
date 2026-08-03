<?php
require 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$bill_id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];
$error = "";

$stmt = $pdo->prepare("
    SELECT b.*, u.full_name, u.email
    FROM bills b
    JOIN users u ON b.customer_id = u.id
    WHERE b.id = ? AND b.customer_id = ? AND b.status = 'unpaid'
");
$stmt->execute([$bill_id, $user_id]);
$bill = $stmt->fetch();

if (!$bill) {
    die("Bill not found or already paid.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = floatval($_POST['amount']);

    if ($amount < $bill['total_amount']) {
        $error = "Amount must be at least PHP " . number_format($bill['total_amount'], 2);
    } else {
        $change = $amount - $bill['total_amount'];

        $pdo->beginTransaction();
        $pdo->prepare("UPDATE bills SET status='paid', payment_date=NOW() WHERE id=? AND customer_id=?")->execute([$bill_id, $user_id]);
        $stmt = $pdo->prepare("INSERT INTO payments (bill_id, customer_id, amount_paid, change_amount) VALUES (?, ?, ?, ?)");
        $stmt->execute([$bill_id, $user_id, $amount, $change]);
        $payment_id = $pdo->lastInsertId();
        $pdo->commit();

        header("Location: receipt.php?payment_id=" . $payment_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pay Bill - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">Meralco Billing</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="customer_dashboard.php">Bills</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="page">
        <section class="section">
            <h1>Pay Bill</h1>
            <p><strong>Customer:</strong> <?php echo h($bill['full_name']); ?></p>
            <p><strong>Billing Period:</strong> <?php echo h($bill['billing_start_date']); ?> to <?php echo h($bill['billing_end_date']); ?></p>
            <p><strong>Due Date:</strong> <?php echo h($bill['due_date']); ?></p>

            <div class="summary-grid">
                <div class="summary-item">
                    <span>Units</span>
                    <strong><?php echo h($bill['units_consumed']); ?> kWh</strong>
                </div>
                <div class="summary-item">
                    <span>Generation</span>
                    <strong>PHP <?php echo number_format($bill['generation_charge'], 2); ?></strong>
                    <small><?php echo number_format($bill['generation_rate'], 4); ?> per kWh</small>
                </div>
                <div class="summary-item">
                    <span>System Loss</span>
                    <strong>PHP <?php echo number_format($bill['system_loss_charge'], 2); ?></strong>
                    <small><?php echo number_format($bill['system_loss_rate'], 4); ?> per kWh</small>
                </div>
                <div class="summary-item total">
                    <span>Total Due</span>
                    <strong>PHP <?php echo number_format($bill['total_amount'], 2); ?></strong>
                </div>
            </div>

            <?php if($error): ?><div class="alert error"><?php echo h($error); ?></div><?php endif; ?>

            <form method="POST">
                <label>Amount to Pay (PHP)</label>
                <input type="number" name="amount" step="0.01" min="<?php echo h($bill['total_amount']); ?>" required>
                <br><br>
                <button class="btn" type="submit">Confirm Payment</button>
                <a class="btn light" href="customer_dashboard.php">Cancel</a>
            </form>
        </section>
    </main>
</body>
</html>

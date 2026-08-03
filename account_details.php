<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$account_id = (int)($_GET['id'] ?? 0);
$is_admin = ($_SESSION['role'] ?? '') === 'admin';

if (!$is_admin && $account_id !== (int)$_SESSION['user_id']) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, email, full_name, address FROM users WHERE id = ? AND role = 'customer'");
$stmt->execute([$account_id]);
$account = $stmt->fetch();

if (!$account) {
    die("Account not found.");
}

$stmt = $pdo->prepare("SELECT * FROM bills WHERE customer_id = ? ORDER BY billing_start_date DESC, id DESC");
$stmt->execute([$account_id]);
$bills = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Account Details - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">Meralco Billing</div>
        <nav>
            <a href="index.php">Home</a>
            <?php if ($is_admin): ?><a href="admin_dashboard.php">Admin</a><?php endif; ?>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="page">
        <section class="section">
            <h1><?php echo h($account['full_name']); ?></h1>
            <p><strong>Username:</strong> <?php echo h($account['username']); ?></p>
            <p><strong>Email:</strong> <?php echo h($account['email']); ?></p>
            <p><strong>Address:</strong> <?php echo h($account['address']); ?></p>
        </section>

        <section class="section">
            <h2>Billing Details</h2>
            <table>
                <tr>
                    <th>Billing Period</th>
                    <th>Due Date</th>
                    <th>Units</th>
                    <th>Generation</th>
                    <th>System Loss</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($bills as $bill): ?>
                    <tr>
                        <td><?php echo h($bill['billing_start_date']); ?> to <?php echo h($bill['billing_end_date']); ?></td>
                        <td><?php echo h($bill['due_date']); ?></td>
                        <td><?php echo h($bill['units_consumed']); ?></td>
                        <td>
                            PHP <?php echo number_format($bill['generation_charge'], 2); ?><br>
                            <span class="muted">Rate: <?php echo number_format($bill['generation_rate'], 4); ?></span>
                        </td>
                        <td>
                            PHP <?php echo number_format($bill['system_loss_charge'], 2); ?><br>
                            <span class="muted">Rate: <?php echo number_format($bill['system_loss_rate'], 4); ?></span>
                        </td>
                        <td><strong>PHP <?php echo number_format($bill['total_amount'], 2); ?></strong></td>
                        <td><span class="badge <?php echo h($bill['status']); ?>"><?php echo h(ucfirst($bill['status'])); ?></span></td>
                        <td>
                            <?php if ($bill['status'] === 'unpaid' && !$is_admin): ?>
                                <a class="btn" href="pay_bill.php?id=<?php echo h($bill['id']); ?>">Pay Now</a>
                            <?php elseif ($bill['status'] === 'paid'): ?>
                                <a class="btn secondary" href="receipt.php?bill_id=<?php echo h($bill['id']); ?>">Receipt</a>
                            <?php else: ?>
                                <span class="muted">View only</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </main>
</body>
</html>

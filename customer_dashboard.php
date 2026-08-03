<?php
require 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$bills = $pdo->prepare("SELECT * FROM bills WHERE customer_id = ? ORDER BY billing_start_date DESC, id DESC");
$bills->execute([$user_id]);
$bills = $bills->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bills - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">Meralco Billing</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="account_details.php?id=<?php echo h($user_id); ?>">My Account</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="page">
        <section class="section">
            <h1>My Electricity Bills</h1>
            <p class="muted">Welcome, <?php echo h($_SESSION['username']); ?>.</p>
        </section>

        <section class="section">
            <table>
                <tr>
                    <th>Billing Period</th>
                    <th>Due Date</th>
                    <th>Units</th>
                    <th>Generation</th>
                    <th>System Loss</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($bills as $b): ?>
                <tr>
                    <td><?php echo h($b['billing_start_date']); ?> to <?php echo h($b['billing_end_date']); ?></td>
                    <td><?php echo h($b['due_date']); ?></td>
                    <td><?php echo h($b['units_consumed']); ?></td>
                    <td>PHP <?php echo number_format($b['generation_charge'], 2); ?></td>
                    <td>PHP <?php echo number_format($b['system_loss_charge'], 2); ?></td>
                    <td><strong>PHP <?php echo number_format($b['total_amount'], 2); ?></strong></td>
                    <td><span class="badge <?php echo h($b['status']); ?>"><?php echo h(ucfirst($b['status'])); ?></span></td>
                    <td>
                        <?php if ($b['status'] == 'unpaid'): ?>
                            <a class="btn" href="pay_bill.php?id=<?php echo h($b['id']); ?>">Pay Now</a>
                        <?php else: ?>
                            <a class="btn secondary" href="receipt.php?bill_id=<?php echo h($b['id']); ?>">Receipt</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </main>
</body>
</html>

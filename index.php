<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role'])) {
    $stmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $session_user = $stmt->fetch();

    if (!$session_user) {
        session_destroy();
        header("Location: login.php");
        exit;
    }

    $_SESSION['username'] = $session_user['username'];
    $_SESSION['role'] = $session_user['role'];
}

$is_admin = $_SESSION['role'] === 'admin';

if ($is_admin) {
    $stmt = $pdo->query("
        SELECT
            u.id,
            u.full_name,
            u.email,
            u.address,
            COUNT(b.id) AS bill_count,
            COALESCE(SUM(CASE WHEN b.status = 'unpaid' THEN b.total_amount ELSE 0 END), 0) AS unpaid_total
        FROM users u
        LEFT JOIN bills b ON b.customer_id = u.id
        WHERE u.role = 'customer'
        GROUP BY u.id, u.full_name, u.email, u.address
        ORDER BY u.full_name
    ");
    $accounts = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT
            u.id,
            u.full_name,
            u.email,
            u.address,
            COUNT(b.id) AS bill_count,
            COALESCE(SUM(CASE WHEN b.status = 'unpaid' THEN b.total_amount ELSE 0 END), 0) AS unpaid_total
        FROM users u
        LEFT JOIN bills b ON b.customer_id = u.id
        WHERE u.id = ?
        GROUP BY u.id, u.full_name, u.email, u.address
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $accounts = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">Meralco Billing</div>
        <nav>
            <?php if ($is_admin): ?><a href="admin_dashboard.php">Admin</a><?php endif; ?>
            <a href="customer_dashboard.php">Bills</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="page">
        <section class="hero">
            <h1><?php echo $is_admin ? 'Customer Accounts' : 'My Account'; ?></h1>
            <p>Welcome, <?php echo h($_SESSION['username']); ?>. Select an account to view account details, billing records, payment options, and receipts.</p>
        </section>

        <section class="grid">
            <?php foreach ($accounts as $account): ?>
                <a class="card account-card" href="account_details.php?id=<?php echo h($account['id']); ?>">
                    <h2><?php echo h($account['full_name']); ?></h2>
                    <p class="muted"><?php echo h($account['email']); ?></p>
                    <p><?php echo h($account['address']); ?></p>
                    <p class="muted"><?php echo h($account['bill_count']); ?> bill record(s)</p>
                    <div class="amount">PHP <?php echo number_format($account['unpaid_total'], 2); ?></div>
                    <p class="muted">Unpaid balance</p>
                </a>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>

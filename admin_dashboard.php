<?php
require 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_bill'])) {
    $customer_id = (int)$_POST['customer_id'];
    $billing_start_date = $_POST['billing_start_date'];
    $billing_end_date = $_POST['billing_end_date'];
    $due_date = $_POST['due_date'];
    $units = (float)$_POST['units'];
    $generation_rate = (float)$_POST['generation_rate'];
    $system_loss_rate = (float)$_POST['system_loss_rate'];

    if ($billing_end_date < $billing_start_date) {
        $error = "Billing end date must be after the billing start date.";
    } else {
        $generation_charge = round($units * $generation_rate, 2);
        $system_loss_charge = round($units * $system_loss_rate, 2);
        $total = $generation_charge + $system_loss_charge;

        $stmt = $pdo->prepare("
            INSERT INTO bills (
                customer_id,
                billing_start_date,
                billing_end_date,
                due_date,
                units_consumed,
                generation_rate,
                system_loss_rate,
                generation_charge,
                system_loss_charge,
                total_amount
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $customer_id,
            $billing_start_date,
            $billing_end_date,
            $due_date,
            $units,
            $generation_rate,
            $system_loss_rate,
            $generation_charge,
            $system_loss_charge,
            $total
        ]);

        header("Location: admin_dashboard.php");
        exit;
    }
}

$customers = $pdo->query("SELECT id, full_name FROM users WHERE role = 'customer' ORDER BY full_name")->fetchAll();
$bills = $pdo->query("SELECT b.*, u.full_name FROM bills b JOIN users u ON b.customer_id = u.id ORDER BY b.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <div class="brand">Meralco Billing</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="page">
        <section class="section">
            <h1>Admin Dashboard</h1>
            <p class="muted">Create bills with exact billing dates and editable computation rates.</p>
        </section>

        <section class="section">
            <h2>Create New Bill</h2>
            <?php if ($error): ?><div class="alert error"><?php echo h($error); ?></div><?php endif; ?>
            <form method="POST" class="form-row">
                <div>
                    <label>Customer</label>
                    <select name="customer_id" required>
                        <option value="">Select Customer</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?php echo h($c['id']); ?>"><?php echo h($c['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Billing Start</label>
                    <input type="date" name="billing_start_date" required>
                </div>
                <div>
                    <label>Billing End</label>
                    <input type="date" name="billing_end_date" required>
                </div>
                <div>
                    <label>Due Date</label>
                    <input type="date" name="due_date" required>
                </div>
                <div>
                    <label>Units Consumed</label>
                    <input type="number" name="units" step="0.01" min="0" required>
                </div>
                <div>
                    <label>Generation Rate</label>
                    <input type="number" name="generation_rate" step="0.0001" min="0" placeholder="9.2500" required>
                </div>
                <div>
                    <label>System Loss Rate</label>
                    <input type="number" name="system_loss_rate" step="0.0001" min="0" placeholder="1.3500" required>
                </div>
                <button class="btn" type="submit" name="create_bill">Generate Bill</button>
            </form>
        </section>

        <section class="section">
            <h2>All Bills</h2>
            <table>
                <tr>
                    <th>Customer</th>
                    <th>Billing Period</th>
                    <th>Units</th>
                    <th>Generation</th>
                    <th>System Loss</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($bills as $b): ?>
                <tr>
                    <td><a href="account_details.php?id=<?php echo h($b['customer_id']); ?>"><?php echo h($b['full_name']); ?></a></td>
                    <td><?php echo h($b['billing_start_date']); ?> to <?php echo h($b['billing_end_date']); ?></td>
                    <td><?php echo h($b['units_consumed']); ?></td>
                    <td>PHP <?php echo number_format($b['generation_charge'], 2); ?></td>
                    <td>PHP <?php echo number_format($b['system_loss_charge'], 2); ?></td>
                    <td>PHP <?php echo number_format($b['total_amount'], 2); ?></td>
                    <td><span class="badge <?php echo h($b['status']); ?>"><?php echo h(ucfirst($b['status'])); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </main>
</body>
</html>

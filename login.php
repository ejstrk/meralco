<?php
require 'config.php';
$error = "";

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <div class="card">
        <h1>Meralco Billing</h1>
        <p class="muted">Login to view accounts, bills, payment, and receipts.</p>
        <?php if ($error): ?><div class="alert error"><?php echo h($error); ?></div><?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            <br><br>
            <label>Password</label>
            <input type="password" name="password" required>
            <br><br>
            <button class="btn" type="submit">Login</button>
        </form>
        <p>New customer? <a href="register.php">Create an account</a></p>
    </div>
</body>
</html>

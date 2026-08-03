<?php
require 'config.php';
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $address = $_POST['address'];

    // Force role to 'customer'
    $role = 'customer'; 

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, full_name, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role, $full_name, $address]);
        $success = "Registration successful! Please <a href='login.php'>login</a>.";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Customer - Meralco Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <div class="card">
        <h1>Customer Registration</h1>
        <?php if ($success): ?><div class="alert success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert error"><?php echo h($error); ?></div><?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            <br><br>
            <label>Email</label>
            <input type="email" name="email" required>
            <br><br>
            <label>Password</label>
            <input type="password" name="password" required>
            <br><br>
            <label>Full Name</label>
            <input type="text" name="full_name" required>
            <br><br>
            <label>Address</label>
            <textarea name="address" required></textarea>
            <br><br>
            <button class="btn" type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>

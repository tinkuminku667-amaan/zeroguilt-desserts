<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please fill in both fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Wrong email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - ZeroGuilt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo"><a href="index.php" style="color:#fff; text-decoration:none;">Zero<span>Guilt</span></a></div>
    <ul>
        <li><a href="register.php">Register</a></li>
    </ul>
</nav>

<div class="wrap">
    <div class="form-box">
        <h2>Login</h2>
        <p>Don't have an account? <a href="register.php">Register here</a></p>

        <?php if ($error): ?>
            <div class="msg msg-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="your@email.ie" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>

        <p style="margin-top:16px; font-size:12px; color:#555;">
                    </p>

        <p style="margin-top:12px; font-size:12px; color:#555;">&#128274; Passwords are securely encrypted</p>
    </div>
</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

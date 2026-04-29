<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed - ZeroGuilt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo"><a href="index.php" style="color:#fff; text-decoration:none;">Zero<span>Guilt</span></a></div>
    <ul>
        <li><a href="products.php">Menu</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="wrap">
    <div class="confirm-page">
        <p style="font-size:48px; margin-bottom:10px;">&#10003;</p>
        <h2>Order Confirmed!</h2>
        <p>Thanks <?= clean($order['name']) ?>! Your order has been received.</p>
        <p style="font-size:13px;">A confirmation will be sent to <?= clean($order['email']) ?></p>

        <div class="order-info">
            <table style="font-size:14px;">
                <tr>
                    <td style="color:#777; padding:6px 20px 6px 0;">Order ID</td>
                    <td>#<?= $order['id'] ?></td>
                </tr>
                <tr>
                    <td style="color:#777; padding:6px 20px 6px 0;">Delivery to</td>
                    <td><?= clean($order['city']) ?>, Ireland</td>
                </tr>
                <tr>
                    <td style="color:#777; padding:6px 20px 6px 0;">Total Paid</td>
                    <td>€<?= number_format($order['total_price'], 2) ?></td>
                </tr>
                <tr>
                    <td style="color:#777; padding:6px 20px 6px 0;">Status</td>
                    <td><span class="status-badge status-pending">Pending</span></td>
                </tr>
            </table>
        </div>

        <a href="products.php" class="btn">Order More</a>
        &nbsp;
        <a href="index.php" class="btn btn-grey">Go Home</a>
    </div>
</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

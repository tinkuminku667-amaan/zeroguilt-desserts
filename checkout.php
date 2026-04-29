jmds@gmail.com<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, c.product_id, p.name, p.price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$total = $subtotal + 3.50;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($_POST['name'] ?? '');
    $email   = clean($_POST['email'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $city    = clean($_POST['city'] ?? '');
    $card    = clean($_POST['card'] ?? '');

    if (!$name || !$email || !$address || !$city || !$card) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen(str_replace(' ', '', $card)) !== 16) {
        $error = 'Card number must be 16 digits.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, name, email, address, city) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $total, $name, $email, $address, $city]);
        $orderId = $pdo->lastInsertId();

        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }

        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);

        header('Location: order_confirm.php?order_id=' . $orderId);
        exit;
    }
}

$cartCount = getCartCount($pdo, $userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - ZeroGuilt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo"><a href="index.php" style="color:#fff; text-decoration:none;">Zero<span>Guilt</span></a></div>
    <ul>
        <li><a href="cart.php">Back to Cart</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="wrap">
    <h2>Checkout</h2>
    <p style="color:#777; font-size:13px; margin-top:-10px; margin-bottom:20px;">Ireland delivery only.</p>

    <?php if ($error): ?>
        <div class="msg msg-error"><?= $error ?></div>
    <?php endif; ?>

    <div class="checkout-grid">

        <div>
            <form method="POST" action="checkout.php">

                <div class="box">
                    <h3>Delivery Details</h3>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="your@email.ie" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="123 Main Street" required>
                    </div>
                    <div class="form-group">
                        <label>City / County</label>
                        <input type="text" name="city" placeholder="Dublin, Cork, Galway..." required>
                    </div>
                </div>

                <div class="box">
                    <h3>Payment</h3>
                    <p style="color:#555; font-size:12px; margin-top:0;">&#128274; Secure payment (SSL protected). Enter any 16-digit number.</p>
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" name="card" placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div class="form-group">
                            <label>Expiry</label>
                            <input type="text" name="expiry" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label>CVV</label>
                            <input type="text" name="cvv" placeholder="123">
                        </div>
                    </div>
                    <button type="submit" class="btn">Place Order - €<?= number_format($total, 2) ?></button>
                </div>

            </form>
        </div>

        <div>
            <div class="box">
                <h3>Your Order</h3>
                <?php foreach ($items as $item): ?>
                    <div style="display:flex; justify-content:space-between; font-size:13px; padding:6px 0; border-bottom:1px solid #2a2a2a; color:#aaa;">
                        <span><?= clean($item['name']) ?> x<?= $item['quantity'] ?></span>
                        <span>€<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
                <div style="display:flex; justify-content:space-between; font-size:13px; padding:6px 0; border-bottom:1px solid #2a2a2a; color:#aaa;">
                    <span>Delivery</span>
                    <span>€3.50</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:15px; padding:8px 0; font-weight:bold; color:#fff;">
                    <span>Total</span>
                    <span>€<?= number_format($total, 2) ?></span>
                </div>
            </div>
        </div>

    </div>
</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

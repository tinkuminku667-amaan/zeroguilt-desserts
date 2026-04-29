<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$userId = $_SESSION['user_id'];

if (isset($_POST['update_qty'])) {
    $cartId = (int)$_POST['cart_id'];
    $qty = (int)$_POST['quantity'];
    if ($qty < 1) {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cartId, $userId]);
    } else {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, $cartId, $userId]);
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $cartId = (int)$_GET['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$cartId, $userId]);
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$cartCount = getCartCount($pdo, $userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - ZeroGuilt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo"><a href="index.php" style="color:#fff; text-decoration:none;">Zero<span>Guilt</span></a></div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Menu</a></li>
        <li><a href="cart.php">Cart (<?= $cartCount ?>)</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="wrap">
    <h2>Your Cart</h2>

    <?php if (empty($items)): ?>
        <div class="empty">
            <p>Your cart is empty.</p>
            <a href="products.php" class="btn">Browse Menu</a>
        </div>
    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <img src="assets/images/<?= clean($item['image']) ?>" class="thumb" alt="">
                        &nbsp;<?= clean($item['name']) ?>
                    </td>
                    <td>€<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline-flex; gap:6px; align-items:center;">
                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" max="20" class="qty-input">
                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                            <button type="submit" name="update_qty" class="btn btn-grey" style="padding:5px 10px; font-size:12px;">Update</button>
                        </form>
                    </td>
                    <td>€<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    <td><a href="cart.php?remove=<?= $item['cart_id'] ?>" style="color:#e63946;">Remove</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary-box">
            <h3>Summary</h3>
            <div class="summary-line">
                <span>Subtotal</span>
                <span>€<?= number_format($total, 2) ?></span>
            </div>
            <div class="summary-line">
                <span>Delivery (Ireland)</span>
                <span>€3.50</span>
            </div>
            <div class="summary-line total">
                <span>Total</span>
                <span>€<?= number_format($total + 3.50, 2) ?></span>
            </div>
            <br>
            <a href="checkout.php" class="btn" style="display:block; text-align:center;">Go to Checkout</a>
        </div>

    <?php endif; ?>
</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

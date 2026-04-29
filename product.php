<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: products.php');
    exit;
}

$cartCount = isLoggedIn() ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= clean($p['name']) ?> - ZeroGuilt</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo"><a href="index.php" style="color:#fff; text-decoration:none;">Zero<span>Guilt</span></a></div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="products.php">Menu</a></li>
        <?php if (isLoggedIn()): ?>
            <li><a href="cart.php">Cart (<?= $cartCount ?>)</a></li>
            <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="wrap">
    <p style="margin-bottom:20px;"><a href="products.php">&larr; Back to Menu</a></p>

    <div class="product-detail">
        <div>
            <img src="assets/images/<?= clean($p['image']) ?>" alt="<?= clean($p['name']) ?>">
        </div>
        <div>
            <h1><?= clean($p['name']) ?></h1>

            <p style="color:#777; font-size:13px; margin-top:0;">Sugar-free &bull; High Protein &bull; Made in Dublin</p>

            <p style="line-height:1.7; color:#cccccc;"><?= clean($p['description']) ?></p>

            <table style="margin:16px 0; max-width:300px;">
                <tr>
                    <td style="color:#888; font-size:13px; padding:6px 16px 6px 0;">Protein</td>
                    <td style="color:#e63946; font-weight:bold;"><?= $p['protein'] ?>g</td>
                </tr>
                <tr>
                    <td style="color:#888; font-size:13px; padding:6px 16px 6px 0;">Calories</td>
                    <td style="color:#e63946; font-weight:bold;"><?= $p['calories'] ?> kcal</td>
                </tr>
                <tr>
                    <td style="color:#888; font-size:13px; padding:6px 16px 6px 0;">Added Sugar</td>
                    <td style="color:#e63946; font-weight:bold;">0g</td>
                </tr>
                <tr>
                    <td style="color:#888; font-size:13px; padding:6px 16px 6px 0;">Price</td>
                    <td style="color:#ffffff; font-size:20px; font-weight:bold;">€<?= number_format($p['price'], 2) ?></td>
                </tr>
            </table>

            <?php if (isLoggedIn()): ?>
                <a href="add_to_cart.php?product_id=<?= $p['id'] ?>&redirect=cart" class="btn">Add to Cart</a>
            <?php else: ?>
                <a href="login.php" class="btn">Login to Order</a>
            <?php endif; ?>

            <p style="font-size:12px; color:#555; margin-top:14px;">Delivered across Ireland. Fresh daily.</p>
        </div>
    </div>
</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

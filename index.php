<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$stmt = $pdo->query("SELECT * FROM products LIMIT 3");
$products = $stmt->fetchAll();

$cartCount = isLoggedIn() ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZeroGuilt Desserts - Ireland</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">Zero<span>Guilt</span> Desserts</div>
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

<div class="hero">
    <h1>Desserts That <span>Don't Ruin</span> Your Gains</h1>
    <p>High protein. Zero sugar. Made fresh in Dublin, Ireland.</p>
    <a href="products.php" class="btn">See Our Menu</a>
</div>

<div class="wrap">

    <h2>Featured Desserts</h2>
    <p style="color:#777; font-size:13px; margin-top:-10px; margin-bottom:16px;">All sugar-free, all high protein.</p>

    <div class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <img src="assets/images/<?= clean($p['image']) ?>" alt="<?= clean($p['name']) ?>">
            <div class="card-info">
                <h3><?= clean($p['name']) ?></h3>
                <p><?= clean(substr($p['description'], 0, 80)) ?>...</p>
                <div class="macros">
                    Protein: <span><?= $p['protein'] ?>g</span> &nbsp;|&nbsp;
                    Calories: <span><?= $p['calories'] ?></span>
                </div>
                <div class="price">€<?= number_format($p['price'], 2) ?></div>
                <div class="card-buttons">
                    <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-grey">Details</a>
                    <?php if (isLoggedIn()): ?>
                        <a href="add_to_cart.php?product_id=<?= $p['id'] ?>&redirect=products" class="btn">Add to Cart</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login to Order</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <p style="margin-top:24px;">
        <a href="products.php" class="btn btn-grey">View Full Menu</a>
    </p>

    <hr style="border:none; border-top:1px solid #333; margin:36px 0;">

    <table style="max-width:500px;">
        <tr>
            <td style="padding:10px 20px 10px 0; color:#e63946; font-size:22px; font-weight:bold;">28g+</td>
            <td style="color:#888; font-size:13px;">Protein per serving</td>
        </tr>
        <tr>
            <td style="padding:10px 20px 10px 0; color:#e63946; font-size:22px; font-weight:bold;">0g</td>
            <td style="color:#888; font-size:13px;">Added sugar in every product</td>
        </tr>
        <tr>
            <td style="padding:10px 20px 10px 0; color:#e63946; font-size:22px; font-weight:bold;">Dublin</td>
            <td style="color:#888; font-size:13px;">Made fresh daily, delivered across Ireland</td>
        </tr>
    </table>

</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland - Eat clean, train hard.
</footer>

</body>
</html>

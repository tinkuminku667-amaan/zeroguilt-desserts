<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

$cartCount = isLoggedIn() ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu - ZeroGuilt Desserts</title>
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

    <h2>Our Menu</h2>
    <p style="color:#777; font-size:13px; margin-top:-10px; margin-bottom:20px;">All products are sugar-free and high in protein. Made fresh in Dublin.</p>

    <?php if (isset($_GET['added'])): ?>
        <div class="msg msg-success">Item added to your cart!</div>
    <?php endif; ?>

    <div class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <img src="assets/images/<?= clean($p['image']) ?>" alt="<?= clean($p['name']) ?>">
            <div class="card-info">
                <h3><?= clean($p['name']) ?></h3>
                <p><?= clean(substr($p['description'], 0, 85)) ?>...</p>
                <div class="macros">
                    Protein: <span><?= $p['protein'] ?>g</span> &nbsp;|&nbsp;
                    Calories: <span><?= $p['calories'] ?></span>
                </div>
                <div class="price">€<?= number_format($p['price'], 2) ?></div>
                <div class="card-buttons">
                    <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-grey">View</a>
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

</div>

<footer>
    <span>ZeroGuilt Desserts</span> - Dublin, Ireland
</footer>

</body>
</html>

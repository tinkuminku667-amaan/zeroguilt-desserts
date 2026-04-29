<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['image'] !== 'default.jpg') {
        $imgPath = '../assets/images/' . $row['image'];
        if (file_exists($imgPath)) {
            unlink($imgPath);
        }
    }
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: products.php?deleted=1');
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav>
    <div class="logo">Zero<span>Guilt</span> - Admin</div>
    <ul>
        <li><a href="../index.php">View Site</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

<div class="admin-wrap">

    <div class="sidebar">
        <a href="index.php">Dashboard</a>
        <a href="products.php" class="active">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="orders.php">Orders</a>
    </div>

    <div class="admin-content">
        <h2>Products</h2>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="msg msg-success">Product deleted.</div>
        <?php endif; ?>

        <?php if (isset($_GET['saved'])): ?>
            <div class="msg msg-success">Product saved successfully.</div>
        <?php endif; ?>

        <p><a href="add_product.php" class="btn">+ Add New Product</a></p>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Protein</th>
                    <th>Calories</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="../assets/images/<?= clean($p['image']) ?>" class="thumb" alt=""></td>
                    <td><?= clean($p['name']) ?></td>
                    <td><?= $p['protein'] ?>g</td>
                    <td><?= $p['calories'] ?> kcal</td>
                    <td>€<?= number_format($p['price'], 2) ?></td>
                    <td>
                        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-grey" style="font-size:12px; padding:5px 10px;">Edit</a>
                        &nbsp;
                        <a href="products.php?delete=<?= $p['id'] ?>" class="btn delete-btn" style="font-size:12px; padding:5px 10px;" onclick="return confirm('Delete this product?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>

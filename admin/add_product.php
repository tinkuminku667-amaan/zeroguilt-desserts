<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = clean($_POST['name'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $protein     = (float)($_POST['protein'] ?? 0);
    $calories    = (int)($_POST['calories'] ?? 0);
    $price       = (float)($_POST['price'] ?? 0);

    if (!$name || !$description || !$protein || !$calories || !$price) {
        $error = 'All fields are required.';
    } else {
        $imageName = 'default.jpg';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);

            if (!in_array($fileType, $allowed)) {
                $error = 'Image must be JPG, PNG or WebP.';
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = 'Image must be under 2MB.';
            } else {
                $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = 'product_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $imageName);
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, protein, calories, price, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $protein, $calories, $price, $imageName]);
            header('Location: products.php?saved=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Admin</title>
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
        <a href="products.php">Products</a>
        <a href="add_product.php" class="active">Add Product</a>
        <a href="orders.php">Orders</a>
    </div>

    <div class="admin-content">
        <h2>Add New Product</h2>

        <?php if ($error): ?>
            <div class="msg msg-error"><?= $error ?></div>
        <?php endif; ?>

        <div style="max-width:560px;">
            <form method="POST" action="add_product.php" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" placeholder="e.g. Chocolate Protein Mousse" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe the dessert..." required></textarea>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                    <div class="form-group">
                        <label>Protein (g)</label>
                        <input type="number" name="protein" step="0.1" placeholder="28.5" required>
                    </div>
                    <div class="form-group">
                        <label>Calories</label>
                        <input type="number" name="calories" placeholder="210" required>
                    </div>
                    <div class="form-group">
                        <label>Price (€)</label>
                        <input type="number" name="price" step="0.01" placeholder="6.50" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Product Image (JPG/PNG, max 2MB)</label>
                    <input type="file" name="image" accept="image/*" style="color:#aaa;">
                </div>

                <button type="submit" class="btn">Save Product</button>
                &nbsp;
                <a href="products.php" class="btn btn-grey">Cancel</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>

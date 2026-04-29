<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: products.php');
    exit;
}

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
        $imageName = $p['image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $allowed  = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);

            if (!in_array($fileType, $allowed)) {
                $error = 'Image must be JPG, PNG or WebP.';
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = 'Image must be under 2MB.';
            } else {
                if ($imageName !== 'default.jpg' && file_exists('../assets/images/' . $imageName)) {
                    unlink('../assets/images/' . $imageName);
                }
                $ext       = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = 'product_' . time() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], '../assets/images/' . $imageName);
            }
        }

        if (!$error) {
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, protein=?, calories=?, price=?, image=? WHERE id=?");
            $stmt->execute([$name, $description, $protein, $calories, $price, $imageName, $id]);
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
    <title>Edit Product - Admin</title>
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
        <h2>Edit Product</h2>
        <p style="color:#666; font-size:13px; margin-top:-10px; margin-bottom:20px;">Editing: <?= clean($p['name']) ?></p>

        <?php if ($error): ?>
            <div class="msg msg-error"><?= $error ?></div>
        <?php endif; ?>

        <div style="max-width:560px;">

            <p>
                <img src="../assets/images/<?= clean($p['image']) ?>" style="width:100px; height:70px; object-fit:cover; border:1px solid #333;">
                <br><span style="font-size:12px; color:#555;">Current image</span>
            </p>

            <form method="POST" action="edit_product.php?id=<?= $id ?>" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" value="<?= clean($p['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required><?= clean($p['description']) ?></textarea>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                    <div class="form-group">
                        <label>Protein (g)</label>
                        <input type="number" name="protein" step="0.1" value="<?= $p['protein'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Calories</label>
                        <input type="number" name="calories" value="<?= $p['calories'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Price (€)</label>
                        <input type="number" name="price" step="0.01" value="<?= $p['price'] ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Replace Image (optional)</label>
                    <input type="file" name="image" accept="image/*" style="color:#aaa;">
                </div>

                <button type="submit" class="btn">Update Product</button>
                &nbsp;
                <a href="products.php" class="btn btn-grey">Cancel</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>

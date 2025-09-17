<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || ($_SESSION['staff_role'] !== 'admin' && $_SESSION['staff_role'] !== 'doctor')) {
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    header("Location: manage_pharmacy.php");
    exit();
}

$feedback = '';
// Handle form submission for updating the product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $stock_quantity = trim($_POST['stock_quantity']);

    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock_quantity = ? WHERE product_id = ?");
        $stmt->execute([$name, $description, $price, $stock_quantity, $product_id]);
        $feedback = '<p class="alert alert-success">Product updated successfully!</p>';
    } catch (PDOException $e) {
        $feedback = '<p class="alert alert-danger">Error updating product: ' . $e->getMessage() . '</p>';
    }
}

// Fetch current product details to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: manage_pharmacy.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Edit Product</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="manage_pharmacy.php" class="active">Manage Pharmacy</a><a href="logout.php">Logout</a></nav>
    </header>
    <div class="container">
        <div class="form-container">
            <h2>Edit Product: <?php echo htmlspecialchars($product['name']); ?></h2>
            <?php echo $feedback; ?>
            <form action="edit_product.php?id=<?php echo $product_id; ?>" method="post">
                <div class="form-group"><label>Product Name</label><input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea></div>
                <div class="form-group"><label>Price (Ksh)</label><input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required></div>
                <div class="form-group"><label>Stock Quantity</label><input type="number" name="stock_quantity" value="<?php echo htmlspecialchars($product['stock_quantity']); ?>" required></div>
                <button type="submit" class="btn btn-primary btn-block">Update Product</button>
            </form>
        </div>
    </div>
</body>
</html>
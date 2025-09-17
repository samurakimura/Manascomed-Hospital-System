<?php
session_start();
// Security check: only admins can access this page
if (!isset($_SESSION['staff_id']) || ($_SESSION['staff_role'] !== 'admin' && $_SESSION['staff_role'] !== 'doctor')) {
    header("Location: index.php");
    exit();
}

require '../db.php';
$feedback = '';

// Handle form submission for adding a new product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $stock_quantity = trim($_POST['stock_quantity']);

    if (empty($name) || empty($price) || empty($stock_quantity)) {
        $feedback = '<p class="alert alert-danger">Product name, price, and quantity are required.</p>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock_quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $stock_quantity]);
            $feedback = '<p class="alert alert-success">Product added successfully!</p>';
        } catch (PDOException $e) {
            $feedback = '<p class="alert alert-danger">An error occurred: ' . $e->getMessage() . '</p>';
        }
    }
}

// Fetch all products to display in the table
$products = $pdo->query("SELECT * FROM products ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Pharmacy - Manascomed</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_pharmacy.php" class="active">Manage Pharmacy</a>
            <a href="manage-staff.php">Manage Staff</a>
            <a href="manage-patients.php">Manage Patients</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-container" style="max-width: 500px; float: left; margin-right: 2rem;">
            <h2>Add New Medicine</h2>
            <?php echo $feedback; ?>
            <form action="manage_pharmacy.php" method="post">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Price (Ksh)</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity" required>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary btn-block">Add Product</button>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <h2>Pharmacy Inventory</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="4">No products found in the inventory.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>Ksh <?php echo htmlspecialchars(number_format($product['price'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($product['stock_quantity']); ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['product_id']; ?>" class="btn" style="background-color:var(--warning-color); color:black; padding:5px 10px;">Edit</a>
                                <a href="delete_product.php?id=<?php echo $product['product_id']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
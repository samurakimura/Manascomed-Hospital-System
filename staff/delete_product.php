<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || ($_SESSION['staff_role'] !== 'admin' && $_SESSION['staff_role'] !== 'doctor')) {
    header("Location: index.php");
    exit();
}

$product_id = $_GET['id'] ?? null;

if ($product_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
    } catch (PDOException $e) {
        // Handle potential errors, e.g., if the product is part of an existing order
        // For now, we'll just redirect. A more robust system might prevent deletion.
    }
}

header("Location: manage_pharmacy.php");
exit();
?>
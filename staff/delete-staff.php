<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$staff_id = $_GET['id'] ?? null;

// Prevent admin from deleting their own account
if ($staff_id && $staff_id == $_SESSION['staff_id']) {
    header("Location: manage-staff.php?error=self_delete");
    exit();
}

if ($staff_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM staff WHERE staff_id = ?");
        $stmt->execute([$staff_id]);
    } catch (PDOException $e) {
        // Handle potential errors, though cascade should work
    }
}

header("Location: manage-staff.php");
exit();
?>
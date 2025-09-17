<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$patient_id = $_GET['id'] ?? null;

if ($patient_id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
        $stmt->execute([$patient_id]);
    } catch (PDOException $e) {
        // Handle errors if necessary
    }
}

header("Location: manage-patients.php");
exit();
?>
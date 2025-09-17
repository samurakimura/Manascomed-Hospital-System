<?php
session_start();
// Security Guard: If staff is not logged in, redirect to the login page.
if (!isset($_SESSION['staff_id'])) {
    header("Location: index.php");
    exit();
}
require '../db.php';

// Get session variables
$staff_id = $_SESSION['staff_id'];
$staff_name = $_SESSION['staff_name'];
$role = $_SESSION['staff_role'];

// Fetch data for the dashboard summary boxes
$pending_appointments = 0;
$total_products = 0;

if ($role == 'doctor') {
    $stmt_pending = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'Pending'");
    $stmt_pending->execute([$staff_id]);
    $pending_appointments = $stmt_pending->fetchColumn();
}

// Both admins and doctors can see product count
if ($role == 'admin' || $role == 'doctor') {
    $total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard - Manascomed</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff Portal</a>
        <nav class="main-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            
            <!-- Role-based navigation -->
            <?php if ($role == 'admin' || $role == 'doctor'): ?>
                <a href="manage_pharmacy.php">Manage Pharmacy</a>
            <?php endif; ?>

            <?php if ($role == 'doctor'): ?>
                <a href="appointments.php">Appointments</a>
            <?php endif; ?>

            <?php if ($role == 'admin'): ?>
                <a href="manage-staff.php">Manage Staff</a>
                <a href="manage-patients.php">Manage Patients</a>
            <?php endif; ?>

            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($staff_name); ?>! <span style="font-weight:normal; color:#6c757d;">(<?php echo ucfirst($role); ?>)</span></h2>

        <!-- Admin's View -->
        <?php if ($role == 'admin'): ?>
            <div class="alert" style="background-color:#e2e3e5;">
                <p>Welcome to the administrator dashboard. Use the navigation links above to manage the system.</p>
            </div>
            <div class="form-container" style="max-width: 300px;">
                <h4 style="margin-top:0;">Total Products in Pharmacy</h4>
                <p style="font-size: 2rem; font-weight: 600; margin: 0;"><?php echo $total_products; ?></p>
            </div>
        <?php endif; ?>

        <!-- Doctor's View -->
        <?php if ($role == 'doctor'): ?>
            <h3>At a Glance</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <div class="form-container" style="flex:1; min-width: 250px; margin:0;">
                    <h4 style="margin-top:0;">Pending Appointments</h4>
                    <p style="font-size: 2rem; font-weight: 600; margin: 0;"><?php echo $pending_appointments; ?></p>
                </div>
                <div class="form-container" style="flex:1; min-width: 250px; margin:0;">
                    <h4 style="margin-top:0;">Total Pharmacy Products</h4>
                    <p style="font-size: 2rem; font-weight: 600; margin: 0;"><?php echo $total_products; ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Nurse's View -->
        <?php if ($role == 'nurse'): ?>
             <div class="alert" style="background-color:#e2e3e5;">
                <p>Welcome to the nurse dashboard. Your functionalities can be expanded here.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
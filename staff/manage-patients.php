<?php
session_start();
// Security check: only admins can access this page
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

require '../db.php';

// Fetch all patients to display
$all_patients = $pdo->query("SELECT patient_id, first_name, last_name, email, phone FROM patients ORDER BY last_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Manage Patients</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="manage-staff.php">Manage Staff</a><a href="manage-patients.php" class="active">Manage Patients</a><a href="logout.php">Logout</a></nav>
    </header>

    <div class="container">
        <h2>Registered Patients</h2>
        <table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th> </tr>
    </thead>
    <tbody>
        <?php foreach ($all_patients as $patient): ?>
        <tr>
            <td><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></td>
            <td><?php echo htmlspecialchars($patient['email']); ?></td>
            <td><?php echo htmlspecialchars($patient['phone'] ?? 'N/A'); ?></td>
            <td>
                <a href="edit-patient.php?id=<?php echo $patient['patient_id']; ?>" class="btn" style="background-color:var(--warning-color); color:black; padding:5px 10px;">Edit</a>
                <a href="delete-patient.php?id=<?php echo $patient['patient_id']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Are you sure you want to delete this patient? All their appointments will also be removed.');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($all_patients)): ?>
            <tr><td colspan="4">No patients found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
    </div>
</body>
</html>
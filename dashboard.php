<?php
session_start();

// Security Guard: Redirect if not logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

// Handle appointment cancellation request
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ? AND patient_id = ?");
    $stmt->execute([$appointment_id, $_SESSION['patient_id']]);
    header("Location: dashboard.php?status=cancelled");
    exit();
}

// Fetch all appointments for the logged-in patient
$stmt = $pdo->prepare("
    SELECT a.*, s.first_name AS doc_first_name, s.last_name AS doc_last_name, s.specialty
    FROM appointments a
    JOIN staff s ON a.doctor_id = s.staff_id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$_SESSION['patient_id']]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - Manascomed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.php" class="logo">Manascomed</a>
        <nav class="main-nav">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="book-appointment.php">Book Appointment</a>
            <a href="profile.php">My Profile</a>
            <a href="contact.php">Contact Us</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['patient_name']); ?>!</h2>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'cancelled'): ?>
            <p class="alert alert-success">Appointment successfully cancelled.</p>
        <?php endif; ?>

        <h3>My Appointments</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Specialty</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="5" style="text-align:center;">You have no appointments.</td></tr>
                <?php else: ?>
                    <?php foreach ($appointments as $apt): ?>
                    <tr>
                        <td>Dr. <?php echo htmlspecialchars($apt['doc_first_name'] . ' ' . $apt['doc_last_name']); ?></td>
                        <td><?php echo htmlspecialchars($apt['specialty']); ?></td>
                        <td><?php echo date("D, M j, Y", strtotime($apt['appointment_date'])) . ' at ' . date("g:i A", strtotime($apt['appointment_time'])); ?></td>
                        <td><span class="status status-<?php echo str_replace(' ', '.', $apt['status']); ?>"><?php echo htmlspecialchars($apt['status']); ?></span></td>
                        <td>
                            <?php if ($apt['status'] == 'Pending' || $apt['status'] == 'Approved'): ?>
                                <a href="dashboard.php?action=cancel&id=<?php echo $apt['appointment_id']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Are you sure you want to cancel this appointment?')">Cancel</a>
                            <?php else: echo 'N/A'; endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
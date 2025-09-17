<?php
session_start();
require '../db.php';

// Security: Ensure a doctor is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'doctor') {
    header("Location: index.php");
    exit();
}

$doctor_id = $_SESSION['staff_id'];

// Handle direct actions from this page (Approve/Cancel)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $appointment_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'approve' || $action == 'cancel') {
        // --- NEW: Fetch patient and appointment info BEFORE making changes ---
        $stmt_info = $pdo->prepare(
            "SELECT p.email, p.first_name AS patient_name, a.appointment_date, a.appointment_time, s.first_name AS doc_fname, s.last_name AS doc_lname
             FROM appointments a
             JOIN patients p ON a.patient_id = p.patient_id
             JOIN staff s ON a.doctor_id = s.staff_id
             WHERE a.appointment_id = ? AND a.doctor_id = ?"
        );
        $stmt_info->execute([$appointment_id, $doctor_id]);
        $info = $stmt_info->fetch(PDO::FETCH_ASSOC);
        
        // Update the appointment status
        $status = ($action == 'approve') ? 'Approved' : 'Cancelled';
        $stmt_update = $pdo->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ?");
        $stmt_update->execute([$status, $appointment_id]);

        // --- NEW: Send Email Notification ---
        if ($info) {
            require '../send_email.php';
            $patient_email = $info['email'];
            $patient_name = $info['patient_name'];
            $doctor_name = "Dr. " . htmlspecialchars($info['doc_fname'] . ' ' . $info['doc_lname']);
            $apt_date = date("l, F j, Y", strtotime($info['appointment_date']));
            $apt_time = date("g:i A", strtotime($info['appointment_time']));
            
            if ($status == 'Approved') {
                $subject = "Your Appointment is Confirmed!";
                $body = "Dear $patient_name,<br><br>Your appointment with $doctor_name on <strong>$apt_date at $apt_time</strong> has been confirmed.<br><br>We look forward to seeing you.<br><br>Best regards,<br>The Manascomed Team";
            } else { // Cancelled
                $subject = "Update on Your Appointment";
                $body = "Dear $patient_name,<br><br>We are writing to inform you that your appointment with $doctor_name scheduled for <strong>$apt_date at $apt_time</strong> has been cancelled.<br><br>Please log in to your dashboard to book a new appointment. We apologize for any inconvenience.<br><br>Best regards,<br>The Manascomed Team";
            }
            send_email($patient_email, $patient_name, $subject, $body);
        }
        // --- End of New Code ---

        header("Location: appointments.php?status=updated");
        exit();
    }
}

// Fetch all appointments for the logged-in doctor
$stmt = $pdo->prepare("
    SELECT a.*, p.first_name, p.last_name
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE a.doctor_id = ? ORDER BY a.appointment_date, a.appointment_time
");
$stmt->execute([$doctor_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Manage Appointments</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="appointments.php" class="active">Appointments</a><a href="logout.php">Logout</a></nav>
    </header>

    <div class="container">
        <h2>My Appointments</h2>
        <?php if (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
            <p class="alert alert-success">Appointment status has been updated and the patient notified.</p>
        <?php endif; ?>
        <table class="data-table">
            <thead>
                <tr><th>Patient</th><th>Date & Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="5">You have no appointments.</td></tr>
                <?php else: ?>
                    <?php foreach ($appointments as $apt): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($apt['first_name'] . ' ' . $apt['last_name']); ?></td>
                        <td><?php echo date("D, M j, Y", strtotime($apt['appointment_date'])) . ' at ' . date("g:i A", strtotime($apt['appointment_time'])); ?></td>
                        <td><?php echo htmlspecialchars($apt['reason']); ?></td>
                        <td><span class="status status-<?php echo str_replace(' ', '.', $apt['status']); ?>"><?php echo htmlspecialchars($apt['status']); ?></span></td>
                        <td>
                            <?php if ($apt['status'] == 'Pending'): ?>
                                <a href="appointments.php?action=approve&id=<?php echo $apt['appointment_id']; ?>" class="btn" style="background-color:var(--success-color); color:white; padding:5px 10px; margin-bottom: 5px;">Approve</a>
                                <a href="reschedule-appointment.php?id=<?php echo $apt['appointment_id']; ?>" class="btn" style="background-color:var(--warning-color); color:black; padding:5px 10px; margin-bottom: 5px;">Reschedule</a>
                                <a href="appointments.php?action=cancel&id=<?php echo $apt['appointment_id']; ?>" class="btn btn-danger" style="padding:5px 10px;">Decline</a>
                            <?php elseif ($apt['status'] == 'Approved'): ?>
                                <a href="reschedule-appointment.php?id=<?php echo $apt['appointment_id']; ?>" class="btn" style="background-color:var(--warning-color); color:black; padding:5px 10px; margin-bottom: 5px;">Reschedule</a>
                                <a href="appointments.php?action=cancel&id=<?php echo $apt['appointment_id']; ?>" class="btn btn-danger" style="padding:5px 10px;">Cancel</a>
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
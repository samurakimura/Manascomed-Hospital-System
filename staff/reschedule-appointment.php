<?php
session_start();
require '../db.php';

// Security: Ensure a doctor is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'doctor') {
    header("Location: index.php");
    exit();
}

$doctor_id = $_SESSION['staff_id'];
$appointment_id = $_GET['id'] ?? null;
$feedback = '';

if (!$appointment_id) {
    header("Location: appointments.php");
    exit();
}

// Handle form submission for rescheduling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_date = $_POST['appointment_date'];
    $new_time = $_POST['appointment_time'];

    try {
        // Update the appointment with the new date/time and set status to Approved
        $stmt_update = $pdo->prepare("UPDATE appointments SET appointment_date = ?, appointment_time = ?, status = 'Approved' WHERE appointment_id = ? AND doctor_id = ?");
        $stmt_update->execute([$new_date, $new_time, $appointment_id, $doctor_id]);

        // --- NEW: Fetch patient info and send email ---
        $stmt_info = $pdo->prepare(
            "SELECT p.email, p.first_name AS patient_name, s.first_name AS doc_fname, s.last_name AS doc_lname
             FROM appointments a
             JOIN patients p ON a.patient_id = p.patient_id
             JOIN staff s ON a.doctor_id = s.staff_id
             WHERE a.appointment_id = ?"
        );
        $stmt_info->execute([$appointment_id]);
        $info = $stmt_info->fetch(PDO::FETCH_ASSOC);
        
        if ($info) {
            require '../send_email.php';
            $patient_email = $info['email'];
            $patient_name = $info['patient_name'];
            $doctor_name = "Dr. " . htmlspecialchars($info['doc_fname'] . ' ' . $info['doc_lname']);
            $new_apt_date = date("l, F j, Y", strtotime($new_date));
            $new_apt_time = date("g:i A", strtotime($new_time));

            $subject = "Your Appointment has been Rescheduled";
            $body = "Dear $patient_name,<br><br>Please note that your appointment with $doctor_name has been rescheduled. Your new appointment time is:<br><br><strong>$new_apt_date at $new_apt_time</strong><br><br>If this new time is not convenient, please log in to your dashboard to cancel it. We look forward to seeing you.<br><br>Best regards,<br>The Manascomed Team";
            send_email($patient_email, $patient_name, $subject, $body);
        }
        // --- End of New Code ---

        $feedback = '<p class="alert alert-success">Appointment successfully rescheduled and the patient has been notified by email.</p>';

    } catch (PDOException $e) {
        $feedback = '<p class="alert alert-danger">An error occurred: ' . $e->getMessage() . '</p>';
    }
}

// Fetch current appointment details to pre-fill the form
$stmt = $pdo->prepare("SELECT a.*, p.first_name, p.last_name FROM appointments a JOIN patients p ON a.patient_id = p.patient_id WHERE a.appointment_id = ? AND a.doctor_id = ?");
$stmt->execute([$appointment_id, $doctor_id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    header("Location: appointments.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Reschedule Appointment</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header"><a href="dashboard.php" class="logo">Manascomed Staff</a><nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="appointments.php" class="active">Appointments</a><a href="logout.php">Logout</a></nav></header>

    <div class="container">
        <div class="form-container">
            <h2>Reschedule Appointment</h2>
            <?php echo $feedback; ?>
            
            <div class="alert" style="background-color:#e2e3e5;">
                <p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></p>
                <p><strong>Current Time:</strong> <?php echo date("l, F j, Y", strtotime($appointment['appointment_date'])) . ' at ' . date("g:i A", strtotime($appointment['appointment_time'])); ?></p>
            </div>
            
            <form id="rescheduleForm" action="reschedule-appointment.php?id=<?php echo $appointment_id; ?>" method="post">
                <div class="form-group"><label for="appointment_date">Select New Date</label><input type="date" name="appointment_date" value="<?php echo $appointment['appointment_date']; ?>" required></div>
                <div class="form-group"><label for="appointment_time">Select New Time</label><input type="time" name="appointment_time" value="<?php echo $appointment['appointment_time']; ?>" step="1800" required></div>
                <button type="submit" class="btn btn-primary btn-block">Confirm Reschedule & Notify Patient</button>
            </form>
        </div>
    </div>
</body>
</html>
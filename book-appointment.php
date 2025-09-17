<?php
session_start();

// Security Guard: If user is not logged in, redirect them to the login page.
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';
$success = '';

$doctors = $pdo->query("SELECT staff_id, first_name, last_name, specialty FROM staff WHERE role = 'doctor'")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['appointment_time'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $reason = $_POST['reason'];
    
    $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([$_SESSION['patient_id'], $doctor_id, $date, $time, $reason]);
    $success = "Appointment requested successfully! You will be notified of its status in your dashboard.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - Manascomed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.php" class="logo">Manascomed</a>
        <nav class="main-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="book-appointment.php" class="active">Book Appointment</a>
            <a href="profile.php">My Profile</a>
            <a href="contact.php">Contact Us</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>Book an Appointment</h2>
            <?php if ($success): ?><p class="alert alert-success"><?php echo $success; ?></p><?php endif; ?>
            <form id="bookingForm" action="book-appointment.php" method="post">
                <div class="form-group">
                    <label for="doctor_id">1. Choose a Doctor</label>
                    <select name="doctor_id" id="doctor_id" required>
                        <option value="">-- Select a Doctor --</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['staff_id']; ?>">
                                Dr. <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name'] . ' (' . $doctor['specialty'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointment_date">2. Select a Date (Mon-Sat)</label>
                    <input type="date" id="appointment_date" name="appointment_date" required>
                </div>
                <div class="form-group">
                    <label>3. Choose an Available Time</label>
                    <div id="time-slots-container" class="time-slots">
                        <p>Please select a doctor and date to see available times.</p>
                    </div>
                    <input type="hidden" name="appointment_time" id="appointment_time">
                </div>
                <div class="form-group">
                    <label for="reason">4. Reason for Visit (Optional)</label>
                    <textarea name="reason" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="submitBtn" disabled>Request Appointment</button>
            </form>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
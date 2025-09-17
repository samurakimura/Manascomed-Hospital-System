<?php
session_start();

// Security: If patient is not logged in, redirect to login page.
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';
$patient_id = $_SESSION['patient_id'];
$feedback = '';

// Handle the form submission when user updates their profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $update_password = false;
    // --- Password Validation ---
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $feedback = '<p class="alert alert-danger">New passwords do not match.</p>';
        } elseif (strlen($new_password) < 6) {
            $feedback = '<p class="alert alert-danger">Password must be at least 6 characters long.</p>';
        } else {
            $update_password = true;
        }
    }

    // If there is no password error, proceed with the database update.
    if (empty($feedback)) {
        try {
            if ($update_password) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE patients SET first_name = ?, last_name = ?, phone = ?, password = ? WHERE patient_id = ?");
                $stmt->execute([$first_name, $last_name, $phone, $hashed_password, $patient_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE patients SET first_name = ?, last_name = ?, phone = ? WHERE patient_id = ?");
                $stmt->execute([$first_name, $last_name, $phone, $patient_id]);
            }
            
            // Update session name in case it changed
            $_SESSION['patient_name'] = $first_name;
            $feedback = '<p class="alert alert-success">Profile updated successfully!</p>';

        } catch (PDOException $e) {
            $feedback = '<p class="alert alert-danger">An error occurred while updating your profile.</p>';
        }
    }
}

// Fetch the patient's current data to display in the form
$stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Manascomed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.php" class="logo">Manascomed</a>
        <nav class="main-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="book-appointment.php">Book Appointment</a>
            <a href="profile.php" class="active">My Profile</a>
            <a href="contact.php">Contact Us</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-user-edit"></i> Edit Your Profile</h2>
            <?php echo $feedback; ?>
            <form action="profile.php" method="post">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($patient['first_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($patient['last_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email Address (cannot be changed)</label>
                    <input type="email" value="<?php echo htmlspecialchars($patient['email']); ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($patient['phone'] ?? ''); ?>">
                </div>
                <hr style="margin: 2rem 0;">
                <p><strong>Change Password</strong> (leave blank to keep current password)</p>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>
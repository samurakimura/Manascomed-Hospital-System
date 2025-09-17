<?php
session_start();
require 'db.php';
$error = '';

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    // --- This is the updated if/else block ---
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields except phone are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if the email already exists to prevent duplicates
        $stmt = $pdo->prepare("SELECT patient_id FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            // If email is unique, create the user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $pdo->prepare("INSERT INTO patients (first_name, last_name, email, password, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->execute([$first_name, $last_name, $email, $hashed_password, $phone]);

            // --- NEW: Send Welcome Email ---
            require 'send_email.php';
            $subject = "Welcome to Manascomed Hospital!";
            $body = "Dear " . htmlspecialchars($first_name) . ",<br><br>Thank you for registering at Manascomed Hospital. You can now log in to your account to book and manage your appointments.<br><br>Best regards,<br>The Manascomed Team";
            
            // Call the function to send the email
            send_email($email, $first_name, $subject, $body);
            // --- End of New Code ---

            // Redirect to the login page with a success message
            header("Location: login.php?status=registered");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Registration - Manascomed</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2><i class="fas fa-user-plus"></i> Patient Registration</h2>
        <?php if ($error): ?><p class="alert alert-danger"><?php echo $error; ?></p><?php endif; ?>
        <form action="register.php" method="post">
            <div class="form-group"><label for="first_name">First Name</label><input type="text" name="first_name" required></div>
            <div class="form-group"><label for="last_name">Last Name</label><input type="text" name="last_name" required></div>
            <div class="form-group"><label for="email">Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label for="phone">Phone Number</label><input type="tel" name="phone"></div>
            <div class="form-group"><label for="password">Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        <p style="text-align:center; margin-top:1rem;">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
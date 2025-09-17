<?php
session_start();
require 'db.php'; // Correct path

// If patient is already logged in, redirect to their dashboard
if (isset($_SESSION['patient_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email']; // Use 'email' for patients
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM patients WHERE email = ?");
    $stmt->execute([$email]);
    $patient = $stmt->fetch();

    if ($patient && password_verify($password, $patient['password'])) {
        // Success! Store patient session variables
        $_SESSION['patient_id'] = $patient['patient_id'];
        $_SESSION['patient_name'] = $patient['first_name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Login - Manascomed</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Patient Login</h2>
        <?php if ($error): ?><p class="alert alert-danger"><?php echo $error; ?></p><?php endif; ?>
        <form action="login.php" method="post">
            <div class="form-group"><label for="email">Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label for="password">Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        <p style="text-align:center; margin-top:1rem;">Don't have an account? <a href="register.php">Register here</a></p>
        <p style="text-align:center; margin-top:0.5rem;"><a href="index.php">Back to Home</a></p>
    </div>
</body>
</html>
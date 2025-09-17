<?php
session_start();
// The path must go UP one level to find the db.php file.
require '../db.php'; 
$error = '';

// If a staff member is already logged in, send them to their dashboard.
if (isset($_SESSION['staff_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle the form submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['work_email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM staff WHERE work_email = ?");
    $stmt->execute([$email]);
    $staff = $stmt->fetch();

    if ($staff && password_verify($password, $staff['password'])) {
        // If login is successful, set session variables.
        $_SESSION['staff_id'] = $staff['staff_id'];
        $_SESSION['staff_name'] = $staff['first_name'];
        $_SESSION['staff_role'] = $staff['role'];
        header("Location: dashboard.php"); // Redirect to the staff dashboard.
        exit();
    } else {
        $error = "Invalid work email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Login - Manascomed</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="form-container">
        <h2>Staff Portal Login</h2>
        <?php if ($error): ?><p class="alert alert-danger"><?php echo $error; ?></p><?php endif; ?>
        
        <form action="index.php" method="post">
            <div class="form-group">
                <label for="work_email">Work Email</label>
                <input type="email" name="work_email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p style="text-align:center; margin-top:1rem;">
            <a href="../index.php">← Back to Main Site</a>
        </p>
    </div>
</body>
</html>
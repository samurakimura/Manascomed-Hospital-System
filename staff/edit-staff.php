<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$feedback = '';
$staff_id = $_GET['id'] ?? null;

if (!$staff_id) {
    header("Location: manage-staff.php");
    exit();
}

// Handle form submission for updating staff
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $work_email = $_POST['work_email'];
    $role = $_POST['role'];
    $specialty = $_POST['specialty'] ?? null;
    $new_password = $_POST['password'];

    try {
        if (!empty($new_password)) {
            // If new password is provided, hash it and update
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE staff SET first_name=?, last_name=?, work_email=?, role=?, specialty=?, password=? WHERE staff_id=?");
            $stmt->execute([$first_name, $last_name, $work_email, $role, $specialty, $hashed_password, $staff_id]);
        } else {
            // Otherwise, update without changing the password
            $stmt = $pdo->prepare("UPDATE staff SET first_name=?, last_name=?, work_email=?, role=?, specialty=? WHERE staff_id=?");
            $stmt->execute([$first_name, $last_name, $work_email, $role, $specialty, $staff_id]);
        }
        $feedback = '<p class="alert alert-success">Staff details updated successfully!</p>';
    } catch (PDOException $e) {
        $feedback = '<p class="alert alert-danger">Error updating staff: ' . $e->getMessage() . '</p>';
    }
}

// Fetch current staff details to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM staff WHERE staff_id = ?");
$stmt->execute([$staff_id]);
$staff = $stmt->fetch();

if (!$staff) {
    header("Location: manage-staff.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Edit Staff</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="manage-staff.php" class="active">Manage Staff</a><a href="manage-patients.php">Manage Patients</a><a href="logout.php">Logout</a></nav>
    </header>
    <div class="container">
        <div class="form-container">
            <h2>Edit Staff Member: <?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></h2>
            <?php echo $feedback; ?>
            <form action="edit-staff.php?id=<?php echo $staff_id; ?>" method="post">
                <div class="form-group"><label>First Name</label><input type="text" name="first_name" value="<?php echo htmlspecialchars($staff['first_name']); ?>" required></div>
                <div class="form-group"><label>Last Name</label><input type="text" name="last_name" value="<?php echo htmlspecialchars($staff['last_name']); ?>" required></div>
                <div class="form-group"><label>Work Email</label><input type="email" name="work_email" value="<?php echo htmlspecialchars($staff['work_email']); ?>" required></div>
                <div class="form-group"><label>Role</label><select name="role" required>
                    <option value="doctor" <?php echo $staff['role'] == 'doctor' ? 'selected' : ''; ?>>Doctor</option>
                    <option value="nurse" <?php echo $staff['role'] == 'nurse' ? 'selected' : ''; ?>>Nurse</option>
                    <option value="admin" <?php echo $staff['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select></div>
                <div class="form-group"><label>Specialty (if Doctor)</label><input type="text" name="specialty" value="<?php echo htmlspecialchars($staff['specialty']); ?>"></div>
                <div class="form-group"><label>New Password (leave blank to keep current)</label><input type="password" name="password"></div>
                <button type="submit" class="btn btn-primary btn-block">Update Staff</button>
            </form>
        </div>
    </div>
</body>
</html>
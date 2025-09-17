<?php
session_start();
// Security check: only admins can access this page
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

require '../db.php';
$feedback = '';

// Handle form submission for adding a new staff member
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $work_email = $_POST['work_email'];
    $role = $_POST['role'];
    $specialty = $_POST['specialty'] ?? null;
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO staff (first_name, last_name, work_email, password, role, specialty) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $work_email, $password, $role, $specialty]);
        $feedback = '<p class="alert alert-success">Staff member added successfully!</p>';
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Integrity constraint violation (duplicate email)
            $feedback = '<p class="alert alert-danger">Error: A staff member with this email already exists.</p>';
        } else {
            $feedback = '<p class="alert alert-danger">An error occurred: ' . $e->getMessage() . '</p>';
        }
    }
}

// Fetch all staff members to display
$all_staff = $pdo->query("SELECT staff_id, first_name, last_name, work_email, role, specialty FROM staff ORDER BY role, last_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Manage Staff</title><link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="manage-staff.php" class="active">Manage Staff</a><a href="manage-patients.php">Manage Patients</a><a href="logout.php">Logout</a></nav>
    </header>

    <div class="container">
        <div class="form-container" style="max-width: 600px; float: left; margin-right: 2rem;">
            <h2>Add New Staff Member</h2>
            <?php echo $feedback; ?>
            <form action="manage-staff.php" method="post">
                <div class="form-group"><label>First Name</label><input type="text" name="first_name" required></div>
                <div class="form-group"><label>Last Name</label><input type="text" name="last_name" required></div>
                <div class="form-group"><label>Work Email</label><input type="email" name="work_email" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Role</label><select name="role" required><option value="doctor">Doctor</option><option value="nurse">Nurse</option><option value="admin">Admin</option></select></div>
                <div class="form-group"><label>Specialty (if Doctor)</label><input type="text" name="specialty"></div>
                <button type="submit" class="btn btn-primary btn-block">Add Staff</button>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <h2>Existing Staff</h2>
           <table class="data-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Specialty</th>
            <th>Actions</th> </tr>
    </thead>
    <tbody>
        <?php foreach ($all_staff as $staff): ?>
        <tr>
            <td><?php echo htmlspecialchars($staff['first_name'] . ' ' . $staff['last_name']); ?></td>
            <td><?php echo htmlspecialchars($staff['work_email']); ?></td>
            <td><?php echo ucfirst(htmlspecialchars($staff['role'])); ?></td>
            <td><?php echo htmlspecialchars($staff['specialty'] ?? 'N/A'); ?></td>
            <td>
                <a href="edit-staff.php?id=<?php echo $staff['staff_id']; ?>" class="btn" style="background-color:var(--warning-color); color:black; padding:5px 10px;">Edit</a>
                <a href="delete-staff.php?id=<?php echo $staff['staff_id']; ?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Are you sure you want to delete this staff member? This is irreversible.');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
        </div>
    </div>
</body>
</html>
<?php
session_start();
require '../db.php';

// Security: Ensure admin is logged in
if (!isset($_SESSION['staff_id']) || $_SESSION['staff_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$feedback = '';
$patient_id = $_GET['id'] ?? null;
if (!$patient_id) {
    header("Location: manage-patients.php"); exit();
}

// Handle form submission for updating patient
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_password = $_POST['password'];

    try {
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE patients SET first_name=?, last_name=?, email=?, phone=?, password=? WHERE patient_id=?");
            $stmt->execute([$first_name, $last_name, $email, $phone, $hashed_password, $patient_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE patients SET first_name=?, last_name=?, email=?, phone=? WHERE patient_id=?");
            $stmt->execute([$first_name, $last_name, $email, $phone, $patient_id]);
        }
        $feedback = '<p class="alert alert-success">Patient details updated successfully!</p>';
    } catch (PDOException $e) {
        $feedback = '<p class="alert alert-danger">Error updating patient: ' . $e->getMessage() . '</p>';
    }
}

// Fetch current patient details
$stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();
if (!$patient) {
    header("Location: manage-patients.php"); exit();
}
?>
<!DOCTYPE html><html lang="en">
<head><meta charset="UTF-8"><title>Edit Patient</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <header class="main-header">
        <a href="dashboard.php" class="logo">Manascomed Staff</a>
        <nav class="main-nav"><a href="dashboard.php">Dashboard</a><a href="manage-staff.php">Manage Staff</a><a href="manage-patients.php" class="active">Manage Patients</a><a href="logout.php">Logout</a></nav>
    </header>
    <div class="container">
        <div class="form-container">
            <h2>Edit Patient: <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></h2>
            <?php echo $feedback; ?>
            <form action="edit-patient.php?id=<?php echo $patient_id; ?>" method="post">
                <div class="form-group"><label>First Name</label><input type="text" name="first_name" value="<?php echo htmlspecialchars($patient['first_name']); ?>" required></div>
                <div class="form-group"><label>Last Name</label><input type="text" name="last_name" value="<?php echo htmlspecialchars($patient['last_name']); ?>" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required></div>
                <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>"></div>
                <div class="form-group"><label>New Password (leave blank to keep current)</label><input type="password" name="password"></div>
                <button type="submit" class="btn btn-primary btn-block">Update Patient</button>
            </form>
        </div>
    </div>
</body>
</html>
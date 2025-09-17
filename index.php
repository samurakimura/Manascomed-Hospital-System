<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Manascomed Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <a href="index.php" class="logo">Manascomed</a>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['patient_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="login.php">Patient Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
            
            <a href="contact.php">Contact Us</a>

            <?php if (isset($_SESSION['patient_id'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="staff/">Staff Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="hero-section">
        <h1>Exceptional Care, Every Patient, Every Time</h1>
        <p>Welcome to Manascomed, where your health and well-being are our highest priority. Schedule your appointments with ease and manage your health journey online.</p>
        <a href="<?php echo isset($_SESSION['patient_id']) ? 'book-appointment.php' : 'register.php'; ?>" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">
            Book an Appointment <i class="fas fa-calendar-check"></i>
        </a>
    </section>

    <div class="container">
        <section class="features-section">
            <div class="feature-card">
                <div class="icon"><i class="fas fa-user-md"></i></div>
                <h3>Expert Doctors</h3>
                <p>Our team consists of highly skilled and experienced medical professionals dedicated to providing top-quality care.</p>
            </div>

            <div class="feature-card">
                <div class="icon"><i class="fas fa-laptop-medical"></i></div>
                <h3>Online Booking</h3>
                <p>Skip the phone calls. Easily book, reschedule, or cancel your appointments directly from your patient dashboard.</p>
            </div>

            <div class="feature-card">
                <div class="icon"><i class="fas fa-headset"></i></div>
                <h3>24/7 Support</h3>
                <p>We are here to assist you around the clock. Contact us for any inquiries or support you may need on your health journey.</p>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <p>&copy; <?php echo date("Y"); ?> Manascomed Hospital. All Rights Reserved.</p>
    </footer>

</body>
</html>
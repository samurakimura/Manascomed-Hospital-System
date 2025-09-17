<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Manascomed Hospital</title>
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
            <a href="contact.php" class="active">Contact Us</a>
            <a href="staff/">Staff Login</a>
        </nav>
    </header>

    <div class="container">
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>We're here for you. Reach out with any questions or for support.</p>
        </div>

        <div class="contact-wrapper">
            <div class="contact-details">
                <h3>Get In Touch</h3>
                <div class="contact-item">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <span>Ground Floor, Jeda Plaza, Roysambu, Lumumba Dr, Nairobi</span>
                </div>
                <div class="contact-item">
                    <div class="icon"><i class="fas fa-phone"></i></div>
                    <span>0734 600411</span>
                </div>
                <div class="contact-item">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <span>contact@manascomed.com</span>
                </div>
                <div class="contact-item">
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <span>Mon - Sat: 8:00 AM - 6:00 PM</span>
                </div>
                
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div class="contact-form-container form-container" style="margin: 0;">
                <h3 style="margin-top:0; text-align:left;">Send Us a Message</h3>
                <form action="#" method="post">
                    <div class="form-group"><label>Your Name</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Your Email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Message</label><textarea name="message" rows="5" required></textarea></div>
                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </form>
            </div>
        </div>
        
        <div class="map-container">
            
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.85732109696!2d36.85896567586522!3d-1.2579699355938814!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f17165c49b331%3A0xb363431945934526!2sJeda%20Plaza!5e0!3m2!1sen!2ske!4v1723324395897!5m2!1sen!2ske" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <footer class="main-footer">
        <p>&copy; <?php echo date("Y"); ?> Manascomed Hospital. All Rights Reserved.</p>
    </footer>

</body>
</html>
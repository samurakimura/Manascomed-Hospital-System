<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

function send_email($recipient_email, $recipient_name, $subject, $body) {
    // Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        // --- Server Settings ---
        $mail->isSMTP();                                      // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                 // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                             // Enable SMTP authentication
        $mail->Username   = 'samuelkimuramunyua302@gmail.com';   // SMTP username (YOUR GMAIL)
        $mail->Password   = 'zarq vemb wswk dszk';            // SMTP password (YOUR 16-DIGIT APP PASSWORD)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   // Enable implicit TLS encryption
        $mail->Port       = 587;                              // TCP port to connect to

        // --- Recipients ---
        $mail->setFrom('samuelkimuramunyua302@gmail.com', 'Manascomed Hospital');
        $mail->addAddress($recipient_email, $recipient_name); // Add a recipient

        // --- Content ---
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body); // Plain text version of the email

        $mail->send();
        return true;
    } catch (Exception $e) {
        // You can log the error for debugging: error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>
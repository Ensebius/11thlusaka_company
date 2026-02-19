<?php
// Include PHPMailer autoload.php file
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Create a new PHPMailer instance
$mail = new PHPMailer();

try {
    // SMTP configuration for Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'enockschanda@gmail.com';
    $mail->Password   = 'howlbladtddgpieu';
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    // Sender and recipient
    $mail->setFrom('enockschanda@gmail.com', 'Blood Bank Support Team');
    $mail->addAddress('milimo840@gmail.com', 'Moses Milimo');

    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body    = 'This is a test email sent using PHPMailer with SSL/TLS encryption';

    // Send email
    if ($mail->send()) {
        echo 'Email sent successfully';
    } else {
        echo 'Email sending failed';
    }
} catch (Exception $e) {
    echo "Email sending failed: {$mail->ErrorInfo}";
    // Log the error
    error_log(date('Y-m-d H:i:s') . ' - Email sending failed: ' . $mail->ErrorInfo . PHP_EOL, 3, 'error.log');
}
?>

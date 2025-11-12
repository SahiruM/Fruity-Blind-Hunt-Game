<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = SMTP::DEBUG_CONNECTION;  // CRITICAL: Shows low-level connection errors
    $mail->Debugoutput = 'html';                // Nice HTML output in browser

    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sahirumejitha123@gmail.com';
    $mail->Password   = 'lgiollwxeibczgda';  // MUST be fresh 16-digit, no spaces
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // TLS fixes (common in 2025 with strict PHP/OpenSSL)
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    $mail->setFrom('sahirumejitha123@gmail.com', 'Test');
    $mail->addAddress('sahirumejitha123@gmail.com');  // Send to yourself first
    $mail->Subject = 'SMTP Debug Test Nov 2025';
    $mail->Body    = 'If you see this, it worked!';

    $mail->send();
    echo "MAIL SENT SUCCESSFULLY!";
} catch (Exception $e) {
    echo "Error: {$mail->ErrorInfo}";
}
?>
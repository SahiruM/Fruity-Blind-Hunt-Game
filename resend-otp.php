<?php
session_start();
require 'connection.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

if (!isset($_SESSION['verify_email'])) {
    header("Location: signup.php");
    exit;
}

$email = $_SESSION['verify_email'];

// Generate new OTP
$otp = sprintf("%06d", rand(0, 999999));
$expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

$stmt = $pdo->prepare("UPDATE users SET otp = ?, otp_expires = ? WHERE email = ? AND verified = 0");
$stmt->execute([$otp, $expires, $email]);

if (sendOtp($email, $otp)) {
    $msg = "New OTP sent! Check your email.";
} else {
    $msg = "Failed to resend OTP.";
}

?>
<!DOCTYPE html>
<html><head><title>Resend OTP</title><style>body{background:#1a1a2e;color:#fff;text-align:center;padding:50px;font-family:sans-serif;}</style></head>
<body>
  <h2><?php echo $msg; ?></h2>
  <p><a href="verify.php" style="color:#ff7518;">← Back to Verify</a></p>
</body></html>
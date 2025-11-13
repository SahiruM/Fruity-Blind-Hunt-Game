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
function sendOtp(string $email, string $otp): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sahirumejitha123@gmail.com';
        $mail->Password   = 'lgiollwxeibczgda';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Fix for old PHP/OpenSSL or strict hosts
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        $mail->setFrom('sahirumejitha123@gmail.com', 'Fruity Blind Hunt');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Verify Your Email - OTP: $otp";
        $mail->Body    = "
            <h2>Welcome to <span style='color:#ff7518;'>Fruity Blind Hunt</span>!</h2>
            <p>Your verification code is:</p>
            <h1 style='color:#ff7518; letter-spacing:8px; font-family:monospace;'>$otp</h1>
            <p><small>It expires in <b>10 minutes</b>.</small></p>
            <hr>
            <p>If you didn't request this, ignore this email.</p>
        ";
        $mail->AltBody = "Your OTP: $otp (expires in 10 mins)";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

?>
<!DOCTYPE html>
<html><head><title>Resend OTP</title><style>body{background:#1a1a2e;color:#fff;text-align:center;padding:50px;font-family:sans-serif;}</style></head>
<body>
  <h2><?php echo $msg; ?></h2>
  <p><a href="verify.php" style="color:#ff7518;">← Back to Verify</a></p>

  <script>
    
  </script>
</body></html>
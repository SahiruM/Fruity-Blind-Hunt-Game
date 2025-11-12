<?php
session_start();
require 'conenction.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// ===== FUNCTION: SEND OTP =====
// ===== FUNCTION: SEND OTP =====
function sendOtp(string $email, string $otp): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sahirumejitha123@gmail.com';
        $mail->Password   = 'lgiollwxeibczgda';  // ← PUT YOUR FRESH 16-DIGIT ONE (no spaces)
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

// ===== HANDLE SIGNUP REQUEST =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($pass !== $confirm) {
        echo "Passwords do not match.";
        exit;
    } elseif (strlen($pass) < 6) {
        echo "Password must be at least 6 characters.";
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->rowCount() > 0) {
        echo "Username or email already taken.";
        exit;
    }

    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $otp = sprintf("%06d", rand(0, 999999));
    $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    $ins = $pdo->prepare("INSERT INTO users (username, email, password, otp, otp_expires) VALUES (?,?,?,?,?)");
    $ins->execute([$username, $email, $hash, $otp, $expires]);

    if (sendOtp($email, $otp)) {
        $_SESSION['verify_email'] = $email;
        echo "done";
        exit;
    } else {
        echo "Failed to send email. Check SMTP settings or App Password.";
        exit;
    }
}
?>

<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['signup_email'])) {
    header("Location: signup.php");
    exit;
}
$email = $_SESSION['signup_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered = $_POST['otp'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['otp_code'] === $entered && strtotime($user['otp_expiry']) > time()) {
        // Verify user
        $stmt = $pdo->prepare("UPDATE users SET is_verified = 1, otp_code = NULL, otp_expiry = NULL WHERE email = ?");
        $stmt->execute([$email]);

        unset($_SESSION['signup_email']);
        header("Location: login.php?msg=Account verified! You can now login.");
        exit;
    } else {
        $error = "Invalid or expired OTP";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Verify OTP</title></head>
<body>
<div class="login-box">
    <div class="title">Enter OTP</div>
    <p>We sent a 6-digit code to <b><?php echo htmlspecialchars($email); ?></b></p>

    <?php if(isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="otp" maxlength="6" required placeholder="000000">
            <label>OTP</label>
        </div>
        <button type="submit">VERIFY</button>
    </form>

    <button class="home-button" onclick="window.location.href='index.php'">Home</button>
</div>
</body>
</html>
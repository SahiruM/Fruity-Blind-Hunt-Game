<?php
session_start();
require 'connection.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: signup.php");
    exit;
}
$email = $_SESSION['verify_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);

    $stmt = $pdo->prepare("SELECT id, otp, otp_expires FROM users WHERE email = ? AND verified = 0");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['otp'] === $otp && strtotime($user['otp_expires']) > time()) {
        // Mark verified
        $upd = $pdo->prepare("UPDATE users SET verified = 1, otp = NULL, otp_expires = NULL WHERE id = ?");
        $upd->execute([$user['id']]);

        unset($_SESSION['verify_email']);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $pdo->query("SELECT username FROM users WHERE id = {$user['id']}")->fetchColumn();

        header("Location: login.php"); // or wherever you want after login
        exit;
    } else {
        $error = "Invalid or expired OTP.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify OTP</title>
  <style>
    body{background:linear-gradient(135deg,#1a1a2e,#16213e);display:flex;justify-content:center;align-items:center;height:100vh;margin:0;font-family:sans-serif;color:#fff;}
    .box{background:rgba(15,15,25,.9);padding:40px;border-radius:20px;border:2px solid #cc5200;max-width:360px;width:100%;text-align:center;}
    input{width:100%;padding:12px;margin:10px 0;font-size:1.2rem;background:transparent;border:none;border-bottom:2px solid #ff7518;color:#fff;outline:none;}
    button{padding:12px;background:#9b6b3e;border:3px solid #4b2a09;border-radius:20px;color:#000;cursor:pointer;width:100%;margin-top:15px;}
    .error{color:#ff5555;margin:10px 0;}
  </style>
</head>
<body>
<div class="box">
  <h2>Verify Your Email</h2>
  <p>We sent a 6-digit code to <b><?php echo htmlspecialchars($email); ?></b></p>

  <?php if (!empty($error)): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>

  <form method="POST">
    <input type="text" name="otp" maxlength="6" placeholder="Enter OTP" required autofocus>
    <button type="submit">Verify</button>
  </form>
  <p style="margin-top:15px;">
  Didn't get the code? 
  <a href="resend-otp.php" style="color:#ff7518; text-decoration:underline;">Resend OTP</a>
</p>
</div>
</body>
</html>
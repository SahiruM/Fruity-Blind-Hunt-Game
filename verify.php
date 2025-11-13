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
body {
  background: linear-gradient(135deg, #0a0a1a, #1a0033);
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
  font-family: 'Poppins', sans-serif;
  color: #fff;
  overflow: hidden;
  position: relative;
}

body::before {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at center, rgba(0, 198, 255, 0.15), rgba(255, 0, 128, 0.1));
  pointer-events: none;
  z-index: -1;
}

.box {
  background: rgba(15, 15, 25, 0.95);
  padding: 40px;
  border-radius: 20px;
  border: 2px solid #00c6ff;
  max-width: 360px;
  width: 100%;
  text-align: center;
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  box-shadow: 0 8px 32px rgba(0, 198, 255, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.box:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0, 198, 255, 0.3);
}

input {
  width: 100%;
  padding: 12px;
  margin: 12px 0;
  font-size: 1.2rem;
  background: rgba(255, 255, 255, 0.1);
  border: none;
  border-bottom: 2px solid #00c6ff;
  color: #fff;
  outline: none;
  border-radius: 8px 8px 0 0;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
}

input:focus {
  background: rgba(255, 255, 255, 0.2);
  border-bottom-color: #ff0080;
  box-shadow: 0 0 10px rgba(0, 198, 255, 0.5);
}

input::placeholder {
  color: rgba(255, 255, 255, 0.6);
}

button {
  padding: 14px;
  background: linear-gradient(135deg, #00c6ff, #ff0080);
  border: 2px solid #00c6ff;
  border-radius: 30px;
  color: white;
  cursor: pointer;
  width: 100%;
  margin-top: 20px;
  font-weight: 600;
  font-size: 1.1rem;
  letter-spacing: 1px;
  text-transform: uppercase;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 198, 255, 0.4);
  font-family: 'Poppins', sans-serif;
}

button:hover {
  background: linear-gradient(135deg, #ff0080, #00c6ff);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(255, 0, 128, 0.5);
  border-color: #ff0080;
}

button:active {
  transform: translateY(1px);
}

.error {
  color: #ff6b9d;
  margin: 12px 0;
  font-size: 0.95rem;
  text-shadow: 0 0 8px rgba(255, 107, 157, 0.5);
  font-weight: 500;
}

/* Optional: Add subtle animation on load */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.box {
  animation: fadeIn 0.6s ease-out;
}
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
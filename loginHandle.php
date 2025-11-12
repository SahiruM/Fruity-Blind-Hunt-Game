<?php
session_start();
require 'connection.php'; // make sure this defines $pdo = new PDO(...)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        echo "Please enter both username and password.";
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, username, password, verified FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        if (!$user['verified']) {
            echo "Please verify your email first.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "done"; // this is what your JS checks
        }
    } else {
        echo "Invalid credentials.";
    }
    exit;
}
?>

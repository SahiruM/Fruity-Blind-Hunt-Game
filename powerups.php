<?php
session_start();
require 'connection.php'; // has $pdo

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

// Fetch power-ups
if ($action === 'get') {
    $stmt = $pdo->prepare("SELECT reveal, double_guess, freeze FROM user_powerups WHERE user_id = ?");
    $stmt->execute([$userId]);
    $powerups = $stmt->fetch(PDO::FETCH_ASSOC);

    // Create if not exist
    if (!$powerups) {
        $pdo->prepare("INSERT INTO user_powerups (user_id) VALUES (?)")->execute([$userId]);
        $powerups = ['reveal' => 3, 'double_guess' => 3, 'freeze' => 3];
    }

    echo json_encode($powerups);
    exit;
}

// Update a specific power-up
if ($action === 'use') {
    $type = $_POST['type'] ?? '';
    if (!in_array($type, ['reveal', 'power-double', 'freeze'])) {
        echo json_encode(['error' => 'Invalid type']);
        exit;
    }

    $column = $type === 'power-double' ? 'power-double' : $type;
    $stmt = $pdo->prepare("UPDATE user_powerups SET $column = GREATEST($column - 1, 0) WHERE user_id = ?");
    $stmt->execute([$userId]);

    echo json_encode(['success' => true]);
    exit;
}

// Reset all powerups (e.g., at Game Over)
if ($action === 'reset') {
    $stmt = $pdo->prepare("
        UPDATE user_powerups 
        SET reveal = 1, double_guess = 1, freeze = 1 
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    echo json_encode(['success' => true, 'message' => 'Power-ups reset']);
    exit;
}

?>

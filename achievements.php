<?php
session_start();
require 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

if ($action === 'get') {
    $stmt = $pdo->prepare("SELECT achievement_id FROM user_achievements WHERE user_id = ?");
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode($rows);
    exit;
}

if ($action === 'unlock') {
    $achievementId = $_POST['id'] ?? '';
    if ($achievementId === '') {
        echo json_encode(['error' => 'Missing achievement ID']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT IGNORE INTO user_achievements (user_id, achievement_id) VALUES (?, ?)");
    $stmt->execute([$userId, $achievementId]);
    echo json_encode(['success' => true]);
    exit;
}
?>

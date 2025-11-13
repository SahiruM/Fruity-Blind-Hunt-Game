<?php
session_start();
require 'connection.php';             

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';


if ($action === 'save' && isset($_SESSION['user_id'])) {
    $score = (int)($_POST['score'] ?? 0);
    $userId = (int)$_SESSION['user_id'];
    $username = $_SESSION['username'];

    // UPSERT – MySQL 8+ or safe replace
    $sql = "INSERT INTO game_highscores (user_id, username, score)
            VALUES (:uid, :uname, :score)
            ON DUPLICATE KEY UPDATE
                score = IF(VALUES(score) > score, VALUES(score), score),
                username = VALUES(username),
                achieved_at = CURRENT_TIMESTAMP";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':uid'    => $userId,
        ':uname'  => $username,
        ':score'  => $score
    ]);

    echo json_encode(['status'=>'ok']);
    exit;
}


if ($action === 'global') {
    $stmt = $pdo->query("SELECT username, score, achieved_at
                         FROM game_highscores
                         ORDER BY score DESC
                         LIMIT 10");
    $top = $stmt->fetchAll();
    echo json_encode($top);
    exit;
}


if ($action === 'personal' && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT score FROM game_highscores WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    echo json_encode(['personal' => $row['score'] ?? 0]);
    exit;
}

echo json_encode(['error'=>'invalid action']);
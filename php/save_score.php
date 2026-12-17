<?php
require 'db.php';
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'err' => 'не залогинен']);
    exit;
}

$score = (int)($_POST['score'] ?? 0);
if ($score < 0) $score = 0;

$st = $pdo->prepare("INSERT INTO scores (user_id, score) VALUES (?, ?)");
$st->execute([$_SESSION['user_id'], $score]);

echo json_encode(['ok' => true, 'score' => $score]);
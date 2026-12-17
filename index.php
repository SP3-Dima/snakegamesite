<?php
require 'php/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: php/login.php');
    exit;
}
?>
<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Каталог игр</title>
<link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="page">
    <div class="nav">
        Вы вошли как <b><?= htmlspecialchars($_SESSION['login']) ?></b> |
        <a href="php/logout.php">Выйти</a>
    </div>

    <h1>Каталог игр</h1>

    <div class="game-card">
        <h2><a href="php/game.php">Змейка</a></h2>
        <p>Классическая игра Змейка.</p>
    </div>
</div>
</body>
</html>
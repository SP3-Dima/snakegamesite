<?php
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$top = $pdo->query("
    SELECT u.login, MAX(s.score) AS best
    FROM scores s
    JOIN users u ON u.id = s.user_id
    GROUP BY s.user_id
    ORDER BY best DESC
    LIMIT 10
")->fetchAll();
?>
<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Змейка</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="page">
    <div class="nav">
        <a href="../index.php">← Каталог</a> |
        Вы вошли как <b><?= htmlspecialchars($_SESSION['login']) ?></b> |
        <a href="logout.php">Выйти</a>
    </div>

    <h1>Змейка</h1>
    <p>Управление: стрелки клавиатуры.</p>

    <canvas id="c" width="320" height="320"></canvas>
    <p><button id="restart">Начать заново</button></p>

    <h2>Таблица лидеров</h2>
    <table>
        <tr><th>#</th><th>Игрок</th><th>Счёт</th></tr>
        <?php if (!$top): ?>
            <tr><td colspan="3">Пока никто не играл</td></tr>
        <?php else: ?>
            <?php foreach ($top as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($row['login']) ?></td>
                    <td><?= (int)$row['best'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<script src="../js/snake.js"></script>
</body>
</html>
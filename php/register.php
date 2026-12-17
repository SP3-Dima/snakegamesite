<?php
require 'db.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['pass'] ?? '';

    if ($login === '' || $pass === '') {
        $err = 'Заполните все поля';
    } else {
        try {
            $st = $pdo->prepare("INSERT INTO users (login, pass) VALUES (?, ?)");
            $st->execute([$login, password_hash($pass, PASSWORD_DEFAULT)]);
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $err = 'Такой логин уже занят';
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Регистрация</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="page">
    <h1>Регистрация</h1>
    <?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
    <form method="post">
        <input name="login" placeholder="Логин"><br>
        <input name="pass" type="password" placeholder="Пароль"><br>
        <button>Зарегистрироваться</button>
    </form>
    <p><a href="login.php">Уже есть аккаунт? Войти</a></p>
</div>
</body>
</html>
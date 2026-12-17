<?php
require 'db.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['pass'] ?? '';

    $st = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $st->execute([$login]);
    $u = $st->fetch();

    if ($u && password_verify($pass, $u['pass'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['login']   = $u['login'];
        header('Location: ../index.php');
        exit;
    } else {
        $err = 'Неверный логин или пароль';
    }
}
?>
<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Вход</title>
<link rel="stylesheet" href="../css/style.css"></head>
<body>
<div class="page">
    <h1>Вход</h1>
    <?php if ($err): ?><p class="err"><?= htmlspecialchars($err) ?></p><?php endif; ?>
    <form method="post">
        <input name="login" placeholder="Логин"><br>
        <input name="pass" type="password" placeholder="Пароль"><br>
        <button>Войти</button>
    </form>
    <p><a href="register.php">Регистрация</a></p>
</div>
</body>
</html>
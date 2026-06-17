<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare('SELECT id, login, password_hash, full_name, role FROM workers WHERE login = ? LIMIT 1');
    $stmt->bind_param('s', $login);
    $stmt->execute();

    $worker = $stmt->get_result()->fetch_assoc();

    if ($worker && password_verify($password, $worker['password_hash'])) {
        $_SESSION['worker_id'] = $worker['id'];
        $_SESSION['worker_name'] = $worker['full_name'];
        $_SESSION['role'] = $worker['role'];

        header('Location: requests.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-card">
    <h1>Вход</h1>

    <?php if ($error): ?>
        <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Логин</label>
        <input type="text" name="login" required>

        <label>Пароль</label>
        <input type="password" name="password" required>

        <button type="submit">Войти</button>
    </form>
</div>

</body>
</html>
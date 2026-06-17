<?php
require_once 'config.php';
require_login();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $victim_full_name = trim($_POST['victim_full_name'] ?? '');
    $status = $_POST['status'] ?? 'не выполнена';
    $request_datetime = $_POST['request_datetime'] ?? '';

    if ($address === '' || $phone === '' || $victim_full_name === '' || $request_datetime === '') {
        $error = 'Заполните все поля';
    } elseif (!in_array($status, ['не выполнена', 'выполнена'], true)) {
        $error = 'Некорректное состояние заявки';
    } else {
        $operator_id = (int)$_SESSION['worker_id'];

        $stmt = $mysqli->prepare(
            'INSERT INTO requests (address, phone, victim_full_name, status, request_datetime, operator_id)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssssi', $address, $phone, $victim_full_name, $status, $request_datetime, $operator_id);
        $stmt->execute();

        $success = 'Заявка успешно зарегистрирована';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая заявка | Скорая помощь</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <section class="page-head">
            <h1>Регистрация заявки</h1>
            <p>Заполните данные пострадавшего и адрес вызова.</p>
        </section>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= e($success) ?></div>
        <?php endif; ?>

        <form class="form-card" method="post">
            <label>Полный адрес</label>
            <textarea name="address" placeholder="Город, улица, дом, квартира, подъезд" required></textarea>

            <label>Номер телефона</label>
            <input type="tel" name="phone" placeholder="+7..." required>

            <label>ФИО пострадавшего</label>
            <input type="text" name="victim_full_name" placeholder="Иванов Иван Иванович" required>

            <label>Состояние заявки</label>
            <select name="status">
                <option value="не выполнена">Не выполнена</option>
                <option value="выполнена">Выполнена</option>
            </select>

            <label>Дата и время заявки</label>
            <input type="datetime-local" name="request_datetime" required>

            <button type="submit">Сохранить заявку</button>
        </form>
    </main>
</body>
</html>

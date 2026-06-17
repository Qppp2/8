<?php
require_once 'config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = (int)$_POST['request_id'];
    $status = $_POST['status'];

    if ($_SESSION['role'] === 'operator') {
        if ($status === 'не выполнена' || $status === 'выполнена') {
            $stmt = $mysqli->prepare('UPDATE requests SET status = ? WHERE id = ?');
            $stmt->bind_param('si', $status, $request_id);
            $stmt->execute();
        }
    }

    header('Location: requests.php');
    exit;
}

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $like = '%' . $search . '%';

    $stmt = $mysqli->prepare(
        'SELECT r.*, w.full_name AS operator_name
         FROM requests r
         JOIN workers w ON r.operator_id = w.id
         WHERE r.victim_full_name LIKE ?
         ORDER BY r.request_datetime DESC'
    );

    $stmt->bind_param('s', $like);
} else {
    $stmt = $mysqli->prepare(
        'SELECT r.*, w.full_name AS operator_name
         FROM requests r
         JOIN workers w ON r.operator_id = w.id
         ORDER BY r.request_datetime DESC'
    );
}

$stmt->execute();
$requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все заявки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h1>Все заявки</h1>

    <form method="get" class="search-card">
        <input
            type="text"
            name="search"
            placeholder="Поиск по ФИО"
            value="<?= e($search) ?>"
        >

        <button type="submit">Найти</button>
    </form>

    <div class="table-card">
        <table>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Оператор</th>
                <th>Действие</th>
            </tr>

            <?php while ($row = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= e($row['victim_full_name']) ?></td>
                    <td><?= e($row['phone']) ?></td>
                    <td><?= e($row['address']) ?></td>
                    <td><?= e($row['status']) ?></td>
                    <td><?= e($row['request_datetime']) ?></td>
                    <td><?= e($row['operator_name']) ?></td>

                    <td>
                        <?php if ($_SESSION['role'] === 'operator'): ?>
                            <form method="post">
                                <input
                                    type="hidden"
                                    name="request_id"
                                    value="<?= (int)$row['id'] ?>"
                                >

                                <select name="status">
                                    <option
                                        value="не выполнена"
                                        <?= $row['status'] === 'не выполнена' ? 'selected' : '' ?>
                                    >
                                        Не выполнена
                                    </option>

                                    <option
                                        value="выполнена"
                                        <?= $row['status'] === 'выполнена' ? 'selected' : '' ?>
                                    >
                                        Выполнена
                                    </option>
                                </select>

                                <button type="submit">Сохранить</button>
                            </form>
                        <?php else: ?>
                            Нет доступа
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
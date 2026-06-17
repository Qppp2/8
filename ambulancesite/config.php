<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'ambulance_site';

try {
    $mysqli = new mysqli($host, $user, $password, $dbname);
    $mysqli->set_charset('utf8mb4');
} catch (Exception $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}

session_start();

function is_logged_in(): bool {
    return isset($_SESSION['worker_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>

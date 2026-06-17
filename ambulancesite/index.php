<?php
require_once 'config.php';

if (is_logged_in()) {
    header('Location: requests.php');
} else {
    header('Location: login.php');
}
exit;
?>

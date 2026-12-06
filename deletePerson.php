<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 1);
    if ($id >= 1 && $id <= count($_SESSION['persons'])) {
        unset($_SESSION['persons'][$id - 1]);
        $_SESSION['persons'] = array_values($_SESSION['persons']);
    }
}
header('Location: index.php');
exit;
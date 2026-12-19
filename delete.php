<?php
require_once __DIR__ . '/config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)$_POST['id'];
    $st = $db->prepare('DELETE FROM employees WHERE id=?'); $st->bind_param('i', $id); $st->execute();
}
header('Location: index.php');

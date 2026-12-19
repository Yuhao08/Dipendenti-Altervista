<?php
require_once __DIR__ . '/config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)$_POST['id'];
    if ($id !== (int)$_SESSION['uid']) {   // non ci si può eliminare da soli
        $st = $db->prepare('DELETE FROM users WHERE id=?'); $st->bind_param('i', $id); $st->execute();
    }
}
header('Location: users.php');

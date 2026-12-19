<?php
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/config.php';
require_login();
$keys = ['nome','cognome','email','telefono','codice_fiscale','reparto','stipendio'];
$d = array_fill_keys($keys, ''); $err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = array_map('trim', array_intersect_key($_POST, $d)) + $d;
    $d['codice_fiscale'] = strtoupper($d['codice_fiscale']);
    $err = validate_employee($d);
    if (!$err) {
        try {
            $st = $db->prepare('INSERT INTO employees (nome,cognome,email,telefono,codice_fiscale,reparto,stipendio) VALUES (?,?,?,?,?,?,?)');
            $st->bind_param('ssssssd', $d['nome'],$d['cognome'],$d['email'],$d['telefono'],$d['codice_fiscale'],$d['reparto'],$d['stipendio']);
            $st->execute();
            header('Location: index.php'); exit;
        } catch (mysqli_sql_exception $x) { $err['email'] = 'Email già presente.'; }
    }
}
$title = 'Nuovo dipendente';
require 'header.php'; require '_form.php'; require 'footer.php';

<?php
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/config.php';
require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $db->prepare('SELECT * FROM employees WHERE id=?'); $st->bind_param('i', $id); $st->execute();
$d = $st->get_result()->fetch_assoc();
if (!$d) { http_response_code(404); exit('Dipendente non trovato'); }
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['nome','cognome','email','telefono','codice_fiscale','reparto','stipendio'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    $d['codice_fiscale'] = strtoupper($d['codice_fiscale']);
    $err = validate_employee($d);
    if (!$err) {
        try {
            $st = $db->prepare('UPDATE employees SET nome=?,cognome=?,email=?,telefono=?,codice_fiscale=?,reparto=?,stipendio=? WHERE id=?');
            $st->bind_param('ssssssdi', $d['nome'],$d['cognome'],$d['email'],$d['telefono'],$d['codice_fiscale'],$d['reparto'],$d['stipendio'],$id);
            $st->execute();
            header('Location: index.php'); exit;
        } catch (mysqli_sql_exception $x) { $err['email'] = 'Email già presente.'; }
    }
}
$title = 'Modifica dipendente #' . $id;
require 'header.php'; ?>
<?php require '_form.php'; require 'footer.php';

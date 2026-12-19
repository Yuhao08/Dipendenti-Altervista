<?php
// Crea (senza id) o modifica (con ?id=) un utente.
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/config.php';
require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = ['username'=>'','email'=>'','password'=>''];
if ($id) {
    $st = $db->prepare('SELECT username, email FROM users WHERE id=?'); $st->bind_param('i', $id); $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if (!$row) { http_response_code(404); exit('Utente non trovato'); }
    $d = $row + ['password'=>''];
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = array_map('trim', array_intersect_key($_POST, $d));
    $err = validate_user($d, !$id);
    if (!$err) {
        try {
            if ($id) {
                if ($d['password'] !== '') {
                    $h = password_hash($d['password'], PASSWORD_DEFAULT);
                    $st = $db->prepare('UPDATE users SET username=?, email=?, password_hash=? WHERE id=?');
                    $st->bind_param('sssi', $d['username'], $d['email'], $h, $id);
                } else {
                    $st = $db->prepare('UPDATE users SET username=?, email=? WHERE id=?');
                    $st->bind_param('ssi', $d['username'], $d['email'], $id);
                }
            } else {
                $h = password_hash($d['password'], PASSWORD_DEFAULT);
                $st = $db->prepare('INSERT INTO users (username,email,password_hash) VALUES (?,?,?)');
                $st->bind_param('sss', $d['username'], $d['email'], $h);
            }
            $st->execute();
            header('Location: users.php'); exit;
        } catch (mysqli_sql_exception $x) { $err['username'] = 'Username o email già in uso.'; }
    }
}
require 'header.php'; ?>
<h2><?= $id ? 'Modifica utente' : 'Nuovo utente' ?></h2>
<form method="post" class="col-md-5" novalidate>
  <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $id ?>">
  <?php foreach (['username'=>'Username','email'=>'Email','password'=>$id?'Nuova password (vuoto = invariata)':'Password'] as $f=>$l): ?>
  <div class="mb-3">
    <label class="form-label"><?= $l ?></label>
    <input name="<?= $f ?>" type="<?= $f==='password'?'password':'text' ?>" class="form-control <?= isset($err[$f])?'is-invalid':'' ?>" value="<?= $f==='password'?'':e($d[$f]) ?>">
    <div class="invalid-feedback"><?= e($err[$f] ?? '') ?></div>
  </div>
  <?php endforeach; ?>
  <button class="btn btn-primary">Salva</button> <a href="users.php" class="btn btn-secondary">Annulla</a>
</form>
<?php require 'footer.php';

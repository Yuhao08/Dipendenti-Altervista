<?php
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/header.php';
$err = []; $d = ['username'=>'','email'=>'','password'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = array_map('trim', array_intersect_key($_POST, $d));
    $err = validate_user($d, true);
    if (!$err) {
        $st = $db->prepare('SELECT id FROM users WHERE username=? OR email=?');
        $st->bind_param('ss', $d['username'], $d['email']); $st->execute();
        if ($st->get_result()->num_rows) $err['username'] = 'Username o email già registrati.';
    }
    if (!$err) {
        $hash = password_hash($d['password'], PASSWORD_DEFAULT);   // password NON in chiaro
        $st = $db->prepare('INSERT INTO users (username,email,password_hash) VALUES (?,?,?)');
        $st->bind_param('sss', $d['username'], $d['email'], $hash); $st->execute();
        header('Location: login.php?ok=1'); exit;
    }
}
?>
<h2>Registrazione</h2>
<form method="post" class="col-md-5" novalidate>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <?php foreach (['username'=>'Username','email'=>'Email','password'=>'Password'] as $f=>$l): ?>
  <div class="mb-3">
    <label class="form-label"><?= $l ?></label>
    <input name="<?= $f ?>" type="<?= $f==='password'?'password':'text' ?>" class="form-control <?= isset($err[$f])?'is-invalid':'' ?>" value="<?= $f==='password'?'':e($d[$f]) ?>">
    <div class="invalid-feedback"><?= e($err[$f] ?? '') ?></div>
  </div>
  <?php endforeach; ?>
  <button class="btn btn-primary">Registrati</button>
</form>
<?php require 'footer.php';

<?php
require_once __DIR__ . '/config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $db->prepare('SELECT id, username, password_hash FROM users WHERE username=?');
    $st->bind_param('s', $_POST['username']); $st->execute();
    $u = $st->get_result()->fetch_assoc();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id']; $_SESSION['username'] = $u['username'];
        header('Location: index.php'); exit;
    }
    $msg = 'Credenziali non valide.';
}
require 'header.php';
?>
<h2>Accedi</h2>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Registrazione completata, accedi.</div><?php endif; ?>
<?php if ($msg): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
<form method="post" class="col-md-5">
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
  <button class="btn btn-primary">Accedi</button>
</form>
<?php require 'footer.php';

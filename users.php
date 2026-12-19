<?php
require_once __DIR__ . '/config.php';
require_login();
$rows = $db->query('SELECT id, username, email, created_at FROM users ORDER BY username');
require 'header.php'; ?>
<div class="d-flex justify-content-between mb-3"><h2>Utenti registrati</h2><a href="user_form.php" class="btn btn-success">+ Nuovo utente</a></div>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Username</th><th>Email</th><th>Creato il</th><th></th></tr></thead>
  <tbody>
  <?php while ($u = $rows->fetch_assoc()): ?>
  <tr>
    <td><?= $u['id'] ?></td><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['created_at']) ?></td>
    <td class="text-nowrap">
      <a class="btn btn-sm btn-outline-primary" href="user_form.php?id=<?= $u['id'] ?>">Modifica</a>
      <?php if ($u['id'] != $_SESSION['uid']): ?>
      <form method="post" action="user_delete.php" class="d-inline" onsubmit="return confirm('Eliminare l\'utente?')">
        <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <button class="btn btn-sm btn-outline-danger">Elimina</button>
      </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require 'footer.php';

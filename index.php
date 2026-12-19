<?php
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/header.php';

$perPage = 20;
$q   = trim($_GET['q'] ?? '');
$rep = $_GET['reparto'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$like = '%' . $q . '%';

// Totale per la paginazione
$where = "(nome LIKE ? OR cognome LIKE ? OR email LIKE ? OR codice_fiscale LIKE ?) AND (? = '' OR reparto = ?)";
$st = $db->prepare("SELECT COUNT(*) FROM employees WHERE $where");
$st->bind_param('ssssss', $like, $like, $like, $like, $rep, $rep);
$st->execute();
$total = (int)$st->get_result()->fetch_row()[0];
$pages = max(1, (int)ceil($total / $perPage));
$page  = min($page, $pages);
$offset = ($page - 1) * $perPage;

$st = $db->prepare("SELECT * FROM employees WHERE $where ORDER BY cognome, nome LIMIT ? OFFSET ?");
$st->bind_param('ssssssii', $like, $like, $like, $like, $rep, $rep, $perPage, $offset);
$st->execute();
$rows = $st->get_result();

function link_page($p) { $a = $_GET; $a['page'] = $p; return '?' . http_build_query($a); }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="mb-0">Elenco dipendenti <small class="text-muted fs-6">(<?= $total ?> risultati)</small></h2>
  <?php if (logged()): ?><a href="create.php" class="btn btn-success">+ Nuovo dipendente</a><?php endif; ?>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-md-5"><input name="q" class="form-control" placeholder="Cerca nome, cognome, email, codice fiscale" value="<?= e($q) ?>"></div>
  <div class="col-md-3">
    <select name="reparto" class="form-select">
      <option value="">Tutti i reparti</option>
      <?php foreach (REPARTI as $r): ?><option <?= $rep===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto"><button class="btn btn-primary">Filtra</button> <a href="index.php" class="btn btn-outline-secondary">Reset</a></div>
</form>

<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>#</th><th>Nome</th><th>Cognome</th><th>Email</th><th>Reparto</th><th>Stipendio</th><th></th></tr></thead>
  <tbody>
  <?php while ($r = $rows->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td><td><?= e($r['nome']) ?></td><td><?= e($r['cognome']) ?></td>
      <td><?= e($r['email']) ?></td><td><?= e($r['reparto']) ?></td>
      <td>€ <?= number_format($r['stipendio'], 2, ',', '.') ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-info" href="read.php?id=<?= $r['id'] ?>">Vedi</a>
        <?php if (logged()): ?>
        <a class="btn btn-sm btn-outline-primary" href="update.php?id=<?= $r['id'] ?>">Modifica</a>
        <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Eliminare il dipendente?')">
          <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger">Elimina</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  <?php if (!$total): ?><tr><td colspan="7" class="text-center text-muted">Nessun risultato.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>

<nav><ul class="pagination flex-wrap">
  <li class="page-item <?= $page<=1?'disabled':'' ?>"><a class="page-link" href="<?= link_page($page-1) ?>">«</a></li>
  <?php
  $from = max(1, $page - 3); $to = min($pages, $page + 3);
  if ($from > 1) echo '<li class="page-item"><a class="page-link" href="'.link_page(1).'">1</a></li><li class="page-item disabled"><span class="page-link">…</span></li>';
  for ($i = $from; $i <= $to; $i++)
      echo '<li class="page-item '.($i==$page?'active':'').'"><a class="page-link" href="'.link_page($i).'">'.$i.'</a></li>';
  if ($to < $pages) echo '<li class="page-item disabled"><span class="page-link">…</span></li><li class="page-item"><a class="page-link" href="'.link_page($pages).'">'.$pages.'</a></li>';
  ?>
  <li class="page-item <?= $page>=$pages?'disabled':'' ?>"><a class="page-link" href="<?= link_page($page+1) ?>">»</a></li>
</ul></nav>
<?php require 'footer.php';

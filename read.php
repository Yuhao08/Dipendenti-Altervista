<?php
require_once __DIR__ . '/config.php';
$id = (int)($_GET['id'] ?? 0);
$st = $db->prepare('SELECT * FROM employees WHERE id=?'); $st->bind_param('i', $id); $st->execute();
$r = $st->get_result()->fetch_assoc();
if (!$r) { http_response_code(404); exit('Dipendente non trovato'); }
require 'header.php'; ?>
<h2><?= e($r['nome'].' '.$r['cognome']) ?></h2>
<table class="table col-md-6" style="max-width:600px">
  <?php foreach (['email'=>'Email','telefono'=>'Telefono','codice_fiscale'=>'Codice fiscale','reparto'=>'Reparto','stipendio'=>'Stipendio'] as $k=>$l): ?>
  <tr><th><?= $l ?></th><td><?= e($r[$k]) ?></td></tr>
  <?php endforeach; ?>
</table>
<a href="index.php" class="btn btn-secondary">Indietro</a>
<?php require 'footer.php';

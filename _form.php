<?php /* Form condiviso da create.php e update.php. Variabili: $d, $err, $title */ ?>
<h2><?= e($title) ?></h2>
<form method="post" class="col-md-7" novalidate>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <?php
  $fields = ['nome'=>'Nome','cognome'=>'Cognome','email'=>'Email','telefono'=>'Telefono','codice_fiscale'=>'Codice fiscale','stipendio'=>'Stipendio (€)'];
  foreach ($fields as $f => $l): ?>
  <div class="mb-3">
    <label class="form-label"><?= $l ?></label>
    <input name="<?= $f ?>" class="form-control <?= isset($err[$f])?'is-invalid':'' ?>" value="<?= e($d[$f]) ?>">
    <div class="invalid-feedback"><?= e($err[$f] ?? '') ?></div>
  </div>
  <?php endforeach; ?>
  <div class="mb-3">
    <label class="form-label">Reparto</label>
    <select name="reparto" class="form-select <?= isset($err['reparto'])?'is-invalid':'' ?>">
      <option value="">-- scegli --</option>
      <?php foreach (REPARTI as $r): ?><option <?= $d['reparto']===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= e($err['reparto'] ?? '') ?></div>
  </div>
  <button class="btn btn-primary">Salva</button>
  <a href="index.php" class="btn btn-secondary">Annulla</a>
</form>

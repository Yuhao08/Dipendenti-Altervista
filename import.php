<?php
// Genera e importa automaticamente N dipendenti casuali (solo utenti autenticati).
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/config.php';
require_login();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $n = max(1, min(5000, (int)($_POST['n'] ?? 1000)));
    $nomi = ['Marco','Luca','Giulia','Francesca','Alessandro','Chiara','Matteo','Sara','Andrea','Elena','Davide','Martina','Simone','Valentina','Federico','Laura','Stefano','Paola','Giorgio','Anna'];
    $cognomi = ['Rossi','Bianchi','Ferrari','Russo','Romano','Colombo','Ricci','Marino','Greco','Bruno','Gallo','Conti','De Luca','Costa','Giordano','Mancini','Rizzo','Lombardi','Moretti','Barbieri'];
    $mesi = 'ABCDEHLMPRST'; $L = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $rnd = fn($s, $k) => implode('', array_map(fn() => $s[random_int(0, strlen($s)-1)], range(1, $k)));
    $base = (int)$db->query('SELECT COALESCE(MAX(id),0) FROM employees')->fetch_row()[0];
    $st = $db->prepare('INSERT INTO employees (nome,cognome,email,telefono,codice_fiscale,reparto,stipendio) VALUES (?,?,?,?,?,?,?)');
    $db->begin_transaction();
    for ($i = 1; $i <= $n; $i++) {
        $nome = $nomi[array_rand($nomi)]; $cog = $cognomi[array_rand($cognomi)];
        $email = strtolower(str_replace(' ', '', $nome.'.'.$cog)).($base+$i).'@example.com';
        $tel = '+39 3'.str_pad((string)random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
        $cf = $rnd($L,6).sprintf('%02d', random_int(50,99)).$mesi[random_int(0,11)].sprintf('%02d', random_int(1,28)).$rnd($L,1).sprintf('%03d', random_int(0,999)).$rnd($L,1);
        $rep = REPARTI[array_rand(REPARTI)];
        $sal = random_int(120000, 450000) / 100;
        $st->bind_param('ssssssd', $nome, $cog, $email, $tel, $cf, $rep, $sal);
        $st->execute();
    }
    $db->commit();
    $msg = "Importati $n dipendenti.";
}
require 'header.php'; ?>
<h2>Importazione automatica</h2>
<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?> <a href="index.php">Vai all'elenco</a></div><?php endif; ?>
<form method="post" class="col-md-4">
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <label class="form-label">Quanti record generare (max 5000)</label>
  <input name="n" type="number" min="1" max="5000" value="1000" class="form-control mb-3">
  <button class="btn btn-warning">Genera e importa</button>
</form>
<?php require 'footer.php';

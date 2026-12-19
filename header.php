<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gestione Dipendenti</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Dipendenti</a>
    <div class="navbar-nav ms-auto">
      <?php if (logged()): ?>
        <a class="nav-link" href="import.php">Importa dati</a>
        <a class="nav-link" href="users.php">Utenti</a>
        <span class="navbar-text mx-2">👤 <?= e($_SESSION['username']) ?></span>
        <a class="nav-link" href="logout.php">Esci</a>
      <?php else: ?>
        <a class="nav-link" href="login.php">Accedi</a>
        <a class="nav-link" href="register.php">Registrati</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container">

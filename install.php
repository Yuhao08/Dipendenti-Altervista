<?php
// Eseguire UNA volta, poi CANCELLARE questo file dal server.
require_once __DIR__ . '/config.php';
$db->query("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$db->query("CREATE TABLE IF NOT EXISTS employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  cognome VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  telefono VARCHAR(20) NOT NULL,
  codice_fiscale CHAR(16) NOT NULL,
  reparto VARCHAR(30) NOT NULL,
  stipendio DECIMAL(8,2) NOT NULL,
  INDEX (cognome), INDEX (reparto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
echo 'Tabelle create. Ora <b>cancella install.php</b> e vai a <a href="register.php">register.php</a>.';

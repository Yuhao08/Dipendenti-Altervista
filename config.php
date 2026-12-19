<?php
// === MODIFICA QUESTI VALORI CON QUELLI DEL TUO DATABASE ALTERVISTA ===
define('DB_HOST', 'localhost');
define('DB_USER', 'informaticina');       // di solito = nome del sito
define('DB_PASS', '');               // password MySQL
define('DB_NAME', 'my_informaticina');    // di solito my_nomesito
// =====================================================================

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$db->set_charset('utf8mb4');
session_start();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function logged() { return isset($_SESSION['uid']); }
function require_login() {
    if (!logged()) { header('Location: login.php'); exit; }
}
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Token non valido');
    }
}

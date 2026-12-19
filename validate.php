<?php
// Controllo input tramite espressioni regolari
const RX_NOME     = '/^[\p{L}][\p{L}\' -]{1,49}$/u';          // lettere, apostrofo, spazio, trattino
const RX_EMAIL    = '/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i';
const RX_TELEFONO = '/^\+?[0-9]{2,4}[ ]?[0-9]{6,10}$/';        // es. +39 3331234567
const RX_CF       = '/^[A-Z]{6}[0-9]{2}[ABCDEHLMPRST][0-9]{2}[A-Z][0-9]{3}[A-Z]$/i';
const RX_STIPENDIO= '/^[0-9]{3,6}(\.[0-9]{1,2})?$/';
const RX_USERNAME = '/^[A-Za-z0-9_]{3,20}$/';
const RX_PASSWORD = '/^(?=.*[A-Za-z])(?=.*\d).{8,64}$/';       // 8+ caratteri, almeno una lettera e un numero

const REPARTI = ['Amministrazione','Commerciale','IT','Produzione','Logistica','Risorse Umane'];

function validate_employee(array $d): array {
    $err = [];
    if (!preg_match(RX_NOME, $d['nome'] ?? ''))         $err['nome'] = 'Nome non valido (2-50 lettere).';
    if (!preg_match(RX_NOME, $d['cognome'] ?? ''))      $err['cognome'] = 'Cognome non valido (2-50 lettere).';
    if (!preg_match(RX_EMAIL, $d['email'] ?? ''))       $err['email'] = 'Email non valida.';
    if (!preg_match(RX_TELEFONO, $d['telefono'] ?? '')) $err['telefono'] = 'Telefono non valido (es. +39 3331234567).';
    if (!preg_match(RX_CF, $d['codice_fiscale'] ?? '')) $err['codice_fiscale'] = 'Codice fiscale non valido (16 caratteri).';
    if (!in_array($d['reparto'] ?? '', REPARTI, true))  $err['reparto'] = 'Reparto non valido.';
    if (!preg_match(RX_STIPENDIO, $d['stipendio'] ?? '')) $err['stipendio'] = 'Stipendio non valido (es. 1850.50).';
    return $err;
}

function validate_user(array $d, bool $passwordRequired): array {
    $err = [];
    if (!preg_match(RX_USERNAME, $d['username'] ?? '')) $err['username'] = 'Username: 3-20 caratteri tra lettere, numeri e _.';
    if (!preg_match(RX_EMAIL, $d['email'] ?? ''))       $err['email'] = 'Email non valida.';
    $pw = $d['password'] ?? '';
    if ($passwordRequired || $pw !== '') {
        if (!preg_match(RX_PASSWORD, $pw)) $err['password'] = 'Password: minimo 8 caratteri, con almeno una lettera e un numero.';
    }
    return $err;
}

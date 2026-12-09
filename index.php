<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$edificio = trim((string) ($_GET['edificio'] ?? ''));
$aula     = trim((string) ($_GET['aula'] ?? ''));

if ($edificio !== '' && $aula !== '') {
    $_SESSION['qr_edificio'] = $edificio;
    $_SESSION['qr_aula']     = $aula;
}

header('Location: ./Frontend/View/login.php');
exit;
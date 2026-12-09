<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$edificio = trim((string) ($_GET['edificio'] ?? ''));
$aula     = trim((string) ($_GET['aula'] ?? ''));

if ($edificio !== '' && $aula !== '') {
    $_SESSION['edificio'] = $edificio;
    $_SESSION['aula']     = $aula;
}

header('Location: ./Frontend/View/login.php');
exit;
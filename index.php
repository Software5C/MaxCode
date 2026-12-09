<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$edificio = trim((string) ($_GET['edificio'] ?? ''));
$aula     = trim((string) ($_GET['aula'] ?? ''));

if ($edificio !== '' && $aula !== '') {
    $_SESSION['edificio'] = $edificio;
    $_SESSION['aula']     = $aula;
    $_SESSION["idUsuario"] = 10;
    $_SESSION['nombre'] = 'Banda Medina Andrei Sebastian';
    $_SESSION['rol'] = 'Estudiante';
    header('Location: ./Frontend/View/reportar_falla.php');
}else{
    header('Location: ./Frontend/View/login.php');
}


exit;
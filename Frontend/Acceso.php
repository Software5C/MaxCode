<?php
require_once __DIR__ . '/../Backend/Model/Usuario.php';

session_start();

$Correo = $_POST["correo"];
$Contrasena = $_POST["password"];

try {
    $AccesoUsuarios = new Usuario();
    $AccesoUsuarios->iniciarSesion($Correo, $Contrasena);
    $data = $AccesoUsuarios->returnData();
    if($data['idUsuario']>0){
        $_SESSION["idUsuario"] = $data['idUsuario'];
        $_SESSION["nombre"] = $data['nombre'];
        $_SESSION["idRol"] = $data['idRol'];
        header('Location: ./View/index.php');
    }else{
        $_SESSION["idUsuario"] = null;
        $_SESSION["nombre"] = null;
        $_SESSION["idRol"] = null;
        echo "<h1>No se encontro el usuario. Por favor asegurate de ingresar correctamente los datos o de crear un usuario</h1>";
    }

    

}
catch (Exception $e)
{
    $_SESSION["idUsuario"] = null;
    $_SESSION["nombre"] = null;
    $_SESSION["idRol"] = null;
    echo "<h1>Ha ocurrido un error al acceder al Sistema. Favor de reportarlo al encargado del mismo.</h1>";
}

?>
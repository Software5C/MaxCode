<?php
require_once __DIR__ . '/../Model/AsignacionTicket.php';
require_once __DIR__ . '/../Model/Rol.php';
require_once __DIR__ . '/../Model/ServicioNotificacion.php';
require_once __DIR__ . '/../Model/Ticket.php';
require_once __DIR__ . '/../Model/Ubicacion.php';
require_once __DIR__ . '/../Model/Usuario.php';

class BackController {
    public $objAsignacionTicket;
    public $objRol;
    public $objServicioNotificacion;
    public $objTicket;
    public $objUbicacion;
    public $objUsuario;

    public function validarUsuario($correo, $password){
        try {
            $this->objUsuario = new Usuario();
            $this->objUsuario->iniciarSesion($correo, $password);
            
            return true;
        }
        catch (Exception $e)
        {
            $this->objUsuario = null;
            echo $e;
        }
    }

    public function instanciarRolUsuario($idRol){
        $this->objRol = new Rol($idRol);
    }

    public function obtenerUsuario(){
        return $this->objUsuario->returnData();
    }

    public function obtenerRol(){
        return $this->objRol->returnData();
    }
}
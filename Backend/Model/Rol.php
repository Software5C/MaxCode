<?php
require_once __DIR__ . '/../config/conexion.php';

class Rol{
    private $idRol, $nombreRol;
    private $conexion; // para la db

    function __construct($idRol) { 
        $this->conexion = new conexion();
        $this->idRol = $idRol;
        $this->asignarNombre();
    }


    function obtenerPermisos() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }

    public function returnData() { 
        return [
            'idRol' => $this->idRol,
            'nombreRol' => $this->nombreRol,
        ]; 
    }


    function asignarNombre(){
        try {
            $this->conexion->query = "SELECT R.nombre_rol
                FROM public.rol AS R
                WHERE R.id_rol = '{$this->idRol}'";

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            if (count($filas) > 0) {
                foreach ($filas as $row) {
                    $this->nombreRol = $row["nombre_rol"];
                }
            }
        }
        catch (Exception $x) {
            throw $x;
        }
    }

}
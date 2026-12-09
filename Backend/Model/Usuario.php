<?php
require_once __DIR__ . '/../config/conexion.php';

class Usuario{
    private $idUsuario, $nombre, $correo, $contrasenaHash, $fechaCambioPass, $idRol;
    private $conexion; // para la db

    function __construct() { 
        $this->conexion = new conexion();
    }

    public function returnData() { 
        return [
            'idUsuario' => $this->idUsuario,
            'nombre' => $this->nombre,
            'correo' => $this->correo,
            'contrasenaHash' => $this->contrasenaHash,
            'fechaCambioPass' => $this->fechaCambioPass,
            'idRol' => $this->idRol
        ]; 
    }


    function iniciarSesion($correo, $contrasena) {
        try {
            $this->conexion->query = "SELECT U.id_usuario, U.nombre, U.correo, U.password_hash, U.ultimo_cambio_password, U.id_rol
                FROM public.usuario AS U
                WHERE U.correo = '{$correo}'
                AND U.password_hash = '{$contrasena}'";

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            if (count($filas) > 0) {
                foreach ($filas as $row) {
                    $this->idUsuario = $row["id_usuario"];
                    $this->nombre = $row["nombre"];
                    $this->correo = $row["correo"];
                    $this->contrasenaHash = $row["password_hash"];
                    $this->fechaCambioPass = $row["ultimo_cambio_password"];
                    $this->idRol = $row["id_rol"];
                }
                return true;
            }

            return false;
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function rotarContrasena() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function generarTicket() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    public function obtenerNombresUsuarios(){
        try {
            $this->conexion->query = "SELECT id_usuario, nombre
                FROM public.usuario";

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            $nombreUsuarios = [];

            foreach ($filas as $fila) {
                if (!isset($fila['id_usuario'])) {
                    continue;
                }

                $id_usuario = (int) $fila['id_usuario'];
                $nombreUsuarios[$id_usuario] = [ 
                    'nombre' => $fila['nombre'] ?? '',
                ];
            }

            return $nombreUsuarios;
        } catch (Exception $x) {
            throw $x;
        }
    }


    public function obtenerTecnicos(){
        try {
            $this->conexion->query = "SELECT id_usuario, nombre
                FROM public.usuario WHERE id_rol = 7"; // el 7 es de los tecnicos

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            $nombreUsuarios = [];

            foreach ($filas as $fila) {
                if (!isset($fila['id_usuario'])) {
                    continue;
                }

                $id_usuario = (int) $fila['id_usuario'];
                $nombreUsuarios[$id_usuario] = [ 
                    'id_usuario' => $fila['id_usuario'] ?? '',
                    'nombre' => $fila['nombre'] ?? '',
                ];
            }

            return $nombreUsuarios;
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerNombrePorId($idUsuario){
        try {
            $this->conexion->query = "SELECT nombre AS nombre
                FROM public.usuario WHERE id_usuario = '{$idUsuario}'";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (string)$fila['nombre'] : '';
        }
        catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerCorreoPorId($idUsuario){
        try {
            $this->conexion->query = "SELECT correo AS correo
                FROM public.usuario WHERE id_usuario = '{$idUsuario}'";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (string)$fila['correo'] : '';
        }
        catch (Exception $x) {
            throw $x;
        }
    }

}
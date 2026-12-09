<?php
require_once __DIR__ . '/./ConfigBD.php';

class conexion
{
    private $conectorBD;
    private $conexion;
    public $query;

    public function __construct()
    {
        $this->conectorBD = new ConfigBD();
        $this->conexion = $this->conectorBD->getConexion();
    }

    public function realizarInsert($secuencia = null)
    {
        try {
            $stmt = $this->conexion->query($this->query);
            if ($stmt) {
                $id = ($secuencia !== null)
                    ? $this->conexion->lastInsertId($secuencia)
                    : $this->conexion->lastInsertId();

                return $id !== false ? $id : 1;
            }
            return 0;
        } catch (PDOException $e) {
            throw new Exception("Error en realizarInsert (PostgreSQL): " . $e->getMessage(), 0, $e);
        }
    }

    public function realizarOperacion()
    {
        try {
            $stmt = $this->conexion->query($this->query);
            return $stmt ? 1 : 0;
        } catch (PDOException $e) {
            throw new Exception("Error en realizarOperacion (PostgreSQL): " . $e->getMessage(), 0, $e);
        }
    }

    public function consultarDatos()
    {
        try {
            return $this->conexion->query($this->query);
        } catch (PDOException $e) {
            throw new Exception("Error en consultarDatos (PostgreSQL): " . $e->getMessage(), 0, $e);
        }
    }

    // Helper opcional por si quieres exponer el objeto PDO directamente
    public function getPDO()
    {
        return $this->conexion;
    }
}
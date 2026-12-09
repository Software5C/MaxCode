<?php
class Ubicacion{
    private $idUbicacion, $edificio, $aula, $qrUrl;
    private $conexion; // para la db

    public function __construct($data = []) {
        $this->conexion = new conexion();
        $this->edificio = trim($data['edificio'] ?? '');
        $this->aula = trim($data['aula'] ?? '');
        $this->qrUrl = 'maxcode.itesi.mx/qr/' . $this->aula;
    }


    function obtenerPorQR() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function consultarHistorial() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    public function obtenerId($dataUbicacion, $intento = 1)
    {
        try {
            $edificioEsc = str_replace("'", "''", $this->edificio);
            $edificioEsc = "Edificio ".$edificioEsc;
            $aulaEsc = str_replace("'", "''", $this->aula);
            $qrEsc = str_replace("'", "''", $this->qrUrl);

            $this->conexion->query = "SELECT id_ubicacion
                FROM public.ubicacion
                WHERE edificio = '{$edificioEsc}'
                  AND aula = '{$aulaEsc}'
                LIMIT 1";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            if (isset($fila) && (int)$fila['id_ubicacion'] > 0) {
                $this->idUbicacion = (int) $fila['id_ubicacion'];
                return $this->idUbicacion;
            }

            if ($intento > 2) {
                throw new Exception("No se pudo obtener ni crear el id_ubicacion para {$this->edificio} - {$this->aula}.");
            }

            $qrEsc = 'maxcode.itesi.mx/qr/'.$aulaEsc;

            $this->conexion->query = "INSERT INTO public.ubicacion (edificio, aula, qr_url)
                VALUES ('{$edificioEsc}', '{$aulaEsc}', '{$qrEsc}')";

            $this->conexion->realizarOperacion();

            $this->obtenerId($dataUbicacion, $intento + 1);
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerDatosUbicacion() {
        try {
            $this->conexion->query = "SELECT id_ubicacion, edificio, aula
                FROM public.ubicacion
                ORDER BY id_ubicacion ASC";

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            $ubicaciones = [];

            foreach ($filas as $fila) {
                if (!isset($fila['id_ubicacion'])) {
                    continue;
                }

                $idUbicacion = (int) $fila['id_ubicacion'];
                $ubicaciones[$idUbicacion] = [
                    'edificio' => $fila['edificio'] ?? '',
                    'aula'     => $fila['aula'] ?? ''
                ];
            }

            return $ubicaciones;
        } catch (Exception $x) {
            throw $x;
        }
    }

}
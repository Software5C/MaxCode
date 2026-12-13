<?php
class Ubicacion{
    private $idUbicacion, $edificio, $aula, $qrUrl;
    private $conexion; // para la db

    public function __construct($data = [], $dataQR = []) {
        $this->conexion = new conexion();
        $this->edificio = trim($data['edificio'] ?? '');
        $this->aula = trim($data['aula'] ?? '');
        $ed = $dataQR['edificio'] ?? '';
        $au = $dataQR['aula'] ?? '';
        $this->qrUrl = 'https://maxcode-plataforma-web-de-gestion-de.onrender.com/?edificio=' . $ed . '&aula=' . $au;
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


    public function obtenerId($dataUbicacion = [], $intento = 1)
{
    try {
        $edRaw = trim($dataUbicacion['edificio'] ?? $this->edificio ?? '');
        $auRaw = trim($dataUbicacion['aula'] ?? $this->aula ?? '');

        $edificioEsc = str_replace("'", "''", $edRaw);
        if ($edificioEsc !== '' && !str_starts_with($edificioEsc, 'Edificio ')) {
            $edificioEsc = 'Edificio ' . $edificioEsc;
        }
        $aulaEsc = str_replace("'", "''", $auRaw);

        $this->conexion->query = "SELECT id_ubicacion
            FROM public.ubicacion
            WHERE edificio = '{$edificioEsc}'
              AND aula = '{$aulaEsc}'
            LIMIT 1";

        $resultado = $this->conexion->consultarDatos();
        $fila = $resultado ? $resultado->fetch() : false;

        if (is_array($fila) && isset($fila['id_ubicacion']) && (int)$fila['id_ubicacion'] > 0) {
            $this->idUbicacion = (int) $fila['id_ubicacion'];
            return $this->idUbicacion;
        }

        if ($intento > 2) {
            throw new Exception("No se pudo obtener ni crear el id_ubicacion para {$edRaw} - {$auRaw}.");
        }

        $qrEsc = str_replace("'", "''", $this->qrUrl);

        $this->conexion->query = "INSERT INTO public.ubicacion (edificio, aula, qr_url)
            VALUES ('{$edificioEsc}', '{$aulaEsc}', '{$qrEsc}')";

        $this->conexion->realizarOperacion();

        return $this->obtenerId($dataUbicacion, $intento + 1);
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
<?php
class Ticket{
    private $idTicket, $folio, $descripcionFalla, $evidenciaFoto, $prioridad, $fechaCreacion, $estado, $fechaActualizacion, $observaciones;
    private $idUsuario, $idUbicacion;
    private $conexion; // para la db

    function __construct() { 
        $this->conexion = new conexion();
    }


    function comprimirFoto() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function asignarPrioridad($data) {
        try {
            $prioridadEsc = str_replace("'", "''", $data['prioridad'] ?? 'Media');
            $folioEsc = str_replace("'", "''", $data['folio'] ?? '');
            $fecha = date('Y-m-d H:i:s');

            $this->conexion->query = "UPDATE public.ticket SET
                prioridad = '{$prioridadEsc}',
                fecha_actualizacion = '{$fecha}'
                WHERE folio = '{$folioEsc}'";

            $this->conexion->realizarOperacion();
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function actualizarEstado($data) {
        try {
            $id_ticket = $data['id_ticket'];
            $estado = $data['estado'];
            $observaciones = $data['observaciones'];
            $fecha = date('Y-m-d H:i:s');

            $this->conexion->query = "UPDATE public.ticket SET
                estado = '{$estado}',
                observaciones = '{$observaciones}',
                fecha_actualizacion = '{$fecha}'
                WHERE id_ticket = '{$id_ticket}'";

            $this->conexion->realizarOperacion();
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    function cerrarOrden() {
        try {
            
        }
        catch (Exception $x) {
            throw $x;
        }
    }


    public function instanciarTicket($dataTicket, $dataForanea){
        try {
            $this->folio = $dataTicket['folio'];
            $this->descripcionFalla = $dataTicket['tipo_mobiliario'];
            $this->evidenciaFoto = $dataTicket['rutaEvidencia'];
            $this->prioridad = $dataTicket['prioridad'];
            $this->estado = $dataTicket['estado'];
            $this->fechaCreacion = $dataTicket['fecha_reporte'];
            $this->fechaActualizacion = null;
            $this->observaciones = $dataTicket['descripcion'];

            $this->idUsuario = $dataForanea['idUsuario'];
            $this->idUbicacion = $dataForanea['idUbicacion'];

            $this->conexion->query = "INSERT INTO public.ticket 
            (folio, descripcion_falla, evidencia_foto, prioridad, estado, fecha_creacion, 
            fecha_actualizacion, observaciones, id_usuario, id_ubicacion)
            VALUES (
                '{$this->folio}',
                '{$this->descripcionFalla}',
                '{$this->evidenciaFoto}',
                '{$this->prioridad}',
                '{$this->estado}',
                '{$this->fechaCreacion}',
                NULL,
                '{$this->observaciones}',
                '{$this->idUsuario}',
                '{$this->idUbicacion}'
            )";

            $resultado = $this->conexion->consultarDatos();

            $this->idTicket = $this->obtenerIdPorFolio($this->folio);

            return $resultado !== false;

        }
        catch (Exception $x) {
            throw $x;
        }
    }

    function obtenerIdPorFolio($folio){
        try {
            $this->conexion->query = "SELECT id_ticket AS id
                FROM public.ticket WHERE folio = '{$folio}'";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (int)$fila['id'] : 0;
        }
        catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerTicketsTodos($idUsuario){
        try {
            if (isset($idUsuario) && $idUsuario > 0){
                $this->conexion->query = "SELECT *
                FROM public.ticket WHERE id_usuario = '{$idUsuario}' ORDER BY id_ticket ASC";
            }
            else{
                $this->conexion->query = "SELECT *
                FROM public.ticket ORDER BY id_ticket ASC";
            }
            

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            if (count($filas) > 0) {
                return $filas;
            }

            return [];
        }
        catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerTicketsEstadoTerminado($estado, $idTecnico)
    {
        try {
            $operador = ($estado) ? '=' : '<>';

            if (isset($idTecnico) && $idTecnico > 0) {
                $this->conexion->query = "SELECT DISTINCT t.*
                    FROM public.ticket t
                    INNER JOIN public.asignacion_ticket a
                        ON t.id_ticket = a.id_ticket
                    WHERE t.estado {$operador} 'Terminado'
                    AND a.id_usuario = {$idTecnico}
                    ORDER BY t.id_ticket ASC";
            } else {
                $this->conexion->query = "SELECT *
                    FROM public.ticket
                    WHERE estado {$operador} 'Terminado'
                    ORDER BY id_ticket ASC";
            }

            $resultado = $this->conexion->consultarDatos();
            $filas = $resultado ? $resultado->fetchAll() : [];

            return $filas;
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function cantidadTotalTickets(){
        try {
            $this->conexion->query = "SELECT COUNT(*) AS total
                FROM public.ticket";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (int)$fila['total'] : 0;
        }
        catch (Exception $x) {
            throw $x;
        }
    }

}
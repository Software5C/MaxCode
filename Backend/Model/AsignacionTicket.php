<?php
class AsignacionTicket
{
    private $idAsignacion, $idTicket, $idTecnico, $fechaAsignacion;
    private $conexion;

    public function __construct()
    {
        $this->conexion = new conexion();
    }

    public function asignarTecnico($data)
    {
        try {
            $this->idTicket = (int) ($data['id_ticket'] ?? 0);
            $this->idTecnico = (int) ($data['tecnicoId'] ?? 0);
            $this->fechaAsignacion = date('Y-m-d H:i:s');

            $prioridadEsc = str_replace("'", "''", $data['prioridad'] ?? 'Media');
            $folioEsc = str_replace("'", "''", $data['folio'] ?? '');

            $this->conexion->query = "UPDATE public.ticket SET
                prioridad = '{$prioridadEsc}' WHERE folio = '{$folioEsc}'";

            $this->conexion->realizarOperacion();

            $this->conexion->query = "SELECT id_asignacion
                FROM public.asignacion_ticket
                WHERE id_ticket = '{$this->idTicket}'
                LIMIT 1";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            if ($fila && (int) ($fila['id_asignacion'] ?? 0) > 0) {
                $this->reasignarTecnico((int) $fila['id_asignacion']);
            } else {
                $this->conexion->query = "INSERT INTO public.asignacion_ticket (id_ticket, id_usuario, fecha_asignacion)
                    VALUES ('{$this->idTicket}', '{$this->idTecnico}', '{$this->fechaAsignacion}')";
                $this->conexion->realizarOperacion();
            }

            $this->idAsignacion = $this->obtenerIdPorTicketYUsuario();
            return $this->idAsignacion;
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function reasignarTecnico($id_asignacion)
    {
        try {
            $idAsig = (int) $id_asignacion;
            $this->conexion->query = "UPDATE public.asignacion_ticket SET
                id_usuario = '{$this->idTecnico}',
                fecha_asignacion = '{$this->fechaAsignacion}'
                WHERE id_asignacion = '{$idAsig}'";

            $this->conexion->realizarOperacion();
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerIdPorTicketYUsuario()
    {
        try {
            $this->conexion->query = "SELECT id_asignacion as id
                FROM public.asignacion_ticket 
                WHERE id_ticket = '{$this->idTicket}' AND id_usuario = '{$this->idTecnico}'";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (int) $fila['id'] : 0;
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function obtenerTecnicoPorTicket($idTicket)
    {
        try {
            $this->conexion->query = "SELECT id_usuario as id
                FROM public.asignacion_ticket 
                WHERE id_ticket = '{$idTicket}'";

            $resultado = $this->conexion->consultarDatos();
            $fila = $resultado ? $resultado->fetch() : false;

            return $fila ? (int) $fila['id'] : 0;
        } catch (Exception $x) {
            throw $x;
        }
    }
}
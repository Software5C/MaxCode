<?php
require_once __DIR__ . '/../Model/AsignacionTicket.php';
require_once __DIR__ . '/../Model/Rol.php';
require_once __DIR__ . '/../Model/ServicioNotificacion.php';
require_once __DIR__ . '/../Model/Ticket.php';
require_once __DIR__ . '/../Model/Ubicacion.php';
require_once __DIR__ . '/../Model/Usuario.php';
require_once __DIR__ . '/../Model/SupabaseStorage.php';

class BackController {
    public $objAsignacionTicket;
    public $objRol;
    public $objServicioNotificacion;
    public $objTicket;
    public $objUbicacion;
    public $objUsuario;
    public $objExtra;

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

    public function instanciarTicket($dataTicket, $dataForanea){
        if (!($this->objTicket instanceof Ticket)) {
            $this->objTicket = new Ticket();
        }
        $this->objTicket->instanciarTicket($dataTicket, $dataForanea);
    }

    public function instanciarUbicacion($data = [], $dataQR = []){
        $this->objUbicacion = new Ubicacion($data, $dataQR);
    }

    public function asignarTicket($data){
        // 'id_ticket' => trim($_POST['id_ticket']),
        //     'folio' => trim($_POST['folio'] ?? ''),
        //     'tecnicoId' => trim($_POST['tecnico_id'] ?? ''),
        //     'prioridad' => trim($_POST['prioridad'] ?? 'Media')
            
        if (!($this->objAsignacionTicket instanceof AsignacionTicket)) {
            $this->objAsignacionTicket = new AsignacionTicket();
        }
        $this->objAsignacionTicket->asignarTecnico($data);
        $this->objTicket = new Ticket();
        $this->objTicket->asignarPrioridad($data);

        if (!($this->objServicioNotificacion instanceof ServicioNotificacion)) {
            $this->objServicioNotificacion = new ServicioNotificacion();
        }

        $this->objUsuario = new Usuario();
        try {
            $nombre = $this->objUsuario->obtenerNombrePorId($data['id_usuario']);
            $correo = $this->objUsuario->obtenerCorreoPorId($data['id_usuario']);
            $this->objServicioNotificacion->enviarCorreoPrioridad([
                'correo'    => $correo,
                'nombre'    => $nombre,
                'folio'     => $data['folio'],
                'prioridad' => $data['prioridad'],
                'tecnico'   => $this->objUsuario->obtenerNombrePorId($data['tecnicoId']),
            ]);
        } catch (Exception $e) {
            error_log('Error al enviar correo de estado: ' . $e->getMessage());
        }
    }

    public function actualizarOrden($data){
        $this->objExtra = new Ticket();
        $this->objExtra->actualizarEstado($data);

        if (!($this->objServicioNotificacion instanceof ServicioNotificacion)) {
            $this->objServicioNotificacion = new ServicioNotificacion();
        }
        $this->objUsuario = new Usuario();
        try {
            $nombre = $this->objUsuario->obtenerNombrePorId($data['id_usuario']);
            $correo = $this->objUsuario->obtenerCorreoPorId($data['id_usuario']);
            $this->objServicioNotificacion->enviarCorreoEstado([
                'correo'        => $correo,
                'nombre'        => $nombre,
                'folio'         => $data['folio'],
                'estado'        => $data['estado'],
                'observaciones' => $data['observaciones'],
            ]);
        } catch (Exception $e) {
            error_log('Error al enviar correo de estado: ' . $e->getMessage());
        }
    }

    public function obtenerUsuario(){
        return $this->objUsuario->returnData();
    }

    public function obtenerRol(){
        return $this->objRol->returnData();
    }

    public function obtenerTotalTickets(){
        if (!($this->objTicket instanceof Ticket)) {
            $this->objTicket = new Ticket();
        }
        return $this->objTicket->cantidadTotalTickets();
    }

    public function obtenerTicketsTodos($idUsuario){
        // aprovechando pues de una vez voy declarando el objeto para los tickets
        $this->objTicket = new Ticket();
        return $this->objTicket->obtenerTicketsTodos($idUsuario);
    }

    public function obtenerTicketsEstadoTerminado($estado, $idUsuario){
        // aprovechando pues de una vez voy declarando el objeto para los tickets
        $this->objTicket = new Ticket();
        return $this->objTicket->obtenerTicketsEstadoTerminado($estado, $idUsuario);
    }

    public function obtenerDatosUbicacion(){
        $this->objExtra = new Ubicacion();
        return $this->objExtra->obtenerDatosUbicacion();
    }

    public function obtenerNombresUsuarios(){
        if (!($this->objUsuario instanceof Usuario)) {
            $this->objUsuario = new Usuario();
        }
        
        return $this->objUsuario->obtenerNombresUsuarios();
    }

    public function obtenerTecnicos(){
        $this->objUsuario = new Usuario();
        
        return $this->objUsuario->obtenerTecnicos();
    }

    public function obtenerTecnicoPorTicket($idTicket){
        if (!($this->objAsignacionTicket instanceof AsignacionTicket)) {
            $this->objAsignacionTicket = new AsignacionTicket();
        }
        
        return $this->objAsignacionTicket->obtenerTecnicoPorTicket($idTicket);
    }

    public function obtenerIdUbicacion($dataUbicacion){
        return $this->objUbicacion->obtenerId($dataUbicacion);
    }


    public function urlEvidencia($evidencia){
        $storage = new SupabaseStorage(
            'https://ycridjxdybxdmloefgse.supabase.co',
            'sb_publishable_Z0uWGIVpHbOzaBH9qw9QzA_DKRfWpsp',
            'evidencias'
        );

        return $urlEvidencia = $storage->subirEvidencia($evidencia);
    }
}
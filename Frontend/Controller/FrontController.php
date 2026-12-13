<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('America/Mexico_City');

require_once __DIR__ . '/../../Backend/Controller/BackController.php';

class FrontController
{
    public $objBackController;

    public function __construct()
    {
        $this->objBackController = new BackController();
    }
    
    public function procesarPeticion()
    {
        $accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

        switch ($accion) {
            case 'login':
                $this->login();
                break;
            case 'logout':
                $this->logout();
                break;
            case 'crear_ticket':
                $this->crearTicket();
                break;
            case 'asignar_ticket':
                $this->asignarTicket();
                break;
            case 'actualizar_orden':
                $this->actualizarOrden();
                break;
            default:
                header('Location: ../View/index.php');
                exit;
        }
    }
    

    private function login()
    {
        $correo = trim($_POST['correo'] ?? '');
        $contrasena = $_POST['password'] ?? '';

        if ($correo === '' || $contrasena === '') {
            $_SESSION['flash_error'] = 'Ingresa tu correo institucional y contraseña.';
            header('Location: ../View/login.php');
            exit;
        }

        if($this->objBackController->validarUsuario($correo, $contrasena)){
            $data = $this->objBackController->obtenerUsuario();
            if($data['idUsuario']>0){
                $this->objBackController->instanciarRolUsuario($data['idRol']);
                
                $_SESSION["idUsuario"] = $data['idUsuario'];
                $_SESSION["nombre"] = $data['nombre'];
                $_SESSION["rol"] = $this->objBackController->obtenerRol()['nombreRol'];
                header('Location: ../View/index.php');
            }else{
                $_SESSION["idUsuario"] = null;
                $_SESSION["nombre"] = null;
                $_SESSION["rol"] = null;
                $_SESSION['flash_error'] = 'No se encontro el usuario. Por favor asegurate de ingresar correctamente los datos o de crear un usuario';
                header('Location: ../View/login.php');
            }
        }
            
    }

    private function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ../View/login.php');
        exit;
    }

    private function crearTicket()
    {
        $edificio = trim($_POST['edificio'] ?? '');
        $aula = trim($_POST['aula'] ?? '');
        $mobiliario = trim($_POST['tipo_mobiliario'] ?? '');
        $prioridad = trim($_POST['prioridad'] ?? 'Media');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $urlEvidencia = $this->objBackController->urlEvidencia($_FILES['evidencia']) ?? '';

        if ($edificio === '' || $aula === '' || $mobiliario === '' || $descripcion === '') {
            $_SESSION['flash_error'] = 'Completa todos los campos obligatorios marcados con *.';
            header('Location: ../View/reportar_falla.php');
            exit;
        }

        $ticketsTotales = $this->objBackController->obtenerTotalTickets() + 1;
        $folioGenerado = 'MC-' . date('Y') . '-' . str_pad($ticketsTotales, 4, '0', STR_PAD_LEFT);

        // Guarda en sesión para visualizarlo al instante mientras se conecta a Supabase
        $dataTicket = [
            'folio' => $folioGenerado,
            'descripcion' => $descripcion,
            'tipo_mobiliario' => $mobiliario,
            'prioridad' => $prioridad,
            'estado' => 'No atendido',
            'fecha_reporte' => date('Y-m-d H:i:s'),
            'rutaEvidencia' => $urlEvidencia,
        ];

        $dataUbicacion = [
            'edificio' => $edificio,
            'aula' => $edificio."-".$aula
        ];

        $dataQR = [
            'edificio' => $edificio,
            'aula' => $aula
        ];

        $this->objBackController->instanciarUbicacion($dataUbicacion, $dataQR);

        $dataForaneas = [
            'idUsuario' => $_SESSION["idUsuario"],
            'idUbicacion' => $this->objBackController->obtenerIdUbicacion($dataUbicacion)
        ];

        $this->objBackController->instanciarTicket($dataTicket, $dataForaneas);
        

        $_SESSION['flash_exito'] = "Reporte registrado correctamente con el folio #{$folioGenerado}.";
        $_SESSION['edificio'] = '';
        $_SESSION['aula']     = '';
        header('Location: ../View/mis_tickets.php');
        exit;
    }

    private function asignarTicket()
    {
        $data = [
            'id_ticket' => trim($_POST['id_ticket']),
            'folio' => trim($_POST['folio'] ?? ''),
            'tecnicoId' => trim($_POST['tecnico_id'] ?? ''),
            'prioridad' => trim($_POST['prioridad'] ?? 'Media'),
            'id_usuario' => trim($_POST['id_usuario'] ?? ''),
        ];

        if ($data['tecnicoId'] === '') {
            $_SESSION['flash_error'] = "Selecciona un técnico antes de asignar el ticket #{$data['folio']}.";
            header('Location: ../View/panel_jefe.php');
            exit;
        }

        $this->objBackController->asignarTicket($data);

        $_SESSION['flash_exito'] = "Ticket #{$data['folio']} actualizado (Prioridad: {$data['prioridad']}) y asignado al técnico ID {$data['tecnicoId']}.";
        header('Location: ../View/panel_jefe.php');
        exit;
    }

    private function actualizarOrden()
    {   
        $data = [
            'id_ticket' => trim($_POST['id_ticket']),
            'id_usuario' => trim($_POST['id_usuario'] ?? ''),
            'estado' => trim($_POST['estado'] ?? 'En proceso'),
            'folio' => trim($_POST['folio'] ?? ''),
            'observaciones' => trim($_POST['observaciones'] ?? '')
        ];

        if ($data['id_ticket'] === '') {
            $_SESSION['flash_error'] = "Error al actualizar la orden #{$data['id_ticket']}.";
            header('Location: ../View/panel_jefe.php');
            exit;
        }

        $this->objBackController->actualizarOrden($data);

        $_SESSION['flash_exito'] = "Orden #{$data['id_ticket']} actualizada a estado \"{$data['estado']}\" ({$data['observaciones']}).";
        header('Location: ../View/panel_mantenimiento.php');
        exit;
    }

    public function obtenerTicketsTodos($idUsuario){
        return $this->objBackController->obtenerTicketsTodos($idUsuario);
    }

    public function obtenerTicketsEstadoTerminado($estado, $idUsuario){
        return $this->objBackController->obtenerTicketsEstadoTerminado($estado, $idUsuario);
    }

    public function obtenerDatosUbicacion(){
        return $this->objBackController->obtenerDatosUbicacion();
    }

    public function obtenerNombresUsuarios(){
        return $this->objBackController->obtenerNombresUsuarios();
    }

    public function obtenerTecnicos(){
        return $this->objBackController->obtenerTecnicos();
    }

    public function obtenerTecnicoPorTicket($idTicket){
        return $this->objBackController->obtenerTecnicoPorTicket($idTicket);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['accion'])) {
    $controller = new FrontController();
    $controller->procesarPeticion();
}
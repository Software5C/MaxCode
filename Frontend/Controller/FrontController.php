<?php
session_start();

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

        if ($edificio === '' || $aula === '' || $mobiliario === '' || $descripcion === '') {
            $_SESSION['flash_error'] = 'Completa todos los campos obligatorios marcados con *.';
            header('Location: ../View/reportar_falla.php');
            exit;
        }

        $folioGenerado = 'MC-' . date('Y') . '-' . str_pad((string)rand(42, 999), 4, '0', STR_PAD_LEFT);

        // Guarda en sesión para visualizarlo al instante mientras se conecta a Supabase
        $_SESSION['tickets_sesion'][] = [
            'id_ticket' => $folioGenerado,
            'edificio' => $edificio,
            'aula' => $aula,
            'tipo_mobiliario' => $mobiliario,
            'prioridad' => $prioridad,
            'estado' => 'No atendido',
            'fecha_reporte' => date('Y-m-d')
        ];

        $_SESSION['flash_exito'] = "Reporte registrado correctamente con el folio #{$folioGenerado}.";
        header('Location: ../View/mis_tickets.php');
        exit;
    }

    private function asignarTicket()
    {
        $idTicket = trim($_POST['id_ticket'] ?? '');
        $tecnicoId = trim($_POST['tecnico_id'] ?? '');
        $prioridad = trim($_POST['prioridad'] ?? 'Media');

        if ($tecnicoId === '') {
            $_SESSION['flash_error'] = "Selecciona un técnico antes de asignar el ticket #{$idTicket}.";
            header('Location: ../View/panel_jefe.php');
            exit;
        }

        $_SESSION['flash_exito'] = "Ticket #{$idTicket} actualizado (Prioridad: {$prioridad}) y asignado al técnico ID {$tecnicoId}.";
        header('Location: ../View/panel_jefe.php');
        exit;
    }

    private function actualizarOrden()
    {
        $idTicket = trim($_POST['id_ticket'] ?? '');
        $estado = trim($_POST['estado'] ?? 'En proceso');
        $observaciones = trim($_POST['observaciones'] ?? '');

        $_SESSION['flash_exito'] = "Orden #{$idTicket} actualizada a estado \"{$estado}\" ({$observaciones}).";
        header('Location: ../View/panel_mantenimiento.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['accion'])) {
    $controller = new FrontController();
    $controller->procesarPeticion();
}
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
        $rutaImagen = $this->guardarImagenSubida($_FILES['evidencia'] ?? []);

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
            'rutaEvidencia' => $rutaImagen,
        ];

        $dataUbicacion = [
            'edificio' => $edificio,
            'aula' => $edificio."-".$aula
        ];
        $this->objBackController->instanciarUbicacion($dataUbicacion);

        $dataForaneas = [
            'idUsuario' => $_SESSION["idUsuario"],
            'idUbicacion' => $this->objBackController->obtenerIdUbicacion()
        ];

        $this->objBackController->instanciarTicket($dataTicket, $dataForaneas);
        

        $_SESSION['flash_exito'] = "Reporte registrado correctamente con el folio #{$folioGenerado}.";
        header('Location: ../View/mis_tickets.php');
        exit;
    }

    private function asignarTicket()
    {
        $data = [
            'id_ticket' => trim($_POST['id_ticket']),
            'folio' => trim($_POST['folio'] ?? ''),
            'tecnicoId' => trim($_POST['tecnico_id'] ?? ''),
            'prioridad' => trim($_POST['prioridad'] ?? 'Media')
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
        $idTicket = trim($_POST['folio'] ?? '');
        $estado = trim($_POST['estado'] ?? 'En proceso');
        $observaciones = trim($_POST['observaciones'] ?? '');

        $_SESSION['flash_exito'] = "Orden #{$idTicket} actualizada a estado \"{$estado}\" ({$observaciones}).";
        header('Location: ../View/panel_mantenimiento.php');
        exit;
    }


    function guardarImagenSubida(array $archivo): ?string
    {
        if (!isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error al subir la imagen (código ' . $archivo['error'] . ').');
        }

        $maxBytes = 5 * 1024 * 1024; // 5 MB
        if ($archivo['size'] > $maxBytes) {
            throw new Exception('La imagen supera el tamaño máximo permitido de 5 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($archivo['tmp_name']);

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png'
        ];

        if (!isset($permitidos[$mime])) {
            throw new Exception('Formato de imagen no permitido. Usa JPG, PNG o WEBP.');
        }

        $ext = $permitidos[$mime];
        $nombreArchivo = uniqid('evidencia_', true) . '.' . $ext;

        // Carpeta física donde se guarda el archivo
        $carpetaDestino = __DIR__ . '/../resources/evidenciaTicket';
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0775, true);
        }

        $rutaFisica = $carpetaDestino . '/' . $nombreArchivo;
        if (!move_uploaded_file($archivo['tmp_name'], $rutaFisica)) {
            throw new Exception('No se pudo mover la imagen al directorio de destino.');
        }

        // Ruta relativa que se guardará en el campo de la tabla
        return '../resources/evidenciaTicket' . $nombreArchivo;
    }


    public function obtenerTicketsTodos($idUsuario){
        return $this->objBackController->obtenerTicketsTodos($idUsuario);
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
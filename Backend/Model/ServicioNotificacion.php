<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ajusta esta ruta según dónde pusiste la carpeta PHPMailer
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

class ServicioNotificacion
{
    private $servidorSMTP;
    private $puertoSMTP;
    private $cifradoSMTP;
    private $usuarioSMTP;
    private $contrasenaSMTP;
    private $remitenteCorreo;
    private $remitenteNombre;
    private $conexion;

    public function __construct( ) {
        $this->servidorSMTP    = 'smtp.gmail.com';
        $this->puertoSMTP      = 587;
        $this->cifradoSMTP     = 'tls';
        $this->usuarioSMTP     = 'serviciomantenimientomaxcode@gmail.com';
        $this->contrasenaSMTP  = 'kokj tcyi gkev ljhm';
        $this->remitenteCorreo = 'serviciomantenimientomaxcode@gmail.com';
        $this->remitenteNombre = 'Sistema de Mantenimiento';
        $this->conexion        = new conexion();
    }

    public function enviarCorreoEstado($datos)
    {
        try {
            $correoDestino = trim((string) ($datos['correo'] ?? ''));
            if ($correoDestino === '' || !filter_var($correoDestino, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Correo del destinatario no válido.');
            }

            $nombre        = htmlspecialchars((string) ($datos['nombre'] ?? 'Usuario'), ENT_QUOTES, 'UTF-8');
            $folio         = htmlspecialchars((string) ($datos['folio'] ?? ''), ENT_QUOTES, 'UTF-8');
            $estado        = htmlspecialchars((string) ($datos['estado'] ?? ''), ENT_QUOTES, 'UTF-8');
            $observaciones = nl2br(htmlspecialchars((string) ($datos['observaciones'] ?? 'Sin observaciones'), ENT_QUOTES, 'UTF-8'));

            $asunto = "Estado actualizado — Ticket #{$folio}";
            $cuerpo = "
                <p>Hola <strong>{$nombre}</strong>,</p>
                <p>El ticket <strong>#{$folio}</strong> ahora está en estado: <strong>{$estado}</strong>.</p>
                <p><strong>Observaciones:</strong><br>{$observaciones}</p>
            ";

            return $this->enviar($correoDestino, $nombre, $asunto, $cuerpo);
        } catch (Exception $x) {
            throw $x;
        }
    }

    public function enviarCorreoPrioridad($datos)
    {
        try {
            $correoDestino = trim((string) ($datos['correo'] ?? ''));
            if ($correoDestino === '' || !filter_var($correoDestino, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Correo del destinatario no válido.');
            }

            $nombre    = htmlspecialchars((string) ($datos['nombre'] ?? 'Usuario'), ENT_QUOTES, 'UTF-8');
            $folio     = htmlspecialchars((string) ($datos['folio'] ?? ''), ENT_QUOTES, 'UTF-8');
            $prioridad = htmlspecialchars((string) ($datos['prioridad'] ?? ''), ENT_QUOTES, 'UTF-8');
            $tecnico   = htmlspecialchars((string) ($datos['tecnico'] ?? 'Por asignar'), ENT_QUOTES, 'UTF-8');

            $asunto = "Prioridad / técnico — Ticket #{$folio}";
            $cuerpo = "
                <p>Hola <strong>{$nombre}</strong>,</p>
                <p>El ticket <strong>#{$folio}</strong> se actualizó:</p>
                <p><strong>Prioridad:</strong> {$prioridad}<br>
                <strong>Técnico asignado:</strong> {$tecnico}</p>
            ";

            return $this->enviar($correoDestino, $nombre, $asunto, $cuerpo);
        } catch (Exception $x) {
            throw $x;
        }
    }

    private function enviar($destinoCorreo, $destinoNombre, $asunto, $cuerpoHtml)
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $this->servidorSMTP;
        $mail->SMTPAuth   = true;
        $mail->Username   = $this->usuarioSMTP;
        $mail->Password   = $this->contrasenaSMTP;
        $mail->Port       = $this->puertoSMTP;
        $mail->SMTPSecure = ($this->cifradoSMTP === 'ssl')
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($this->remitenteCorreo, $this->remitenteNombre);
        $mail->addAddress($destinoCorreo, $destinoNombre);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpoHtml;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $cuerpoHtml));

        return $mail->send();
    }
}
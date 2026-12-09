<?php

class ServicioNotificacion
{
    private $apiKey;
    private $remitenteCorreo;
    private $remitenteNombre;
    private $conexion;

    public function __construct()
    {
        $this->apiKey          = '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';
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
        $payload = json_encode([
            'sender' => [
                'name'  => $this->remitenteNombre,
                'email' => $this->remitenteCorreo,
            ],
            'to' => [
                [
                    'email' => $destinoCorreo,
                    'name'  => $destinoNombre,
                ],
            ],
            'subject'     => $asunto,
            'htmlContent' => $cuerpoHtml,
        ]);

        if ($payload === false) {
            throw new Exception('No se pudo codificar el payload JSON para Brevo.');
        }

        $ch = curl_init('https://api.brevo.com/v3/smtp/email');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'accept: application/json',
                'api-key: ' . $this->apiKey,
                'content-type: application/json',
            ],
            CURLOPT_POSTFIELDS     => $payload,
        ]);

        $respuesta = curl_exec($ch);
        $errorCurl = curl_error($ch);
        $httpCode  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errorCurl !== '') {
            throw new Exception('Error cURL al enviar correo con Brevo: ' . $errorCurl);
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new Exception("Error API Brevo (HTTP {$httpCode}): {$respuesta}");
        }

        return true;
    }
}
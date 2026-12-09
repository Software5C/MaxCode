<?php

class SupabaseStorage
{
    private string $urlBase;
    private string $apiKey;
    private string $bucket;

    public function __construct(string $urlBase, string $apiKey, string $bucket = 'EVIDENCIAS')
    {
        $this->urlBase = rtrim($urlBase, '/');
        $this->apiKey  = $apiKey;
        $this->bucket  = $bucket;
    }

    public function subirEvidencia(array $archivo): ?string
    {
        if (!isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Error al recibir el archivo (código ' . $archivo['error'] . ').');
        }

        $maxBytes = 5 * 1024 * 1024; // 5 MB
        if (empty($archivo['size']) || (int) $archivo['size'] > $maxBytes) {
            throw new RuntimeException('La imagen supera el tamaño máximo de 5 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeReal = $finfo->file($archivo['tmp_name']);

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($permitidos[$mimeReal])) {
            throw new RuntimeException('Formato no permitido. Usa JPG, PNG o WEBP.');
        }

        $ext = $permitidos[$mimeReal];
        $nombreArchivo = 'ticket_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $rutaObjeto = 'evidencias/' . $nombreArchivo;

        $endpoint = $this->urlBase . '/storage/v1/object/'
            . rawurlencode($this->bucket) . '/'
            . str_replace('%2F', '/', rawurlencode($rutaObjeto));

        $contenido = file_get_contents($archivo['tmp_name']);
        if ($contenido === false) {
            throw new RuntimeException('No se pudo leer el archivo temporal.');
        }

        $contexto = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => implode("\r\n", [
                    'Authorization: Bearer ' . $this->apiKey,
                    'apikey: ' . $this->apiKey,
                    'Content-Type: ' . $mimeReal,
                    'Content-Length: ' . strlen($contenido),
                    'x-upsert: false',
                ]),
                'content'       => $contenido,
                'timeout'       => 30,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer'      => true,
                'verify_peer_name' => true,
            ],
        ]);

        $respuesta = @file_get_contents($endpoint, false, $contexto);
        if ($respuesta === false) {
            throw new RuntimeException('No se pudo conectar con Supabase Storage mediante HTTPS.');
        }

        $httpCode = 0;
        if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $coincidencia)) {
            $httpCode = (int) $coincidencia[1];
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new RuntimeException("Error al subir a Storage (HTTP {$httpCode}): {$respuesta}");
        }

        return $this->urlBase . '/storage/v1/object/public/' . $this->bucket . '/' . $rutaObjeto;
    }
}
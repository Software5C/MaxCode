<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nombre_usuario = $_SESSION['nombre'] ?? 'DOCENTE / ALUMNO ITESI';
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// Lectura directa de parámetros QR desde PHP (ej. reportar_falla.php?edificio=D&aula=D-201)
$qr_edificio = $_SESSION['edificio'] ?? '';
$qr_aula = $_SESSION['aula'] ?? '';
$edificios = ['A' => 'Edificio A', 'B' => 'Edificio B', 'C' => 'Edificio C', 'D' => 'Edificio D', 'E' => 'Edificio E', 'Sistemas' => 'Sistemas'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reportar Falla — Sistema de Mantenimiento</title>
  <link rel="icon" type="image/png" href="../resources/logo_equipo.png">
  <link rel="stylesheet" href="../public/css/itesi_styles.css">
</head>
<body>

  <header class="topbar">
    <div class="topbar-left">
      <a href="index.php">
        <span class="topbar-badge">← Menú</span>
        <img src="../resources/logo_equipo.png" alt="Logo del sistema" class="topbar-logo">
      </a>
    </div>
    <div class="topbar-center">Nuevo Reporte de Falla</div>
    <div class="topbar-right">
      <div class="user-meta">
        <span class="user-name"><?php echo htmlspecialchars($nombre_usuario); ?></span>
        <span class="user-role">SOLICITANTE</span>
      </div>
    </div>
  </header>

  <main class="container">
    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Datos de Ubicación y Desperfecto</div>
        <a href="mis_tickets.php" class="btn btn-outline btn-sm">Ver Mis Tickets</a>
      </div>

      <div class="panel-card-body">
        <form action="../Controller/FrontController.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="accion" value="crear_ticket">

          <div class="form-grid">
            <div class="form-group">
              <label for="edificio">Edificio *</label>
              <select id="edificio" name="edificio" class="form-control" required>
                <option value="">Selecciona un edificio...</option>
                <?php foreach ($edificios as $clave => $etiqueta): ?>
                  <option value="<?php echo htmlspecialchars($clave); ?>" <?php echo $qr_edificio === $clave ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($etiqueta); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="aula">Aula o Laboratorio *</label>
              <input type="number" id="aula" name="aula" class="form-control" placeholder="Ej. 201, 104, 101" value="<?php echo htmlspecialchars($qr_aula); ?>" min=1 max=210 required>
            </div>

            <div class="form-group">
              <label for="tipo_mobiliario">Tipo de Mobiliario / Instalación *</label>
              <select id="tipo_mobiliario" name="tipo_mobiliario" class="form-control" required>
                <option value="">Selecciona una categoría...</option>
                <option value="Pupitre / Silla">Pupitre / Silla</option>
                <option value="Pintarron">Pintarrón</option>
                <option value="Instalacion Electrica / Contactos">Instalación Eléctrica / Contactos</option>
                <option value="Proyector / Pantalla">Proyector / Pantalla</option>
                <option value="Aire Acondicionado / Ventilacion">Aire Acondicionado / Ventilación</option>
                <option value="Puerta / Ventana">Puerta / Ventana</option>
                <option value="Otro">Otro</option>
              </select>
            </div>

            <div class="form-group">
              <label for="prioridad">Nivel de Urgencia *</label>
              <select id="prioridad" name="prioridad" class="form-control" required>
                <option value="Media">Media (Afecta parcialmente la clase)</option>
                <option value="Alta">Alta (Riesgo eléctrico o impide clase)</option>
                <option value="Baja">Baja (Desgaste menor)</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="descripcion">Descripción detallada de la falla *</label>
            <textarea id="descripcion" name="descripcion" class="form-control" placeholder="Describe qué ocurre y cuántos elementos están dañados..." required></textarea>
          </div>

          <div class="form-group">
            <label for="evidencia">Evidencia Fotográfica (Opcional)</label>
            <input type="file" id="evidencia" name="evidencia" class="form-control" accept="image/jpeg,image/png,image/webp">
          </div>

          <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 10px;">
            <a href="index.php" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-accent">Enviar Reporte de Falla</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script>
    const inputEvidencia = document.getElementById('evidencia');
    const MAX_BYTES = 5 * 1024 * 1024; // 5 MB

    if (inputEvidencia) {
      inputEvidencia.addEventListener('change', function () {
        const archivo = this.files && this.files[0];
        if (!archivo) return;

        if (archivo.size > MAX_BYTES) {
          alert('La imagen supera el límite máximo permitido de 5 MB. Selecciona un archivo más ligero.');
          this.value = '';
        }
      });
    }
  </script>
</body>
</html>
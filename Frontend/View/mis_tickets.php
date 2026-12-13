<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$exito = $_SESSION['flash_exito'] ?? null;
$objFrontController = new FrontController();
unset($_SESSION['flash_exito']);

$consultaTickets = $objFrontController->obtenerTicketsTodos($_SESSION["idUsuario"]);
$ubicaciones = $objFrontController->obtenerDatosUbicacion();
if (count($consultaTickets) > 0) {
  foreach ($consultaTickets as $row) {
    $idUbi = (int) ($row['id_ubicacion'] ?? 0);
    $ubiData = $ubicaciones[$idUbi] ?? ['edificio' => '', 'aula' => ''];

    $base_tickets[] = [
      'folio'           => $row['folio'],
      'edificio'        => $ubiData['edificio'],
      'aula'            => $ubiData['aula'],
      'tipo_mobiliario' => $row['descripcion_falla'],
      'evidencia_foto'  => $row['evidencia_foto'],
      'prioridad'       => $row['prioridad'],
      'estado'          => $row['estado'],
      'fecha_reporte'   => $row['fecha_creacion'],
    ];
  }
} else {
  $base_tickets = [];
}

// Filtrado 100% PHP vía GET
$filtro_estado = trim($_GET['estado'] ?? '');
$filtro_texto = strtolower(trim($_GET['q'] ?? ''));

$tickets_filtrados = array_filter($base_tickets, function ($t) use ($filtro_estado, $filtro_texto) {
    $okEstado = ($filtro_estado === '') || (strcasecmp($t['estado'], $filtro_estado) === 0);
    $okTexto = ($filtro_texto === '') ||
        str_contains(strtolower($t['folio']), $filtro_texto) ||
        str_contains(strtolower($t['aula']), $filtro_texto) ||
        str_contains(strtolower($t['tipo_mobiliario']), $filtro_texto);
    return $okEstado && $okTexto;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Tickets — Sistema de Mantenimiento</title>
  <link rel="icon" type="image/png" href="../resources/logo_equipo.png">
  <link rel="stylesheet" href="../public/css/itesi_styles.css">
  <link rel="stylesheet" href="../public/css/evidenciaTickets.css">
</head>
<body>

  <header class="topbar">
    <div class="topbar-left">
      <a href="index.php">
        <span class="topbar-badge">← Menú</span>
        <img src="../resources/logo_equipo.png" alt="Logo del sistema" class="topbar-logo">
      </a>
    </div>
    <div class="topbar-center">Seguimiento de Mis Reportes</div>
    <div class="topbar-right">
      <a href="reportar_falla.php" class="btn btn-accent btn-sm">+ Nuevo Reporte</a>
    </div>
  </header>

  <main class="container">
    <?php if ($exito): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
    <?php endif; ?>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Filtrar Mis Solicitudes</div>
      </div>
      <div class="panel-card-body">
        <form method="GET" action="mis_tickets.php" class="form-grid">
          <div class="form-group" style="margin-bottom: 0;">
            <label for="estado">Estado del Ticket</label>
            <select id="estado" name="estado" class="form-control">
              <option value="">Todos los estados</option>
              <option value="No atendido" <?php echo $filtro_estado === 'No atendido' ? 'selected' : ''; ?>>No atendido</option>
              <option value="En proceso" <?php echo $filtro_estado === 'En proceso' ? 'selected' : ''; ?>>En proceso</option>
              <option value="Terminado" <?php echo $filtro_estado === 'Terminado' ? 'selected' : ''; ?>>Terminado</option>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="q">Buscar por Folio, Aula o Mobiliario</label>
            <input type="text" id="q" name="q" class="form-control" placeholder="Ej. MC-2026, D-104..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
          </div>

          <div class="form-group" style="margin-bottom: 0; flex-direction: row; gap: 8px;">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="mis_tickets.php" class="btn btn-outline">Limpiar</a>
          </div>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Tickets Registrados</div>
        <span class="badge badge-en-proceso"><?php echo count($tickets_filtrados); ?> mostrados</span>
      </div>
      <div class="panel-card-body" style="padding: 0;">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Edificio</th>
                <th>Aula</th>
                <th>Mobiliario</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Fecha Reporte</th>
                <th>Evidencia</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($tickets_filtrados)): ?>
                <tr><td colspan="7">No se encontraron tickets con esos filtros.</td></tr>
              <?php else: ?>
                <?php foreach ($tickets_filtrados as $t):
                  $prioClass = 'badge-' . strtolower($t['prioridad']);
                  $estClass = 'badge-' . strtolower(str_replace(' ', '-', $t['estado']));
                ?>
                  <tr>
                    <td><strong>#<?php echo htmlspecialchars($t['folio']); ?></strong></td>
                    <td><?php echo htmlspecialchars($t['edificio']); ?></td>
                    <td><?php echo htmlspecialchars($t['aula']); ?></td>
                    <td><?php echo htmlspecialchars($t['tipo_mobiliario']); ?></td>
                    <td><span class="badge <?php echo $prioClass; ?>"><?php echo htmlspecialchars($t['prioridad']); ?></span></td>
                    <td><span class="badge <?php echo $estClass; ?>"><?php echo htmlspecialchars($t['estado']); ?></span></td>
                    <td><?php echo htmlspecialchars($t['fecha_reporte']); ?></td>
                    <?php if ($t['evidencia_foto'] != '') { ?>
                    <td>
                      <button
                        type="button"
                        class="btn btn-mint btn-ver-evidencia"
                        data-evidencia="<?php echo htmlspecialchars($t['evidencia_foto'], ENT_QUOTES, 'UTF-8'); ?>"
                      >Ver</button>
                    </td>
                    <?php } ?>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <!-- Cuadro en primer plano para mostrar la evidencia -->
  <div id="visorEvidencia" class="visor-evidencia" aria-hidden="true">
    <div class="visor-evidencia-cuadro">
      <button type="button" id="btnCerrarEvidencia" class="visor-evidencia-cerrar">Cerrar</button>
      <img id="imgEvidenciaVisor" class="visor-evidencia-img" src="" alt="Evidencia del ticket">
    </div>
  </div>

  <script>
    const visorEvidencia = document.getElementById('visorEvidencia');
    const imgEvidenciaVisor = document.getElementById('imgEvidenciaVisor');
    const btnCerrarEvidencia = document.getElementById('btnCerrarEvidencia');

    function abrirVisorEvidencia(boton) {
      const urlEvidencia = boton.dataset.evidencia || '';
      imgEvidenciaVisor.src = urlEvidencia;
      imgEvidenciaVisor.alt = 'Evidencia del ticket';

      visorEvidencia.classList.add('activo');
      visorEvidencia.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }

    function cerrarVisorEvidencia() {
      visorEvidencia.classList.remove('activo');
      visorEvidencia.setAttribute('aria-hidden', 'true');
      imgEvidenciaVisor.src = ''
      document.body.style.overflow = '';
    }

    document.querySelectorAll('.btn-ver-evidencia').forEach((boton) => {
      boton.addEventListener('click', () => abrirVisorEvidencia(boton));
    });

    btnCerrarEvidencia.addEventListener('click', cerrarVisorEvidencia);

    // Opcional: cerrar también si se da clic en el fondo oscuro fuera del cuadro
    visorEvidencia.addEventListener('click', (evento) => {
      if (evento.target === visorEvidencia) {
        cerrarVisorEvidencia();
      }
    });
  </script>

</body>
</html>
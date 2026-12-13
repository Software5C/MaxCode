<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$exito = $_SESSION['flash_exito'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_exito'], $_SESSION['flash_error']);

$objFrontController = new FrontController();
$consultaTickets = $objFrontController->obtenerTicketsEstadoTerminado(false, null);
$consultaUbicaciones = $objFrontController->obtenerDatosUbicacion();
$consultaUsuarios = $objFrontController->obtenerNombresUsuarios();
$consultaTecnicos = $objFrontController->obtenerTecnicos();

if (count($consultaTickets) > 0) {
  foreach ($consultaTickets as $row) {
    $idUbi = (int) ($row['id_ubicacion'] ?? 0);
    $ubiData = $consultaUbicaciones[$idUbi] ?? ['edificio' => '', 'aula' => ''];
    
    $idUsu = (int) ($row['id_usuario'] ?? 0);
    $usuData = $consultaUsuarios[$idUsu] ?? ['nombre' => ''];
    

    $tickets_plantel[] = [
      'id_ticket'       => $row['id_ticket'],
      'id_usuario'      => $row['id_usuario'],
      'folio'           => $row['folio'],
      'edificio'        => $ubiData['edificio'],
      'aula'            => $ubiData['aula'],
      'tipo_mobiliario' => $row['descripcion_falla'],
      'solicitante'     => $usuData['nombre'],
      'prioridad'       => $row['prioridad'],
      'estado'          => $row['estado'],
      'tecnico_id'       => $objFrontController->obtenerTecnicoPorTicket($row['id_ticket']),
      'evidencia_foto'  => $row['evidencia_foto']
    ];
  }
} else {
  $tickets_plantel = [];
}


$total = count($tickets_plantel);
$pendientes = count(array_filter($tickets_plantel, fn($t) => $t['estado'] === 'No atendido'));
$proceso = count(array_filter($tickets_plantel, fn($t) => $t['estado'] === 'En proceso'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Jefe de Mantenimiento — Sistema de Mantenimiento</title>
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
    <div class="topbar-center">Jefatura de Mantenimiento</div>
    <div class="topbar-right">
      <a href="historial.php" class="btn btn-outline btn-sm">Historial</a>
    </div>
  </header>

  <main class="container">
    <?php if ($exito): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-value"><?php echo $total; ?></div>
        <div class="kpi-label">Total de Tickets</div>
      </div>
      <div class="kpi-card kpi-pending">
        <div class="kpi-value"><?php echo $pendientes; ?></div>
        <div class="kpi-label">No Atendidos</div>
      </div>
      <div class="kpi-card kpi-process">
        <div class="kpi-value"><?php echo $proceso; ?></div>
        <div class="kpi-label">En Proceso</div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Asignación de Órdenes de Servicio</div>
      </div>
      <div class="panel-card-body" style="padding: 0;">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Ubicación</th>
                <th>Mobiliario</th>
                <th>Solicitante</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Técnico Asignado</th>
                <th>Evidencia</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($tickets_plantel as $t):
                $estClass = 'badge-' . strtolower(str_replace(' ', '-', $t['estado']));
              ?>
                <tr>
                  <form action="../Controller/FrontController.php" method="POST">
                    <input type="hidden" name="accion" value="asignar_ticket">
                    <input type="hidden" name="id_ticket" value="<?php echo htmlspecialchars($t['id_ticket']); ?>">
                    <input type="hidden" name="folio" value="<?php echo htmlspecialchars($t['folio']); ?>">

                    <td><strong>#<?php echo htmlspecialchars($t['folio']); ?></strong></td>
                    <td><?php echo htmlspecialchars($t['edificio'] . ' - ' . $t['aula']); ?></td>
                    <td><?php echo htmlspecialchars($t['tipo_mobiliario']); ?></td>
                    <td><?php echo htmlspecialchars($t['solicitante']); ?></td>
                    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($t['id_usuario']); ?>">
                    <td>
                      <select name="prioridad" class="form-control" style="padding: 6px 8px;">
                        <option value="Alta" <?php echo $t['prioridad'] === 'Alta' ? 'selected' : ''; ?>>Alta</option>
                        <option value="Media" <?php echo $t['prioridad'] === 'Media' ? 'selected' : ''; ?>>Media</option>
                        <option value="Baja" <?php echo $t['prioridad'] === 'Baja' ? 'selected' : ''; ?>>Baja</option>
                      </select>
                    </td>
                    <td><span class="badge <?php echo $estClass; ?>"><?php echo htmlspecialchars($t['estado']); ?></span></td>
                    <td>
                      <select name="tecnico_id" class="form-control" style="padding: 6px 8px;">
                        <option value="">-- Seleccionar técnico --</option>
                        <?php foreach ($consultaTecnicos as $tec): ?>
                          <option value="<?php echo $tec['id_usuario']; ?>" <?php echo (string)$t['tecnico_id'] == (string)$tec['id_usuario'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($tec['nombre']); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </td>
                    <td>
                      <?php if ($t['evidencia_foto'] != '') { ?>
                      <button
                        type="button"
                        class="btn btn-mint btn-ver-evidencia"
                        data-evidencia="<?php echo htmlspecialchars($t['evidencia_foto'], ENT_QUOTES, 'UTF-8'); ?>"
                      >Ver</button>
                      <?php } ?>
                    </td>
                    <td>
                      <button type="submit" class="btn btn-primary btn-sm">Asignar</button>
                    </td>
                  </form>
                </tr>
              <?php endforeach; ?>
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
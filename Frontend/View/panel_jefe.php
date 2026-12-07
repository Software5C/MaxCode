<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$exito = $_SESSION['flash_exito'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_exito'], $_SESSION['flash_error']);

$objFrontController = new FrontController();
$consultaTickets = $objFrontController->obtenerTicketsTodos(null);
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
      'folio'           => $row['folio'],
      'edificio'        => $ubiData['edificio'],
      'aula'            => $ubiData['aula'],
      'tipo_mobiliario' => $row['descripcion_falla'],
      'solicitante'     => $usuData['nombre'],
      'prioridad'       => $row['prioridad'],
      'estado'          => $row['estado'],
      'tecnico_id'       => $objFrontController->obtenerTecnicoPorTicket($row['id_ticket'])
    ];
  }
} else {
  $tickets_plantel = [];
}


$total = count($tickets_plantel);
$pendientes = count(array_filter($tickets_plantel, fn($t) => $t['estado'] === 'No atendido'));
$proceso = count(array_filter($tickets_plantel, fn($t) => $t['estado'] === 'En proceso'));
$terminados = count(array_filter($tickets_plantel, fn($t) => $t['estado'] === 'Terminado'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Jefe de Mantenimiento — Sistema de Mantenimiento | ITESI</title>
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
      <div class="kpi-card kpi-done">
        <div class="kpi-value"><?php echo $terminados; ?></div>
        <div class="kpi-label">Terminados</div>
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

</body>
</html>
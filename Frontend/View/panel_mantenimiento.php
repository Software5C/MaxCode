<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$exito = $_SESSION['flash_exito'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_exito'], $_SESSION['flash_error']);

  $objFrontController = new FrontController();
  $consultaTickets = $objFrontController->obtenerTicketsEstadoTerminado(false);
  $consultaUbicaciones = $objFrontController->obtenerDatosUbicacion();

  if (count($consultaTickets) > 0) {
    foreach ($consultaTickets as $row) {
      $idUbi = (int) ($row['id_ubicacion'] ?? 0);
      $ubiData = $consultaUbicaciones[$idUbi] ?? ['edificio' => '', 'aula' => ''];

      $ordenes_asignadas[] = [
        'id_ticket'       => $row['id_ticket'],
        'folio'           => $row['folio'],
        'edificio'        => $ubiData['edificio'],
        'aula'            => $ubiData['aula'],
        'tipo_mobiliario' => $row['descripcion_falla'],
        'prioridad'       => $row['prioridad'],
        'estado'          => $row['estado'],
        'observaciones'    => $row['observaciones']
      ];
    }
  } else {
    $ordenes_asignadas = [];
  }


?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Técnico — Sistema de Mantenimiento | ITESI</title>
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
    <div class="topbar-center">Órdenes Asignadas — Técnico</div>
    <div class="topbar-right">
      <a href="historial.php" class="btn btn-outline btn-sm">Bitácora</a>
    </div>
  </header>

  <main class="container">
    <?php if ($exito): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($exito); ?></div>
    <?php endif; ?>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Mis Órdenes de Mantenimiento</div>
      </div>
      <div class="panel-card-body" style="padding: 0;">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Folio</th>
                <th>Ubicación</th>
                <th>Mobiliario</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Observaciones de Reparación</th>
                <th>Acción</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ordenes_asignadas as $o):
                $prioClass = 'badge-' . strtolower($o['prioridad']);
              ?>
                <tr>
                  <form action="../Controller/FrontController.php" method="POST">
                    <input type="hidden" name="accion" value="actualizar_orden">
                    <input type="hidden" name="id_ticket" value="<?php echo htmlspecialchars($o['id_ticket']); ?>">

                    <td><strong>#<?php echo htmlspecialchars($o['folio']); ?></strong></td>
                    <td><?php echo htmlspecialchars($o['edificio'] . ' - ' . $o['aula']); ?></td>
                    <td><?php echo htmlspecialchars($o['tipo_mobiliario']); ?></td>
                    <td><span class="badge <?php echo $prioClass; ?>"><?php echo htmlspecialchars($o['prioridad']); ?></span></td>
                    <td>
                      <select name="estado" class="form-control" style="padding: 6px 8px;">
                        <option value="No atendido" <?php echo $o['estado'] === 'No atendido' ? 'selected' : ''; ?>>No atendido</option>
                        <option value="En proceso" <?php echo $o['estado'] === 'En proceso' ? 'selected' : ''; ?>>En proceso</option>
                        <option value="Terminado" <?php echo $o['estado'] === 'Terminado' ? 'selected' : ''; ?>>Terminado</option>
                      </select>
                    </td>
                    <td>
                      <input type="text" name="observaciones" class="form-control" style="padding: 6px 8px;"
                             placeholder="Trabajo realizado / refacciones..."
                             value="<?php echo htmlspecialchars($o['observaciones']); ?>">
                    </td>
                    <td>
                      <button type="submit" class="btn btn-mint btn-sm">Guardar</button>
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
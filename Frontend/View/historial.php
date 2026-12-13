<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$objFrontController = new FrontController();
$consultaTickets = $objFrontController->obtenerTicketsEstadoTerminado(true, null);
$consultaUbicaciones = $objFrontController->obtenerDatosUbicacion();
$consultaTecnicos = $objFrontController->obtenerTecnicos();


if (count($consultaTickets) > 0) {
  foreach ($consultaTickets as $row) {
    $idUbi = (int) ($row['id_ubicacion'] ?? 0);
    $ubiData = $consultaUbicaciones[$idUbi] ?? ['edificio' => '', 'aula' => ''];
    $idTecnico = (int) ($objFrontController->obtenerTecnicoPorTicket($row['id_ticket']) ?? 0);
    $nombreTecnico = $consultaTecnicos[$idTecnico]['nombre'] ?? 'Sin asignar';

    $historial_tickets[] = [
      //'id_ticket'       => $row['id_ticket'],
      'folio'           => $row['folio'],
      'edificio'        => $ubiData['edificio'],
      'aula'            => $ubiData['aula'],
      'tipo_mobiliario' => $row['descripcion_falla'],
      'tecnico'         => $nombreTecnico,
      'fecha_cierre'       => $row['fecha_actualizacion'],
      'observaciones'    => $row['observaciones']
    ];
  }
} else {
  $historial_tickets = [];
}

// Filtrado 100% PHP vía GET
$f_edificio = trim($_GET['edificio'] ?? '');
$f_aula = strtolower(trim($_GET['aula'] ?? ''));
$f_inicio = trim($_GET['fecha_inicio'] ?? '');
$f_fin = trim($_GET['fecha_fin'] ?? '');

$historial_filtrado = array_filter($historial_tickets, function ($h) use ($f_edificio, $f_aula, $f_inicio, $f_fin) {
    $okEd = ($f_edificio === '') || ($h['edificio'] === $f_edificio);
    $okAula = ($f_aula === '') || str_contains(strtolower($h['aula']), $f_aula);
    $okIni = ($f_inicio === '') || ($h['fecha_cierre'] >= $f_inicio);
    $okFin = ($f_fin === '') || ($h['fecha_cierre'] <= $f_fin);
    return $okEd && $okAula && $okIni && $okFin;
});

$edificios = ['A' => 'Edificio A', 'B' => 'Edificio B', 'C' => 'Edificio C', 'D' => 'Edificio D', 'E' => 'Edificio E', 'Sistemas' => 'Sistemas'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historial de Mantenimiento — Sistema de Mantenimiento</title>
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
    <div class="topbar-center">Historial de Mantenimiento</div>
    <div class="topbar-right">
      <a href="panel_jefe.php" class="btn btn-outline btn-sm">Panel Jefe</a>
    </div>
  </header>

  <main class="container">

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Filtrar Historial de Fallas Atendidas</div>
      </div>
      <div class="panel-card-body">
        <form action="historial.php" method="GET" class="form-grid">
          <div class="form-group" style="margin-bottom: 0;">
            <label for="f_edificio">Edificio</label>
            <select id="f_edificio" name="edificio" class="form-control">
              <option value="">Todos los edificios</option>
              <?php foreach ($edificios as $clave => $etiqueta): ?>
                <option value="<?php echo htmlspecialchars($clave); ?>" <?php echo $f_edificio === $clave ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($etiqueta); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="f_aula">Número de Aula</label>
            <input type="text" id="f_aula" name="aula" class="form-control" placeholder="Ej. D-201" value="<?php echo htmlspecialchars($_GET['aula'] ?? ''); ?>">
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="f_inicio">Fecha Inicio</label>
            <input type="date" id="f_inicio" name="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($f_inicio); ?>">
          </div>

          <div class="form-group" style="margin-bottom: 0;">
            <label for="f_fin">Fecha Fin</label>
            <input type="date" id="f_fin" name="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($f_fin); ?>">
          </div>

          <div class="form-group" style="margin-bottom: 0; flex-direction: row; gap: 8px;">
            <button type="submit" class="btn btn-primary">Filtrar</button>
            <a href="historial.php" class="btn btn-outline">Limpiar</a>
          </div>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Bitácora de Trabajos Concluidos</div>
        <span class="badge badge-terminado"><?php echo count($historial_filtrado); ?> registros</span>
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
                <th>Técnico</th>
                <th>Fecha Cierre</th>
                <th>Observaciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($historial_filtrado)): ?>
                <tr><td colspan="7">No hay registros concluidos que coincidan con los filtros.</td></tr>
              <?php else: ?>
                <?php foreach ($historial_filtrado as $h): ?>
                  <tr>
                    <td><strong>#<?php echo htmlspecialchars($h['folio']); ?></strong></td>
                    <td><?php echo htmlspecialchars($h['edificio']); ?></td>
                    <td><?php echo htmlspecialchars($h['aula']); ?></td>
                    <td><?php echo htmlspecialchars($h['tipo_mobiliario']); ?></td>
                    <td><?php echo htmlspecialchars($h['tecnico']); ?></td>
                    <td><?php echo htmlspecialchars($h['fecha_cierre']); ?></td>
                    <td><?php echo htmlspecialchars($h['observaciones']); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </main>

</body>
</html>
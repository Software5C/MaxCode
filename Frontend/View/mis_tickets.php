<?php
session_start();
$exito = $_SESSION['flash_exito'] ?? null;
unset($_SESSION['flash_exito']);

$base_tickets = [
    [
        'id_ticket' => 'MC-2026-0041',
        'edificio' => 'Sistemas',
        'aula' => 'Lab Redes 1',
        'tipo_mobiliario' => 'Instalacion Electrica / Contactos',
        'prioridad' => 'Alta',
        'estado' => 'En proceso',
        'fecha_reporte' => '2026-12-02'
    ],
    [
        'id_ticket' => 'MC-2026-0039',
        'edificio' => 'D',
        'aula' => 'D-104',
        'tipo_mobiliario' => 'Pintarron',
        'prioridad' => 'Media',
        'estado' => 'No atendido',
        'fecha_reporte' => '2026-12-01'
    ],
    [
        'id_ticket' => 'MC-2026-0038',
        'edificio' => 'Sistemas',
        'aula' => 'Lab Redes 2',
        'tipo_mobiliario' => 'Instalacion Electrica / Contactos',
        'prioridad' => 'Alta',
        'estado' => 'Terminado',
        'fecha_reporte' => '2026-11-29'
    ]
];

$mis_tickets = array_merge($_SESSION['tickets_sesion'] ?? [], $base_tickets);

// Filtrado 100% PHP vía GET
$filtro_estado = trim($_GET['estado'] ?? '');
$filtro_texto = strtolower(trim($_GET['q'] ?? ''));

$tickets_filtrados = array_filter($mis_tickets, function ($t) use ($filtro_estado, $filtro_texto) {
    $okEstado = ($filtro_estado === '') || (strcasecmp($t['estado'], $filtro_estado) === 0);
    $okTexto = ($filtro_texto === '') ||
        str_contains(strtolower($t['id_ticket']), $filtro_texto) ||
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
  <title>Mis Tickets — Sistema de Mantenimiento | ITESI</title>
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
                    <td><strong>#<?php echo htmlspecialchars($t['id_ticket']); ?></strong></td>
                    <td><?php echo htmlspecialchars($t['edificio']); ?></td>
                    <td><?php echo htmlspecialchars($t['aula']); ?></td>
                    <td><?php echo htmlspecialchars($t['tipo_mobiliario']); ?></td>
                    <td><span class="badge <?php echo $prioClass; ?>"><?php echo htmlspecialchars($t['prioridad']); ?></span></td>
                    <td><span class="badge <?php echo $estClass; ?>"><?php echo htmlspecialchars($t['estado']); ?></span></td>
                    <td><?php echo htmlspecialchars($t['fecha_reporte']); ?></td>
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
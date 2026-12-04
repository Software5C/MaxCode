<?php
session_start();
$exito = $_SESSION['flash_exito'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_exito'], $_SESSION['flash_error']);

$tecnicos = [
    ['id' => 1, 'nombre' => 'Carlos Hernández'],
    ['id' => 2, 'nombre' => 'Luis Alberto Ramírez'],
    ['id' => 3, 'nombre' => 'Jorge Mendoza']
];

$tickets_plantel = [
    [
        'id_ticket' => 'MC-2026-0041',
        'edificio' => 'Sistemas',
        'aula' => 'Lab Redes 1',
        'tipo_mobiliario' => 'Instalacion Electrica / Contactos',
        'solicitante' => 'Ing. Sofía Morales',
        'prioridad' => 'Alta',
        'estado' => 'En proceso',
        'tecnico_id' => 1
    ],
    [
        'id_ticket' => 'MC-2026-0040',
        'edificio' => 'B',
        'aula' => 'B-203',
        'tipo_mobiliario' => 'Pupitre / Silla',
        'solicitante' => 'Mtro. Ricardo Vega',
        'prioridad' => 'Media',
        'estado' => 'No atendido',
        'tecnico_id' => ''
    ],
    [
        'id_ticket' => 'MC-2026-0039',
        'edificio' => 'D',
        'aula' => 'D-104',
        'tipo_mobiliario' => 'Pintarron',
        'solicitante' => 'Ing. Patricia Núñez',
        'prioridad' => 'Baja',
        'estado' => 'No atendido',
        'tecnico_id' => ''
    ]
];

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

                    <td><strong>#<?php echo htmlspecialchars($t['id_ticket']); ?></strong></td>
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
                        <?php foreach ($tecnicos as $tec): ?>
                          <option value="<?php echo $tec['id']; ?>" <?php echo (string)$t['tecnico_id'] === (string)$tec['id'] ? 'selected' : ''; ?>>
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
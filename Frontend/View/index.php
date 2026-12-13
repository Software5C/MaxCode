<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_usuario = $_SESSION["idUsuario"] ?? '10';
$nombre_usuario = $_SESSION['nombre'] ?? 'Banda Medina Andrei Sebastian';
$rol_usuario = $_SESSION['rol'] ?? 'Estudiante';

$iniciales = substr(preg_replace('/[^A-Z]/', '', $nombre_usuario), 0, 2) ?: 'RG';

$permisosPorRol = [
    'Administrador' => [
        'reportar_falla.php',
        'mis_tickets.php',
        'panel_jefe.php',
        'panel_mantenimiento.php',
        'historial.php',
    ],
    'Jefe de Recursos Materiales' => [
        'reportar_falla.php',
        'mis_tickets.php',
        'panel_jefe.php',
        'panel_mantenimiento.php',
        'historial.php',
    ],
    'Tecnico Mantenimiento' => [
        'reportar_falla.php',
        'mis_tickets.php',
        'panel_mantenimiento.php',
        'historial.php',
    ],
    'Usuario' => [
        'reportar_falla.php',
        'mis_tickets.php',
    ],
];

$modulosPermitidos = $permisosPorRol[$rol_usuario] ?? ['reportar_falla.php', 'mis_tickets.php'];

$puedeAcceder = function (string $archivo) use ($modulosPermitidos): bool {
    return in_array($archivo, $modulosPermitidos, true);
};

$habReportar = $puedeAcceder('reportar_falla.php');
$habMisTickets = $puedeAcceder('mis_tickets.php');
$habPanelJefe = $puedeAcceder('panel_jefe.php');
$habPanelMantenimiento = $puedeAcceder('panel_mantenimiento.php');
$habHistorial = $puedeAcceder('historial.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú Principal — Sistema de Mantenimiento</title>
  <link rel="icon" type="image/png" href="../resources/logo_equipo.png">
  <link rel="stylesheet" href="../public/css/itesi_styles.css">
  <link rel="stylesheet" href="../public/css/index_opciones.css">
</head>
<body>

  <header class="topbar">
    <div class="topbar-left">
      <a href="index.php">
        <img src="../resources/logo_equipo.png" alt="Logo del sistema" class="topbar-logo">
      </a>
    </div>
    <div class="topbar-center">Sistema de Gestión de Fallas — ITESI</div>
    <div class="topbar-right">
      <div class="user-meta">
        <span class="user-name"><?php echo htmlspecialchars($nombre_usuario); ?></span>
        <span class="user-role"><?php echo htmlspecialchars($rol_usuario); ?></span>
      </div>
      <div class="user-avatar"><?php echo htmlspecialchars($iniciales); ?></div>
      <a href="../Controller/FrontController.php?accion=logout" class="btn btn-sm btn-danger-outline">Salir</a>
    </div>
  </header>

  <main class="container">
    <div class="panel-card">
      <div class="panel-card-header">
        <div class="panel-card-title">Módulos Disponibles del Sistema</div>
        <span class="badge badge-en-proceso">Campus ITESI</span>
      </div>
      <div class="panel-card-body">
        <div class="menu-grid">

          <?php if ($habReportar): ?>
            <a href="reportar_falla.php" class="menu-card">
          <?php else: ?>
            <div class="menu-card menu-card-disabled" aria-disabled="true">
          <?php endif; ?>
            <div class="menu-icon">+</div>
            <h3>Reportar Falla de Mobiliario</h3>
            <p>Levanta un nuevo ticket indicando edificio, aula, tipo de mobiliario y evidencia fotográfica.</p>
          <?php echo $habReportar ? '</a>' : '</div>'; ?>

          <?php if ($habMisTickets): ?>
            <a href="mis_tickets.php" class="menu-card">
          <?php else: ?>
            <div class="menu-card menu-card-disabled" aria-disabled="true">
          <?php endif; ?>
            <div class="menu-icon">≡</div>
            <h3>Mis Tickets Reportados</h3>
            <p>Consulta el estatus actual (No atendido, En proceso o Terminado) de tus solicitudes.</p>
          <?php echo $habMisTickets ? '</a>' : '</div>'; ?>

          <?php if ($habPanelJefe): ?>
            <a href="panel_jefe.php" class="menu-card">
          <?php else: ?>
            <div class="menu-card menu-card-disabled" aria-disabled="true">
          <?php endif; ?>
            <div class="menu-icon">★</div>
            <h3>Panel Jefe de Mantenimiento</h3>
            <p>Supervisa todos los reportes del plantel, define prioridades y asigna técnicos responsables.</p>
          <?php echo $habPanelJefe ? '</a>' : '</div>'; ?>

          <?php if ($habPanelMantenimiento): ?>
            <a href="panel_mantenimiento.php" class="menu-card">
          <?php else: ?>
            <div class="menu-card menu-card-disabled" aria-disabled="true">
          <?php endif; ?>
            <div class="menu-icon">⚙</div>
            <h3>Panel Técnico de Mantenimiento</h3>
            <p>Administra las órdenes asignadas, actualiza avances y registra observaciones de reparación.</p>
          <?php echo $habPanelMantenimiento ? '</a>' : '</div>'; ?>

          <?php if ($habHistorial): ?>
            <a href="historial.php" class="menu-card">
          <?php else: ?>
            <div class="menu-card menu-card-disabled" aria-disabled="true">
          <?php endif; ?>
            <div class="menu-icon">✓</div>
            <h3>Historial y Bitácora</h3>
            <p>Filtra trabajos concluidos por edificio, aula o rango de fechas y genera reportes.</p>
          <?php echo $habHistorial ? '</a>' : '</div>'; ?>

        </div>
      </div>
    </div>
  </main>

  <?php if ($habReportar): ?>
    <a href="reportar_falla.php" class="fab-bell" title="Reportar falla rápida">+</a>
  <?php endif; ?>

</body>
</html>
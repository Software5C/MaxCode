<?php
session_start();
$_SESSION["idUsuario"] = 8;
$_SESSION['nombre'] = 'Roman Gonzalez Garcia';
$_SESSION['rol'] = 'Administrador';

$id_usuario = $_SESSION["idUsuario"] ?? 8;
$nombre_usuario = $_SESSION['nombre'] ?? 'Roman Gonzalez Garcia';
$rol_usuario = $_SESSION['rol'] ?? 'Administrador';

$iniciales = substr(preg_replace('/[^A-Z]/', '', $nombre_usuario), 0, 2) ?: 'RG';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú Principal — Sistema de Mantenimiento | ITESI</title>
  <link rel="stylesheet" href="../public/css/itesi_styles.css">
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

          <a href="reportar_falla.php" class="menu-card">
            <div class="menu-icon">+</div>
            <h3>Reportar Falla de Mobiliario</h3>
            <p>Levanta un nuevo ticket indicando edificio, aula, tipo de mobiliario y evidencia fotográfica.</p>
          </a>

          <a href="mis_tickets.php" class="menu-card">
            <div class="menu-icon">≡</div>
            <h3>Mis Tickets Reportados</h3>
            <p>Consulta el estatus actual (No atendido, En proceso o Terminado) de tus solicitudes.</p>
          </a>

          <a href="panel_jefe.php" class="menu-card">
            <div class="menu-icon">★</div>
            <h3>Panel Jefe de Mantenimiento</h3>
            <p>Supervisa todos los reportes del plantel, define prioridades y asigna técnicos responsables.</p>
          </a>

          <a href="panel_mantenimiento.php" class="menu-card">
            <div class="menu-icon">⚙</div>
            <h3>Panel Técnico de Mantenimiento</h3>
            <p>Administra las órdenes asignadas, actualiza avances y registra observaciones de reparación.</p>
          </a>

          <a href="historial.php" class="menu-card">
            <div class="menu-icon">✓</div>
            <h3>Historial y Bitácora</h3>
            <p>Filtra trabajos concluidos por edificio, aula o rango de fechas y genera reportes.</p>
          </a>

        </div>
      </div>
    </div>
  </main>

  <a href="reportar_falla.php" class="fab-bell" title="Reportar falla rápida">+</a>

</body>
</html>
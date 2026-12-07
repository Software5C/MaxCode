<?php
session_start();
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

$_SESSION["idUsuario"] = 8;
  $_SESSION['nombre'] = 'Roman Gonzalez Garcia';
  $_SESSION['rol'] = 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión — Sistema de Mantenimiento | ITESI</title>
  <link rel="stylesheet" href="../public/css/itesi_styles.css">
</head>
<body>
  <div class="login-wrapper">
      <div class="login-card">
        <div class="login-header">
          <img src="../resources/logo_equipo.png" alt="Logo del sistema" class="login-logo">
          <h1>Control de Fallas y Mobiliario</h1>
          <p>Instituto Tecnológico Superior de Irapuato</p>
        </div>

        <div class="login-body">
          <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>

          <form action="../Controller/FrontController.php?accion=login" method="POST">
            <input type="hidden" name="accion" value="login">

            <div class="form-group">
              <label for="correo">Correo Institucional</label>
              <input type="email" id="correo" name="correo" class="form-control" placeholder="usuario@itesi.edu.mx" required>
            </div>

            <div class="form-group">
              <label for="password">Contraseña</label>
              <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px;">
              Iniciar Sesión
            </button>
          </form>

          <div style="margin-top: 18px; text-align: center;">
            <a href="index.php" style="font-size: 13px; color: var(--itesi-navy); text-decoration: none; font-weight: 600;">
              Entrar al menú principal (Vista previa) →
            </a>
          </div>
        </div>
      </div>
    </div>
  

</body>
</html>
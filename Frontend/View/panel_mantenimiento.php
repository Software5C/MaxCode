<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Controller/FrontController.php';

$exito = $_SESSION['flash_exito'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_exito'], $_SESSION['flash_error']);

  $objFrontController = new FrontController();
  $consultaTickets = $objFrontController->obtenerTicketsEstadoTerminado(false, $_SESSION["idUsuario"]);
  $consultaUbicaciones = $objFrontController->obtenerDatosUbicacion();
  $consultaUsuarios = $objFrontController->obtenerNombresUsuarios();

  if (count($consultaTickets) > 0) {
    foreach ($consultaTickets as $row) {
      $idUbi = (int) ($row['id_ubicacion'] ?? 0);
      $ubiData = $consultaUbicaciones[$idUbi] ?? ['edificio' => '', 'aula' => ''];

      $idUsu = (int) ($row['id_usuario'] ?? 0);
      $usuData = $consultaUsuarios[$idUsu] ?? ['nombre' => ''];

      $ordenes_asignadas[] = [
        'id_ticket'       => $row['id_ticket'],
        'id_usuario'      => $row['id_usuario'],
        'folio'           => $row['folio'],
        'edificio'        => $ubiData['edificio'],
        'aula'            => $ubiData['aula'],
        'tipo_mobiliario' => $row['descripcion_falla'],
        'prioridad'       => $row['prioridad'],
        'estado'          => $row['estado'],
        'observaciones'    => $row['observaciones'],
        'solicitante'     => $usuData['nombre'],
        'evidencia_foto'  => $row['evidencia_foto']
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
  <title>Panel Técnico — Sistema de Mantenimiento</title>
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
                <th>Evidencia</th>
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
                    <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($o['id_usuario']); ?>">
                    <input type="hidden" name="folio" value="<?php echo htmlspecialchars($o['folio']); ?>">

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
                      <?php if ($o['evidencia_foto'] != '') { ?>
                      <button
                        type="button"
                        class="btn btn-mint btn-ver-evidencia"
                        data-evidencia="<?php echo htmlspecialchars($o['evidencia_foto'], ENT_QUOTES, 'UTF-8'); ?>"
                      >Ver</button>
                      <?php } ?>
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
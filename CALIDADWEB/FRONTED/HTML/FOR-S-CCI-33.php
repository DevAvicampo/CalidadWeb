<?php
// 1. CONEXIÓN
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();

// Iniciar sesión
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// Obtener usuario
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CALIDADWEB - FOR-S-CCI-33 </title>

  <link rel="stylesheet" href="../CSS/style_main.css">
  <link rel="shortcut icon" href="../img/avic.jpeg">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <script>
    const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
    const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
  </script>

  <style>
    body {
      background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
      min-height: 100vh;
      /* Para que el fondo cubra toda la pantalla */
    }

    .card-header-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 0.5rem !important;
    }

    .reloj-container {
      border: 2px solid white;
      border-radius: 10px;
      padding: 10px;
      text-align: left;
    }

    .user-info {
      font-size: 0.9rem;
      text-shadow: 1px 1px 5px black;
      text-decoration: underline;
    }

    .form-control:focus {
      border-color: #ff8a37;
      box-shadow: 0 0 0 0.2rem rgba(255, 138, 55, 0.25);
    }

    .section-container {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 25px;
      margin-bottom: 20px;
    }

    .info-banner {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 25px;
      text-align: center;
      font-size: 1.1rem;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .form-label {
      font-weight: 600;
      margin-bottom: 8px;
    }

    textarea.form-control {
      resize: vertical;
    }

    .nav-tabs .nav-link.active {
      background-color: rgb(255 138 55) !important;
      /* naranja */
      color: white !important;
    }

    .nav-tabs .nav-link {
      background-color: #f0f0f0;
      /* inactiva */
      color: black;
    }
  </style>
</head>

<body>


  <?php if (!empty($_SESSION['mensaje'])): ?>
    <script>
      window.swalData = {
        title: <?= json_encode($_SESSION['tipo'] === 'success' ? 'Éxito' : 'Atención') ?>,
        text: <?= json_encode($_SESSION['mensaje']) ?>,
        icon: <?= json_encode($_SESSION['tipo']) ?>
      };
    </script>
  <?php
    unset($_SESSION['mensaje'], $_SESSION['tipo'], $_SESSION['icon']);
  endif;
  ?>

  <div class="container-lg mt-5 mb-5">
    <form id="formGeneral" method="POST" action="../../BACKEND/controller/FOR-S-CCI-33.php">
      <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">
        <div class="card-header border-bottom border-white mb-4">
          <h5 class="text-center mt-2 mb-0">
            <i class='bx bx-droplet'></i> FOR-S-CCI-33-CONTROL DE INSPECCIÓN DE TOLERANCIA CERO
          </h5>
        </div>
        <div class="container-fluid">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab"
                      data-bs-target="#forminspeccionToleranciaCero" type="button" role="tab">
                      MONITOREO
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#formVerificacionCero" type="button" role="tab">
                      VERIFICACIONES
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#sendinspeccionToleranciaCero" type="button" role="tab">

                      CONSULTA MONITOREO
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#tbInspeccionVerifica" type="button" role="tab">
                      CONSULTA VERIFICACION
                    </button>
                  </li>
                </ul>
              </div>

              <!-- CONTENIDO TABS PRINCIPALES -->
              <div class="card-body" style="background-color: rgb(255 138 55);">

                <div class="tab-content mt-3">
                  <div class="tab-pane active" id="forminspeccionToleranciaCero" role="tabpanel">
                    <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                      <div class="row" style="text-align: -webkit-center; align-items: baseline;">

                        <div class="col-md-4">
                          <i class='bx bx-calendar'></i>
                          <label for="fechaToleranciaCero">Fecha</label>
                          <input type="date" name="fechaToleranciaCero" id="fechaToleranciaCero" style="height:58px" class="form-control" placeholder="Fecha"><br>
                        </div>

                        <div class="col-md-4 mt-5">
                          <label for="">Granja</label>
                          <select class="form-select" name="granjasTolerancia" id="granjasTolerancia">
                            <option value="" selected hidden>Seleccione una granja</option>
                            <?php
                            $consulta = "SELECT granjas FROM Granjas ORDER BY  granjas ASC";
                            $resultado = mysqli_query($conexion, $consulta);
                            while ($fila = mysqli_fetch_assoc($resultado)) {
                              echo '<option value="' .
                                htmlspecialchars($fila["granjas"]) .
                                '">' .
                                htmlspecialchars($fila["granjas"]) .
                                "</option>";
                            }
                            ?>
                          </select>
                        </div>
                        <div class="col-md-4 mt-5">
                          <i class='bx bx-repost'></i>
                          <label for="viajeToleranciaCero">Nª Viaje</label>
                          <input type="text" name="viajeToleranciaCero" id="viajeToleranciaCero" class="form-control" placeholder="Nª Viaje"><br>
                        </div>
                        <div class="col-md-4">
                          <label for="tipoAveToleranciaCero">Tipo De Aves</label>
                          <select class="form-select" name="tipoAveTolerancia" id="tipoAveTolerancia">
                            <option value="" selected hidden>Seleccione Ave</option>
                            <?php
                            $vv = "SELECT * FROM tipo_ave";
                            $ave = mysqli_query($conexion, $vv);
                            while ($aves = mysqli_fetch_row($ave)) { ?>
                              <option value="<?php echo $aves[2]; ?>"><?php echo $aves[1]; ?></option>
                            <?php }
                            ?>
                          </select>
                        </div>
                        <div class="col-md-4 mt-5">
                          <label for="materialFecalToleranciaCero"># Canal Material Fecal Visible</label>
                          <input type="text" name="materialFecalToleranciaCero" id="materialFecalToleranciaCero" class="form-control" placeholder="# Canal Material Fecal Visible"><br>
                        </div>
                        <div class="col-md-4 mt-5">
                          <label for="monitoreoToleranciaCero">Monitoreado</label>
                          <input type="text" name="monitoreoToleranciaCero" id="monitoreoToleranciaCero" class="form-control" placeholder="Monitoreado"><br>
                        </div>
                        <div class="col-md-6 mt-5">
                          <label for="responsableVerificacionToleranciaCero">RESPONSABLE </label>
                          <input type="text" name="responsableToleranciaCero" id="responsableToleranciaCero" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 89%; text-align:center; font-size:30px; margin-top:5px">
                        </div>
                        <div class="col-md-6 mt-5">
                          <label for="responsableVerificacionToleranciaCero">APROBÓ</label>
                          <input type="text" name="aproboToleranciaCero" id="aproboToleranciaCero" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 89%; text-align:center; font-size:30px; margin-top:5px">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                      <button type="submit" name="forminspeccionToleranciaCero" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-save'></i> ENVIAR CONTROL
                      </button>

                    </div>


                  </div>
                  <div class="tab-pane fade" id="formVerificacionCero" role="tabpanel">
                    <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                      <div class="row" style="text-align: -webkit-center; align-items: baseline; justify-content:center">
                        <legend style="border-bottom: dotted;"> <br></legend><br>
                        <div class="col-md-3">
                          <i class='bx bx-calendar'></i>
                          <label for="fechaToleranciaCero">Fecha</label>
                          <input type="date" name="fechaVerificacionCero" id="fechaVerificacionCero" style="height:58px" class="form-control" placeholder="Fecha"><br>
                        </div>
                        <div class="col-md-4">
                          <label for="concentracionTolerancia">Concentración Hipoclorito Sodio</label>
                          <input type="text" name="concentracionTolerancia" id="concentracionTolerancia" style="height:58px" class="form-control" placeholder="#"><br>
                        </div>
                        <div class="col-md-5 mt-5">
                          <label for="">Granja</label>
                          <select class="form-select" name="granjasVerificacion" id="granjasVerificacion">
                            <option value="" selected hidden>Seleccione una granja</option>
                            <?php
                            $consulta = "SELECT granjas FROM Granjas ORDER BY granjas ASC";
                            $resultado = mysqli_query($conexion, $consulta);
                            while ($fila = mysqli_fetch_assoc($resultado)) {
                              echo '<option value="' .
                                htmlspecialchars($fila["granjas"]) .
                                '">' .
                                htmlspecialchars($fila["granjas"]) .
                                "</option>";
                            }
                            ?>
                          </select>
                        </div>
                        <div class="col-md-4 mt-5">
                          <label for="viajeToleranciaCero">Nª Viaje</label>
                          <input type="text" name="viajeVerificacionCero" id="viajeVerificacionCero" class="form-control" placeholder="Nª Viaje"><br>
                        </div>
                        <div class="col-md-4">
                          <label for="">Tipo De Aves</label>
                          <select class="form-select" name="tipoAveVerificacion" id="tipoAveVerificacion">
                            <option value="" selected hidden>Seleccione Ave</option>
                            <?php
                            $vv = "SELECT * FROM tipo_ave";
                            $ave = mysqli_query($conexion, $vv);
                            while ($aves = mysqli_fetch_row($ave)) { ?>
                              <option value="<?php echo $aves[2]; ?>"><?php echo $aves[1]; ?></option>
                            <?php }
                            ?>
                          </select>
                        </div>
                        <div class="col-md-4 mt-5">
                          <label for="materialFecalToleranciaCero"># Canal Material Fecal Visible</label>
                          <input type="text" name="materialFecalVerificacion" id="materialFecalVerificacion" class="form-control" placeholder="# Canal Material Fecal Visible"><br>
                        </div>

                        <div class="col-md-6 mt-5">
                          <i class='bx bx-user'></i>
                          <label for="">RESPONSABLE DE VERIFICACION</label>
                          <input type="text" name="responsableVerificacionToleranciaCero" id="responsableVerificacionToleranciaCero" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 89%; text-align:center; font-size:30px; margin-top:5px">
                        </div>

                        <div class="col-md-6 mt-5">
                          <i class='bx bx-user'></i>
                          <label for="">APROBÓ</label>
                          <input type="text" name="aproboVerificacionToleranciaCero" id="aproboVerificacionToleranciaCero" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 89%; text-align:center; font-size:30px; margin-top:5px">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                      <button type="submit" name="formVerificacionCero" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-send'></i> ENVIAR VERIFICACIÓN
                      </button>

                    </div>

                  </div>
                  <div class="tab-pane" id="sendinspeccionToleranciaCero" role="tabpanel" aria-labelledby="sendinspeccionToleranciaCero-tab">
                    <button class="btn btn-light btn-sm mb-4 btnsendinspeccionToleranciaCero" type="button">CARGAR TABLA</button>
                    <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblinspeccionTolerancia">
                      <thead style="vertical-align: revert;">
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col" style="min-width:100px">Fecha</th>
                          <th scope="col" style="min-width:100px">Granja</th>
                          <th scope="col">Nª Viaje</th>
                          <th scope="col">Tipo De Aves</th>
                          <th scope="col"># Canal Material Fecal Visible</th>
                          <th scope="col">Monitoreado</th>
                          <th scope="col">Responsable</th>
                          <th scope="col">Aprobó</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane" id="tbInspeccionVerifica" role="tabpanel" aria-labelledby="sendinspeccionToleranciaCero-tab">
                    <button class="btn btn-light btn-sm mb-4 btnsendinspeccionVerificacion" type="button">CARGAR TABLA</button>
                    <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblinspeccionVerificacion">
                      <thead style="vertical-align: revert;">
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col" style="min-width:100px">Fecha</th>
                          <th scope="col" style="min-width:100px">Concentracion</th>
                          <th scope="col" style="min-width:100px">Granja</th>
                          <th scope="col">Nª Viaje</th>
                          <th scope="col">Tipo De Aves</th>
                          <th scope="col"># Canal Material Fecal Visible</th>

                          <th scope="col">Responsable Verificacion</th>

                          <th scope="col">Aprobó</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>


                <!-- FOOTER -->
                <div class="card-footer border-top border-white">
                  <div class="row align-items-center g-3">
                    <div class="col-md-6">
                      <div class="reloj-container">
                        <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                        <p id="fecha" class="mb-2">Cargando fecha...</p>
                        <p class="mb-0 user-info">
                          <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                        </p>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="d-grid gap-2">



                        <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
                          <i class='bx bx-x'></i> CANCELAR
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
    </form>

  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>



  <script src="../JS/reloj.js"></script>

  <script src="../CONTROLTABLAS.JS/FOR-S-CCI-33.js?v=<?php echo time(); ?>"></script>
  <script src="../INPUTS/FOR-S-CCI-33.js"></script>
</body>

<script src="../JS/permisos-global.js"></script>


</html>
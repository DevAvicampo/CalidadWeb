<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
//  SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
//  FIN SISTEMA DE PERMISOS
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CALIDADWEB - FOR-S-CCI-27</title>
  <link rel="shortcut icon" href="../CSS/style_main.css">
  <link rel="shortcut icon" href="../img/avic.jpeg">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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

    /* Estilos personalizados para el nuevo diseño */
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
      /* Estilo tomado de tu modal, asegurando la consistencia visual */
      font-size: 0.9rem;
      text-shadow: 1px 1px 5px black;
      text-decoration: underline;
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

    /* Checkbox de aspectos: X en lugar de chulo */
    .checkbox-categoria {
      appearance: none;
      -webkit-appearance: none;
      width: 18px;
      height: 18px;
      border: 2px solid #555;
      border-radius: 3px;
      background-color: #fff;
      vertical-align: middle;
      position: relative;
      cursor: pointer;
      margin-right: 6px;
    }

    .checkbox-categoria:checked {
      border-color: #dc3545;
    }

    .checkbox-categoria:checked::before,
    .checkbox-categoria:checked::after {
      content: "";
      position: absolute;
      top: 50%;
      left: 50%;
      width: 14px;
      height: 2px;
      background-color: #dc3545;
    }

    .checkbox-categoria:checked::before {
      transform: translate(-50%, -50%) rotate(45deg);
    }

    .checkbox-categoria:checked::after {
      transform: translate(-50%, -50%) rotate(-45deg);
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
    <form id="formAuditoriaProceso" method="POST" action="../../BACKEND/controller/FOR-S-CCI-27.php">
      <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
        <div class="card-header border-bottom border-white mb-4">
          <h5 class="text-center mt-2 mb-0"> FOR-S-CCI-27-AUDITORIA DE PROCESO</h5>
        </div>
        <div class="container-fluid">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="formAuditoriaProceso-tab" data-bs-toggle="tab" href="#form-tap" role="tab" aria-controls="form-tap" aria-selected="true">FORMATO</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="sendAuditoria-tab" data-bs-toggle="tab" href="#sendAuditoria" role="tab" aria-controls="sendAuditoria" aria-selected="false">CONSULTAR CONTROL</a>
                  </li>
                </ul>
              </div>
              <div class="card-body" style="background-color: rgb(255 138 55);">
                <div class="tab-content">
                  <div class="tab-pane active" id="form-tap" role="tabpanel">
                    <div class="row" style="text-align: -webkit-center; align-items: baseline; justify-content:center">
                      <legend style="border-bottom: dotted; "> </legend>
                      <div class="col-md-4">
                        <label for="planta" style="margin-top: 30px;">PLANTA</label>
                        <select class="form-select" id="planta" name="planta" style="width:100%">
                          <option value="" selected hidden>SELECCIONAR PLANTA</option>
                          <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS</option>
                          <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y PRODUCCION</option>
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label style="margin-top: 10px;" for="area">AREAS</label><br>
                        <select class="form-select" name="area" id="area">
                          <option value="" selected hidden>SELECCIONAR AREA</option>
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label for="categoria" style="margin-top: 30px;">CATEGORIA</label>
                        <select class="form-select" id="categoria" style="width:100%">
                          <option value="" selected hidden>SELECCIONAR CATEGORÍA</option>
                        </select>
                      </div>

                      <div id="contenedorAspectos" class="mt-5"></div>

                      <div id="elementos-container" style="width:100%; font-size:14px; text-align:left;margin-top:20px ">
                      </div>
                      <div class="row">
                        <div class="col-md-4 mt-2">
                          <label for="porcentaje">CUMPLIMIENTO AREA:</label>
                          <input type="text" name="porcentaje" id="porcentaje" class="form-control" style="margin-top: 15px; font-size: 170%; width: 50%;" value="100" readonly>
                        </div>
                        <div class="col-md-8 mt-4">
                          <label for="">OBSERVACIONES AREA</label><br>
                          <textarea name="observaciones" id="auditoriaObservaciones" class="form-control" placeholder="" aria-describedby="helpId">
                            </textarea>
                          <br>
                        </div>
                      </div>
                      <input type="hidden" name="detalle_categorias_json" id="detalle_categorias_json">

                      <input type="hidden" name="categoriasSeleccionadas" id="categoriasSeleccionadas">

                      <legend style="margin-top: 20px">Firma del Colaborador Area:</legend><br>
                      <br>
                      <div class="contenedor">
                        <div class="row">
                          <div class="col-md-12">
                            <canvas id="firmaAuditoria" width="400" height="200" style="border: 1px solid; cursor: crosshair; background: white; touch-action:none">
                              </canvas>
                            </div>
                          </div>
                          <br>
                          <div class="row">
                            <div class="col-md-12">
                              <input type="hidden" name="base64Auditoria" value="" id="base64Auditoria">
                              <input type="button" class="button btn btn-light" id="clearBtnAuditoria" value="Borrar Firma"></input>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6 mt-5">
                          <label for="auditoriaCalidad" style="margin-top:2%">RESPONSABLE DE AUDITORIA</label>
                          <input type="text" name="calidadResponsable" id="auditoriaCalidad" class="form-control" placeholder="" aria-describedby="helpId">
                        </div>
                      <div class="col-md-6 mt-5 mb-3">
                        <label for="auditoriaCalidad" style="margin-top:2%">APROBÓ</label>
                        <input type="text" name="calidadAprobo" id="auditoriaAprobo" class="form-control" placeholder="" aria-describedby="helpId">
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane" id="sendAuditoria" style="font-size:small" role="tabpanel" aria-labelledby="sendAuditoria-tab">
                    <legend style="border-bottom: dotted; "> </legend>
                    <button class="btn btn-light btn-sm mb-4 btnAuditoriaProceso" type="button" style="margin-top: 20px">CARGAR TABLA</button>


                    <div class="table-responsive" style="overflow-x: auto;">
                      <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblAuditoriaProceso">
                        <thead style="vertical-align: revert;">
                          <tr>
                            <th scope="col">Id</th>
                            <th scope="col" style="min-width:100px">Fecha</th>
                            <th scope="col">Planta</th>
                            <th scope="col">Area</th>
                            <th scope="col" style="min-width:200px">Categoria</th>
                            <th scope="col" style="min-width:400px">Aspectos de categoria</th>
                            <th scope="col">% cumplimiento Global/Area</th>
                            <th scope="col">Cumplimiento por categoria</th>
                            <th scope="col" style="min-width:400px">Obervacion por categoria</th>
                            <th scope="col" style="min-width:300px">Observaciones Area</th>
                            <th scope="col">Realizado por</th>
                            <th scope="col">Firma</th>
                            <th scope="col">Aprobó</th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="card-footer border-top border-white" id="footer1">
                    <div class="row align-items-center">
                      <div class="col-md-6 text-start reloj-container">
                        <span id="tiempo" class="d-block h3 mb-1"> 00 : 00 : 00</span>
                        <p id="fecha" class="mb-2">Cargando fecha...</p>
                        <p class="mb-0 user-info">
                          <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                        </p>
                      </div>
                      <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-center">

                        <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">

                          <button type="submit" name="formAuditoriaProceso" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
                            <i class='bx bx-send'></i> ENVIAR REPORTE
                          </button>

                          <button type="button"
                            class="btn btn-light"
                            id="cancelarGeneral"
                            onclick="window.location.href = '../mainJefe.php';">
                            <i class='bx bx-x'></i> CANCELAR
                          </button>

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

  <script src="../CONTROLTABLAS.JS/FOR-S-CCI-27.js?v=<?php echo time(); ?>"></script>
  <script src="../INPUTS/FOR-S-CCI-27.js"></script>

  <script src="../JS/datosAreas.js"></script>

  <script src="../JS/permisos-global.js"></script>


</body>

</html>

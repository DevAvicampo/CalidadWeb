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
  <title>CALIDADWEB - FOR-S-CCI-54</title>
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

    body {
      background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
      min-height: 100vh;
      /* Para que el fondo cubra toda la pantalla */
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
    <form id="formauditoriaAlmacenPesaje" method="POST" action="../../BACKEND/controller/FOR-S-CCI-54.php">
      <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
        <div class="card-header border-bottom border-white mb-4">
          <h5 class="text-center mt-2 mb-0">FOR-S-CCI-54 AUDITORIA ALMACEN-PESAJE</h5>
        </div>
        <div class="container-fluid">
          <div class="col-md-12">

            <div class="card">
              <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="audiAlmaPesa-tab" data-bs-toggle="tab" href="#tab-form" role="tab" aria-controls="tab-form" aria-selected="true">FORMATO</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="sendaudiAlmaPesa-tab" data-bs-toggle="tab" href="#sendaudiAlmaPesa" role="tab" aria-controls="sendaudiAlmaPesa" aria-selected="false">CONSULTAR CONTROL</a>
                  </li>
                </ul>
              </div>
              <div class="card-body" style="background-color: rgb(255 138 55);">
                <div class="tab-content">
                  <div class="tab-pane fade show active" id="tab-form" role="tabpanel" aria-labelledby="audiAlmaPesa-tab">
                    <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">

                      <div class="col-md-4 mt-4">
                        <label for="plantaAuditoria">Planta</label>
                        <select class="form-select" name="plantaAuditoria" id="plantaAuditoria">
                          <option value="" selected hidden>Selecciona...</option>
                          <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y PRODUCCION</option>
                          <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS</option>
                        </select>
                      </div>
                      <div class="col-md-4 mt-4">
                        <label for="areaAuditoria">Area</label>
                        <select class="form-select" name="areaAuditoria" id="areaAuditoria">
                          <option value="" selected hidden>Selecciona...</option>
                          <option value="ALMACEN">Almacen</option>
                          <option value="PESAJE">Pesaje</option>
                        </select>
                      </div>
                      <div class="col-md-4 mt-4">
                        <label for="semanaAuditoria">Semana</label>
                        <select class="form-select" name="semanaAuditoria" id="semanaAuditoria">
                          <option value="" selected hidden>Selecciona...</option>
                          <option value="1">1</option>
                          <option value="2">2</option>
                          <option value="3">3</option>
                          <option value="4">4</option>
                        </select>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "ORDEN Y ASEO"
                      </small>
                      <div class="col-md-8 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="area_limpia" name="area_limpia">
                          <label class="form-check-label" for="area_limpia">
                            El área se encuentra limpia y ordenada.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="utensilios_estado" name="utensilios_estado">
                          <label class="form-check-label" for="utensilios_estado">
                            Los utensilios de aseo se encuentran en buen estado, limpios y en su sitio cuando no se están
                            utilizando.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "MANEJO DE MATERIAL DE EMPAQUE E INSUMOS"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="material_empaque" name="material_empaque">
                          <label class="form-check-label" for="material_empaque">
                            Todo el material de empaque se encuentra limpio, ordenado, protegido con bolsa plástica y
                            ubicado en su respectivo lugar de almacenamiento.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-11">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="almacenamiento_insumos" name="almacenamiento_insumos">
                          <label class="form-check-label" for="almacenamiento_insumos">
                            No se evidencia almacenamiento de insumos vencidos.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="insumos_rotulo" name="insumos_rotulo">
                          <label class="form-check-label" for="insumos_rotulo">
                            Todos los insumos cuentan con rotulo,trazabilidad e identificación de alérgenos.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="pilas_estibas" name="pilas_estibas">
                          <label class="form-check-label" for="pilas_estibas">
                            Todos los insumos se encuentran ordenados en pilas o estibas con separación mínima de 60
                            centímetros con respecto a las paredes perimetrales, y se disponen sobre palés o tarimas limpias
                            y en buen estado, elevadas del piso por lo menos 15 centímetros de manera que se permita la
                            inspección, limpieza y fumigación, si es el caso.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "MANEJO ELEMENTOS EXTRAÑOS"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="elementos_extraños" name="elementos_extraños">
                          <label class="form-check-label" for="elementos_extraños">
                            Se evidencian elementos extraños ubicados en los diferentes lugares destinados para insumos y
                            materiales de empaque.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "DISPOSICION DE RESIDUOS SOLIDOS"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="canecas_designadas" name="canecas_designadas">
                          <label class="form-check-label" for="canecas_designadas">
                            Las canecas designadas para los residuos sólidos son utilizadas adecuadamente y estos se retiran
                            periódicamente.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="residuos_organicos" name="residuos_organicos">
                          <label class="form-check-label" for="residuos_organicos">
                            No hay residuos orgánicos e inorgánicos acumulados en el área o en el suelo.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "CONTROL INTEGRADO DE PLAGAS"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="presencia_plagas" name="presencia_plagas">
                          <label class="form-check-label" for="presencia_plagas">
                            No se evidencia presencia de plagas (roedores, voladores, hormigas, cucarachas, etc.) Se
                            evidencia ejecución de control integrado de plagas.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "PROCESO DE PESAJE"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="insumos_pesados" name="insumos_pesados">
                          <label class="form-check-label" for="insumos_pesados">
                            Todos los insumos pesados con poca cantidad se encuentran en óptimas condiciones de sellados.
                          </label>
                        </div>
                      </div>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="formulaciones_establecidas" name="formulaciones_establecidas">
                          <label class="form-check-label" for="formulaciones_establecidas">
                            Todos los insumos pesados cumplen con las formulaciones establecidas por el proceso y la
                            normatividad vigente.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        "OTROS"
                      </small>
                      <div class="col-md-12 mt-4">
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" id="registros_procesos" name="registros_procesos">
                          <label class="form-check-label" for="registros_procesos">
                            Los registros de proceso se encuentran diligenciados adecuadamente, sin enmendaduras, tachones y
                            actualizados.
                          </label>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="col-md-6 mt-4">
                        <label for="observacionControl">Observaciones</label>
                        <textarea name="observacionControl" id="observacionControl" class="form-control" rows="3"></textarea>
                      </div>
                      <div class="col-md-6 mt-4">
                        <label for="accionesControl">Acciones Correctivas</label>
                        <textarea name="accionesControl" id="accionesControl" class="form-control" rows="3"></textarea>
                      </div>
                      <div class="col-md-6 mb-5 mt-4">
                        <label for="verificoControl">Verificó</label><br>
                        <input type="text" id="verificoControl" name="verificoControl" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de proceso">
                      </div>
                      <div class="col-md-6">
                        <label for="aproboControl">Aprobó</label><br>
                        <input type="text" name="aproboControl" id="aproboControl" class="form-control" aria-describedby="helpId">
                      </div>
                    </div>
                  </div>
                  <div class="card-body " style="background-color: rgb(255 138 55);">
                    <div class="tab-content mt-3">
                      <div class="tab-pane" id="sendaudiAlmaPesa" role="tabpanel" aria-labelledby="sendaudiAlmaPesa">
                        <button class="btn btn-light btn-sm mb-4 btnAlmacenPesaje" type="button">CARGAR TABLA</button>
                         <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%; display: block; overflow-x: auto;"id="tblAlmacenPesaje">
                            <thead style="vertical-align: revert;">
                              <tr>
                                <th colspan="5" scope="col" style="background-color: #b8b8b8;"></th>
                                <th colspan="2" scope="col" style="background-color: #d9e8ff; border-bottom:2px solid black;">ORDEN Y ASEO</th>
                                <th colspan="4" scope="col" style="background-color: #ffe6cc; border-bottom:2px solid black;">MANEJO DE MATERIAL DE EMPAQUE E INSUMOS</th>
                                <th colspan="1" scope="col" style="background-color: #e2f0d9; border-bottom:2px solid black;">MANEJO DE ELEMENTOS EXTRAÑOS</th>
                                <th colspan="2" scope="col" style="background-color: #fce4ec; border-bottom:2px solid black;">DISPOSICION DE RESIDUOS SOILIDOS</th>
                                <th colspan="1" scope="col" style="background-color: #77d66a; border-bottom:2px solid black;">CONTROL INTEGRADO DE PLAGAS</th>
                                <th colspan="2" scope="col" style="background-color: #c7748f; border-bottom:2px solid black;">PROCESO DE PESAJE</th>
                                <th colspan="1" scope="col" style="background-color: #fcf6e4; border-bottom:2px solid black;">OTROS</th>
                                <th colspan="6" scope="col" style="background-color: #b8b8b8;"></th>
                              </tr>
                              <tr>
                                <th scope="col">ID</th>
                                <th scope="col" style="min-width:80px">Fecha</th>
                                <th scope="col" style="min-width:80px">Planta</th>
                                <th scope="col" style="min-width:80px">Area</th>
                                <th scope="col" style="min-width:80px">Semana</th>
                                <th scope="col" style="min-width:80px; background-color: #d9e8ff;">El área se encuentra limpia y ordenada.</th>
                                <th scope="col" style="min-width:200px; background-color: #d9e8ff;">Los utensilios de aseo se encuentran en buen estado, limpios y en su sitio cuando no se están utilizando.</th>
                                <th scope="col" style="min-width:250px; background-color: #ffe6cc;">Todo el material de empaque se encuentra limpio, ordenado, protegido con bolsa plástica y ubicado en su respectivo lugar de almacenamiento.</th>
                                <th scope="col" style="min-width:80px; background-color: #ffe6cc;">No se evidencia almacenamiento de insumos vencidos.</th>
                                <th scope="col" style="min-width:80px; background-color: #ffe6cc;">Todos los insumos cuentan con rotulo,trazabilidad e identificación de alérgenos.</th>
                                <th scope="col" style="min-width:450px; background-color: #ffe6cc;">Todos los insumos se encuentran ordenados en pilas o estibas con separación mínima de 60 centímetros con respecto a las paredes perimetrales, y se disponen sobre palés o tarimas limpias y en buen estado, elevadas del piso por lo menos 15 centímetros de manera que se permita la inspección, limpieza y fumigación, si es el caso.</th>
                                <th scope="col" style="min-width:200px; background-color: #e2f0d9;">Se evidencian elementos extraños ubicados en los diferentes lugares destinados para insumos y materiales de empaque.</th>
                                <th scope="col" style="min-width:200px; background-color: #fce4ec;">Las canecas designadas para los residuos sólidos son utilizadas adecuadamente y estos se retiran periódicamente.</th>
                                <th scope="col" style="min-width:200px; background-color: #fce4ec;">No hay residuos orgánicos e inorgánicos acumulados en el área o en el suelo.</th>
                                <th scope="col" style="min-width:250px; background-color: #77d66a;">No se evidencia presencia de plagas (roedores, voladores, hormigas, cucarachas, etc.) Se evidencia ejecución de control integrado de plagas.</th>
                                <th scope="col" style="min-width:200px; background-color: #c7748f;">Todos los insumos pesados con poca cantidad se encuentran en óptimas condiciones de sellados.</th>
                                <th scope="col" style="min-width:200px; background-color: #c7748f;">Todos los insumos pesados cumplen con las formulaciones establecidas por el proceso y la normatividad vigente.</th>
                                <th scope="col" style="min-width:200px; background-color: #fcf6e4;">Los registros de proceso se encuentran diligenciados adecuadamente, sin enmendaduras, tachones y actualizados.</th>
                                <th scope="col" style="min-width:350px">Observaciones</th>
                                <th scope="col" style="min-width:200px">Correctivas</th>
                                <th scope="col" style="min-width:200px">Verificó</th>
                                <th scope="col" style="min-width:80px">Aprobó</th>
                                <th scope="col" style="min-width:80px"></th>
                                <th scope="col" style="min-width:80px"></th>
                              </tr>
                            </thead>
                            <tbody>
                            </tbody>
                          </table>
                      </div>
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
                          <button type="submit" name="formauditoriaAlmacenPesaje" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
            </div>
          </div>
    </form>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>
  <script src="../JS/reloj.js"></script>
  <script src="../CONTROLTABLAS.JS/FOR-S-CCI-54.js?v=<?php echo time(); ?>"></script>
  <script src="../INPUTS/FOR-S-CCI-54.js"></script>
  <script src="../JS/permisos-global.js"></script>
</body>

</html>

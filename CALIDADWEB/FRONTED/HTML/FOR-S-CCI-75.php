<?php 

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
    <title>CALIDADWEB - FOR-S-CCI-75 </title>
    
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css"/>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
          <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    <style>
      body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh; /* Para que el fondo cubra toda la pantalla */
          }
        .card-header-actions { display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.5rem !important; }
        .reloj-container { border: 2px solid white; border-radius: 10px; padding: 10px; text-align: left; }
        .user-info { font-size: 0.9rem; text-shadow: 1px 1px 5px black; text-decoration: underline; }
        .form-control:focus { border-color: #ff8a37; box-shadow: 0 0 0 0.2rem rgba(255, 138, 55, 0.25); }
        .section-container { background-color: rgba(255, 255, 255, 0.1); border-radius: 10px; padding: 25px; margin-bottom: 20px; }
        .info-banner { background-color: rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 15px; margin-bottom: 25px; text-align: center; font-size: 1.1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); border: 2px solid rgba(255, 255, 255, 0.3); }
        .form-label { font-weight: 600; margin-bottom: 8px; }
        textarea.form-control { resize: vertical; }

          .nav-tabs .nav-link.active {
            background-color: rgb(255 138 55) !important; /* naranja */
            color: white !important;
        }

        .nav-tabs .nav-link {
            background-color: #f0f0f0; /* inactiva */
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
  <form id="formGeneral"   method="POST" action="../../BACKEND/controller/FOR-S-CCI-75.php">
    <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

      <div class="card-header border-bottom border-white mb-4">
        <h5 class="text-center mt-2 mb-0">
          <i class='bx bx-droplet'></i>FOR-S-CCI-75-LIBERACION AREA DE DESPACHOS Y ALMACENAMIENTO
        </h5>
      </div>
      <div class="container-fluid">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab" data-bs-target="#formInspeccionPoes1" type="button" role="tab">
                    FORMATO INPECCION POES
                  </button>
                </li>
         
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" data-bs-target="#sendControl" type="button" role="tab">

                    CONSULTAR INSPECCION
                  </button>
                </li>
              

              </ul>
            </div>
            <div class="card-body " style="background-color: rgb(255 138 55);">
              <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="formInspeccionPoes1" name="formInspeccionPoes1" role="tabpanel">
                  <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                    <small style=" text-align: center; display:block;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:20px; margin-bottom: 30px" class="card-title">Enforce 3% hipoclorito de sodio 200PPM</small>
                    <legend style="border-bottom: dotted;margin-bottom:20px "> </legend>
                    <div class="col-md-6">
                      <label for="inspeccionfecha">Fecha</label><br>
                      <input type="date" name="inspeccionfecha" id="inspeccionfecha" class="form-control" placeholder="" aria-describedby="helpId" style="font-size:larger"><br>
                    </div>
                    <label style="margin-top: 10px; font-weight: bold;" for="FiltroPlanta">1. ELIGE LA PLANTA/PROCESO</label>
                    <select class="form-select" id="FiltroPlanta"  name="FiltroPlanta" style="width: 100%; margin-bottom: 15px;" onchange="filtrarAreas()">
                        <option value="" selected disabled>SELECCIONAR...</option>
                        <option value="DESPACHO">DESPACHO</option>
                        <option value="ALMACENAMIENTO">ALMACENAMIENTO</option>
                    </select>

                    <label style="font-weight: bold;" for="Area">2. SELECCIONA EL AREA</label>
                    <select class="form-select" name="Area" id="Area" style="width: 100%;">
                        <option value="">-- ELIGE UNA PLANTA PRIMERO --</option>
                    </select>
                    <!-- Este contenedor se llenará dinámicamente con los checkboxes de superficies -->
                    <input type="hidden" name="superficiesData" id="superficiesInput" value="">

                    <div id="contenedorCheckboxes" name="contenedorCheckbox" style="margin-top: 20px;text-align:left; font-size:15px; "></div>
                    <input type="text" name="valorPorcentaje" id="porcent" class="form-control" style="margin-top: 15px; font-size: 170%; width: 100%" value="100" readonly>


                    <legend style="border-bottom: dotted; margin-top:30px "></legend>
                    <label style="margin-top: 10px;" for="area">REPORTE DE CORRECTIVOS</label>
                    <div class="col-md-6" style="margin-top:20px">
                      <label for="inspeccionCalidad" style="margin-top:2%">RESPONSABLE</label>
                      <input type="text" name="inspeccionResponsable" id="inspeccionCalidad" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>
                    <div class="col-md-6" style="margin-top:20px">
                      <label for="inspeccionCalidad1" style="margin-top:2%">RESPONSABLE CORRECCIÓN</label>
                      <input type="text" name="inspeccionResponsable1" id="inspeccionCalidad1" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>
                    <div class="col-md-6">
                      <label for="inspeccionObservaciones">OBSERVACIONES</label><br>
                      <textarea name="inspeccionObservaciones" id="inspeccionObservaciones" class="form-control" rows="4"></textarea>
                    </div>
                
                    <div class="col-md-6">
                      <label for="inspeccionCalidad">APROBÓ</label>
                      <input type="text" name="inspeccionAprobo" id="inspeccionAprobo" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>
                    <div class="col-md-6">
                      <label for="inspeccionCalidad">VERIFICO</label>
                      <input type="text" name="inspeccionVerifico" id="inspeccionVerifico" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>

                  </div>
                  <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                    

                  </div>
              
                </div>
           
                <div class="tab-pane fade" id="sendControl" role="tabpanel" aria-labelledby="sendControl-tab">
                  <div class="container-fluid" style="font-size: small; display:contents">

                  <button class="btn btn-light btn-sm mb-4 btnliberacion" type="button" style="background-color:#008a0f; color:white" id="btnCargarInspeccion">CARGAR TABLA</button>
                    <div class="table-responsive" style="overflow-x: auto;">
                      <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblInspeccionOperativa">
                        <thead style="vertical-align: revert;">
                          <tr>
                            <th scope="col">#</th>
                            <th scope="col">Fecha</th>
                            <th scope="col" style="min-width:150px">Area</th>
                            <th scope="col">Porcentaje Cumplimiento</th>
                            <th scope="col" style="min-width:200px">Observaciones</th>
                            <th scope="col">Responsable Inspeccion</th>
                            <th scope="col">Responsable correcion</th>
                            <th scope="col">APROBÓ</th>
                            <th scope="col">VERIFICO</th>

                            <!-- Nuevos campos: Seleccionadora y Procesos -->
                            <th scope="col">Banda transportadora de seleccionadora</th>
                            <th scope="col">Pateadores de teflón de seleccionadora</th>
                            <th scope="col">Embudos</th>
                            <th scope="col">Mesa de tiqueteado</th>
                            <th scope="col">Tiqueteadoras</th>
                            <th scope="col">Seleccionadora</th>
                            <th scope="col">Mesas de despacho</th>
                            <th scope="col">Básculas / grameras</th>
                            <th scope="col">Selladora</th>
                            <th scope="col">Máquina de paletizado</th>
                            <th scope="col">Delantales</th>

                            <!-- Nuevos campos: Áreas y Utensilios Generales -->
                            <th scope="col">Carritos</th>
                            <th scope="col">Varillas</th>
                            <th scope="col">Canecas de basura</th>
                            <th scope="col">Cortinas</th>
                            <th scope="col">Estibas</th>
                            <th scope="col">Estibadores</th>
                            <th scope="col">Puertas de cuartos, túneles y containers</th>
                            <th scope="col">Paredes</th>
                            <th scope="col">Pisos, desagües y rejillas</th>
                            <th scope="col">Estructura y recipiente de punto de desinfección</th>
                            <th scope="col">Techos(Condensacion)</th>
                            <th scope="col">Manguera y soporte</th>
                            <th scope="col">Muelle</th>
                            <th scope="col">Area exterior del muelle</th>
                            <th scope="col">Lamparas</th>
                    
                              

                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>

              </div>
              <div class="card-footer border-top border-white">
                <div class="row align-items-center g-3">
                  <div class="col-md-6">
                    <div class="reloj-container">
                      <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                      <p id="fecha" class="mb-2">Cargando fecha...</p>
                      <p class="mb-0 user-info">
                        <i class='bx bx-user-circle'></i> Usuario: <strong>
                          <?php echo $iduser; ?>
                        </strong>
                      </p>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="d-grid gap-2">
                        <button type="submit" name="formliberacion" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-send'></i> ENVIAR LIBERACIÓN
                      </button>
                    

                    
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
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>



<script src="../JS/reloj.js"></script> 

<script src="../CONTROLTABLAS.JS/FOR-S-CCI-75.js?v=<?php echo time(); ?>"></script> 
<script src="../INPUTS/FOR-S-CCI-75.js?v=<?php echo time(); ?>"></script> 
<script src="../JS/permisos-global.js"></script>

</html>

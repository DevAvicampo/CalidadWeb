<?php 
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️

// NOTA: Asegúrate de que el archivo de conexión a la base de datos esté incluido antes de esto
// para que la variable $conexion funcione en los Select de productos.
// include '../conexion.php'; 
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-44</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">   
     <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    <style>
        /* Estilos personalizados del diseño referencia */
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
        /* Estilo para separar visualmente Producto 1 de Producto 2 */
        .seccion-producto {
            border: 1px dashed white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: rgba(255, 255, 255, 0.1);
        }
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh; /* Para que el fondo cubra toda la pantalla */
          }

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
            <form id="formTemperaturaLiberacion" method="POST" action="../../BACKEND/controller/FOR-S-CCI-44.php">
            
                <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                    
                    <div class="card-header border-bottom border-white mb-4">
                      <h5 class="text-center mt-2 mb-0">FOR-S-CCI-44 - LIBERACIÓN DE PRODUCTOS DE TÚNELES</h5>
                    </div>
<div class="container-fluid">
                    <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="formControlLiberacion-tab" data-bs-toggle="tab" href="#tabFormControl" role="tab" aria-controls="tabFormControl" aria-selected="true">
                                    FORMATO
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="sendControlLiberacion-tab" data-bs-toggle="tab" href="#tabSendControl" role="tab" aria-controls="tabSendControl" aria-selected="false">
                                    CONSULTAR CONTROL
                                </a>
                            </li>
                        </ul>
                        </div>
<div class="card-body" style="background-color: rgb(255 138 55);">
                        <div class="tab-content">

                            <div class="tab-pane fade show active" id="tabFormControl" role="tabpanel" aria-labelledby="formControlLiberacion-tab">
                                <div class="row text-center justify-content-center">
                                    
                                    <small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
                                        " Temperatura para Producto congelado: -18°C "
                                    </small>
                                    <hr class="mb-4" style="border-top: dotted 8px black;">
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="liberacionHora" class="form-label">HORA</label>
                                        <input type="time" name="liberacionHora" id="liberacionHora" class="form-control form-control-lg">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="TempAmbienteTunel" class="form-label">TEMPERATURA TÚNEL (°C)</label>
                                        <input type="number" class="form-control form-control-lg" name="TempAmbienteTunel" id="TempAmbienteTunel" placeholder="°C" step="0.01">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="controlTunel" class="form-label"># TÚNEL</label>
                                        <select name="controlTunel" id="controlTunel" class="form-select form-select-lg">
                                            <option value="" selected hidden>Selecciona...</option>
                                            <option value="Trolley Linea 1">Trolley Linea 1</option>
                                            <option value="Trolley Linea 2">Trolley Linea 2</option>
                                            <option value="Trolley Linea 3">Trolley Linea 3</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mt-2">
                                        <div class="seccion-producto">
                                            <h6 class="text-start border-bottom pb-2">DATOS PRODUCTO 1</h6>
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="productoControlLiberacion" class="form-label">PRODUCTO</label>
                                                    <select name="productoControlLiberacion" id="productoControlLiberacion" class="form-select form-select-lg">
                                                        <option value="" selected hidden>Seleccionar Producto</option>
                                                        <?php
                                                        // Validar que exista conexión antes de consultar
                                                        if(isset($conexion)) {
                                                            $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                                <option value="<?php echo $ITEM[1] . " - " . $ITEM[2]; ?>">
                                                                    <?php echo $ITEM[1] . " - " . $ITEM[2]; ?>
                                                                </option>
                                                            <?php } 
                                                        } else {
                                                            echo "<option value=''>Error: BD No conectada</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="liberacionFechaVencimiento" class="form-label">FECHA VENCIMIENTO</label>
                                                    <input type="text" name="liberacionFechaVencimiento" class="form-control form-control-lg text-uppercase" id="liberacionFechaVencimiento">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="controlTempLiberacion" class="form-label">TEMP. PRODUCTO (°C)</label>
                                                    <input type="number" class="form-control form-control-lg" name="controlTempLiberacion" id="controlTempLiberacion" placeholder="°C" step="0.01">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="loteLiberacion" class="form-label">LOTE</label>
                                                    <input type="text" name="loteLiberacion" class="form-control form-control-lg text-uppercase" id="loteLiberacion">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="seccion-producto">
                                            <h6 class="text-start border-bottom pb-2">DATOS PRODUCTO 2 (Opcional)</h6>
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="productoControlLiberacion2" class="form-label">PRODUCTO</label>
                                                    <select name="productoControlLiberacion2" id="productoControlLiberacion2" class="form-select form-select-lg">
                                                        <option value="" selected hidden>Seleccionar Producto</option>
                                                        <?php
                                                        if(isset($conexion)) {
                                                            // Reiniciamos el puntero si es necesario o hacemos nueva consulta
                                                            $PRO2 = mysqli_query($conexion, "SELECT * FROM itemss");
                                                            while ($ITEM2 = mysqli_fetch_row($PRO2)) { ?>
                                                                <option value="<?php echo $ITEM2[1] . " - " . $ITEM2[2]; ?>">
                                                                    <?php echo $ITEM2[1] . " - " . $ITEM2[2]; ?>
                                                                </option>
                                                            <?php }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="liberacionFechaVencimiento2" class="form-label">FECHA VENCIMIENTO</label>
                                                    <input type="text" name="liberacionFechaVencimiento2" class="form-control form-control-lg text-uppercase" id="liberacionFechaVencimiento2">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="controlTempLiberacion2" class="form-label">TEMP. PRODUCTO (°C)</label>
                                                    <input type="number" class="form-control form-control-lg" name="controlTempLiberacion2" id="controlTempLiberacion2" placeholder="°C" step="0.01">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="loteLiberacion2" class="form-label">LOTE</label>
                                                    <input type="text" name="loteLiberacion2" class="form-control form-control-lg text-uppercase" id="loteLiberacion2">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mb-3 mt-3">
                                        <label for="liberacionTempObservaciones" class="form-label">OBSERVACIONES O CORRECTIVAS</label>
                                        <textarea class="form-control" style="border-radius: 5px;" name="liberacionTempObservaciones" id="liberacionTempObservaciones" rows="2"></textarea>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="liberacionResponsable" class="form-label">RESPONSABLE</label>
                                        <input type="text" class="form-control form-control-lg" name="liberacionResponsable" id="liberacionResponsable">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="liberacionAprobo" class="form-label">APROBÓ</label>
                                        <input type="text" class="form-control form-control-lg" name="liberacionAprobo" id="liberacionAprobo">
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade" id="tabSendControl" role="tabpanel" aria-labelledby="sendControlLiberacion-tab">
                                <div class="text-center mb-3">
                                    <button class="btn btn-light btn-sm btnControlTemperaturaLiberacion" type="button">
                                        <i class='bx bx-table'></i> CARGAR TABLA
                                    </button>
                                </div>
                               <div class="table-responsive" style="overflow-x: auto;">
                                    <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;"
                                           id="tblControlTemperaturaLiberacion">
                                        <thead style="vertical-align:revert;">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Hora</th>
                                                <th scope="col" style="min-width:100px">Fecha</th>
                                                <th scope="col"># Tunel</th>
                                                <th scope="col" style="min-width:200px">Producto</th>
                                                <th scope="col" style="min-width:100px">Lote</th>
                                                <th scope="col">Vencimiento</th>
                                                <th scope="col">Temp. Prod °C</th>
                                                <th scope="col" style="min-width:200px">Producto 2</th>
                                                <th scope="col" style="min-width:100px">Lote 2</th>
                                                <th scope="col">Vencimiento 2</th>
                                                <th scope="col">Temp. Prod 2 °C</th>
                                                <th scope="col">Temp. Tunel °C</th>
                                                <th scope="col" style="min-width:200px">Observacion</th>
                                                <th scope="col">Responsable</th>
                                                <th scope="col">Aprobó</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                            
                        </div>
                        </div>
                        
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
                                      
                                <button type="submit" name="formTemperaturaLiberacion" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
            
            </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>


<script src="../JS/reloj.js"></script> 
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-44.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-44.js"></script> 

<script src="../JS/permisos-global.js"></script>

</body>
</html>
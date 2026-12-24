<?php 
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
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
    <title>CALIDADWEB - FOR-S-CCI-62</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
          <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    <style>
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
        /* Ajuste para que la tabla no se vea apretada */
        #sendLimpiezaDesinfeccion {
            padding: 20px;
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
    <form id="formcontrolLimpiezaDesinfeccion" method="POST" action="../../BACKEND/controller/FOR-S-CCI-62.php">
        <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0"> FOR-S-CCI-62 CONTROL DE CONSUMO DE SUSTANCIA DE LIMPIEZA Y DESINFECCION OPERATIVAS</h5>
            </div>
            <div class="container-fluid">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="limpiezaDesinfeccion-tab" data-bs-toggle="tab" href="#tab-form" role="tab">FORMATO</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="sendLimpiezaDesinfeccion-tab" data-bs-toggle="tab" href="#sendLimpiezaDesinfeccion" role="tab">CONSULTAR CONTROL</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab-form" role="tabpanel">
                                    <div class="p-4">
                                        <div class="row text-center" style="font-size:larger;">
                                            <div class="col-md-6 mt-4">
                                                <label for="sustancia">Sustancia</label>
                                                <select class="form-select" name="sustancia" id="sustancia">
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="Hipoclorito Sodio">Hipoclorito Sodio</option>
                                                    <option value="Amonio Cuaternario">Amonio Cuaternario</option>
                                                    <option value="Acido Peracetico">Acido Peracetico</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <label for="areasConsumoSustancias">Areas</label>
                                                <select class="form-select" name="areasConsumoSustancias" id="areasConsumoSustancias" required>
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="EMPAQUE DE VISCERAS">EMPAQUE DE VISCERAS</option>
                                                    <option value="EMPAQUE DE CANAL">EMPAQUE DE CANAL</option>
                                                    <option value="DESPRESE Y MARINADO">DESPRESE Y MARINADO</option>
                                                    <option value="FILETEO DE POLLO">FILETEO DE POLLO</option>
                                                    <option value="FILETEO DE PAVOS">FILETEO DE PAVOS</option>
                                                    <option value="POST PROCESOS">POST PROCESOS</option>
                                                    <option value="ALMACENAMIENTO">ALMACENAMIENTO</option>
                                                    <option value="DESPACHOS">DESPACHOS</option>
                                                    <option value="CARNES MOLIDAS">CARNES MOLIDAS</option>
                                                    <option value="RESELECCION">RESELECCION</option>
                                                    <option value="CALIDAD">CALIDAD</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <label for="cantidadConsumo">Cantidad (mL)</label>
                                                <input type="number" class="form-control" name="cantidadConsumo" id="cantidadConsumo" required>
                                            </div>
                                            <div class="col-md-6 mt-4">
                                                <label for="observacionConsumo">Observaciones</label>
                                                <textarea name="observacionConsumo" id="observacionConsumo" class="form-control" rows="3" required></textarea>
                                            </div>
                                            <div class="col-md-6 mt-4 mb-4">
                                                <label for="entregoConsumo">Entregó</label>
                                                <input type="text" id="entregoConsumo" name="entregoConsumo" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Cédula líder" required>
                                            </div>
                                            <div class="col-md-6 mt-4 mb-4">
                                                <label for="aproboConsumo">Aprobó</label>
                                                <input type="text" name="aproboConsumo" id="aproboConsumo" class="form-control" style="height: 62px;" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="sendLimpiezaDesinfeccion" role="tabpanel">

                                    <button class="btn btn-light btn-sm mb-4 btnLimpiezaDesinfeccion" type="button">CARGAR TABLA</button>
                                        <div class="table-responsive" style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblLimpiezaDesinfeccion">
                                                <thead style="vertical-align:revert;">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th style="min-width:100px">Fecha</th>
                                                        <th style="min-width:200px">Sustancia</th>
                                                        <th style="min-width:200px">Area</th>
                                                        <th>Cantidad (mL)</th>
                                                        <th style="min-width:250px">Observaciones</th>
                                                        <th style="min-width:300px">Entregó</th>
                                                        <th style="min-width:100px">Aprobó</th>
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
                                            <i class='bx bx-user-circle'></i> Usuario: <strong>
                                                <?php echo $iduser; ?>
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-center">
                                        <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                                            <button type="submit" name="formcontrolLimpiezaDesinfeccion" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
                                                <i class='bx bx-send'></i> ENVIAR REPORTE
                                            </button>
                                            <button type="button" class="btn btn-light" onclick="window.location.href = '../mainJefe.php';">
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
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-62.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-62.js"></script> 

<script src="../JS/permisos-global.js"></script>

</body>
</html>
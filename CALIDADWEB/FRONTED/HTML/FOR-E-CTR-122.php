<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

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
    <title>CALIDADWEB -  FOR-E-CTR-122</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css"/>
    
    <!-- JavaScript -->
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
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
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
    <form id="formEmpaque" method="POST" action="../../BACKEND/controller/FOR-E-CTR-122.php">
        <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0">
                    <i class='bx bx-droplet'></i> FOR-E-CTR-122-CONTROL-MATERIAL-DE-EMPAQUE
                </h5>
            </div>
            <div class="container-fluid">
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-header">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="formato-tab" data-bs-toggle="tab" href="#formato" role="tab" aria-controls="formato" aria-selected="true"> <i class='bx bx-edit'></i> FORMATO</a>

                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="sendEmpaque-tab" data-bs-toggle="tab" href="#sendEmpaque" role="tab" aria-controls="sendEmpaque" aria-selected="false"> <i class='bx bx-search'></i> CONSULTAR CONTROL </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content">

                                <!-- TAB: FORMATO -->
                                <div class="tab-pane fade show active" id="formato" role="tabpanel" aria-labelledby="formato-tab">

                                    <!-- SECCIÓN: DATOS PRINCIPALES -->
                                    <div class="section-container">
                                        <div class="row g-3">

                                            <div class="col-md-6">
                                                <label for="ControlEmpaFecha" class="form-label">
                                                    <i class='bx bx-calendar'></i> FECHA
                                                </label>
                                                <input type="date" name="ControlEmpaFecha" id="ControlEmpaFecha" class="form-control form-control-lg" >
                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaFechaV" class="form-label">
                                                    <i class='bx bx-calendar'></i> FECHA DE VENCIMIENTO
                                                </label>
                                                <input type="date" name="ControlEmpaFechaV" id="ControlEmpaFechaV" class="form-control form-control-lg" >
                                            </div>

                                            <div class="col-md-6">
                                                <label for="ControlEmpaProduct" class="form-label">
                                                    <i class='bx bx-test-tube'></i> PRODUCTO
                                                </label>
                                                <input type="text" name="ControlEmpaProduct" id="ControlEmpaProduct" class="form-control form-control-lg" placeholder="PRODUCTOS" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaTermi" class="form-label">
                                                    <i class='bx bx-test-tube'></i> LOTE PRODUCTO TERMINADO
                                                </label>
                                                <input type="text" name="ControlEmpaTermi" id="ControlEmpaTermi" class="form-control form-control-lg" placeholder="Productos terminados" style="text-transform: uppercase;" >

                                            </div>

                                            <div class="col-md-6">
                                                <label for="ControlEmpaCanti" class="form-label">
                                                    <i class='bx bx-droplet'></i> CANTIDAD (UNIDADES)
                                                </label>
                                                <input type="number" name="ControlEmpaCanti" id="ControlEmpaCanti" class="form-control form-control-lg" placeholder="0.0" step="0.1" >

                                            </div>


                                            <div class="col-md-6">
                                                <label for="ControlEmpaRegis" class="form-label">
                                                    <i class='bx bx-test-tube'></i> REGISTRO SANITARIO
                                                </label>
                                                <input type="text" name="ControlEmpaRegis" id="ControlEmpaRegis" class="form-control form-control-lg" placeholder="Registro Sanitario" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaMate" class="form-label">
                                                    <i class='bx bx-test-tube'></i> MATERIAL DE EMPAQUE
                                                </label>
                                                <input type="text" name="ControlEmpaMate" id="ControlEmpaMate" class="form-control form-control-lg" placeholder="Material Empaque" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaLibe" class="form-label">
                                                    <i class='bx bx-test-tube'></i> LOTE MATERIAL EMPAQUE
                                                </label>
                                                <input type="text" name="ControlEmpaLibe" id="ControlEmpaLibe" class="form-control form-control-lg" placeholder=" Lote Material Empaque" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaRespo" class="form-label">
                                                    <i class='bx bx-test-tube'></i> RESPONSABLE
                                                </label>
                                                <input type="text" name="ControlEmpaRespo" id="ControlEmpaRespo" class="form-control form-control-lg" placeholder="Responsable " style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaVerificado" class="form-label">
                                                    <i class='bx bx-user-check'></i> VERIFICADO POR
                                                </label>
                                                <input type="text" name="ControlEmpaVerificado" id="ControlEmpaVerificado" class="form-control form-control-lg" placeholder="Verificado por:" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaObser" class="form-label">
                                                    <i class='bx bx-wrench'></i> OBSERVACION:
                                                </label>
                                                <input type="text" name="ControlEmpaObser" id="ControlEmpaObser" class="form-control form-control-lg" placeholder="Ej: Observacion por:" style="text-transform: uppercase;" >

                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlEmpaAprobó" class="form-label">
                                                    <i class='bx bx-check-double'></i> APROBÓ
                                                </label>
                                                <input type="text" name="ControlEmpaAprobó" id="ControlEmpaAprobó" class="form-control form-control-lg" placeholder="Aprobo por:" style="text-transform: uppercase;" >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- TAB: CONSULTA -->
                                <div class="tab-pane" id="sendEmpaque" role="tabpanel" aria-labelledby="sendEmpaque-tab">

                                    <div class="text-center mb-4">
                                        <button class="btn btn-light btn-sm mb-4 btnEmpaque" type="button">CARGAR TABLA</button>

                                    </div>

                                    <div class="table-responsive" style="overflow-x: auto;">
                                        <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblEmpaque">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Fecha</th>
                                                    <th scope="col">Producto</th>
                                                    <th scope="col">Lote producto terminado</th>
                                                    <th scope="col">Fecha de vencimiento</th>
                                                    <th scope="col">Cantidad (Unidades)</th>
                                                    <th scope="col">Registro sanitario</th>
                                                    <th scope="col">Material de empaque</th>
                                                    <th scope="col">Lote material de empaque</th>
                                                    <th scope="col">Observación</th>
                                                    <th scope="col">Responsable</th>
                                                    <th scope="col">Verificado por</th>
                                                    <th scope="col">Aprobó</th>
                                                   
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="15" class="text-center">
                                                        <i class='bx bx-loader bx-spin'></i> Presione "CARGAR DATOS" para mostrar registros
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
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
                                <i class='bx bx-user-circle'></i> Usuario: <strong>
                                    <?php echo $iduser; ?>
                                </strong>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-grid gap-2">
                            <button type="submit" name="formEmpaque" id="controlEnviar" class="btn btn-light btn-lg shadow">
                                <i class='bx bx-send'></i> ENVIAR REPORTE
                            </button>
                            <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
                                <i class='bx bx-x'></i> CANCELAR
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>


<script src="../JS/reloj.js"></script> 

<script src="../CONTROLTABLAS.JS/FOR-E-CTR-122.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-E-CTR-122.js"></script> </body>

<script src="../JS/permisos-global.js"></script>

</html>
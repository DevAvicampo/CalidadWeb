<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

// El ID de usuario se toma de la sesión, si no existe, se muestra un mensaje.
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';

// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️

// Título y código del formato para esta página
$form_code = "FOR-S-CCI-74 LIMPIEZA Y DESINFECCION DE LAS AGUJAS INYECTADORAS";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - <?php echo $form_code; ?></title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- ⬇️⬇️⬇️ SISTEMA DE PERMISOS - VARIABLES GLOBALES ⬇️⬇️⬇️ -->
>
    <!-- ⬆️⬆️⬆️ FIN VARIABLES GLOBALES ⬆️⬆️⬆️ -->
  <script>
    const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
    const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
</script>
    <style>
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh;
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
        .form-control-lg {
            height: 62px;
            font-size: 1.25rem;
        }
        .nav-tabs .nav-link.active {
            background-color: rgb(255 138 55) !important;
            color: white !important;
        }
        .nav-tabs .nav-link {
            background-color: #f0f0f0;
            color: black;
        }
    </style>
</head><style>
    /* Si no es admin, ocultamos por CSS preventivamente */
    body:not(.is-admin) .columna-acciones {
        display: none !important;
    }
</style>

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
    <form id="formInyectadora" method="POST" action="../../BACKEND/controller/FOR-S-CCI-74.php">
        <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
            
            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0"><?php echo $form_code; ?></h5>
            </div>

            <div class="container-fluid">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist" id="bologna-list-inyectadora">
                                <li class="nav-item">
                                    <a class="nav-link active" id="formInyectadora-tab" data-bs-toggle="tab" href="#agujasInyectadora" role="tab" aria-controls="agujasInyectadora" aria-selected="true" onclick="pequeño()">
                                        FORMATO
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="controlInyectadora-tab" data-bs-toggle="tab" href="#sendInyectadora" role="tab" aria-controls="sendInyectadora" aria-selected="false" onclick="pequeño()">
                                        CONSULTAR CONTROL
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content">
                                <!-- TAB 1: FORMATO -->
                                <div class="tab-pane fade show active" id="agujasInyectadora" role="tabpanel" aria-labelledby="formInyectadora-tab">
                                    <div class="row text-center justify-content-center" style="font-size:larger;">
                                        <small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
                                            " REGISTRO DE LIMPIEZA Y DESINFECCIÓN "
                                        </small>
                                        <hr class="mb-4" style="border-top: dotted 8px black;">

                                        <div class="col-md-4 mb-3">
                                            <label for="horaInyectadora" class="form-label">HORA</label><br>
                                            <input type="time" name="horaInyectadora" id="horaInyectadora" class="form-control form-control-lg" required style="text-transform:uppercase;">
                                        </div>
                                        <div class="col-md-8 mb-3"></div>

                                        <div class="col-md-6 mb-3">
                                            <label for="inyectadora" class="form-label">INYECTADORA</label><br>
                                            <select class="form-select form-select-lg" name="inyectadora" id="inyectadora" required>
                                                <option value="" selected hidden>Seleccione Inyectadora</option>
                                                <option value="HENNEKEN-1">HENNEKEN-1 (168 Agujas)</option>
                                                <option value="HENNEKEN-2">HENNEKEN-2 (168 Agujas)</option>
                                                <option value="HENNEKEN-3">HENNEKEN-3 (168 Agujas)</option>
                                                <option value="nowicki (Pavos)">Nowicki (Pavos - 39 Agujas)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="vAgujasInyectadora" class="form-label">VERIFICACIÓN AGUJAS</label><br>
                                            <select class="form-select form-select-lg" id="vAgujasInyectadora" name="vAgujasInyectadora" required onchange="cambiarColor(this)">
                                                <option value="" selected hidden>Seleccionar</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                            </select>
                                        </div>

                                        <hr class="mt-3 mb-4" style="border-top: dotted 8px black;">

                                        <div class="col-md-6 mb-3">
                                            <label for="condicionInyectadora" class="form-label">CONDICIÓN FÍSICA</label><br>
                                            <select class="form-select form-select-lg" id="condicionInyectadora" name="condicionInyectadora" required onchange="cambiarColor(this)">
                                                <option value="" selected hidden>Seleccionar</option>
                                                <option value="Preoperativa">Preoperativa</option>
                                                <option value="Operativa">Operativa</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="estadoInyectadora" class="form-label">ESTADO (LIMPIEZA)</label><br>
                                            <select class="form-select form-select-lg" id="estadoInyectadora" name="estadoInyectadora" required onchange="cambiarColor(this)">
                                                <option value="" selected hidden>Seleccionar</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                            </select>
                                        </div>

                                        <hr class="mt-3 mb-4" style="border-top: dotted 8px black;">
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="LDInyectadora" class="form-label">LIMPIEZA Y DESINFECCIÓN</label><br>
                                            <select class="form-select form-select-lg" id="LDInyectadora" name="LDInyectadora" required onchange="cambiarColor(this)">
                                                <option value="" selected hidden>Seleccionar</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3"></div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="ObsInyectadora" class="form-label">OBSERVACIONES</label><br>
                                            <input type="text" name="ObsInyectadora" id="ObsInyectadora" class="form-control form-control-lg" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="correctivaInyectadora" class="form-label">ACCIÓN CORRECTIVA</label><br>
                                            <input type="text" name="correctivaInyectadora" id="correctivaInyectadora" class="form-control form-control-lg" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="responsableInyectadora" class="form-label">RESPONSABLE</label><br>
                                            <input type="text" class="form-control form-control-lg" name="responsableInyectadora" id="responsableInyectadora" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="aproboInyectadora" class="form-label">APROBÓ</label><br>
                                            <input type="text" name="aproboInyectadora" id="aproboInyectadora" class="form-control form-control-lg" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 2: CONSULTAR CONTROL -->
                                <div class="tab-pane fade" id="sendInyectadora" role="tabpanel" aria-labelledby="controlInyectadora-tab">
                                    <div class="text-center mb-3">
                                        <button class="btn btn-light btn-sm btnInyectadora" type="button">
                                            <i class='bx bx-table'></i> CARGAR TABLA
                                        </button>
                                    </div>
                                    <div class="table-responsive" style="overflow-x: auto;">
                                        <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblInyectadora">
                                            <thead style="vertical-align:revert;">
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col" style="min-width:200px">Fecha</th>
                                                    <th scope="col" style="min-width:100px">Hora</th>
                                                    <th scope="col" style="min-width:150px">Inyectadora</th>
                                                    <th scope="col" style="min-width:200px">Verificacion Agujas</th>
                                                    <th scope="col" style="min-width:200px">Condicion Física</th>
                                                    <th scope="col" style="min-width:150px">Estado</th>
                                                    <th scope="col" style="min-width:250px">Limpieza Y Desinfeccion</th>
                                                    <th scope="col" style="min-width:200px">Observaciones</th>
                                                    <th scope="col" style="min-width:200px">Correctiva</th>
                                                    <th scope="col" style="min-width:200px">Responsable</th>
                                                    <th scope="col">Aprobó</th>
                                                    <th scope="col">Acciones</th> <!-- Esta columna se ocultará si no es admin -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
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
                        <span id="tiempo" class="d-block h3 mb-1">00 : 00 : 00</span>
                        <p id="fecha" class="mb-2">Cargando fecha...</p>
                        <p class="mb-0 user-info">
                            <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                        </p>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-center">
                        <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;"> 
                            <button type="submit" name="formInyectadora" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
                                <i class='bx bx-send'></i> ENVIAR REPORTE
                            </button>
                            <button type="button" class="btn btn-light" id="cancelarGeneral" onclick="window.location.href = '../mainJefe.php';">
                                <i class='bx bx-x'></i> CANCELAR
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- Scripts base -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>

<!-- Tus scripts normales (NO TOCAR) -->
<script src="../JS/reloj.js"></script> 
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-74.js"></script> 
<script src="../INPUTS/FOR-S-CCI-74.js"></script> 



<script src="../JS/permisos-global.js"></script>


</body>
</html>
<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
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
    <title>FOR-S-CCI-82 VERIFICACION CANASTILLAS</title>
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
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh;
            /* Para que el fondo cubra toda la pantalla */
        }

        /* Estilos personalizados */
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

        /* Estilos para canvas de firma */
        #firmaVerificacionC {
            max-width: 100%;
            height: auto;
            border: 1px solid #ccc;
            /* Borde gris para mejor visibilidad */
            background-color: white;
            /* Fondo blanco para la firma */
            cursor: crosshair;
            margin-bottom: 10px;
        }

        /* Estilos para el select de cumplimiento */
        .bg-success {
            background-color: #198754 !important;
            color: white !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }

        .text-black {
            color: black !important;
        }

        .nav-link {
            cursor: pointer;
            /* Indica que los tabs son clickeables */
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
        <form id="formVerificacionCanastas" method="POST" action="../../BACKEND/controller/FOR-S-CCI-82.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white mb-3">
                    <h2 class="text-center mb-4 p-3 rounded shadow-sm">
                        FOR-S-CCI-82 VERIFICACIÓN CANASTILLAS
                    </h2>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header" style="padding-top: 0px;">
                                <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="vCanastas-tab" data-bs-toggle="tab" href="#vCanastas" role="tab" aria-controls="vCanastas" aria-selected="true">FORMATO</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sendvCanastas-tab" data-bs-toggle="tab" href="#sendvCanastas" role="tab" aria-controls="sendvCanastas" aria-selected="false">CONSULTAR CONTROL</a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body" style="background-color: rgb(255 138 55); color: black">
                                <div class="tab-content mt-3">
                                    <div class="tab-pane active" id="vCanastas" role="tabpanel" aria-labelledby="vCanastas-tab">
                                        <div class="row" style="display: flex; text-align:center; font-size:larger;  justify-content:center;">
                                            <legend style="border-bottom: dotted; margin-bottom: 20px;font-size:xx-large">Datos de Verificación</legend>

                                            <div class="col-md-4 mb-3">
                                                <label for="plantaVerificacionC">PLANTA</label><br>
                                                <select class="form-select" name="plantaVerificacionC" id="plantaVerificacionC" required>
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y PRODUCCION</option>
                                                    <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="areaVerificacionC">Area</label><br>
                                                <select class="form-select" name="areaVerificacionC" id="areaVerificacionC" required>
                                                    <option value="" selected hidden>Selecciona...</option>

                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="horaVerificacionC">HORA</label><br>
                                                <input type="time" name="horaVerificacionC" id="horaVerificacionC" class="form-control" placeholder="" aria-describedby="helpId" required style="text-transform:uppercase;">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="canastaVerificacionC">Tipo Canastas</label><br>
                                                <select class="form-select" name="canastaVerificacionC" id="canastaVerificacionC" required>
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="Blanca">Blanca</option>
                                                    <option value="Multicolor">Multicolor</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="numeroVerificacionC"># de Verificadas</label><br>
                                                <input type="number" min="0" class="form-control" name="numeroVerificacionC" id="numeroVerificacionC" required>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="conformesVerificacionC"># de Conformes</label><br>
                                                <input type="number" min="0" class="form-control" name="conformesVerificacionC" id="conformesVerificacionC" required>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="desinfectadasVerificacionC"># de Desinfectadas</label><br>
                                                <input type="number" min="0" class="form-control" name="desinfectadasVerificacionC" id="desinfectadasVerificacionC" required>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="deterioroVerificacionC"># Rechazadas Por Deterioro</label><br>
                                                <input type="number" min="0" class="form-control" name="deterioroVerificacionC" id="deterioroVerificacionC" required>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="limpiezaVerificacionC"># Rechazadas Por Limpieza</label><br>
                                                <input type="number" min="0" class="form-control" name="limpiezaVerificacionC" id="limpiezaVerificacionC" required>
                                            </div>

                                            <div class="row" style="display: flex; text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px; justify-content:center; margin-top: 30px">
                                                <legend style="border-bottom: dotted; margin-bottom: 20px;font-size:xx-large">Control de Desinfección</legend>

                                                <div class="col-md-6 mb-4">
                                                    <label for="dVerificacionC">Desinfectante</label><br>
                                                    <select class="form-select" id="dVerificacionC" name="dVerificacionC">
                                                        <option value="" selected hidden>Seleccionar Tipo Desinfectante</option>
                                                        <option value="Acido Peracetico">Acido Peracetico</option>
                                                        <option value="Hipoclorito Sodio">Hipoclorito de Sodio</option>
                                                        <option value="Amonio Cuaternario">Amonio Cuaternario</option>
                                                        <option value="Otro">Otro (Especificar en Acciones)</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label for="concentracionVerificacionC">Concentración (ppm)</label><br>
                                                    <input type="text" class="form-control" id="concentracionVerificacionC" name="concentracionVerificacionC" readonly placeholder="Seleccione un desinfectante" required>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <label for="boquillasVerificacionC">Boquillas en funcionamiento</label><br>
                                                <input type="text" class="form-control" id="boquillasVerificacionC" name="boquillasVerificacionC" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Acciones Correctivas</label><br>
                                                <input type="text" name="accionesVerificacionC" id="accionesVerificacionC" class="form-control">
                                            </div>
                                            <div class="row justify-content-center">
                                                <div class="col-md-6 mb-4">
                                                    <label>responsable</label><br>
                                                    <input type="text" id="nombreProceso11" name="nombreProceso11" class="form-control" style="height: 50px; text-transform:uppercase;" placeholder="Escribe la cédula del responsable" required>
                                                </div>
                                                <div class="col-md-6 mb-4">
                                                    <label>colaborador</label><br>
                                                    <input type="text" id="nombreProceso12" name="nombreProceso12" class="form-control" style="height: 50px; text-transform:uppercase;" placeholder="Escribe la cédula del colaborador" required>
                                                </div>
                                                <div class="col-md-6 mb-4">
                                                    <label>verifico</label><br>
                                                    <input type="text" id="nombreProceso13" name="nombreProceso13" class="form-control" style="height: 50px; text-transform:uppercase;" placeholder="Escribe la cédula del verificador" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Aprobó</label><br>
                                                    <input type="text" name="aproboVerificacionC" id="aproboVerificacionC" class="form-control" style="height: 50px; text-transform:uppercase;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="sendvCanastas" role="tabpanel" aria-labelledby="sendvCanastas-tab">
                                        <button class="btn btn-light btn-sm mb-4 btnVerificacionC" type="button">CARGAR TABLA</button>
                                        <div class="table-responsive">
                                            <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblVerificacionC">
                                                <thead style="vertical-align: revert;">
                                                    <tr>
                                                        <th>#</th>
                                                        <th style="min-width:200px">Fecha</th>
                                                        <th style="min-width:200px">Planta</th>
                                                        <th style="min-width:100px">Hora</th>
                                                        <th style="min-width:200px">Area</th>
                                                        <th >Tipo Canastas</th>
                                                        <th ># de Verificadas</th>
                                                        <th ># de Conformes</th>
                                                        <th ># de Desinfectadas</th>
                                                        <th ># Rechazadas Por Deterioro</th>
                                                        <th ># Rechazadas Por Limpieza</th>
                                                        <th style="min-width:200px">Desinfectante</th>
                                                        <th >Concentracion (ppm)</th>
                                                        <th >Boquillas</th>
                                                        <th style="min-width:300px">Acciones Correctivas</th>
                                                        <th style="min-width:300px">Responsable</th>
                                                        <th style="min-width:300px">colaborador</th>
                                                        <th style="min-width:300px">Verifico</th>
                                                        <th style="min-width:200px">Aprobó</th>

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
                            <span id="tiempo" class="d-block h3 mb-1"> 00 : 00 : 00</span>
                            <p id="fecha" class="mb-2">Cargando fecha...</p>
                            <p class="mb-0 user-info">
                                <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                            </p>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-end">
                            <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                                <button type="submit" name="formVerificacionCanastas" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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

    <script src="../INPUTS/FOR-S-CCI-82.js"></script>
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-82.js"></script>

    <script src="../JS/permisos-global.js"></script>



    </script>

</body>

</html>

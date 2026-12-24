<?php
// Iniciar sesión
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Obtener usuario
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
    <title>CALIDADWEB - FOR-S-CCI-21</title>

    <!-- CSS -->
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

        #ControlCloroPlanta,
        #ControlCloroFecha,
        #ControlCloroHora {
            width: 100%;
            height: 38px;
            box-sizing: border-box;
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
    <form id="formControlCloro" method="POST" action="../../BACKEND/controller/FOR-S-CCI-21.php">

        <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0">
                    <i class='bx bx-droplet'></i> FOR-S-CCI-21 - CONTROL DE CLORO RESIDUAL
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
                                    <a class="nav-link" id="sendCloro-tab" data-bs-toggle="tab" href="#sendCloro" role="tab" aria-controls="sendCloro" aria-selected="false"> <i class='bx bx-search'></i> CONSULTAR CONTROL </a>

                                </li>
                            </ul>
                        </div>
                        <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content ">

                                <!-- TAB: FORMATO -->
                                <div class="tab-pane fade show active" id="formato" role="tabpanel" aria-labelledby="formato-tab">

                                    <!-- BANNER INFORMATIVO -->
                                    <div class="info-banner">
                                        <i class='bx bx-info-circle bx-sm'></i>
                                        <strong>Verificación de cloro residual entre 0.3 ppm y 2 ppm</strong>
                                    </div>

                                    <!-- SECCIÓN: DATOS PRINCIPALES -->
                                    <div class="section-container">
                                        <div class="row g-3">

                                            <div class="col-md-4">
                                                <label for="ControlCloroPlanta" class="form-label">
                                                    <i class='bx bx-wrench'></i> PLANTA
                                                </label>
                                                <select class="form-select" name="ControlCloroPlanta" id="ControlCloroPlanta" required>
                                                    <option value="" selected hidden>Selecciona planta...</option>
                                                    <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y PRODUCCION</option>
                                                    <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="ControlCloroFecha" class="form-label">
                                                    <i class='bx bx-calendar'></i> FECHA
                                                </label>
                                                <input type="date" name="ControlCloroFecha" id="ControlCloroFecha" class="form-control" required>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="ControlCloroHora" class="form-label">
                                                    <i class='bx bx-time'></i> HORA INICIAL
                                                </label>
                                                <input type="time" name="ControlCloroHora" id="ControlCloroHora" class="form-control" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="ControlCloroMuestra" class="form-label">
                                                    <i class='bx bx-test-tube'></i> PUNTO DE TOMA DE MUESTRA
                                                </label>
                                                <input type="text" name="ControlCloroMuestra" id="ControlCloroMuestra" class="form-control" placeholder="Ej: Tanque principal, Línea 1, etc."  required>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="ControlCloroCloro" class="form-label">
                                                    <i class='bx bx-droplet'></i> CLORO (PPM)
                                                </label>
                                                <input type="number" name="ControlCloroCloro" id="ControlCloroCloro" class="form-control" placeholder="0.0" step="0.01" required>

                                                <small class="text-white">
                                                    <i class='bx bx-info-circle'></i> Rango aceptable: 0.3 - 2.0 ppm
                                                </small>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- SECCIÓN: ACCIONES Y APROBACIONES -->
                                    <div class="section-container">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="ControlCloroCorrectivas" class="form-label">
                                                    <i class='bx bx-wrench'></i> ACCIONES CORRECTIVAS
                                                </label>
                                                <textarea class="form-control" name="ControlCloroCorrectivas" id="ControlCloroCorrectivas" rows="3" placeholder="Describa las acciones correctivas tomadas (si aplica)"></textarea>
                                                <small class="text-white">
                                                    <i class='bx bx-note'></i> Obligatorio si el valor está fuera del rango 0.3 - 2.0 ppm
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlCloroVerificado" class="form-label">
                                                    <i class='bx bx-user-check'></i> VERIFICADO POR
                                                </label>
                                                <input type="text" name="ControlCloroVerificado" id="ControlCloroVerificado" class="form-control form-control-lg" placeholder="Nombre de quien verificó" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="ControlCloroAprobo" class="form-label">
                                                    <i class='bx bx-check-double'></i> APROBÓ
                                                </label>
                                                <input type="text" name="ControlCloroAprobo" id="ControlCloroAprobo" class="form-control form-control-lg" placeholder="Nombre de quien aprobó" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- TAB: CONSULTA -->
                                <div class="tab-pane" id="sendCloro" role="tabpanel" aria-labelledby="sendCloro-tab">
                                    <div class="text-center mb-4">
                                        <button class="btn btn-light btn-sm mb-4 btnControlCloro" type="button">CARGAR TABLA</button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblControlCloro">
                                            <thead>
                                                <tr>
                                                    <th style="min-width:50px">Id</th>
                                                    <th style="min-width:100px">Planta</th>
                                                    <th style="min-width:100px">Fecha</th>
                                                    <th style="min-width:100px">Hora</th>
                                                    <th style="min-width:150px">Punto de Muestra</th>
                                                    <th>Cloro (ppm)</th>
                                                    <th style="min-width:150px">Acción Correctiva</th>
                                                    <th style="min-width:150px">Verificado Por</th>
                                                    <th style="min-width:150px">Aprobó</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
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
                            <button type="submit" name="formControlCloro" id="controlEnviar" class="btn btn-light btn-lg shadow">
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

<<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>
<script src="../JS/reloj.js"></script>
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-21.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-21.js"></script> </body>

<script src="../JS/permisos-global.js"></script>

</html>

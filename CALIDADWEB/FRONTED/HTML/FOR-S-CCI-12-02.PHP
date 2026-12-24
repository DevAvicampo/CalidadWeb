<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
//  FIN SISTEMA DE PERMISOS

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-38</title>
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

    /* Estilo para el contenedor general del formulario 95 que estaba oculto */
    #roturaCondicion {
        color: white;
        display: block !important;
        /* Asegura que se muestre */
    }

    /* Ajuste para los tabs dentro del card-body */
    .card-body .nav-tabs {
        margin-bottom: 0 !important;
        /* Elimina el margen inferior extra si el body ya tiene padding */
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
        <form id="formControlMPC" method="POST" action="../../BACKEND/controller/FOR-S-CCI-12-02.php">
            <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">
                <div class="card-header border-bottom border-white">
                    <h5 class="text-center mt-2 mb-0">FOR-S-CCI-12-02 CONTROL DE RECEPCION DE MATERIA PRIMA CARNICA</h5>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="formato-tab" data-bs-toggle="tab" href="#formato"
                                            role="tab">
                                            <i class='bx bx-edit'></i> FORMATO
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="controlMateriaCarnica-tab" data-bs-toggle="tab"
                                            href="#consultaMateriaCarnica" role="tab">
                                            <i class='bx bx-search'></i> CONSULTAR CONTROL
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="formato" role="tabpanel">
                                        <div class="section-container mb-5">
                                            <div class="text-center mb-3">
                                                <p class="mb-0"
                                                    style="font-size: 20px; text-shadow: 10px 10px 10px rgba(0,0,0,0.3);">
                                                    <i class='bx bx-error'></i> NOTA: Para la verificación de "PRESENCIA
                                                    DE PLUMA" solo aplica a mpc de pollo; se deben tomar el 30% de
                                                    canastas aleatoriamente y verificar la presencia de pluma. En esta
                                                    calificación debe indicar la cantidad de canastas que evidenció con
                                                    pluma y si no evidencia indicar NE:No Evidencia
                                                </p>
                                            </div>
                                            <div class="row g-3 mt-5">
                                                <div class="col-md-4 mt-5">
                                                    <label for="materiaPrima" class="form-label fw-bold">
                                                        <i class='bx bx-home'></i>MATERIA PRIMA
                                                    </label>
                                                    <select class="form-select" name="materiaPrima" id="materiaPrima"
                                                        required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Piel de pollo">Piel de Pollo</option>
                                                        <option value="Pasta Pollo">Pasta Pollo</option>
                                                        <option value="Emulsion de cerdo">Emulsion de cerdo</option>
                                                        <option value="Grasa de cerdo">Grasa de cerdo</option>
                                                        <option value="Carne industrial premium cerdo">Carne industrial
                                                            premium cerdo</option>
                                                        <option value="Piel de pollo">Carne oscura molida de pavo
                                                        </option>
                                                        <option value="Pechuga sin piel">Pechuga sin piel</option>
                                                        <option value="Trozos de pehcuga">Trozos de pechuga</option>
                                                        <option value="Filete pechuga pavo">Filete pechuga pavo</option>
                                                        <option value="Filete contramuslo de pavo">Filete contramuslo de
                                                            pavo</option>
                                                        <option value="Pernil de cerdo">Pernil de cerdo</option>
                                                        <option value="Piel de pollo">Piel de pollo</option>
                                                        <option value="Rebanado especial (grasa cerdo)">Rebanado
                                                            especial (grasa cerdo)</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <label for="proveedor" class="form-label fw-bold">
                                                        <i class='bx bx-bus'></i>PROVEEDOR
                                                    </label>
                                                    <select class="form-select" name="proveedor" id="proveedor"
                                                        required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Piku">Piku</option>
                                                        <option value="Cervalle">Cervalle</option>
                                                        <option value="Goloso">Goloso</option>
                                                        <option value="Insual">Insual</option>
                                                        <option value="San Marino">San Marino</option>
                                                        <option value="Don Pollo">Don Pollo</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <label for="peso" class="form-label fw-bold">
                                                        <i class='bx bx-shield'></i>PESO (KG)
                                                    </label>
                                                    <input type="number" class="form-control defecto-granja" id="peso"
                                                        name="peso" step="0.01" placeholder="0" required>

                                                </div>
                                                <div class="col-md-2 mt-4">
                                                    <label for="lote" class="form-label fw-bold">
                                                        <i class='bx bx-shield'></i>LOTE PROVEEDOR
                                                    </label>
                                                    <input type="text" class="form-control defecto-granja" id="lote"
                                                        name="lote" placeholder="0" required>
                                                </div>
                                                <div class="col-md-2 mt-4">
                                                    <label for="fechaV" class="form-label fw-bold">
                                                        <i class='bx bx-shield'></i>FECHA DE VENCIMIENTO
                                                    </label>
                                                    <input type="date" class="form-control defecto-granja" id="fechaV"
                                                        name="fechaV" placeholder="0" required>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ASPECTOS HIGIENICOS SANITARIOS DEL VEHICULO-->
                                        <div class="section-container"
                                            style="gap: 2rem; background-color: #b4b4b4; border-left: 5px solid #0d6efd; border-radius: 10px; padding: 1rem; margin-bottom: 1.5rem;">
                                            <div class="text-center mb-4">
                                                <h5 class="bg-light text-dark p-2 rounded d-inline-block">
                                                    <i class='bx bx-error-circle'></i>ASPECTOS HIGIENICOS SANITARIOS DEL
                                                    VEHICULO
                                                </h5>
                                            </div>
                                            <div class="row g-3 justify-content-center">
                                                <div class="col-md-4 mt-5 col-lg-2">
                                                    <label for="placa" class="form-label fw-bold">PLACA</label>
                                                    <input type="text" class="form-control" id="placa" name="placa"
                                                        placeholder="XXX000" required>
                                                </div>
                                                <div class="col-md-4 mt-4 col-lg-2">
                                                    <label for="thermoking" class="form-label fw-bold">EQUIPO THERMOKING
                                                    </label>
                                                    <select class="form-select" name="thermoking" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-4 col-lg-2">
                                                    <label for="paredesTecho" class="form-label fw-bold">PAREDES / TECHO
                                                    </label>
                                                    <select class="form-select" name="paredesTecho" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-4 col-lg-2">
                                                    <label for="puertasCortinas" class="form-label fw-bold">PUERTAS /
                                                        CORTINAS
                                                    </label>
                                                    <select class="form-select" name="puertasCortinas" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-4 col-lg-2">
                                                    <label for="carnetManipulador" class="form-label fw-bold">CARNET
                                                        MANIPULADOR
                                                    </label>
                                                    <select class="form-select" name="carnetManipulador" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARACTERISITICAS ORGANELEPTICAS -->
                                        <div class="section-container"
                                            style="gap: 2rem; background-color: #b4b4b4; border-left: 5px solid #198754; border-radius: 10px; padding: 1.5rem; margin-bottom: 1.5rem;">
                                            <div class="text-center mb-4">
                                                <h5 class="bg-light text-dark p-2 rounded d-inline-block">
                                                    <i class='bx bx-cog'></i>CARACTERISTICAS ORGANOLEPTICAS
                                                </h5>
                                            </div>
                                            <div class="row g-3 justify-content-center">
                                                <div class="col-md-4 mt-5 col-lg-2">
                                                    <label for="color" class="form-label fw-bold">COLOR

                                                    </label>
                                                    <select class="form-select" name="color" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-5 col-lg-2">
                                                    <label for="olor" class="form-label fw-bold">OLOR
                                                    </label>
                                                    <select class="form-select" name="olor" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-5 col-lg-2">
                                                    <label for="textura" class="form-label fw-bold">TEXTURA
                                                    </label>
                                                    <select class="form-select" name="textura" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mt-5 col-lg-2">
                                                    <label for="empaque" class="form-label fw-bold">EMPAQUE
                                                    </label>
                                                    <select class="form-select" name="empaque" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="No Cumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 mt-4 col-lg-2">
                                                    <label for="presenciaPluma" class="form-label fw-bold">PRESENCIA DE
                                                        PLUMA</label>
                                                    <input type="text" class="form-control" id="canalViscera"
                                                        name="presenciaPluma" required>
                                                </div>
                                                <div class="col-md-3 mt-5 col-lg-2">
                                                    <label for="temperaturaCuarto" class="form-label fw-bold">TC</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                        name="temperaturaCuarto" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-5">
                                            <div class="col-md-3 mt-4">
                                                <label for="loteRecepcion" class="form-label fw-bold">
                                                    <i class='bx bx-home'></i>LOTE DE RECEPCION
                                                </label>
                                                <input type="text" class="form-control" name="loteRecepcion" required>

                                            </div>
                                            <div class="col-md-2">
                                                <label for="aceptacionR" class="form-label fw-bold">
                                                    <i class='bx bx-bus'></i>ACEPTACION RECHAZO
                                                </label>
                                                <select class="form-select" name="aceptacionR" id="aceptacionR"
                                                    required>
                                                    <option value="" selected hidden>Seleccione...</option>
                                                    <option value="Aceptacion">Aceptacion</option>
                                                    <option value="Rechazo">Rechazo</option>
                                                    <option value="Retenido">Retenido</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="certificadoCalidad" class="form-label fw-bold">CERTIFICADO
                                                    DE
                                                    CALIDAD
                                                </label>
                                                <select class="form-select" name="certificadoCalidad" required>
                                                    <option value="" selected hidden>Seleccione...</option>
                                                    <option value="Cumple">Cumple</option>
                                                    <option value="No Cumple">No Cumple</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label for="paisOrigen" class="form-label fw-bold">
                                                    <i class='bx bx-shield'></i>PAIS DE ORIGEN
                                                </label>
                                                <input type="text" class="form-control" id="paisOrigen"
                                                    name="paisOrigen" required>
                                            </div>
                                            <div class="col-md-3 mt-4">
                                                <label for="consecutivo" class="form-label fw-bold">
                                                    <i class='bx bx-shield'></i>CONSECUTIVO
                                                </label>
                                                <input type="number" class="form-control defecto-granja"
                                                    id="consecutivo" name="consecutivo" placeholder="0" required>
                                            </div>
                                        </div>
                                        <div class="row mt-5">
                                            <div class="col-md-6">
                                                <label for="correctivas" class="form-label fw-bold">
                                                    <i class='bx bx-shield'></i>ACCIONES CORRECTIVAS
                                                </label>
                                                <textarea class="form-control" maxlength="250" name="correctivas"
                                                    required></textarea>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="correctivas" class="form-label fw-bold">
                                                    <i class='bx bx-shield'></i>OBSERVACIONES
                                                </label>
                                                <textarea class="form-control" maxlenght="250" name="observaciones"
                                                    required></textarea>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="section-container">
                                                <div class="row g-3 mt-5">
                                                    <div class="col-md-6">
                                                        <label for="verificado" class="form-label fw-bold">
                                                            <i class='bx bx-check-circle'></i> VERIFICADO POR:
                                                        </label>
                                                        <input type="text" name="verificado" id="verificado"
                                                            class="form-control" placeholder="Nombre de quien verificó"
                                                            required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="aprobo" class="form-label fw-bold">
                                                            <i class='bx bx-check-double'></i> APROBÓ:
                                                        </label>
                                                        <input type="text" name="aprobo" id="aprobo"
                                                            class="form-control" placeholder="Nombre de quien aprobó"
                                                            required>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- FIN TAB: FORMATO -->

                                    <!-- TAB: CONSULTA -->
                                    <div class="tab-pane fade" id="consultaMateriaCarnica" role="tabpanel"
                                        aria-labelledby="controlMateriaCarnica-tab">
                                        <div class="text-center mb-3">
                                            <button class="btn btn-light btn-sm mb-4 btnCargarMPC" type="button">
                                                <i class='bx bx-refresh'></i> CARGAR TABLA
                                            </button>
                                        </div>

                                        <div>
                                            <table class="table table-light table-striped table-hover text-center"
                                                style="width: 100%;" id="tblMPC">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th style="min-width:100px">Fecha</th>

                                                        <th style="min-width:150px">Materia Prima</th>
                                                        <th>Proveedor</th>
                                                        <th style="min-width:150px">Peso (Kg)</th>
                                                        <th>Lote Proveedor</th>
                                                        <th style="min-width:100px">Fecha Venc.</th>

                                                        <th style="min-width:100px">Placa</th>
                                                        <th>Thermoking</th>
                                                        <th style="min-width:100px">Paredes Techo</th>
                                                        <th style="min-width:100px">Puertas Cortinas</th>
                                                        <th>Carnet Manipulador</th>

                                                        <th style="min-width:100px">Color</th>
                                                        <th style="min-width:100px">Olor</th>
                                                        <th style="min-width:100px">Textura</th>
                                                        <th style="min-width:100px">Empaque</th>
                                                        <th>Presencia Pluma</th>
                                                        <th style="min-width:150px">TC</th>

                                                        <th>Lote Recepción</th>
                                                        <th>Aceptación / Rechazo</th>
                                                        <th>Certificado Calidad</th>
                                                        <th>País Origen</th>
                                                        <th>Consecutivo</th>

                                                        <th style="min-width:300px; max-width:300px">Correctivas</th>
                                                        <th style="min-width:300px; max-width:300px">Observaciones</th>
                                                        <th>Verificado</th>
                                                        <th>Aprobó</th>

                                                        <th></th>
                                                        <th></th>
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

                    <!-- FOOTER -->
                    <div class="card-footer border-top border-white">
                        <div class="row align-items-center g-3">
                            <div class="col-md-6">
                                <div class="reloj-container">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                                            <p id="fecha" class="mb-2">Cargando fecha...</p>
                                            <p class="mb-0 user-info">
                                                <i class='bx bx-user-circle'></i> Usuario:
                                                <strong><?php echo $iduser; ?></strong>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-grid gap-2">
                                    <button type="submit" name="formControlMPC" id="controlEnviar"
                                        class="btn btn-light btn-lg shadow">
                                        <i class='bx bx-send'></i> ENVIAR REPORTE
                                    </button>

                                    <button type="button" class="btn btn-outline-light btn-lg"
                                        onclick="window.location.href='../mainJefe.php';">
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

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js">
    </script>
    <script type="text/javascript"
        src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js">
    </script>
    <script src="../JS/reloj.js"></script>
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-12-02.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-12-02.js"></script>
</body>

<script src="../JS/permisos-global.js"></script>

</html>

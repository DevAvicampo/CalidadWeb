<?php
// 1. CONEXIÓN
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();

// Iniciar sesión
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// Obtener usuario
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';

$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-11 </title>

    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
    }

    textarea.form-control {
        resize: vertical;
    }

    .nav-tabs .nav-link {
        color: white;
    }

    .nav-tabs .nav-link.active {
        color: #ff8a37 !important;
        font-weight: bold;
        background-color: rgba(255, 255, 255, 0.2) !important;
    }

    .scanner-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
        max-width: 500px;
        margin: auto;
    }

    .scanner-title {
        font-weight: 700;
        color: #2d3436;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
        display: block;
    }

    /* El visor de la cámara */
    .scanner-viewport {
        position: relative;
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
        background: #000;
        box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.5);
    }

    .video-element {
        width: 100%;
        /* Ajustado al 100% del contenedor */
        display: block;
        min-height: 250px;
    }

    /* Efectos visuales de escaneo */
    .scan-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        /* Para que no interfiera con clics */
    }

    .scan-line {
        position: absolute;
        width: 100%;
        height: 3px;
        background: rgba(0, 255, 127, 0.7);
        box-shadow: 0 0 15px rgba(0, 255, 127, 0.9);
        animation: scanning 2.5s infinite ease-in-out;
    }

    @keyframes scanning {
        0% {
            top: 10%;
        }

        50% {
            top: 90%;
        }

        100% {
            top: 10%;
        }
    }

    /* Esquinas decorativas */
    .corner {
        position: absolute;
        width: 20px;
        height: 20px;
        border: 3px solid #ff0000;
    }

    .top-left {
        top: 20px;
        left: 20px;
        border-right: 0;
        border-bottom: 0;
    }

    .top-right {
        top: 20px;
        right: 20px;
        border-left: 0;
        border-bottom: 0;
    }

    .bottom-left {
        bottom: 20px;
        left: 20px;
        border-right: 0;
        border-top: 0;
    }

    .bottom-right {
        bottom: 20px;
        right: 20px;
        border-left: 0;
        border-top: 0;
    }

    /* Botón Moderno */
    .btn-modern {
        background: #2d3436;
        color: white;
        border-radius: 50px !important;
        padding: 12px 30px;
        border: none;
        transition: all 0.3s;
        width: 100%;
    }

    .btn-modern:hover,
    .btn-modern.active {
        background: #00b894 !important;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 184, 148, 0.4);
    }

    .btn-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 600;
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

    /* Formulario de reporte */
    #frenteBPM .form-label {
        font-weight: 600;
        margin-bottom: 4px;
    }

    #frenteBPM .form-control,
    #frenteBPM .form-select {
        font-size: 1rem;
        min-height: 42px;
    }

    .bloque-firma {
        background-color: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        padding: 15px;
    }

    /* Firma: ocupa el ancho disponible (máx. 500px) */
    #firmaBPM {
        width: 100%;
        max-width: 500px;
        height: 200px;
        background: white;
        border: 1px solid #333;
        border-radius: 8px;
        cursor: crosshair;
        touch-action: none;
    }

    /* estilo para los selects que usan select2 */
    .select2-container--default .select2-selection--multiple {
        min-height: 48px;
        padding: 0 8px;
        display: flex;
        align-items: center;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        padding: 0;
        margin: 0;
    }

    .select2-container--default .select2-selection--multiple .select2-search--inline {
        margin: 0;
    }

    .select2-container--default .select2-selection--multiple .select2-search__field {
        height: 32px;
        line-height: 32px;
        margin: 0;
        padding: 0 6px;
    }
    </style>
    <script>
    $(document).ready(function() {
        $('.select-multiple').select2({
            placeholder: "Selecciona una o más opciones",
            closeOnSelect: false,
            width: '100%'
        });
    });
    </script>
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

        <form id="formVeriFrenteBPM" method="POST" action="../../BACKEND/controller/FOR-S-CCI-11.php">
            <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

                <!-- HEADER -->
                <div class="card-header border-bottom border-white mb-4">
                    <h5 class="text-center mt-2 mb-0">
                        <i class='bx bx-droplet'></i> FOR-S-CCI-11-VERIFICACION DE DOTACION Y BPM
                    </h5>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">

                        <div class="card">

                            <!-- TABS PRINCIPALES -->
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="tab-reporte" data-bs-toggle="tab" data-bs-target="#frenteBPM" type="button" role="tab">
                                            REPORTE
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="tab-consultar" data-bs-toggle="tab" data-bs-target="#tblFrenteBPM" type="button" role="tab">
                                            CONSULTAR VERIFICACIONES
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body " style="background-color: rgb(255 138 55);">
                                <div class="tab-content mt-3">
                                    <div class="tab-pane active" id="frenteBPM" role="tabpanel">
                                        <div class="row g-3 text-center justify-content-center">
                                            <div class="col-md-12 mb-5">
                                                <div class="scanner-card">
                                                    <label class="scanner-title">ESCANEAR PERSONAL</label>

                                                    <div class="scanner-viewport">
                                                        <video id="preview" class="video-element"></video>

                                                        <div class="scan-overlay">
                                                            <div class="corner top-left"></div>
                                                            <div class="corner top-right"></div>
                                                            <div class="corner bottom-left"></div>
                                                            <div class="corner bottom-right"></div>
                                                            <div class="scan-line"></div>
                                                        </div>
                                                    </div>

                                                    <div class="container btn-group btn-group-toggle mt-4" data-toggle="buttons">
                                                        <label class="btn btn-modern">
                                                            <input type="radio" name="options" value="2" autocomplete="off">
                                                            <span class="btn-content">
                                                                <i class="camera-icon"></i> CAMARA TRASERA
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="inpNombreBPM" class="form-label">NOMBRE</label>
                                                <input class="form-control text-uppercase" type="text" name="inpNombreBPM" id="inpNombreBPM" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="QRCEDULA" class="form-label">CÉDULA</label><br>
                                                <input class="form-control text-uppercase" type="text" name="QRCEDULA" id="QRCEDULA" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="plantaroturacondi" class="form-label">PLANTA</label>
                                                <select class="form-select" id="plantaroturacondi" name="plantaChequeo1" required>
                                                    <option value="" selected hidden>Selecciona Planta</option>
                                                    <option value="Derivados Carnicos Pereira">DERIVADOS CARNICOS PEREIRA</option>
                                                    <option value="Beneficio y Produccion Pereira">BENEFICIO Y PRODUCCION PEREIRA</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="areasroturacondi" class="form-label">ÁREA</label>
                                                <select class="form-select" id="areasroturacondi" name="areasChequeo1" required>
                                                    <option value="" selected hidden>Selecciona Área</option>
                                                </select>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="selectFrenteBPM" class="form-label">OPCIONES QUE NO CUMPLE EL PERSONAL</label>
                                                <select class="form-select select-multiple" id="selectFrenteBPM" name="selectFrenteBPM[]" multiple onchange=" porcentajeBPM()">
                                                    <?php
                          $vd = "SELECT * FROM `verificadot`";
                          $dt = mysqli_query($conexion, $vd);
                          while ($dton = mysqli_fetch_row($dt)) { ?>
                                                    <option value="<?php echo $dton[1]; ?>">
                                                        <?php echo $dton[0] .
                                "-" .
                                $dton[1]; ?>
                                                    </option>
                                                    <?php }
                          ?>
                                                </select>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="selectRevesBPM" class="form-label">ACCIONES CORRECTIVAS</label>
                                                <select class="form-select select-multiple" id="selectRevesBPM" name="selectRevesBPM[]" multiple="multiple">
                                                    <option value="PM1-Si el personal no realiza adecuadamente el filtro sanitario, se realiza la observacion de la falencia e inmediatamente lo debe de ejectuar correctamente. Si es reiterativo se le realiza recordatorio de funciones">
                                                        PM1-Si el personal no realiza adecuadamente el filtro sanitario,
                                                        se realiza la observación de la falencia e inmediatamente lo
                                                        debe de ejectuar correctamente. Si es reiterativo se le realiza
                                                        recordatorio de funciones</option>
                                                    <option value="PM2-Si el personal operativo presenta algún tipo de accesorio o ropa de calle de color oscuro debajo del uniforme, se debe exigir el retiro inmediato de estas pertenencias. Si es reiterativo se le solicitar recordatorio de funciones">
                                                        PM2-Si el personal operativo presenta algún tipo de accesorio o
                                                        ropa de calle de color oscuro debajo del uniforme, se debe
                                                        exigir el retiro inmediato de estas pertenencias. Si es
                                                        reiterativo se le solicitar recordatorio de funciones</option>
                                                    <option value="PM3-Si el personal hace caso omiso de las recomendaciones o exigencias dadas se realizara un recordatorio de funciones. ">
                                                        PM3-Si el personal hace caso omiso de las recomendaciones o
                                                        exigencias dadas se realizará un recordatorio de funciones.
                                                    </option>
                                                    <option value="PM4-Si el personal llega con lociones o cremas corporales se le prohíbe el ingreso a la planta. ">
                                                        PM4-Si el personal llega con lociones o cremas corporales se le
                                                        prohíbe el ingreso a la planta. </option>
                                                    <option value="PM5-Si se presenta al lugar de trabajo con el uniforme sucio o incompleto al iniciar jornada, se pide el cambio inmediato y se le realizara recordatorio de funciones. ">
                                                        PM5-Si se presenta al lugar de trabajo con el uniforme sucio o
                                                        incompleto al iniciar jornada, se pide el cambio inmediato y se
                                                        le realizará recordatorio de funciones. </option>
                                                    <option value="PM6-Si el personal presenta unas largas y sucias, se le realizara la observación para el corte inmediato de las unas y la limpieza de las mismas">
                                                        PM6-Si el personal presenta uñas largas y sucias, se le
                                                        realizará la observación para el corte inmediato de las uñas y
                                                        la limpieza de las mismas</option>
                                                    <option value="PM7-Si el personal se encuentra comiendo cualquier clase de alimento en el area de proceso será retirado inmediatamente de su puesto de trabajo y se remite a control de calidad para brindarle una capacitacion sobre el cumplimiento de las BPM y se le hace un recordatorio de funciones.">
                                                        PM7-Si el personal se encuentra comiendo cualquier clase de
                                                        alimento en el área de proceso será retirado inmediatamente de
                                                        su puesto de trabajo y se remite a control de calidad para
                                                        brindarle una capacitación sobre el cumplimiento de las BPM y se
                                                        le hace un recordatorio de funciones.</option>
                                                    <option value="PM8-Si el personal no porta adecuadamente el gorro y tapabocas, se realizará la debida observación y si es repetitivo se le hace un recordatorio de funciones">
                                                        PM8-Si el personal no porta adecuadamente el gorro y tapabocas,
                                                        se realizará la debida observación y si es repetitivo se le hace
                                                        un recordatorio de funciones</option>
                                                    <option value="PM9-Si el personal no mantiene su puesto y elementos de trabajo en óptimas condiciones de limpieza y orden, se le opondra mas labores varias por el incumplimiento de estas al finalizar su jornada. ">
                                                        PM9-Si el personal no mantiene su puesto y elementos de trabajo
                                                        en óptimas condiciones de limpieza y orden, se le opondrá más
                                                        labores varias por el incumplimiento de estas al finalizar su
                                                        jornada. </option>
                                                    <option value="PM10-Si el personal no desinfecta el producto cuando este se cae se remite a control de calidad para brindarle una capacitación sobre el cumplimiento de las BPM y se le hace un recordatorio de funciones.">
                                                        PM10-Si el personal no desinfecta el producto cuando este se cae
                                                        se remite a control de calidad para brindarle una capacitación
                                                        sobre el cumplimiento de las BPM y se le hace un recordatorio de
                                                        funciones.</option>
                                                    <option value="PM11-Si el personal hace incumplimiento repetitivamente (max 3) de las normas establecidas, sera enviado a recursos humanos para la suspension correspondiente.">
                                                        PM11-Si el personal hace incumplimiento repetitivamente (max 3)
                                                        de las normas establecidas, sera enviado a recursos humanos para
                                                        la suspension correspondiente.</option>
                                                    <option value="PM12-Si hay incumplimiento en la limpieza de la canasta, esta se retira para su posterior limpieza y desinfeccon se realiza recordatorio de funciones.">
                                                        PM12-Si hay incumplimiento en la limpieza de la canasta, esta se
                                                        retira para su posterior limpieza y desinfeccon se realiza
                                                        recordatorio de funciones.</option>
                                                    <option value="PM13-Si el personal no usa la base canasta adecuadamente este debera realizar el correctivo inmediatamente, se realiza recordatorio de funciones.">
                                                        PM13-Si el personal no usa la base canasta adecuadamente este
                                                        debera realizar el correctivo inmediatamente, se realiza
                                                        recordatorio de funciones.</option>
                                                    <option value="PM14-Si el personal no cumple con el criterio de color de las canastas , se realiza recordatorio de funciones">
                                                        PM14-Si el personal no cumple con el criterio de color de las
                                                        canastas , se realiza recordatorio de funciones</option>
                                                    <option value="PM15-Si el personal se sienta en areas exteriores y/o no autorizadas con el uniforme se le brindara una capacitacion sobre el cumplimiento de la BPM y recordatorio de funciones.">
                                                        PM15-Si el personal se sienta en areas exteriores y/o no
                                                        autorizadas con el uniforme se le brindara una capacitacion
                                                        sobre el cumplimiento de la BPM y recordatorio de funciones.
                                                    </option>
                                                    <option value="PM16-Si el personal ingresa alimentos al area de proceso y/o lockers, este personal debe retirar los alimentos y se retroalimentara con recordatorio de funciones.">
                                                        PM16-Si el personal ingresa alimentos al area de proceso y/o
                                                        lockers, este personal debe retirar los alimentos y se
                                                        retroalimentara con recordatorio de funciones.</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pcBPM" class="form-label">% CUMPLIMIENTO</label>
                                                <div class="input-group">
                                                    <input type="number" value="100" step="0.0001" class="form-control text-center fw-bold" name="pcBPM" id="pcBPM" readonly>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="responsableFrenteBPM" class="form-label">RESPONSABLE REGISTRO</label>
                                                <input class="form-control text-uppercase" type="text" name="responsableFrenteBPM" id="responsableFrenteBPM">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="apruebaFrenteBPM" class="form-label">APROBÓ</label>
                                                <input class="form-control text-uppercase" type="text" name="apruebaFrenteBPM" id="apruebaFrenteBPM">
                                            </div>

                                            <!-- FIRMA (antes estaba en la pestaña VERIFICACIONES) -->
                                            <div class="col-md-12">
                                                <div class="bloque-firma">
                                                    <label class="form-label d-block">FIRMA DEL COLABORADOR</label>
                                                    <canvas id="firmaBPM">Tu navegador no soporta la firma.</canvas>
                                                    <input type="hidden" name="base64BPM" value="" id="base64BPM">
                                                    <div class="mt-2">
                                                        <button type="button" class="btn btn-light btn-sm" id="clearBtnBPM">
                                                            <i class='bx bx-eraser'></i> Borrar firma
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tblFrenteBPM" role="tabpanel" aria-labelledby="tblFrenteBPM-tab">

                                        <button class="btn btn-light btn-sm mb-4 btnFrenteBPM" type="button">CARGAR
                                            TABLA</button>


                                        <!-- Este scroll contiene la tabla ANTES de cargarla. Ya cargada, DataTables pone su propio
                         scroll solo alrededor de la tabla (ver "dom" en CONTROLTABLAS.JS), así la paginación queda fija. -->
                                        <div class="table-responsive" style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblFrentesBPM">
                                                <thead style="vertical-align: revert;">
                                                    <tr>
                                                        <th scope="col" style="min-width:50px">#</th>
                                                        <th scope="col" style="min-width:150px">Fecha</th>
                                                        <th scope="col" style="min-width:150px">Planta</th>
                                                        <th scope="col" style="min-width:150px">Area</th>
                                                        <th scope="col" style="min-width:180px">Nombre</th>
                                                        <th scope="col" style="min-width:120px">Cedula</th>
                                                        <th scope="col" style="min-width:150px">Cargo</th>
                                                        <th scope="col" style="min-width:200px">Verificacion</th>
                                                        <th scope="col">Cumplimiento</th>
                                                        <th scope="col">Responsable</th>
                                                        <th scope="col" style="min-width:100px">Aprobò</th>
                                                        <th scope="col" style="min-width:400px">Correctivo</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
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
                                                <button type="submit" name="formVeriFrenteBPM" class="btn btn-light btn-lg shadow">
                                                    <i class='bx bx-send'></i> ENVIAR VERIFICACIÓN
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

                <!-- FOOTER -->


            </div>
        </form>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js">
    </script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js">
    </script>

    <script type="text/javascript" src="https://rawcdn.githack.com/schmich/instascan-builds/master/instascan.min.js">
    </script>

    <script src="../JS/reloj.js"></script>
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-11.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-11.js?v=<?php echo time(); ?>"></script>

    <script src="../JS/permisos-global.js"></script>

</body>

</html>

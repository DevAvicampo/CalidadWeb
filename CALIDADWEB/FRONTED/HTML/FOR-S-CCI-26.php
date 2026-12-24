<?php
    require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
    $conexion = conectarMysqli();

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';

    $usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
    require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-26</title>

    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
        integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script>
    const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
    const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
    </script>
    <script>
    $(document).ready(function() {
        $('#productoControlCuartos').select2({
            width: '100%',
            placeholder: 'Seleccionar Producto',
            allowClear: true
        });
    });
    $(document).ready(function() {
        $('#productoControlCuartos2').select2({
            width: '100%',
            placeholder: 'Seleccionar Producto',
            allowClear: true
        });
    });
    </script>
    <style>
    body {
        background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
        min-height: 100vh;
        /* Para que el fondo cubra toda la pantalla */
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

    .select-alto {
        height: 60px;
    }

    /* ===== Select2 con el mismo estilo que .form-control-lg de Bootstrap =====
       Se antepone #formTemperaturaCuartos para ganarle a las reglas globales de
       style_main.css (display:inline-table, margin:5px, font-size:larger,
       white-space:normal, arrow top:20px !important) que hacían que el texto
       seleccionado agrandara el campo y se saliera. */
    #formTemperaturaCuartos .select2-container {
        width: 100% !important;
        max-width: 100%;
    }

    #formTemperaturaCuartos .select2-container .select2-selection--single {
        display: flex;
        align-items: center;
        width: 100%;
        margin: 0;
        height: calc(1.5em + 1rem + 2px);
        padding: 0.5rem 1rem;
        font-size: 1.25rem;
        border: 1px solid #ced4da;
        border-radius: 0.5rem;
        background-color: #fff;
        overflow: hidden;
    }

    /* Texto seleccionado: una sola línea, se corta con "..." */
    #formTemperaturaCuartos .select2-container .select2-selection--single .select2-selection__rendered {
        flex: 1 1 auto;
        min-width: 0;
        line-height: 1.5;
        padding-left: 0;
        padding-right: 1.75rem;
        /* espacio para la flecha */
        color: #212529;
        text-align: left;
        white-space: nowrap;
        word-break: normal;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #formTemperaturaCuartos .select2-container .select2-selection--single .select2-selection__placeholder {
        color: #6c757d;
    }

    #formTemperaturaCuartos .select2-container .select2-selection--single .select2-selection__clear {
        margin-left: 0.5rem;
        color: #6c757d;
    }

    #formTemperaturaCuartos .select2-container .select2-selection--single .select2-selection__arrow {
        height: 100%;
        top: 0 !important;
        right: 0.75rem;
    }

    /* Foco naranja igual que los .form-control */
    #formTemperaturaCuartos .select2-container--focus .select2-selection--single,
    #formTemperaturaCuartos .select2-container--open .select2-selection--single {
        border-color: #ff8a37;
        box-shadow: 0 0 0 0.2rem rgba(255, 138, 55, 0.25);
        outline: 0;
    }

    /* Opciones de la lista desplegable: los textos largos bajan de línea */
    .select2-results__option {
        white-space: normal;
        word-break: break-word;
        text-align: left;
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
        <form id="formTemperaturaCuartos" method="POST" action="../../BACKEND/controller/FOR-S-CCI-26.php">
            <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">
                <div class="card-header border-bottom border-white mb-4">
                    <h5 class="text-center mt-2 mb-0">
                        <i class='bx bx-droplet'></i> FOR-S-CCI-26-CONTROL TEMPERATURA DE PRODUCTOS EN CUARTOS FRIOS
                    </h5>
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
                                        <a class="nav-link" id="consulta-tab" data-bs-toggle="tab"
                                            href="#sendControlTemperatura" role="tab">
                                            <i class='bx bx-search'></i> CONSULTAR CONTROL
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="formato" role="tabpanel">
                                        <div class="section-container">
                                            <div class="row g-3 justify-content-center">
                                                <div class="row g-3 justify-content-center align-items-end">
                                                    <div class="col-md-4">
                                                        <label for="CcontrolTempHora" class="form-label"><i
                                                                class='bx bx-time'></i> HORA INICIAL</label>
                                                        <input type="time" name="CcontrolTempHora" id="CcontrolTempHora"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="CcontrolTempPlanta"
                                                            class="form-label">PLANTA</label>
                                                        <select class="form-select select-alto"
                                                            name="CcontrolTempPlanta" id="CcontrolTempPlanta" required>
                                                            <option value="" selected hidden>Selecciona...</option>
                                                            <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y
                                                                PRODUCCION
                                                            </option>
                                                            <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">LUGAR</label>
                                                        <select class="form-select select-alto" name="controlLugar"
                                                            id="controlLugar" required>
                                                            <option value="" selected hidden>Selecciona</option>
                                                            <option value="CUARTO">CUARTO</option>
                                                            <option value="CONTAINER">CONTAINER</option>
                                                            <option value="CAVA">CAVA</option>
                                                            <option value="POSPROCESO">POSPROCESO</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label for="controlNumero" class="form-label"><i
                                                                class='bx bx-hash'></i>NÚMERO</label>
                                                        <input type="number" name="controlNumero" id="controlNumero"
                                                            class="form-control form-control-md" placeholder="0.0"
                                                            step="0.1">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label for="TempAmbienteCuarto" class="form-label"><i
                                                                class='bx bx-thermometer'></i> TEMP. AMBIENTE</label>
                                                        <input type="number" name="TempAmbienteCuarto"
                                                            id="TempAmbienteCuarto" class="form-control"
                                                            placeholder="Temp °C" step="0.1">
                                                    </div>
                                                </div>
                                                <legend>
                                                    ------------------------------------------------------------------------------
                                                </legend>
                                                <div class="row g-3 justify-content-center align-items-end">
                                                    <div class="col-md-8">
                                                        <label class="form-label">PRODUCTO 1</label>
                                                        <select name="productoControlCuartos"
                                                            id="productoControlCuartos" class="form-select">
                                                            <option value="" selected hidden>Seleccionar Producto
                                                            </option>
                                                            <?php
                                                        $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                                        while ($ITEM = mysqli_fetch_row($PRO)) {
                                                            echo "<option value='{$ITEM[1]} - {$ITEM[2]}'>{$ITEM[1]} - {$ITEM[2]}</option>";
                                                        } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="ControlFechaVencimiento" class="form-label">FECHA
                                                            VENCIMIENTO 1</label>
                                                        <input type="date" name="ControlFechaVencimiento"
                                                            id="ControlFechaVencimiento"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="controlTempProducto" class="form-label">TEMP.
                                                            PRODUCTO
                                                            1</label>
                                                        <input type="number" name="controlTempProducto"
                                                            id="controlTempProducto" class="form-control" step="0.1">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="loteControlTemperatura" class="form-label">LOTE
                                                            1</label>
                                                        <input type="text" name="loteControlTemperatura"
                                                            id="loteControlTemperatura"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                </div>
                                                <legend>
                                                    --------------------------------------------------------------------------
                                                </legend>
                                                <div class="row g-3 justify-content-center align-items-end">
                                                    <div class="col-md-8">
                                                        <label class="form-label">PRODUCTO 2</label>
                                                        <select name="productoControlCuartos2"
                                                            id="productoControlCuartos2" class="form-select">
                                                            <option value="" selected hidden>Seleccionar Producto
                                                            </option>
                                                            <?php
                                                        mysqli_data_seek($PRO, 0); // Reiniciar el puntero del query
                                                        while ($ITEM = mysqli_fetch_row($PRO)) {
                                                            echo "<option value='{$ITEM[1]} - {$ITEM[2]}'>{$ITEM[1]} - {$ITEM[2]}</option>";
                                                        } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="ControlFechaVencimiento2" class="form-label">FECHA
                                                            VENCIMIENTO 2</label>
                                                        <input type="date" name="ControlFechaVencimiento2"
                                                            id="ControlFechaVencimiento2"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="controlTempProducto2" class="form-label">TEMP.
                                                            PRODUCTO
                                                            2</label>
                                                        <input type="number" name="controlTempProducto2"
                                                            id="controlTempProducto2"
                                                            class="form-control form-control-lg" step="0.1">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="loteControlTemperatura2" class="form-label">LOTE
                                                            2</label>
                                                        <input type="text" name="loteControlTemperatura2"
                                                            id="loteControlTemperatura2"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                </div>
                                                <legend>
                                                    ------------------------------------------------------------------------------
                                                </legend>
                                                <div class="row g-3 justify-content-center align-items-end">
                                                    <div class="col-md-4">
                                                        <label class="form-label">¿PRODUCTO EXPUESTO?</label>
                                                        <select class="form-select select-alto" id="productoExpControl"
                                                            name="productoExpControl">
                                                            <option value="" selected hidden>Selecciona</option>
                                                            <option value="SI">SI</option>
                                                            <option value="NO">NO</option>
                                                            <option value="N/A">N/A</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row g-3 justify-content-center align-items-end">
                                                    <div class="col-md-6">
                                                        <label for="controlTempCorrecciones"
                                                            class="form-label">CORRECCIONES</label>
                                                        <textarea type="text" name="controlTempCorrecciones"
                                                            id="controlTempCorrecciones"
                                                            class="form-control form-control-lg"
                                                            maxlength="254"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="controlTempObservaciones"
                                                            class="form-label">OBSERVACIONES</label>
                                                        <textarea name="controlTempObservaciones"
                                                            id="controlTempObservaciones"
                                                            class="form-control form-control-lg"
                                                            maxlength="254"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="controlResponsable2"
                                                            class="form-label">RESPONSABLE</label>
                                                        <input type="text" name="controlResponsable2"
                                                            id="controlResponsable2"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="controlAproboo" class="form-label">APROBÓ</label>
                                                        <input type="text" name="controlAproboo" id="controlAproboo"
                                                            class="form-control form-control-lg">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="sendControlTemperatura" role="tabpanel">
                                        <div class="text-center mb-4">
                                            <button class="btn btn-light btn-sm mb-4 btnControlTemperaturaCuartos"
                                                type="button">CARGAR TABLA</button>
                                        </div>
                                        <div style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover"
                                                style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;"
                                                id="tblControlTemperaturaCuartos">
                                                <thead>
                                                    <tr>
                                                        <th style="min-width:50px">ID</th>
                                                        <th>Hora</th>
                                                        <th style="min-width:100px">Fecha</th>
                                                        <th style="min-width:150px">Planta</th>
                                                        <th style="min-width:100px">Lugar</th>
                                                        <th># Lugar</th>
                                                        <th style="min-width:300px">Producto</th>
                                                        <th style="min-width:100px">Lote</th>
                                                        <th>Vencimiento</th>
                                                        <th>Temp. Prod</th>
                                                        <th style="min-width:300px">Producto 2</th>
                                                        <th style="min-width:100px">Lote 2</th>
                                                        <th>Vencimiento 2</th>
                                                        <th>Temp. Prod 2</th>
                                                        <th>Temp. Amb</th>
                                                        <th>Expuesto</th>
                                                        <th style="min-width:250px">Observación</th>
                                                        <th style="min-width:250px">Correccion</th>
                                                        <th style="min-width:100px">Responsable</th>
                                                        <th style="min-width:100px">Aprobó</th>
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
                <div class="card-footer border-top border-white">
                    <div class="row align-items-center g-3">
                        <div class="col-md-6">
                            <div class="reloj-container">
                                <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                                <p id="fecha" class="mb-2">Cargando fecha...</p>
                                <p class="mb-0 user-info">
                                    <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-grid gap-2">
                                <button type="submit" name="formTemperaturaCuartos" id="controlEnviar"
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
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js">
    </script>
    <script type="text/javascript"
        src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js">
    </script>
    <script src="../JS/reloj.js"></script>
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-26.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-26.js"></script>
    <script src="../JS/permisos-global.js"></script>
</body>

</html>

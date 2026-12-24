<?php
    // Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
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
    <title>CALIDADWEB - FOR-S-CCI-63</title>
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

        /* Estilos personalizados tomados del diseño referencia */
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

        /* Ajuste para que los checkbox se vean bien en fondo naranja */
        .form-check-label {
            color: white;
            text-align: left;
        }

        .form-check {
            text-align: left;
            margin-left: 10px;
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
        <form id="formVerificacionLockers" method="POST" action="../../BACKEND/controller/FOR-S-CCI-63.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white mb-4">
                    <h5 class="text-center mt-2 mb-0">FOR-S-CCI-63 - VERIFICACION DE LOCKERS</h5>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="formControlLocker-tab" data-bs-toggle="tab" href="#formControlLocker" role="tab" aria-controls="formControlLocker" aria-selected="true">
                                            FORMATO
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sendControlLocker-tab" data-bs-toggle="tab" href="#sendControlLocker" role="tab" aria-controls="sendControlLocker" aria-selected="false">
                                            CONSULTAR CONTROL
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="formControlLocker" role="tabpanel" aria-labelledby="formControlLocker-tab">
                                        <div class="row text-center justify-content-center">
                                            <small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
                                                " VERIFICACIÓN ESTADO DE LOCKERS "
                                            </small>
                                            <hr class="mb-4" style="border-top: dotted 8px black;">
                                            <div class="col-md-5 mb-3">
                                                <label for="plantaLockers" class="form-label">PLANTA</label>
                                                <select class="form-select form-select-lg" name="plantaLockers" id="plantaLockers">
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="BENEFICIO Y PRODUCCION">BENEFICIO Y PRODUCCION</option>
                                                    <option value="DERIVADOS CARNICOS">DERIVADOS CARNICOS</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5 mt-2">
                                                <label for="areaLockers">AREA</label><br>
                                                <select class="form-select form-select-lg" name="areaLockers" id="areaLockers" aria-label="Área">
                                                    <option value="" selected hidden>Selecciona un area</option>
                                                </select>
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label for="numeroLocker" class="form-label">NÚMERO LOCKER</label>
                                                <input type="number" name="numeroLocker" id="numeroLocker" class="form-control form-control-lg" placeholder="#">
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label for="generoLockers" class="form-label">GÉNERO</label>
                                                <select name="generoLockers" id="generoLockers" class="form-select form-select-lg">
                                                    <option value="" selected hidden>Selecciona...</option>
                                                    <option value="M">M</option>
                                                    <option value="F">F</option>
                                                </select>
                                            </div>
                                            <hr class="mt-3 mb-3" style="border-top: 1px solid white;">
                                            <div class="row justify-content-center">
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Presencia de alimentos</label>
                                                    <select name="presenciaAlimentos" class="form-select form-select-lg" id="presenciaAlimentos" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Presencia de Plagas</label>
                                                    <select name="presenciaPlagas" class="form-select form-select-lg" id="presenciaPlagas" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Presencia de Oxido</label>
                                                    <select name="presenciaOxido" class="form-select form-select-lg" id="presenciaOxido" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Daños estructurales</label>
                                                    <select name="danosLocker" class="form-select form-select-lg" id="dañosLocker" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Presencia implementos</label>
                                                    <select name="presenciaImplementos" class="form-select form-select-lg" id="presenciaImplementos" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Locker con candado</label>
                                                    <select name="lockerCandado" class="form-select form-select-lg" id="lockerCandado" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Ordenado y limpio</label>
                                                    <select name="lockerOrden" class="form-select form-select-lg" id="lockerOrden" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label">Doble compartimiento</label>
                                                    <select name="lockerCompartimiento" class="form-select form-select-lg" id="lockerCompartimiento" onchange="cambiarColor(this)">
                                                        <option value="" selected hidden>Selecciona...</option>
                                                        <option value="Cumple">Cumple</option>
                                                        <option value="NoCumple">No Cumple</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <hr class="mt-3 mb-3" style="border-top: dotted 8px black;">
                                            <h5 class="mb-3">ACCIONES CORRECTIVAS (Si aplica)</h5>

                                            <div class="col-md-12 text-start mb-4">
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" value="VL01" id="correccionVL01" name="correccion[]">
                                                    <label class="form-check-label" for="correccionVL01">
                                                        <strong>VL01:</strong> Acción de corrección inmediata (retiro de alimentos, implementos, orden y limpieza) con reporte al jefe directo y llamado de atención.
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" value="VL02" id="correccionVL02" name="correccion[]">
                                                    <label class="form-check-label" for="correccionVL02">
                                                        <strong>VL02:</strong> Detección de plagas con reporte mediante informe consolidado al proveedor de plagas.
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" value="VL03" id="correccionVL03" name="correccion[]">
                                                    <label class="form-check-label" for="correccionVL03">
                                                        <strong>VL03:</strong> Reporte a mantenimiento por escrito, soportado en indicadores e informes para reparación.
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" value="VL04" id="correccionVL04" name="correccion[]">
                                                    <label class="form-check-label" for="correccionVL04">
                                                        <strong>VL04:</strong> Se procede a romper el candado y el colaborador lo cambiará por uno que sea de clave.
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">OBSERVACIONES O CORRECTIVAS</label>
                                                <textarea class="form-control" style="border-radius: 5px;" name="observacionesLocker" id="observacionesLocker" rows="2"></textarea>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">RESPONSABLE</label>
                                                <input type="text" class="form-control form-control-lg" name="responsableLocker" id="responsableLocker">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">APROBÓ</label>
                                                <input type="text" class="form-control form-control-lg" name="aproboLocker" id="aproboLocker">
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="sendControlLocker" role="tabpanel" aria-labelledby="sendControlLocker-tab">
                                        <div class="text-center mb-3">
                                            <button class="btn btn-light btn-sm btnControlLockers" type="button">
                                                <i class='bx bx-table'></i> CARGAR TABLA
                                            </button>
                                        </div>
                                        <div style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;"
                                                id="tblControlLockers">
                                                <thead style="vertical-align:revert;">
                                                    <tr>
                                                        <th scope="col">ID</th>
                                                        <th scope="col" style="min-width:100px">Fecha</th>
                                                        <th scope="col" style="min-width:150px">Planta</th>
                                                        <th scope="col" style="min-width:100px">Area</th>
                                                        <th scope="col"># Locker</th>
                                                        <th scope="col">Genero</th>
                                                        <th scope="col" style="min-width:100px">Alimentos</th>
                                                        <th scope="col" style="min-width:100px">Plagas</th>
                                                        <th scope="col" style="min-width:100px">Oxido</th>
                                                        <th scope="col" style="min-width:100px">Daños</th>
                                                        <th scope="col" style="min-width:100px">Implementos</th>
                                                        <th scope="col" style="min-width:100px">Candado</th>
                                                        <th scope="col" style="min-width:100px">Orden/Limpio</th>
                                                        <th scope="col" style="min-width:100px">Compartimiento</th>
                                                        <th scope="col" style="min-width:150px">Accion Correctiva</th>
                                                        <th scope="col" style="min-width:250px">Observacion</th>
                                                        <th scope="col" style="min-width:150px">Responsable</th>
                                                        <th scope="col" style="min-width:100px">Aprobó</th>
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
                                <button type="submit" name="formVerificacionLockers" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-63.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-63.js"></script>

    <script src="../JS/permisos-global.js"></script>

</body>

</html>

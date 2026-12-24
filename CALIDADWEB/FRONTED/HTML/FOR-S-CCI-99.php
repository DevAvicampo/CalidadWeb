<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
//  SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
//  FIN SISTEMA DE PERMISOS
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-99</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $('#itemNoconforme1').select2({
                width: '100%',
                placeholder: "Selecciona un producto...",
                allowClear: true
            });
        });
        $(document).ready(function() {
            $('#procedenciaNoconforme1').select2({
                width: '100%',
                placeholder: "Selecciona un producto...",
                allowClear: true
            });
        });

    </script>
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

        /* Estilos adicionales para la legibilidad en el formato */
        .form-control,
        .form-select {
            margin-bottom: 15px;
            /* Espacio entre campos */
            border-radius: 5px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .card-header-tabs .nav-link {
            color: #fff;
            /* Pestañas en blanco para contraste con el fondo naranja */
        }

        .card-header-tabs .nav-link.active {
            background-color: #f8f9fa;
            /* Fondo de la pestaña activa más claro */
            color: #ff8a37;
            /* Texto de la pestaña activa en color naranja */
            border-bottom: 3px solid #ff8a37;
        }

        .tab-content {
            padding: 20px 0;
        }

        #contenedorCamposs input[type="text"],
        #contenedorCamposs input[type="number"],
        #contenedorCamposs select,
        #contenedorCamposs textarea {
            color: #343a40;
            /* Color oscuro para el texto de los campos */
        }

        .grupoCamposs {
            padding: 15px;
            border: 3px dashed #ffffffb0;
            /* Borde punteado para separar grupos de campos */
            margin-bottom: 20px;
            border-radius: 5px;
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
    <div class="container">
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
    </div>

    <div class="container-lg mt-5 mb-5">
        <form id="formProductoNoconforme" method="POST" action="../../BACKEND/controller/FOR-S-CCI-99.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white mb-3">
                    <h2 class="text-center mt-2 ">FOR-S-CCI-99 - PRODUCTO NO CONFORME</h2>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="noConforme-tab"  data-bs-toggle="tab" href="#noConforme" role="tab" aria-controls="noConforme" aria-selected="true">
                                            PNC PLANTA
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sendProductoN-tab" data-bs-toggle="tab" href="#sendProductoN" role="tab" aria-controls="sendProductoN" aria-selected="false">
                                            CONSULTAR PNC PLANTA
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content mt-3">
                                    <div class="tab-pane active" id="noConforme" role="tabpanel">
                                        <div class="row" style="text-align:center; font-size:larger;">
                                            <div id="contenedorCamposs">
                                                <div class="grupoCamposs row g-3" style="justify-content:center">
                                                    <h4 class="text-center my-3">PRODUCTO NO CONFORME PLANTA PRODUCCIÓN</h4>
                                                    <div class="col-md-12">
                                                        <label for="itemNoconforme2">ITEM</label>
                                                        <select class="form-select" name="itemNoconforme[1]" id="itemNoconforme1" onchange="cambiarColor(this)" required>
                                                            <option value="" selected hidden>Selecciona un producto...</option>
                                                            <?php
                                                                if (isset($conexion)) {
                                                                    $query = "SELECT * FROM itemss";
                                                                    $result = mysqli_query($conexion, $query);

                                                                    if ($result) {
                                                                        while ($ITEM = mysqli_fetch_array($result)) {
                                                                            // Usamos htmlspecialchars por seguridad
                                                                            // Asumiendo que ITEM[1] es el código y ITEM[2] el nombre
                                                                            $valor = htmlspecialchars($ITEM[1] . " - " . $ITEM[2]);
                                                                            echo '<option value="' . $valor . '">' . $valor . '</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="">Error al cargar items</option>';
                                                                    }
                                                                } else {
                                                                    echo '<option value="">Error: Sin conexión a BD</option>';
                                                                }
                                                                ?>

                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label>PLANTA</label>
                                                        <select class="form-select select-planta " id="select_planta" name="planta_id[1]" required>
                                                            <option value="" selected hidden>SELECCIONAR PLANTA</option>
                                                            <?php
                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `destino_list2`");
                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                                <option value="<?php echo $ITEM[0]; ?>"><?php echo $ITEM[1]; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label>AREA</label>
                                                        <select class="form-select select-area " id="select_area" name="area_destino[1]" required disabled>
                                                            <option value="" selected hidden>SELECCIONAR ORIGEN</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label for="cantidadNoconforme2">CANTIDAD (KG)</label>
                                                        <input type="number" step="any" class="form-control" name="cantidadNoconforme[1]" id="cantidadNoconforme1" required>
                                                    </div>
                                                    <div class="col-md-4 mt-5">
                                                        <label for="unidadesNoconforme2">UNIDADES</label>
                                                        <input type="number" class="form-control" name="unidadesNoconforme[1]" id="unidadesNoconforme1" required>
                                                    </div>
                                                    <div class="col-md-4 mt-5">
                                                        <label for="loteNoconforme2">LOTE</label>
                                                        <input type="text" class="form-control" name="loteNoconforme[1]" id="loteNoconforme1" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="vencimientoNoconforme2">FECHA DE VENCIMIENTO</label>
                                                        <input type="date" class="form-control" name="vencimientoNoconforme[1]" id="vencimientoNoconforme1" required>
                                                    </div>
                                                    <div class="col-md-4 mt-5">
                                                        <label for="destinoNoconforme2">DESTINO</label>
                                                        <select class="form-select" id="destinoNoconforme1" name="destinoNoconforme[1]" required>
                                                            <option value="" selected hidden>Selecciona</option>
                                                            <option value="DESCARTE">DESCARTE</option>
                                                            <option value="PASTA">PASTA</option>
                                                            <option value="REPROCESO">REPROCESO</option>
                                                            <option value="ANALISIS MICROBIOLOGIA">ANALISIS MICROBIOLOGIA</option>
                                                            <option value="ANALISIS FISICOQUIMICO">ANALISIS FISICOQUIMICO</option>
                                                            <option value="OTRO">OTRO</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mt-5">
                                                        <label for="planta3">ORIGEN PNC</label>
                                                        <select class="form-select" id="planta" name="planta[1]" required>
                                                            <option value="" selected hidden>Selecciona</option>
                                                            <option value="PLANTA">PLANTA</option>
                                                            <option value="INVENTARIO">INVENTARIO</option>
                                                            <option value="MUESTRA CALIDAD">MUESTRA CALIDAD</option>
                                                            <option value="OTRO">OTRO</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <label for="causaNoconforme1">CAUSA</label>
                                                        <select class="form-select" id="causaNoconforme1" name="causaNoconforme[1]" required>
                                                         <option value="" selected hidden>Selecciona</option>
                                                            <option value="ALTERACIONES ORGANOLEPTICAS">ALTERACIONES ORGANOLEPTICAS</option>
                                                            <option value="CONTAMINACIÓN DEL PRODUCTO">CONTAMINACIÓN DEL PRODUCTO</option>
                                                            <option value="EMPAQUE ROTO">EMPAQUE ROTO</option>
                                                            <option value="MALA PRESENTACIÓN DEL EMPAQUE">MALA PRESENTACIÓN DEL EMPAQUE</option>
                                                            <option value="MICROBIOLOGIA">MICROBIOLOGIA</option>
                                                            <option value="NO EMPACADO">NO EMPACADO</option>
                                                            <option value="PERDIDA DE VACIO">PERDIDA DE VACIO</option>
                                                            <option value="PRODUCTO CON FECHA VENCIDA">PRODUCTO CON FECHA VENCIDA</option>
                                                            <option value="PRODUCTO CON PERDIDA DE CADENA DE FRIO">PRODUCTO CON PERDIDA DE CADENA DE FRIO</option>
                                                            <option value="PRODUCTO CORTA FECHA">PRODUCTO CORTA FECHA</option>
                                                            <option value="PRODUCTO DE MUESTRA SIN SALIDA AL MERCADO">PRODUCTO DE MUESTRA SIN SALIDA AL MERCADO</option>
                                                            <option value="PRODUCTO SIN CONGELAR">PRODUCTO SIN CONGELAR</option>
                                                            <option value="PRODUCTO SIN FECHA DE VENCIMIENTO">PRODUCTO SIN FECHA DE VENCIMIENTO</option>
                                                            <option value="QUEMADO POR FRÍO">QUEMADO POR FRÍO</option>
                                                            <option value="TEMPERATURA POR FUERA DE PARÁMETROS">TEMPERATURA POR FUERA DE PARÁMETROS</option>
                                                            <option value="SINIESTRO">SINIESTRO</option>
                                                            <option value="PRODUCTO NO NEGOCIADO">PRODUCTO NO NEGOCIADO</option>
                                                            <option value="ITEM NO PACTADO CON EL CLIENTE">ITEM NO PACTADO CON EL CLIENTE</option>
                                                            <option value="ERROR EN NEGOCIACION COMERCIAL">ERROR EN NEGOCIACION COMERCIAL</option>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <button type="button" id="btnAgregarr" class="btn btn-primary mt-3 mb-4"> Agregar Otro Producto</button>  

                                            <div class="row g-3" style="display: flex; justify-content: center;">
                                                <h4 class="text-center my-3">Responsables y Observaciones</h4>
                                                <div class="col-md-6">
                                                    <label for="responsableNoconforme">RESPONSABLE AREA</label>
                                                    <input type="text" class="form-control" name="responsableNoconforme" id="responsableNoconforme" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="verificoNoconforme">VERIFICÓ:</label>
                                                    <input type="text" name="verificoNoconforme" id="verificoNoconforme" class="form-control" required>
                                                </div>
                                                <div class="col-md-8">
                                                    <label for="observacionNoconforme">OBSERVACIÓN</label>
                                                    <textarea class="form-control" name="observacionNoconforme" id="observacionNoconforme" rows="3" required></textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="aproboNoconforme">APROBÓ</label>
                                                    <input type="text" name="aproboNoconforme" id="aproboNoconforme" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="sendProductoN" role="tabpanel" aria-labelledby="sendProductoN-tab">
                                        <button class="btn btn-light btn-sm mb-4 mt-4 btnProductoNoconforme" type="button">CARGAR TABLA</button>
                                        <div style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblProductoNoconforme">
                                               <thead style="vertical-align: revert;">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col" style="min-width:100px">Fecha</th>
                                                        <th scope="col" style="min-width:200px">Planta</th>
                                                        <th scope="col" style="min-width:250px">Item-Producto</th>
                                                        <th scope="col" style="min-width:250px">Procedencia</th>
                                                        <th scope="col">Cantidad (kg)</th>
                                                        <th scope="col">Cantidad (Unidades)</th>
                                                        <th scope="col" style="min-width:100px">Lote</th>
                                                        <th scope="col">Fecha Vencimiento</th>
                                                        <th scope="col" style="min-width:100px">Destino</th>
                                                        <th scope="col" style="min-width:200px">Origen PNC</th>
                                                        <th scope="col" style="min-width:200px">Causa</th>
                                                        <th scope="col" style="min-width:500px">Observación</th>
                                                        <th scope="col">Responsable Despachos</th>
                                                        <th scope="col">Verificado por</th>
                                                        <th scope="col" style="min-width:200px">Aprobó</th>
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
                        <div class="col-md-6 text-start reloj-container mb-3 mb-md-0">
                            <span id="tiempo" class="d-block h3 mb-1"> 00 : 00 : 00</span>
                            <p id="fecha" class="mb-2">Cargando fecha...</p>
                            <p class="mb-0 user-info">
                                <i class='bx bx-user-circle'></i> Usuario: <strong>
                                    <?php echo $iduser; ?>
                                </strong>
                            </p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-md-end">
                            <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                                <button type="submit" name="formProductoNoconforme" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
                                    <i class='bx bx-send'></i> ENVIAR REPORTE
                                </button>
                                <button type="button" class="btn btn-btn btn-light btn-lg shadow-lg" id="cancelarGeneral" onclick="window.location.href = '../mainJefe.php';">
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
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-99.js"></script>
    <script src="../INPUTS/FOR-S-CCI-99.js?v=<?php echo time(); ?>"></script>

<script src="../JS/permisos-global.js"></script>

</body>

</html>

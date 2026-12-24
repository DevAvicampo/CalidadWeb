<?php
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-57</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
             <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    <script>
     $(document).ready(function() {
      // Evento de cambio para el select original
      $('#devolDestino').change(function() {
        var selectedOption = $(this).val();
        if (selectedOption === 'DESCARTE' || selectedOption === 'PASTA') {
          var nuevoDiv = '<div class="col-md-4 clonable">' +
            '<label for="">CAUSA (DESTINO)</label><br>' +
            '<select class="form-select" name="devolCausaDestino[]" id="devolCausaDestino">' +
            '<option value="" selected hidden>SELECCIONAR CAUSA</option>' +
            '<?php
            $PRO = mysqli_query($conexion, "SELECT * FROM `causa_list`");
            while ($ITEM = mysqli_fetch_row($PRO)) { ?>' +
            '<option value="<?php echo $ITEM[1]; ?>"><?php echo $ITEM[1]; ?></option>' +
            '<?php }
            ?>' +
            '</select>' +
            '</div>'

          // Agregar el nuevo div al contenedor
          $('#causaDestinoDiv').html(nuevoDiv);
        } else {
          // Limpiar el contenido si no se selecciona "DESCARTE" o "PASTA"
          $('#causaDestinoDiv').html('');
        }
      });

      // Evento de cambio para el select dinámico
      $(document).on('change', '#devolDestino', function() {
        var selectedOption = $(this).val();
        if (selectedOption === 'DESCARTE' || selectedOption === 'PASTA') {
          var nuevoDiv = '<div class="col-md-4 clonable">' +
            '<label for="">CAUSA (DESTINO)</label><br>' +
            '<select class="form-select" name="devolCausaDestino[]" id="devolCausaDestino">' +
            '<option value="" selected hidden>SELECCIONAR CAUSA</option>' +
            '<?php
            $PRO = mysqli_query($conexion, "SELECT * FROM `causa_list`");
            while ($ITEM = mysqli_fetch_row($PRO)) { ?>' +
            '<option value="<?php echo $ITEM[1]; ?>"><?php echo $ITEM[1]; ?></option>' +
            '<?php }
            ?>' +
            '</select>' +
            '</div>';

          // Agregar el nuevo div al contenedor
          $(this).closest('.row').find('#causaDestinoDiv').html(nuevoDiv);
        } else {
          // Limpiar el contenido si no se selecciona "DESCARTE" o "PASTA"
          $(this).closest('.row').find('#causaDestinoDiv').html('');
        }
      });
    });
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
        .form-control, .form-select {
            margin-bottom: 15px;
            border-radius: 5px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .card-header-tabs .nav-link {
            color: #fff;
        }
        .card-header-tabs .nav-link.active {
            background-color: #f8f9fa;
            color: #ff8a37;
            border-bottom: 3px solid #ff8a37;
        }
        .tab-content {
            padding: 20px 0;
        }
        #contenedorCampos input[type="text"], 
        #contenedorCampos input[type="number"],
        #contenedorCampos select,
        #contenedorCampos textarea {
            color: #343a40;
        }
        .grupoCampos {
            padding: 20px;
            border: 2px dashed rgba(255, 255, 255, 0.5);
            margin-bottom: 20px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.05);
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
    <div class="container-fluid">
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
        <form id="formDevoluciones" method="POST" action="../../BACKEND/controller/FOR-S-CCI-57.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white mb-4">
                    <h2 class="text-center my-2">
                        <i class='bx bx-package'></i> FOR-S-CCI-57 - DEVOLUCIONES Y RECHAZOS
                    </h2>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="formato-tab" data-bs-toggle="tab" href="#formatoDevolucion" role="tab" aria-controls="formatoDevolucion" aria-selected="true">
                                            FORMATO
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tabla-tab" data-bs-toggle="tab" href="#tablaDevoluciones" role="tab" aria-controls="tablaDevoluciones" aria-selected="false">
                                            CONSULTAR REGISTROS
                                        </a>
                                    </li>
                                </ul>
                            </div>
    
                            <!-- CONTENIDO DE TABS -->
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content mt-3">
    
                                    <!-- TAB: FORMATO -->
                                    <div class="tab-pane active" id="formatoDevolucion" role="tabpanel">
    
                                        <div id="contenedorCampos">
                                            <!-- PRIMERA DEVOLUCION -->
                                            <div class="grupoCampos" data-index="1">
                                                <h4 class="text-center mb-4">
                                                    <i class='bx bx-receipt'></i> Detalle de Devolución #<span class="numero-devolucion">1</span>
                                                </h4>
    
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label for="devolReco1">TIPO DE REGISTRO</label>
                                                        <select class="form-select" name="devolReco[]" id="devolReco1" required>
                                                            <option value="" selected hidden>SELECCIONAR TIPO</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `tipo_devol`");
                                                                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $ITEM[1]; ?>">
                                                                <?php echo $ITEM[1]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
    
                                                    <div class="col-md-6">
                                                        <label for="devolProduc1">PRODUCTO-ITEM</label>
                                                        <select class="form-select" name="devolProduc[]" id="devolProduc1">
                                                            <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                                                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $ITEM[1] . " - " . $ITEM[2]; ?>">
                                                                <?php echo $ITEM[1] . " - " . $ITEM[2]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
    
                                                    <div class="col-md-6">
                                                        <label for="devolDocum1">DOCUMENTO DEVOLUCIÓN</label>
                                                        <input type="number" name="devolDocum[]" id="devolDocum1" step="0.0001" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-3">
                                                        <label for="clientNit1">NIT CLIENTE</label>
                                                        <input type="text" name="clientNit[]" id="clientNit1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-3">
                                                        <label for="devolClient1">CLIENTE</label>
                                                        <input style="text-transform:uppercase;" type="text" name="devolClient[]" id="devolClient1" class="form-control" readonly>
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolCant1">CANTIDAD (KG)</label>
                                                        <input type="number" name="devolCant[]" id="devolCant1" step="0.0001" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolUnidad1">UNIDADES</label>
                                                        <input type="number" name="devolUnidad[]" id="devolUnidad1" step="0.0001" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolLot1">LOTE</label>
                                                        <input style="text-transform:uppercase;" type="text" name="devolLot[]" id="devolLot1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolFv1">FECHA VENCIMIENTO</label>
                                                        <input type="date" name="devolFv[]" id="devolFv1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolTemp1">TEMPERATURA ºC</label>
                                                        <input type="number" name="devolTemp[]" id="devolTemp1" step="0.01" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolDestino1">DESTINO</label>
                                                        <select class="form-select" name="devolDestino[]" id="devolDestino1">
                                                            <option value="" selected hidden>SELECCIONAR DESTINO</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `destino_list`");
                                                                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $ITEM[1]; ?>">
                                                                <?php echo $ITEM[1]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    
                                                    <div id="causaDestinoDiv"></div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolCausa1">CAUSA (Devolución)</label>
                                                        <select class="form-select" name="devolCausa[]" id="devolCausa1">
                                                            <option value="" selected hidden>SELECCIONAR CAUSA</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `causa_list`");
                                                                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $ITEM[1]; ?>">
                                                                <?php echo $ITEM[1]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolPlaca1">PLACA VEHÍCULO</label>
                                                        <input style="text-transform:uppercase;" type="text" name="devolPlaca[]" id="devolPlaca1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-4">
                                                        <label for="devolRuta1">RUTA</label>
                                                        <select class="form-select" name="devolRuta[]" id="devolRuta1">
                                                            <option value="" selected hidden>SELECCIONAR RUTA</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `ruta_list`");
                                                                                                            while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $ITEM[1]; ?>">
                                                                <?php echo $ITEM[1]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
    
                                                    <div class="col-md-6">
                                                        <label for="vendedor1">VENDEDOR</label>
                                                        <select class="form-select" name="vendedor[]" id="vendedor1">
                                                            <option value="" selected hidden>SELECCIONAR VENDEDOR</option>
                                                            <?php
                                                                                                            $PRO = mysqli_query($conexion, "SELECT * FROM `vendedor`");
                                                                                                            while ($VENDEDOR = mysqli_fetch_row($PRO)) { ?>
                                                            <option value="<?php echo $VENDEDOR[1] . " - " . $VENDEDOR[2]; ?>">
                                                                <?php echo $VENDEDOR[1] . " - " . $VENDEDOR[2]; ?>
                                                            </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
    
                                                    <div class="col-md-6">
                                                        <label for="devolRespCali1">RESPONSABLE CALIDAD</label>
                                                        <input style="text-transform:uppercase;" type="text" name="devolRespCali[]" id="devolRespCali1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-6">
                                                        <label for="devolRespDesp1">RESPONSABLE DESPACHOS</label>
                                                        <input style="text-transform:uppercase;" type="text" name="devolRespDesp[]" id="devolRespDesp1" class="form-control">
                                                    </div>
    
                                                    <div class="col-md-12">
                                                        <label for="ObservDevol1">OBSERVACIONES</label>
                                                        <textarea class="form-control" style="border-radius: 10px;" name="ObservDevol[]" id="ObservDevol1" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
    
                                        <div id="contenedorDinamico"></div>
    
                                        <div class="text-center mt-4">
                                            <button type="button" id="btnAgregarDevolucion" class="btn btn-success btn-lg">
                                                <i class='bx bx-plus-circle'></i> Agregar Otra Devolución
                                            </button>
                                        </div>
    
                                    </div>
    
                                    <!-- TAB: TABLA -->
                                    <div class="tab-pane" id="tablaDevoluciones" role="tabpanel">
                                        <h4 class="text-center my-3">
                                            <i class='bx bx-table'></i> Registros de Devoluciones
                                        </h4>
                                        <button class="btn btn-light btn-sm mb-4 btnFormDevoluciones" type="button">
                                            <i class='bx bx-refresh'></i> CARGAR TABLA
                                        </button>
                                        <div class="table-responsive" style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblFormDevoluciones">
                                                <thead style="vertical-align: middle;">
                                                    <tr>
                                                        <th scope="col" style="min-width:50px">#</th>
                                                        <th scope="col" style="min-width:100px">Fecha</th>
                                                        <th scope="col" style="min-width:100px">Tipo</th>
                                                        <th scope="col" style="min-width:200px">Producto</th>
                                                        <th scope="col">Documento Devolucion</th>
                                                        <th scope="col" style="min-width:100px">NIT</th>
                                                        <th scope="col" style="min-width:200px">Cliente</th>
                                                        <th scope="col">Cantidad (KG)</th>
                                                        <th scope="col">Unidades</th>
                                                        <th scope="col" style="min-width:100px">Lote</th>
                                                        <th scope="col" style="min-width:100px">F.V</th>
                                                        <th scope="col">Temperatura ªC</th>
                                                        <th scope="col" style="min-width:100px">Destino</th>
                                                        <th scope="col">Causa(Destino)</th>
                                                        <th scope="col">Causa(Devolucion)</th>
                                                        <th scope="col">Placa Vehiculo</th>
                                                        <th scope="col" style="min-width:100px">Ruta</th>
                                                        <th scope="col" style="min-width:200px">Vendedor</th>
                                                        <th scope="col">Responsable Calidad</th>
                                                        <th scope="col">Responsable Despachos</th>
                                                        <th scope="col" style="min-width:300px">Observaciones</th>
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
                            <span id="tiempo" class="d-block h3 mb-1">00 : 00 : 00</span>
                            <p id="fecha" class="mb-2">Cargando fecha...</p>
                            <p class="mb-0 user-info">
                                <i class='bx bx-user-circle'></i> Usuario: <strong>
                                    <?php echo $iduser; ?>
                                </strong>
                            </p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-md-end">
                            <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                                <button type="submit" name="formDevoluciones" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>


<script src="../JS/reloj.js"></script> 
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-57.js?v=<?php echo time(); ?>"></script>
 <script src="../INPUTS/FOR-S-CCI-57.js?v=<?php echo time(); ?>"></script>

   
<script src="../JS/permisos-global.js"></script>
 
</body>
</htm
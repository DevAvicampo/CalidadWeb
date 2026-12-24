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
    require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
    $conexion = conectarMysqli();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-45</title>
    
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
        .card-header-actions { display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.5rem !important; }
        .reloj-container { border: 2px solid white; border-radius: 10px; padding: 10px; text-align: left; }
        .user-info { font-size: 0.9rem; text-shadow: 1px 1px 5px black; text-decoration: underline; }
        .form-control, .form-select { margin-bottom: 15px; border-radius: 5px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        .card-header-tabs .nav-link { color: #fff; }
        .card-header-tabs .nav-link.active { background-color: #f8f9fa; color: #ff8a37; border-bottom: 3px solid #ff8a37; }
        .tab-content { padding: 20px 0; }
        .grupoCamposs { padding: 15px; border: 1px dashed #ffffff7a; margin-bottom: 20px; border-radius: 5px; }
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
                <form id="forminventarioAlmacenamiento" method="POST" action="../../BACKEND/controller/FOR-S-CCI-45.php">
                    <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                        <div class="card-header border-bottom border-white mb-4">
                            <h2 class="text-center my-2">FOR-S-CCI-45-AUDITORIA DE CUARTOS DE ALMACENAMIENTO</h2>
                        </div>

                              <div class="container-fluid">
                    <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">                                     
                                            <li class="nav-item">
                                                <a class="nav-link active" id="formInventarioAlmacenamiento-tab" data-bs-toggle="tab" href="#formInventarioAlmacenamiento" role="tab">CONTROL-INVENTARIO</a>
                                            </li>                                     
                                            <li class="nav-item">
                                                <a class="nav-link" id="sendinventarioAlmacenamiento-tab" data-bs-toggle="tab" href="#sendinventarioAlmacenamiento" role="tab">CONSULTAR INVENTARIO</a>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="card-body" style="background-color: rgb(255 138 55);">
                                        <div class="tab-content">
                                            
                                            <div class="tab-pane active" id="formInventarioAlmacenamiento" role="tabpanel">
                                                
                                                <fieldset class="p-4 border rounded mb-4" style="background-color: rgba(0, 0, 255, 0.1); border: 2px solid white !important;">
                                                    <legend class="w-auto px-3" style="font-size:25px; font-weight:bold; text-shadow: 2px 2px 4px black;">CONTROL</legend>
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <label for="aspectosAlmacenamiento">Categorías</label>
                                                            <select class="form-select" name="aspectosAlmacenamiento" id="aspectosAlmacenamiento" required>
                                                                <option value="" selected hidden>Seleccione una categoria</option>
                                                                <option value="ORDEN Y ASEO">ORDEN Y ASEO</option>
                                                                <option value="MANEJO DE PRODUCTO">MANEJO DE PRODUCTO</option>
                                                                <option value="DISPOSICION DE UTENSILIOS">DISPOSICION DE UTENSILIOS</option>
                                                                <option value="DISPOSICION DE RESIDUOS SOLIDOS">DISPOSICION DE RESIDUOS SOLIDOS</option>
                                                                <option value="DISPOSICION DE RESIDUOS LIQUIDOS">DISPOSICION DE RESIDUOS LIQUIDOS</option>
                                                            </select>
                                                            <input type="hidden" name="superficiesData2" id="superficiesInput2">
                                                            <div id="contenedorCheckboxes2" class="mt-2 text-dark"></div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="auditoriaCuarto">Número de Cuarto</label>
                                                            <input type="number" name="auditoriaCuarto" id="auditoriaCuarto" class="form-control" placeholder="#" required>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <fieldset class="p-4 border rounded" style="background-color: rgba(0, 0, 255, 0.1); border: 2px solid blue !important;">
                                                    <legend class="w-auto px-3" style="font-size:25px; font-weight:bold; text-shadow: 2px 2px 4px black;">INVENTARIO</legend>
                                                    
                                                    <div id="contenedorCampos">
                                                        <div class="grupoCampos row">
                                                            <div class="col-md-12">
                                                                <label>Producto</label>
                                                                <select class="form-select" name="productoAlmacenamiento[1]" id="productoAlmacenamiento_1" >
                                                                    <option value="" selected hidden>Seleccione un producto</option>
                                                                    <?php
                                                                        $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                                                        while ($ITEM = mysqli_fetch_row($PRO)) {
                                                                            echo "<option value='{$ITEM[1]} - {$ITEM[2]}'>{$ITEM[1]} - {$ITEM[2]}</option>";
                                                                        }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label>Fecha Beneficio</label>
                                                                <input type="text" name="fechaBeneficio[1]" class="form-control" >
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label>Fecha Empaque</label>
                                                                <input type="text" name="fechaEmpaque[1]" class="form-control" >
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label>Fecha Vencimiento</label>
                                                                <input type="text" name="fechaVencimientoAuditoria[1]" class="form-control" >
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Cantidad</label>
                                                                <input type="number" name="cantidadAlmacenamiento[1]" class="form-control" >
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Lote</label>
                                                                <input type="text" name="loteAlmacenamiento[1]" class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" id="btnAgregar" class="btn btn-primary mt-2">
                                                        <i class='bx bx-plus'></i> Agregar Otro Producto
                                                    </button>
                                                </fieldset>

                                                <div class="row mt-4">
                                                    <div class="col-md-6">
                                                        <label>RESPONSABLE VERIFICACIÓN</label>
                                                        <input type="text" name="responsableAlmacenam" id="responsableAlmacenam" class="form-control"required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>APROBÓ</label>
                                                        <input type="text" name="aproboAlmacenam" id="aproboAlmacenam" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label>Observaciones</label>
                                                        <textarea name="observacionesInventario" id="observacionesInventario" class="form-control" rows="3" required></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane" id="sendinventarioAlmacenamiento" role="tabpanel">
                                                <button class="btn btn-light btn-sm mb-3 btninventarioA" type="button">CARGAR TABLA</button>
                                                <div class="table-responsive" style="overflow-x: auto;">
                                                    <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblinventarioA">
                                                        <thead>
                                                            <tr id="cabeceraDos">
                                                                <th colspan="18" class="bg-secondary text-white">CONTROL</th>
                                                                <th colspan="9" class="bg-dark text-white">INVENTARIO</th>
                                                            </tr>
                                                            <tr style="font-size: 12px;">
                                                                <th scope="col">#</th>
                                                                <th scope="col" style="min-width:100px">Fecha</th>
                                                                <th scope="col" style="min-width:200px">Categoria</th>
                                                                <th scope="col" style="min-width:100px">Cuarto</th>
                                                                <th scope="col">Area limpia y ordenada</th>
                                                                <th scope="col">Estado de utensilios</th>
                                                                <th scope="col">Lavado y desinfeccion cronograma</th>
                                                                <th scope="col">Temperatura en almacenamiento y despacho</th>
                                                                <th scope="col">Evidencia buena circulacion y capacidad</th>
                                                                <th scope="col">Producto en el suelo desinfectado en las pocetas</th>
                                                                <th scope="col">Rotulo de empaque concuerda referencia</th>
                                                                <th scope="col">Almacenamiento cumple con rotaciones</th>
                                                                <th scope="col">Canastas para empaque limpias</th>
                                                                <th scope="col">Implementos de trabajo uso adecuado</th>
                                                                <th scope="col">Utensilios empleados limpios y en buen estado</th>
                                                                <th scope="col">Piso libre de suciedad</th>
                                                                <th scope="col">Canales desague limpios y con rejillas</th>
                                                                <th scope="col" style="border-right:1px solid">Piso sin lixiviados</th>
                                                                <th scope="col" style="min-width:250px">Producto</th>
                                                                <th scope="col" style="min-width:100px">Lote</th>
                                                                <th scope="col">Fecha Beneficio</th>
                                                                <th scope="col">Fecha Empaque</th>
                                                                <th scope="col">Fecha Vencimiento</th>
                                                                <th scope="col">Cantidad</th>                                               
                                                                <th scope="col">Responsable</th>
                                                                <th scope="col" style="min-width:350px">Observaciones</th>
                                                                <th scope="col">Aprobó</th>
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
                                <div class="col-md-6 text-start reloj-container mb-3 mb-md-0">
                                    <span id="tiempo" class="d-block h3 mb-1"> 00 : 00 : 00</span>
                                    <p id="fecha" class="mb-2">Cargando fecha...</p>
                                    <p class="mb-0 user-info">
                                        <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                                    </p>
                                </div>
                                <div class="col-md-6 d-flex justify-content-md-end">
                                    <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;"> 
                                        <button type="submit" name="forminventarioAlmacenamiento" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-45.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-45.js"></script> 

<script src="../JS/permisos-global.js"></script>

</body>
</html>
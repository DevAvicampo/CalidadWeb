<?php 
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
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
    <title>CALIDADWEB - FOR-S-CCI-73</title>
    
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
        .form-control-lg-custom {
            height: 50px;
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
    

            <form id="guacalesForm" method="POST" action="../../BACKEND/controller/FOR-S-CCI-73.php">
            
                <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                    
                    <div class="card-header border-bottom border-white mb-4">
                        <h5 class="text-center mt-2 mb-0"> FOR-S-CCI-73 -DESINFECCION DE HUACALES</h5>
                    </div>
<div class="container-fluid">
                    <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="formGuacales-tab" data-bs-toggle="tab" href="#formGuacales" role="tab" aria-controls="formGuacales" aria-selected="true">
                                    FORMATO
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="sendGuacales-tab" data-bs-toggle="tab" href="#sendGuacales" role="tab" aria-controls="sendGuacales" aria-selected="false">
                                    CONSULTAR CONTROL
                                </a>
                            </li>
                        </ul>
                        </div>
 <div class="card-body" style="background-color: rgb(255 138 55);">
                        <div class="tab-content">

                            <div class="tab-pane fade show active" id="formGuacales" role="tabpanel" aria-labelledby="formGuacales-tab">
                                <div class="row text-center justify-content-center">
                                    <small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
                                        " REGISTRO DE CONCENTRACIÓN DE HIPOCLORITO "
                                    </small>
                                    <hr class="mb-4" style="border-top: dotted 8px black;">
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="horaguacales" class="form-label">HORA</label>
                                        <input type="time" name="horaguacales" id="horaguacales" class="form-control form-control-lg-custom" style="text-transform:uppercase;" required>
                                    </div>
                                    
                                    <div class="col-md-8 mb-3">
                                        <label for="viajeguacales" class="form-label">VIAJE</label>
                                        <input type="number" id="viajeguacales" name="viajeguacales" class="form-control form-control-lg-custom" style="text-transform:uppercase;" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesvehiculo" class="form-label">LIMPIEZA DE VEHICULO</label>
                                        <select id="guacalesvehiculo" name="guacalesvehiculo" class="form-select form-control-lg-custom" onchange="cambiarColor(this)" required>
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesDesinfeccion" class="form-label">LIMPIEZA DESINFECCION HUACALES</label>
                                        <select id="guacalesDesinfeccion" name="guacalesDesinfeccion" class="form-select form-control-lg-custom" onchange="cambiarColor(this)" required>
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesVerificacion" class="form-label">VERIFICACION(PPM)</label>
                                        <input type="number" id="guacalesVerificacion" name="guacalesVerificacion" class="form-control form-control-lg-custom" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesAcciones" class="form-label">ACCIONES CORRECTIVAS</label>
                                        <input type="text" id="guacalesAcciones" name="guacalesAcciones" class="form-control form-control-lg-custom" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesResponsable" class="form-label">RESPONSABLE</label>
                                        <input type="text" id="guacalesResponsable" name="guacalesResponsable" class="form-control form-control-lg-custom" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="guacalesAprobo" class="form-label">APROBO</label>
                                        <input type="text" id="guacalesAprobo" name="guacalesAprobo" class="form-control form-control-lg-custom" required>
                                    </div>
                                    
                                </div>
                            </div>

                            <div class="tab-pane fade" id="sendGuacales" role="tabpanel" aria-labelledby="sendGuacales-tab">
                                <div class="text-center mb-3">
                                    <button class="btn btn-light btn-sm mb-4 btnGuacalesdesinfeccion" type="button">
                                        <i class='bx bx-table'></i> CARGAR TABLA
                                    </button>
                                </div>
                                 <div class="table-responsive" style="overflow-x: auto;">
                                    <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;"
                                        id="tblGuacalesdesinfeccion">
                                        <thead style="vertical-align:revert;">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col" style="min-width:200px">Fecha</th>
                                                <th scope="col" style="min-width:200px">Hora</th>
                                                <th scope="col" style="min-width:100px">Viaje</th>
                                                <th scope="col" style="min-width:200px">Limpieza Vehiculo</th>
                                                <th scope="col" style="min-width:250px">Limpieza y Desinfeccion</th>
                                                <th scope="col" style="min-width:250px">Verificacion</th>
                                                <th scope="col" style="min-width:200px">Correctivas </th>
                                                <th scope="col" style="min-width:200px">Responsable</th>
                                                <th scope="col" style="min-width:200px">Aprobo</th>
                                               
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
                                        
                                <button type="submit" name="guacalesForm" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-73.js"></script> 
<script src="../INPUTS/FOR-S-CCI-73.js"></script> 

<script src="../JS/permisos-global.js"></script>




</body>
</html>
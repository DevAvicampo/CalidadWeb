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
    <title>CALIDADWEB-FOR-S-CCI-68</title> 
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
        /* Ajuste para los selects con color */
        .bg-success, .bg-danger {
            color: black !important; /* Asegura que el texto sea visible */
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
            <form id="formcontrolDesinfecPlataforma" method="POST" action="../../BACKEND/controller/FOR-S-CCI-68.php">
                <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                    <div class="card-header border-bottom border-white mb-4">
                        <h5 class="text-center mt-2 mb-0">FOR-S-CCI-68 - CONTROL CLORO RESIDUAL PUNTOS DE DESINFECCIÓN PLATAFORMA</h5>
                    </div>

                    <div class="container-fluid">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-bs-toggle="tab" href="#formcontrolPlataforma" role="tab" aria-controls="formcontrolPlataforma" aria-selected="true">CONTROL</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" data-bs-toggle="tab" href="#puntosDesinfecPlataforma" role="tab" aria-controls="tblpuntosDesinfecPlataforma" aria-selected="false">CONSULTAR REGISTROS</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body" style="background-color: rgb(255 138 55);">
                                        <div class="tab-content mt-3">
                                            
                                            <div class="tab-pane active" id="formcontrolPlataforma" role="tabpanel">
                                                <div class="row text-center justify-content-center" style="margin-top:20px">
                                                    
                                                    <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:25px; " class="card-title">CONVENCIONES:</small>
                                                    <small style=" text-align: center;text-shadow: 5px 5px 10px black; font-size:25px; margin-bottom:30px" class="card-title">"PD(pediluvio), DS(dispensador), PC(poceta), ET(esterilizador)"</small>
                                                    <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:25px; margin-bottom:30px" class="card-title"> DESINFECTANTE: " Hipoclorito De Sodio"</small>
                                                    
                                                    <div class="row" style="display: flex; text-align:center; font-size:larger; margin:auto">
                                                        <div class="col-md-6 offset-md-3 mb-4">
                                                            <label for="horaCumplimientoPlataforma">HORA/CUMPLIMIENTO</label><br>
                                                            <input type="time" id="horaCumplimientoPlataforma" name="horaCumplimientoPlataforma" class="form-control" style="font-size:larger; padding:9px" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row justify-content-center">
                                                        <div class="col-md-6 col-lg-4 mb-4">
                                                            <label for="plataforma">PD. PLATAFORMA</label><br>200 PPM
                                                            <select class="form-select" id="plataforma" name="plataforma" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                                <option value="" selected hidden>SELECCIONA</option>
                                                                <option value="CUMPLE">CUMPLE</option>
                                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                                <option value="N/A">N/A</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-lg-4 mb-4">
                                                            <label for="deguelle"> ET. DEGUELLE</label><br>100 PPM
                                                            <select class="form-select" id="deguelle" name="deguelle" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                                <option value="" selected hidden>SELECCIONA</option>
                                                                <option value="CUMPLE">CUMPLE</option>
                                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                                <option value="N/A">N/A</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-lg-4 mb-4">
                                                            <label for="patas">ET. PATAS</label><br>100 PPM
                                                            <select class="form-select" id="patas" name="patas" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                                <option value="" selected hidden>SELECCIONA</option>
                                                                <option value="CUMPLE">CUMPLE</option>
                                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                                <option value="N/A">N/A</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-lg-4 mb-4">
                                                            <label for="desinfeccionEscaldado">PUNTOS DESINFECCIÓN ESCALDADO</label><br>50 PPM
                                                            <select class="form-select" id="desinfeccionEscaldado" name="desinfeccionEscaldado" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                                <option value="" selected hidden>SELECCIONA</option>
                                                                <option value="CUMPLE">CUMPLE</option>
                                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                                <option value="N/A">N/A</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row text-center justify-content-center mt-3">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="controlCorrectivoPlataforma">CORRECTIVO/OBSERVACIONES</label><br>
                                                            <textarea class="form-control" style="margin: 0px;font-size:large;" placeholder="Escribe aqui correcciones u observaciones..." name="controlCorrectivoPlataforma" id="controlCorrectivoPlataforma"></textarea>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="controlVerificoPlataforma">VERIFICÓ</label><br>
                                                            <input type="text" id="controlVerificoPlataforma" name="controlVerificoPlataforma" style="font-size:larger" class="form-control" placeholder="" aria-describedby="helpId" required>
                                                        </div>
                                                        <div class="col-md-6 mb-4">
                                                            <label for="controlAproboPlataforma">APROBÓ</label><br>
                                                            <input type="text" id="controlAproboPlataforma" name="controlAproboPlataforma" style="font-size:larger" class="form-control" placeholder="" aria-describedby="helpId" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="tab-pane fade" id="puntosDesinfecPlataforma" role="tabpanel">
                                                <div class="container-fluid" style="font-size: small; display:contents">
                                                    <button class="btn btn-light btn-sm mb-4 btncontrolPuntosDesinfeccion" type="button">CARGAR TABLA</button>
                                                    <div class="table-responsive" style="overflow-x: auto;">
                                                        <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblcontrolDesinfeccionPlataforma">
                                                            <thead style="vertical-align: revert;">
                                                                <tr>
                                                                    <th scope="col">#</th>
                                                                    <th scope="col" style="min-width:100px">Fecha</th>
                                                                    <th scope="col">Hora cumplimiento</th>
                                                                    <th scope="col" style="min-width:100px">PD. Plataforma</th>
                                                                    <th scope="col" style="min-width:100px">ET. Deguelle</th>
                                                                    <th scope="col" style="min-width:100px">ET. Patas</th>
                                                                    <th scope="col" style="min-width:100px">Puntos Desinfeccion Escaldado</th>
                                                                    <th scope="col" style="min-width:250px">Correctivo/Observaciones</th>
                                                                    <th scope="col" style="min-width:100px">Verificó</th>
                                                                    <th scope="col" style="min-width:100px">Aprobó</th>
                                                                   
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
                                    
                                    <div class="card-footer border-top border-white" id="footer1" style="background-color: rgb(255 138 55);">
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
                                                    <button type="submit" name="formcontrolDesinfecPlataforma" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-68.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-68.js"></script> 

<script src="../JS/permisos-global.js"></script>

</html>
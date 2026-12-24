<?php
// GESTIÓN DE SESIÓN PHP
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
// El ID de usuario se toma de la sesión
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️

// Título y código del formato
$form_code = "FOR-S-CCI-67 - CONTROL CLORO RESIDUAL PUNTOS DESINFECCION EVISCERACION";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - <?php echo $form_code; ?></title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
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

        /* Estilos personalizados para la consistencia visual del footer/header */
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
        /* Estilo para los inputs grandes */
        .form-control-lg {
            height: 62px;
            font-size: 1.25rem;
        }
        /* Estilo para el textarea grande */
        .form-control-lgs {
            min-height: 100px;
            font-size: 1.25rem;
        }
        /* Color de fondo del card body, si aplica el color de la tarjeta */
        .card-body-custom {
            background-color: rgb(255 138 55); 
            color: white;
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
    <form id="formRetiroVehiculo" method="POST" action="../../BACKEND/controller/FOR-S-CCI-67.php">
        <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0">
                    <?php echo $form_code; ?>
                </h5>
            </div>


            <div class="container-fluid">

                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#formcontrolEvisceracion" role="tab" aria-controls="formcontrolEvisceracion" aria-selected="true">CONTROL</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#puntosDesinfecEvisceracion" role="tab" aria-controls="tblpuntosDesinfecEvisceracion"  aria-selected="false">CONSULTAR REGISTROS</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body " style="background-color: rgb(255 138 55);">
                            <div class="tab-content mt-3">
                                <div class="tab-pane active" id="formcontrolEvisceracion" role="tabpanel">
                                    <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:20px">
                                        <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:25px; " class="card-title">CONVENCIONES:</small>
                                        <small style=" text-align: center;text-shadow: 5px 5px 10px black; font-size:20px; margin-bottom:15px" class="card-title">"PD(Pediluvio), DS(Dispensador), PC(Poceta), ET(Esterilizador), EC(Ducha Clorada)"</small>
                                        <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:20px; margin-bottom:30px" class="card-title"> DESINFECTANTE: " Hipoclorito De Sodio"</small>

                                        <div class="row" style="display: flex; text-align:center; font-size:larger; margin:auto">
                                            <div class="col-md-4 mb-4">
                                                <label>HORA/INICIO</label><br>
                                                <input type="time" id="horaInicioEvisceracion" name="horaInicioEvisceracion" class="form-control form-control-lg" required>
                                            </div>
                                        </div>

                                        <div class="col-md-4" style="margin-bottom: 20px; margin-top:10px">
                                            <label for="Evisceracion">PD. EVISCERACION</label><br>200 PPM
                                            <select class="form-select form-select-lg" id="Evisceracion" name="Evisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px; margin-top:10px">
                                            <label for="colgadoEvisceracion"> ET. COLGADO</label><br>100 PPM
                                            <select class="form-select form-select-lg" id="colgadoEvisceracion" name="colgadoEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px; margin-top:10px">
                                            <label for="abdomen1Evisceracion">ET. CORTE ABDOMEN 1</label><br>100 PPM
                                            <select class="form-select form-select-lg" id="abdomen1Evisceracion" name="abdomen1Evisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="abdomen2Evisceracion">ET. CORTE ABDOMEN 2</label><br>100 PPM
                                            <select class="form-select form-select-lg" id="abdomen2Evisceracion" name="abdomen2Evisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="recuperacionEvisceracion">ET. RECUPERACION</label><br>100 PPM
                                            <select class="form-select form-select-lg" id="recuperacionEvisceracion" name="recuperacionEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="DScolgadoEvisceracion">DS. COLGADO</label><br>50 PPM
                                            <select class="form-select form-select-lg" id="DScolgadoEvisceracion" name="DScolgadoEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="higadoEvisceracion">DS. HIGADO</label><br>50 PPM
                                            <select class="form-select form-select-lg" id="higadoEvisceracion" name="higadoEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="DCtoleranciaEvisceracion">DC. TOLERANCIA CERO</label><br>50 PPM
                                            <select class="form-select form-select-lg" id="DCtoleranciaEvisceracion" name="DCtoleranciaEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" style="margin-bottom: 20px;">
                                            <label for="DStoleranciaEvisceracion">DS. TOLERANCIA CERO</label><br>50 PPM
                                            <select class="form-select form-select-lg" id="DStoleranciaEvisceracion" name="DStoleranciaEvisceracion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                                                <option value="" selected hidden>SELECCIONA</option>
                                                <option value="CUMPLE">CUMPLE</option>
                                                <option value="NO CUMPLE">NO CUMPLE</option>
                                                <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                                                <option value="N/A">N/A</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row" style="text-align: center; justify-content: center; margin-top:20px">
                                        <div class="col-md-6 mb-4">
                                            <label for="controlCorrectivoEvisceracion">CORRECTIVO/OBSERVACIONES</label><br>
                                            <textarea class="form-control form-control-lgs" placeholder="Escribe aqui correcciones u observaciones..." name="controlCorrectivoEvisceracion" id="controlCorrectivoEvisceracion"></textarea>
                                        </div>
                                        <div class="col-md-6 mb-4">
                                            <label for="controlVerificoEvisceracion">VERIFICO</label><br>
                                            <input type="text" id="controlVerificoEvisceracion" name="controlVerificoEvisceracion" class="form-control form-control-lg" placeholder="" aria-describedby="helpId" required>
                                        </div>
                                        <div class="col-md-6" style="margin-top:5px">
                                            <label for="controlAproboEvisceracion">APROBÓ</label><br>
                                            <input type="text" id="controlAproboEvisceracion" name="controlAproboEvisceracion" class="form-control form-control-lg" placeholder="" aria-describedby="helpId" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="puntosDesinfecEvisceracion" role="tabpanel" aria-labelledby="puntosDesinfecEvisceracion-tab">
                                    <div class="container-fluid" style="font-size: small; display:contents">
                                        <button class="btn btn-light btn-sm mb-4 btnDesinfeccionEvisceracion" type="button">CARGAR TABLA</button>
                                        <div class="table-responsive" style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblDesinfeccionEvisceracion">
                                                <thead style="vertical-align: revert;">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col" style="min-width:100px">Fecha</th>
                                                        <th scope="col">Hora Inicio</th>
                                                        <th scope="col">Hora Fin</th>
                                                        <th scope="col" style="min-width:100px">PD. Evsceracion</th>
                                                        <th scope="col" style="min-width:100px">ET. Colgado</th>
                                                        <th scope="col" style="min-width:100px">ET. Corte Abdomen 1</th>
                                                        <th scope="col" style="min-width:100px">ET. Corte Abdomen 2</th>
                                                        <th scope="col" style="min-width:100px">ET. Recuperacion</th>
                                                        <th scope="col" style="min-width:100px">DS. Colgado</th>
                                                        <th scope="col" style="min-width:100px">DS. Higado</th>
                                                        <th scope="col" style="min-width:100px">DS. Tolerancia Cero</th>
                                                        <th scope="col" style="min-width:100px">DC. Tolerancia Cero</th>
                                                        <th scope="col" style="min-width:250px">Correctivo/Observaciones</th>
                                                        <th scope="col" style="min-width:100px">Verifico</th>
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
                    </div>
                </div>
            </div>
            <div class="card-footer border-top border-white" id="footer1">
                <div class="row align-items-center">
                    <div class="col-md-6 text-start reloj-container">
                        <span id="tiempo" class="d-block h3 mb-1"> 00 : 00 : 00</span>
                        <p id="fecha" class="mb-2">Cargando fecha...</p>
                        <p class="mb-0 user-info">
                            <i class='bx bx-user-circle'></i> Usuario: <strong>
                                <?php echo $iduser; ?>
                            </strong>
                        </p>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-center">
                        <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                            <button type="submit" name="formcontrolDesinfecEvisceracion" id="controlEnviarCloroEvisceracion" class="btn btn-light btn-lg shadow-lg">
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>

<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>

<script src="../CONTROLTABLAS.JS/FOR-S-CCI-67.js?v=<?php echo time(); ?>"></script> 
<script src="../JS/reloj.js"></script> 
<script src="../INPUTS/FOR-S-CCI-67.js"></script> 

<script src="../JS/permisos-global.js"></script>


</body>
</html>
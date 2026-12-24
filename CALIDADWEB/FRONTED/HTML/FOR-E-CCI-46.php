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
    <title>CALIDADWEB - CONTRA FOR-E-46</title>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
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
        /* Estilo para el visor de cámara */
        #preview {
            width: 100%;
            max-width: 400px;
            height: 300px;
            background-color: #000;
            border-radius: 15px;
            border: 3px solid white;
            margin-bottom: 10px;
            object-fit: cover;
        }
        .btn-group-toggle .btn {
            margin: 5px;
            border-radius: 20px !important;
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

</head>

<body>

<div class="container-lg mt-5 mb-5">
    <form id="formliberacionFrisby" method="POST" action="../../BACKEND/controller/FOR-E-CCI-46.php">
        <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
            <div class="card-header border-bottom border-white mb-4">
                <h5 class="text-center mt-2 mb-0"> FOR-E-CCI-46 LIBERACION DE PRODUCTO FRISBY EN TUNELES</h5>
            </div>
            <div class="container-fluid">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="productoFrisby-tab" data-bs-toggle="tab" href="#productoFrisby" role="tab">FORMATO</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="paneConsultaFrisby-tab" data-bs-toggle="tab" href="#paneConsultaFrisby" role="tab">CONSULTAR CONTROL</a>
                                </li>
                            </ul>
                        </div>
                      <div class="card-body" style="background-color: rgb(255 138 55);">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="productoFrisby" role="tabpanel">
                                <div class="row d-flex" style="  font-size:larger;  margin-left: 0.5px;text-align: -webkit-center; align-items: baseline; justify-content:center">
                                    <div class="col-md-6 mt-4">
                                        <i class='bx bx-repost'></i>
                                        <label for="tunelFrisby">Tunel</label>
                                        <select class="form-select" name="tunelFrisby" id="tunelFrisby">
                                            <option value="" selected hidden>Selecciona...</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <i class='bx bx-barcode-reader'></i>
                                        <label for="loteFrisby">Lote</label>
                                        <input type="text" class="form-control" name="loteFrisby" id="loteFrisby">
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <i class='bx bx-time'></i>
                                        <label for="horaEntrada">Hora Entrada</label>
                                        <input type="time" class="form-control" name="horaEntrada" id="horaEntrada">
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <i class='bx bxs-thermometer'></i>
                                        <label for="tempInicialPro">Temperatura inicial producto</label>
                                        <input type="number" name="tempInicialPro" id="tempInicialPro" class="form-control" step="0.01">
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <i class='bx bxs-thermometer'></i>
                                        <label for="tempAmbiente">Temperatura Ambiente</label>
                                        <input type="number" name="tempAmbiente" id="tempAmbiente" class="form-control" step="0.01">
                                    </div>
                                    <div class="col-md-6 mb-5 mt-4">
                                        <i class='bx bx-user'></i>
                                        <label for="ResponsableFrisby">Responsable</label><br>
                                        <input type="text" id="responsableFrisby" name="responsableFrisby" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de proceso">
                                    </div>

                                    <div class="col-md-4 mb-5">
                                        <label for="idReg">NUMERO DE REGISTRO A CONTINUAR:</label>
                                        <input type="number" id="idReg" name="idReg" class="form-control text-center">
                                        <button type="button" class="btn btn-primary ms-2 mt-3"  onclick="cargarIDFrisby($('#idReg').val())">
                                            Cargar
                                        </button>
                                    </div>
                                    <div class="col-12 row">
                                        <div class="col-md-6 mt-4">
                                            <i class='bx bx-time'></i>
                                            <label for="horaSalida">Hora Salida</label>
                                            <input type="time" name="horaSalida" id="horaSalida" class="form-control">
                                        </div>
                                        <div class="col-md-6 mt-4">
                                            <i class='bx bxs-thermometer'></i>
                                            <label for="tempFinalPro">Temperatura Final Producto</label>
                                            <input type="number" name="tempFinalPro" id="tempFinalPro" class="form-control" step="0.01">
                                        </div>
                                        <div class="col-md-6 mt-4">
                                            <i class='bx bxs-thermometer'></i>
                                            <label for="tempAmbienteFinal">Temperatura Ambiente</label>
                                            <input type="number" name="tempAmbienteFinal" id="tempAmbienteFinal" class="form-control" step="0.01">
                                        </div>
                                        <div class="col-md-6 mt-4">
                                            <label for="liberado">Liberado</label>
                                            <select class="form-select" name="liberado" id="liberado">
                                                <option value="" selected hidden>Selecciona...</option>
                                                <option value="SI">SI</option>
                                                <option value="NO">NO</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-5 mt-4">
                                            <i class='bx bx-user'></i>
                                            <label for="verificoFrisby">Verificó</label><br>
                                            <input type="text" id="verificoFrisby" name="verificoFrisby" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de proceso">
                                        </div>
                                        <div class="col-md-6 mt-4">
                                            <i class='bx bx-user'></i>
                                            <label for="aproboFrisby">Aprobó</label><br>
                                            <input type="text" name="aproboFrisby" id="aproboFrisby" class="form-control" aria-describedby="helpId">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="paneConsultaFrisby" role="tabpanel">
                                <button class="btn btn-light btn-sm mb-4 btnProductoFrisby" type="button">CARGAR TABLA</button>
                                    <div class="table-responsive" >
                                        <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblProductoFrisby">
                                            <thead style="vertical-align: revert;">
                                                <tr>
                                                    <th scope="col">ID</th>
                                                    <th scope="col" style="min-width:100px; background-color: #c4f3bb">Fecha</th>
                                                    <th scope="col" style="background-color: #c4f3bb">Tunel</th>
                                                    <th scope="col" style="min-width:100px; background-color: #c4f3bb">Lote</th>
                                                    <th scope="col" style="min-width:100px; background-color: #c4f3bb">Hora Entrada</th>
                                                    <th scope="col" style="background-color: #c4f3bb">Temperatura inicial Producto</th>
                                                    <th scope="col" style="background-color: #c4f3bb">Temperatura Ambiente</th>
                                                    <th scope="col" style="min-width:250px; background-color: #c4f3bb">Responsable</th>
                                                    <th scope="col" style="min-width:100px; background-color: #bed5eb">Hora Salida</th>
                                                    <th scope="col" style="background-color: #bed5eb">Temperatura Final Producto</th>
                                                    <th scope="col" style="background-color: #bed5eb">Temperatura Ambiente Final</th>
                                                    <th scope="col" style="background-color: #bed5eb">Liberado</th>
                                                    <th scope="col" style="min-width:250px; background-color: #bed5eb">Verificó</th>
                                                    <th scope="col" style="min-width:200px; background-color: #bed5eb">Aprobó</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    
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

                                            <button type="submit" name="formliberacionFrisby" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
<script src="../CONTROLTABLAS.JS/FOR-E-CCI-46.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-E-CCI-46.js"></script>

<script src="../JS/permisos-global.js"></script>


 </body>
</html>
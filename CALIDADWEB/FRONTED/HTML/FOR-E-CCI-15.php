<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
//  SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
//  FIN SISTEMA DE PERMISOS

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-E-CCI-15</title>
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

    #tblPesoFrisby td:nth-child(13),
    #tblPesoFrisby td:nth-child(17),
    #tblPesoFrisby td:nth-child(21),
    #tblPesoFrisby td:nth-child(25),
    #tblPesoFrisby th:nth-child(13),
    #tblPesoFrisby th:nth-child(17),
    #tblPesoFrisby th:nth-child(21),
    #tblPesoFrisby th:nth-child(25) {
        width: 410px;
        height: 100px;
        overflow: hidden;
        word-wrap: break-word;
        white-space: normal;
    }

    #tblPesoFrisby td:nth-child(13),
    #tblPesoFrisby td:nth-child(17),
    #tblPesoFrisby td:nth-child(21),
    #tblPesoFrisby td:nth-child(25) {
        max-height: 100px;
        overflow-y: auto;
        display: inline-block;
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

    <div class="container mt-5 mb-5">
        <form id="formControlProductoFrisby" method="POST" action="../../BACKEND/controller/FOR-E-CCI-15.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white">
                    <h5 class="text-center mt-2 mb-0"> FOR-E-CCI-15- CONTROL PESO PRODUCTO ADOBADO FRISBY</h5>
                </div>
                <div class="container">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="productoFrisby-tab" data-bs-toggle="tab" href="#productoFrisby" role="tab" aria-controls="productoFrisby" aria-selected="true">FORMATO CONTROL</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="productoPesoFrisby-tab" data-bs-toggle="tab" href="#productoPesoFrisby" role="tab" aria-controls="tblpesoFrisby" aria-selected="false">CONSULTAR REGISTROS</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content mt-3">
                                    <div class="tab-pane active" id="productoFrisby" role="tabpanel">
                                        <small style=" font-family: cursive;text-shadow: 5px 5px 10px black; font-size:26px; " class="card-title">"Tabla informativa del rango de gramos de cada presa"</small>
                                        <div class="container-fluid" style="font-size: small; display:contents">
                                            <div class="c">
                                                <table class="table table-light table-striped table-hover" style="border: 1px; text-align:center; background-color:darkgray; margin-top:20px" id="tblReporNecropsia">
                                                    <tbody>
                                                        <tr>
                                                            <th rowspan="1" style="border: 1px solid;">PRESAS FRISBY</th>
                                                            <td style="border: 1px solid">PECHUGA</td>
                                                            <td style="border: 1px solid">CONTRAMUSLO</td>
                                                            <td style="border: 1px solid">MUSLO</td>
                                                            <td style="border: 1px solid">ALAS</td>
                                                        </tr>
                                                        <tr>
                                                            <th rowspan="1" style="border: 1px solid;vertical-align: middle;">RANGO</th>
                                                            <td style="color:green; font-size: 20px; border: 1px solid">200 - 270 Gramos</td>
                                                            <td style="color:green; font-size: 20px; border: 1px solid">160 - 200 Gramos</td>
                                                            <td style="color:green; font-size: 20px; border: 1px solid">115 - 140 Gramos</td>
                                                            <td style="color:green; font-size: 20px; border: 1px solid">115 - 150 Gramos</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row" style="display: flex; text-align:center; font-size:larger; margin-top:40px">
                                            <div class="col-md-3 mt-4">
                                                <i class='bx bx-barcode-reader'></i>
                                                <label for="">LOTE 1</label><br>
                                                <input type="text" name="lote1" id="lote1" class="form-control" style="padding:10px; height:55px">
                                            </div>
                                            <div class="col-md-3 mt-4">
                                                <i class='bx bx-barcode-reader'></i>
                                                <label for="">LOTE 2</label><br>
                                                <input type="text" name="lote2" id="lote2" class="form-control" style="padding:10px;  height:55px">
                                            </div>
                                            <div class="col-md-3">
                                                <i class='bx bx-calendar'></i>
                                                <label for="">FECHA LOTE 1</label><br>
                                                <input type="text" name="lote1Fecha" id="lote1Fecha" class="form-control" style="height:57px; padding:15px">
                                            </div>
                                            <div class="col-md-3">
                                                <i class='bx bx-calendar'></i>
                                                <label for="">FECHA LOTE 2</label><br>
                                                <input type="text" name="lote2Fecha" id="Lote2Fecha" class="form-control" style="height:57px; padding:15px">
                                            </div>
                                            <div class="col-md-4" style="margin-top:30px">
                                                <i class='bx bx-calendar'></i>
                                                <label for="">FECHA VENCIMIENTO<br>
                                                    <input type="text" name="fechaVencimiento" id="fechaVencimiento" class="form-control" placeholder="" aria-describedby="helpId"><br>
                                            </div>
                                            <div class="col-md-4" style="margin-top:60px">
                                                <i class='bx bx-navigation'></i>
                                                <label for="">DESTINO</label><br>
                                                <input style="text-transform:uppercase" type="text" name="destino2" id="destino2" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                                            </div>
                                            <div class="col-md-4" style="margin-top:60px">
                                                <i class='bx bx-repost'></i>
                                                <label for="">CANTIDAD TOTAL</label><br>
                                                <input type="number" name="cantidadTotal" id="cantidadTotal" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                                            </div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:40px">
                                            <legend style="border-bottom: dotted"></legend>
                                            <span style='font-size: 20px;'>🐔</span>

                                            <legend>PECHUGA</legend>
                                            <small style=" text-align: center;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:25px" class="card-title">"Ingresa los gramos de cada pechuga"</small>
                                            <div class="grid" id="contenedor-inputs"></div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center">
                                            <div class="row mt-3">
                                                <div class="col text-center mt-5">
                                                    <i class='bx bx-repost'></i>
                                                    <label for class="form-label">PESO PROMEDIO:</label>
                                                    <input type="text" name="cumplimientoFrisby" id="cumplimientoFrisby" class="form-control mx-auto text-center fs-4 fw-bold" value="0" readonly>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">PECHUGAS MAL CORTADAS</label><br>
                                                    <input type="number" name="pechugasMalCortadas" id="pechugasMalCortadas" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId"><br>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">PECHUGAS QUE NO CUMPLEN PESO</label><br>
                                                    <input type="number" name="pechugasNocumple" id="pechugasNocumple" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId" readonly><br>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:60px">
                                            <legend style="border-bottom: dotted"></legend>
                                            <legend>CONTRAMUSLO</legend>
                                            <small style=" text-align: center;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:25px" class="card-title">"Ingresa los gramos de cada contramuslo"</small>
                                            <div class="grid" id="contenedor-inputs2"></div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center">
                                            <div class="row mt-3">
                                                <div class="col text-center mt-5">
                                                    <label for class="form-label">PESO PROMEDIO:</label>
                                                    <input type="text" name="cumplimientoFrisby2" id="cumplimientoFrisby2" class="form-control mx-auto text-center fs-4 fw-bold" style="max-width: 150px;" value="0" readonly>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">CONTRAMUSLOS MAL CORTADOS</label><br>
                                                    <input type="number" name="contramuslosMalCortados" id="contramuslosMalCortados" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId"><br>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">CONTRAMUSLOS NO CUMPLEN PESO</label><br>
                                                    <input type="number" name="contramuslosNocumplen" id="contramuslosNocumplen" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:60px">
                                            <legend style="border-bottom: dotted"></legend>
                                            <legend>MUSLOS</legend>
                                            <small style=" text-align: center;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:25px" class="card-title">"Ingresa los gramos de cada muslo"</small>
                                            <div class="grid" id="contenedor-inputs3"></div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center">
                                            <div class="row mt-3">
                                                <div class="col text-center mt-5">
                                                    <label for class="form-label">PESO PROMEDIO:</label>
                                                    <input type="text" name="cumplimientoFrisby3" id="cumplimientoFrisby3" class="form-control mx-auto text-center fs-4 fw-bold" style="max-width: 150px;" value="0" readonly>
                                                </div>
                                                <div class="col text-center mt-4">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">MUSLOS MAL CORTADOS</label><br>
                                                    <input type="number" name="muslosMalCortados" id="muslosMalCortados" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId"><br>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">MUSLOS QUE NO CUMPLEN PESO</label><br>
                                                    <input type="number" name="muslosNocumplen" id="muslosNocumplen" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:60px">
                                            <legend style="border-bottom: dotted"></legend>
                                            <legend>ALAS</legend>
                                            <small style=" text-align: center;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:25px" class="card-title">"Ingresa los gramos de cada ala"</small>
                                            <div class="grid" id="contenedor-inputs4"></div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center">
                                            <div class="row mt-3">
                                                <div class="col text-center mt-5">
                                                    <label for class="form-label">PESO PROMEDIO:</label>
                                                    <input type="text" name="cumplimientoFrisby4" id="cumplimientoFrisby4" class="form-control mx-auto text-center fs-4 fw-bold" style="max-width: 150px;" value="0" readonly>
                                                </div>
                                                <div class="col text-center mt-4">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">ALAS MAL CORTADAS</label><br>
                                                    <input type="number" name="alasMalCortadas" id="alasMalCortadas" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId"><br>
                                                </div>
                                                <div class="col text-center">
                                                    <span style='font-size: 20px;'>🐔</span>
                                                    <label for="">ALAS QUE NO CUMPLEN PESO</label><br>
                                                    <input type="number" name="alasNocumplen" id="alasNocumplen" class="form-control mx-auto text-center fs-4 fw-bold" placeholder="" aria-describedby="helpId" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:30px">
                                            <legend style="border-bottom: dotted"></legend>
                                            <div class="col-md-6" style="margin-top:30px">
                                                <i class='bx bx-error-alt'></i>
                                                <label for="">CORRECTIVAS/OBSERVACIONES</label>
                                                <textarea class="form-control" id="observacionesdFrisby" name="observacionesFrisby"></textarea>
                                            </div>
                                            <div class="col-md-6" style="margin-top:30px">
                                                <i class='bx bx-user'></i>
                                                <label for="">REALIZO</label><br>
                                                <input class="form-control" style="text-transform:uppercase;" type="text" name="realizoFrisby" id="realizoFrisby">
                                            </div>
                                            <div class="col-md-6 mb-4 mt-5">
                                                <i class='bx bx-user'></i>
                                                <label for="">APROBÓ</label><br>
                                                <input class="form-control" style="text-transform:uppercase;" type="text" name="aproboFrisby" id="aproboFrisby">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="productoPesoFrisby" role="tabpanel" aria-labelledby="productoPesoFrisby-tab">
                                        <div class="container-fluid" style="font-size: small; display:contents">
                                            <button class="btn btn-light btn-sm mb-4 btnPesoFrisby" type="button">CARGAR TABLA</button>
                                            <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblPesoFrisby">
                                                <thead style="vertical-align: revert;">
                                                    <tr id="cabeceraDos">
                                                        <td colspan="9" scope="col" style="border-right: 1px solid;"></td>
                                                        <td colspan="4" style="border-right: 1px solid;">PECHUGA</td>
                                                        <td colspan="4" style="border-right: 1px solid;">CONTRAMUSLO</td>
                                                        <td colspan="4" style="border-right: 1px solid;">MUSLO</td>
                                                        <td colspan="4" style="border-right: 1px solid;">ALAS</td>
                                                        <td colspan="3" scope="col"></td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col" style="min-width:100px">Fecha</th>
                                                        <th scope="col" style="min-width:100px">Lote 1</th>
                                                        <th scope="col" style="min-width:100px">Lote 2</th>
                                                        <th scope="col" style="min-width:100px">Lote 1 Fecha</th>
                                                        <th scope="col" style="min-width:100px">Lote 2 Fecha</th>
                                                        <th scope="col">Fecha Vencimiento</th>
                                                        <th scope="col" style="min-width:200px">Destino</th>
                                                        <th scope="col" style="border-right: 1px solid;">Cantidad Total</th>
                                                        <th scope="col">Peso Promedio Pechuga</th>
                                                        <th scope="col">Pechuga Mal Cortada</th>
                                                        <th scope="col">Cantidad Pechuga (No cumple)</th>
                                                        <th scope="col" style="border-right: 1px solid">Peso de las pechugas</th>
                                                        <th scope="col">Peso Promedio Contramuslo</th>
                                                        <th scope="col">Contramuslo Mal Cortado</th>
                                                        <th scope="col">Cantidad contramuslo (No cumple)</th>
                                                        <th scope="col" style="border-right: 1px solid;">Peso de los contramuslo</th>
                                                        <th scope="col">Peso Promedio Muslo</th>
                                                        <th scope="col">Muslo Mal Cortado</th>
                                                        <th scope="col">Cantidad Muslo (No cumple)</th>
                                                        <th scope="col" style="border-right: 1px solid;">Peso de los muslos</th>
                                                        <th scope="col">Peso Promedio Ala</th>
                                                        <th scope="col">Alas Mal Cortado</th>
                                                        <th scope="col">Cantidad Alas (No cumple)</th>
                                                        <th scope="col" style="border-right: 1px solid;">Peso de las alas</th>
                                                        <th scope="col" style="min-width:300px">Observaciones</th>
                                                        <th scope="col" style="min-width:100px">Realizo</th>
                                                        <th scope="col" style="min-width:100px">Aprobó</th>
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
                                                    <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                                                </p>
                                            </div>
                                            <div class="col-md-6 mt-3 mt-md-0 d-flex justify-content-md-center">
                                                <div class="d-flex flex-column gap-2 w-100" style="max-width: 350px;">
                                                    <button type="submit" name="formControlProductoFrisby" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>
    <script src="../JS/reloj.js"></script>
    <script src="../CONTROLTABLAS.JS/FOR-E-CCI-15.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-E-CCI-15.js"></script>
    <script src="../JS/permisos-global.js"></script>
</body>

</html>






<!----------------------------------------------INICIO CONTROL PESO PRODUCTO ADOBADO FRISBY---------------------------------------------------------------------------------------------------->

<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();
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
    <title>CALIDADWEB - FOR-S-CCI-35</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />

    <!-- JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        <form id="formbienestar" method="POST" action="../../BACKEND/controller/FOR-S-CCI-35.php">
            <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

                <div class="card-header border-bottom border-white mb-4">
                    <h5 class="text-center mt-2 mb-0">
                        <i class='bx bx-droplet'></i> FOR-S-CCI-35-BIENESTAR-ANIMAL
                    </h5>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">

                            <div class="card-header">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="formato-tab" data-bs-toggle="tab" href="#formato" role="tab" aria-controls="formato" aria-selected="true"> <i class='bx bx-edit'></i> FORMATO</a>

                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sendbienestar-tab" data-bs-toggle="tab" href="#sendbienestar" role="tab" aria-controls="sendbienestar" aria-selected="false"> <i class='bx bx-search'></i> CONSULTAR CONTROL </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content">

                                    <!-- TAB: FORMATO -->
                                    <div class="tab-pane fade show active" id="formato" role="tabpanel" aria-labelledby="formato-tab">

                                        <!-- SECCIÓN: DATOS PRINCIPALES -->
                                        <div class="section-container">
                                            <h5>1. ÁREA DE ESPERA Y DESCARGUE</h5>
                                            <div class="row g-3">

                                                <div class="col-md-6 mb-3">

                                                    <legend>TIPO AVES</legend>
                                                    <select class="form-select" id="tipoAves" name="tipoAves" required>
                                                        <option value="" selected hidden>Selecciona aves</option>
                                                        <option value="PV">PV</option>
                                                        <option value="PC">PC</option>
                                                        <option value="PB">PB</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="granjas" class="form-label fw-bold">
                                                        <i class='bx bx-home'></i> GRANJAS
                                                    </label>
                                                    <select class="form-select" name="granjas" id="granjas" required>
                                                        <option value="" selected hidden>Seleccione...</option>
                                                        <?php
                                                        $consulta = "SELECT granjas FROM Granjas ORDER BY granjas ASC";
                                                        $resultado = mysqli_query($conexion, $consulta);
                                                        while ($fila = mysqli_fetch_assoc($resultado)) {
                                                            echo '<option value="' .
                                                                htmlspecialchars($fila["granjas"]) .
                                                                '">' .
                                                                htmlspecialchars($fila["granjas"]) .
                                                                "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label for="bienestar1" class="form-label">
                                                        <i class='bx bx-test-tube'></i> 1.La ubicación de los huacales en el camión permite la ventilación uniforme en las partes bajas y medias.
                                                    </label>
                                                    <input type="number" name="bienestar1" id="bienestar1" class="form-control form-control-lg" placeholder="" style="text-transform: uppercase;" required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar2" class="form-label">
                                                        <i class='bx bx-test-tube'></i> 2.El área de recibo de la planta de beneficio cuenta con elementos tales como ventiladores, nebulizadores u otros elementos que promuevan el confort térmico de las aves.
                                                    </label>
                                                    <input type="number" name="bienestar2" id="bienestar2" class="form-control form-control-lg" placeholder="" style="text-transform: uppercase;" required>

                                                </div>

                                                <div class="col-md-6">
                                                    <label for="bienestar3" class="form-label">
                                                        <i class='bx bx-droplet'></i> 3.El tamaño y forma de los ganchos se encuentraacorde el tamaño promedio de las patas de las aves
                                                    </label>
                                                    <input type="number" name="bienestar3" id="bienestar3" class="form-control form-control-lg" placeholder="" step="0.1" required>

                                                </div>


                                                <div class="col-md-6">
                                                    <label for="bienestar4" class="form-label">
                                                        <i class='bx bx-test-tube'></i>4. El tiempo de espera de las aves donde su llegada a la planta hasta su sacrificio supera las dos horas.
                                                    </label>
                                                    <input type="number" name="bienestar4" id="bienestar4" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar5" class="form-label">
                                                        <i class='bx bx-test-tube'></i> 5.El tiempo total de ayuno desde la granja hasta la hora del sacrificio supera las 12 horas.
                                                    </label>
                                                    <input type="number" name="bienestar5" id="bienestar5" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar6" class="form-label">
                                                        <i class='bx bx-test-tube'></i>6.Cuentan las aves con el espacio suficiente en los huacales sin quedar unas sobre las otras.
                                                    </label>
                                                    <input type="number" name="bienestar6" id="bienestar6" class="form-control form-control-lg" placeholder=""  required>

                                                </div>


                                                <div class="col-md-6">
                                                    <label for="bienestar7" class="form-label">
                                                        <i class='bx bx-wrench'></i> 7.El descargue de los huacales fue realizado de forma adecuada sin causar estrés o injurias a las aves.
                                                    </label>
                                                    <input type="number" name="bienestar7" id="bienestar7" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <h5>CALIFICACIÓN: Expresada en % de incumplimiento, se realiza evaluación de 100 unidades</h5>

                                                <div class="col-md-6">
                                                    <label for="bienestar9" class="form-label">
                                                        <i class='bx bx-test-tube'></i>8.Los huacales se encuentran en buen estado, ¿qué porcentaje de los mismos están averiados?
                                                    </label>
                                                    <input type="number" name="bienestar9" id="bienestar9" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <h5>2. LESIONES EN LAS AVES (muestra 100 aves)</h5>
                                                <div class="col-md-6">
                                                    <label for="bienestar10" class="form-label">
                                                        <i class='bx bx-test-tube'></i>9.¿Las aves están colgadas correctamente de las dos patas?
                                                    </label>
                                                    <input type="number" name="bienestar10" id="bienestar10" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar11" class="form-label">
                                                        <i class='bx bx-test-tube'></i>10.¿Se evidencia pre choque al entrar al cajón de insensibilización?
                                                    </label>
                                                    <input type="number" name="bienestar11" id="bienestar11" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar12" class="form-label">
                                                        <i class='bx bx-test-tube'></i>11.¿Se evidencia aves con alas dislocadas?
                                                    </label>
                                                    <input type="number" name="bienestar12" id="bienestar12" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <h5>ASPECTOS A VERIFICAR</h5>
                                                <div class="col-md-6">
                                                    <label for="bienestar13" class="form-label">
                                                        <i class='bx bx-test-tube'></i>12.Hay presencia de aves con hematomas o contusiones mayor a 3 cm de diámetro.
                                                    </label>
                                                    <input type="number" name="bienestar13" id="bienestar13" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar14" class="form-label">
                                                        <i class='bx bx-test-tube'></i>13.Hay registro de mortalidad al llegado de los lotes a la planta de beneficio.
                                                    </label>
                                                    <input type="number" name="bienestar14" id="bienestar14" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <h5>3. ATURDIMIENTO (Muestra 100 aves)</h5>
                                                <div class="col-md-6">
                                                    <label for="bienestar15" class="form-label">
                                                        <i class='bx bx-test-tube'></i>14.¿Las aves presentan rigidez de cuello?
                                                    </label>
                                                    <input type="number" name="bienestar15" id="bienestar15" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar16" class="form-label">
                                                        <i class='bx bx-test-tube'></i>15.¿Las alas de las aves se mantienen cerca de su cuerpo?
                                                    </label>
                                                    <input type="number" name="bienestar16" id="bienestar16" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar17" class="form-label">
                                                        <i class='bx bx-test-tube'></i>16.¿Se presentan patas rígidas?
                                                    </label>
                                                    <input type="number" name="bienestar17" id="bienestar17" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar18" class="form-label">
                                                        <i class='bx bx-test-tube'></i>17¿Se presenta apnea?
                                                    </label>
                                                    <input type="number" name="bienestar18" id="bienestar18" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar19" class="form-label">
                                                        <i class='bx bx-test-tube'></i>18.¿Se presentan reflejos palpebral, pupilar?
                                                    </label>
                                                    <input type="number" name="bienestar19" id="bienestar19" class="form-control form-control-lg" placeholder="" style="text-transform: uppercase;" required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="bienestar20" class="form-label">
                                                        <i class='bx bx-test-tube'></i>19¿Se evidencia vocalización?
                                                    </label>
                                                    <input type="number" name="bienestar20" id="bienestar20" class="form-control form-control-lg" placeholder=""  required>

                                                </div>
                                                <div class="col-md-6">
                                                    <label for="verifico" class="form-label">
                                                        <i class='bx bx-check-double'></i> VERIFICÓ
                                                    </label>
                                                    <input type="text" name="verifico" id="verifico" class="form-control form-control-lg" placeholder="Verificó por:" style="text-transform: uppercase;" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="aprobo" class="form-label">
                                                        <i class='bx bx-check-double'></i> APROBÓ
                                                    </label>
                                                    <input type="text" name="aprobo" id="aprobo" class="form-control form-control-lg" placeholder="Aprobo por:" style="text-transform: uppercase;" required>
                                                </div>

                                            </div>



                                        </div>
                                    </div>
                                    <!-- TAB: CONSULTA -->
                                    <div class="tab-pane" id="sendbienestar" role="tabpanel" aria-labelledby="sendbienestar-tab">

                                        <div class="text-center mb-4">
                                            <button class="btn btn-light btn-sm mb-4 btnbienestar" type="button">CARGAR TABLA</button>

                                        </div>

                                        <div class="table-responsive" style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblbienestar">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Fecha</th>
                                                        <th scope="col">Hora</th>
                                                        <th scope="col">Tipo de Ave</th>
                                                        <th scope="col">Pregunta 1</th>
                                                        <th scope="col">Pregunta 2</th>
                                                        <th scope="col">Pregunta 3</th>
                                                        <th scope="col">Pregunta 4</th>
                                                        <th scope="col">Pregunta 5</th>
                                                        <th scope="col">Pregunta 6</th>
                                                        <th scope="col">Pregunta 7</th>

                                                        <th scope="col">Pregunta 8</th>
                                                        <th scope="col">Pregunta 9</th>
                                                        <th scope="col">Pregunta 10</th>
                                                        <th scope="col">Pregunta 11</th>
                                                        <th scope="col">Pregunta 12</th>
                                                        <th scope="col">Pregunta 13</th>
                                                        <th scope="col">Pregunta 14</th>
                                                        <th scope="col">Pregunta 15</th>
                                                        <th scope="col">Pregunta 16</th>
                                                        <th scope="col">Pregunta 17</th>
                                                        <th scope="col">Pregunta 18</th>
                                                        <th scope="col">Pregunta 19</th>
                                                        <th scope="col">Granja</th>
                                                        <th scope="col">Verificado por</th>
                                                        <th scope="col">Aprobó</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td colspan="9" class="text-center">
                                                            <i class='bx bx-loader bx-spin'></i> Presione "CARGAR DATOS" para mostrar registros
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- FOOTER -->
                <div class="card-footer border-top border-white">
                    <div class="row align-items-center g-3">

                        <div class="col-md-6">
                            <div class="reloj-container">
                                <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                                <p id="fecha" class="mb-2">Cargando fecha...</p>
                                <p class="mb-0 user-info">
                                    <i class='bx bx-user-circle'></i> Usuario: <strong>
                                        <?php echo $iduser; ?>
                                    </strong>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-grid gap-2">
                                <button type="submit" name="formbienestar" id="formbienestar" class="btn btn-light btn-lg shadow">
                                    <i class='bx bx-send'></i> ENVIAR REPORTE
                                </button>
                                <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
                                    <i class='bx bx-x'></i> CANCELAR
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>




    <script src="../JS/reloj.js"></script>

    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-35.js?v=<?php echo time(); ?>"></script>
    <script src="../INPUTS/FOR-S-CCI-35.js?v=<?php echo time(); ?>"></script>

    <script src="../JS/permisos-global.js"></script>

</html>
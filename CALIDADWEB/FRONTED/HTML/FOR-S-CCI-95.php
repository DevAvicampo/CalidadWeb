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
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-95</title>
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

    <script>
        //FUNCION PARA PUNTOS DE DESINFECCION
        function cambiarColor(selectElement) {
            var valorSeleccionado = selectElement.value;

            // Restablecer el color de fondo por defecto
            selectElement.style.backgroundColor = ""; // Restaura el fondo predeterminado

            // Aplicar el color según la opción seleccionada
            if (valorSeleccionado === "CUMPLE") {
                selectElement.style.backgroundColor = "lightgreen"; // Fondo verde para 'CUMPLE'
            } else if (valorSeleccionado === "NO CUMPLE") {
                selectElement.style.backgroundColor = "lightcoral"; // Fondo rojo para 'NO CUMPLE'
            } else if (valorSeleccionado === "NO CUMPLE POR LIMPIEZA") {
                selectElement.style.backgroundColor = "lightblue"; // Fondo amarillo para 'NO CUMPLE POR LIMPIEZA'
            } else if (valorSeleccionado === "N/A") {
                selectElement.style.backgroundColor = "gray"; // Fondo amarillo para 'NO APLICA'
            }
        }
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

        /* Estilo para el contenedor general del formulario 95 que estaba oculto */
        #roturaCondicion {
            color: white;
            display: block !important;
            /* Asegura que se muestre */
        }

        /* Ajuste para los tabs dentro del card-body */
        .card-body .nav-tabs {
            margin-bottom: 0 !important;
            /* Elimina el margen inferior extra si el body ya tiene padding */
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

    <?php
    // Mostrar mensajes de sesión (si los hay)
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!empty($_SESSION["mensaje"])) {
        $tipo = $_SESSION["tipo"] ?? 'info';
        $texto = $_SESSION["mensaje"];
        echo "<div class='container mt-3'><div class='alert alert-" . htmlspecialchars($tipo) . " alert-dismissible fade show' role='alert'>" . htmlspecialchars($texto) . "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button></div></div>";
        // Limpiar mensaje para que no se muestre nuevamente
        unset($_SESSION["mensaje"], $_SESSION["tipo"], $_SESSION["icon"]);
    }
    ?>

    <div class="container-lg mt-5 mb-5">
        <form id="formRoturacondicion" method="POST" action="../../BACKEND/controller/FOR-S-CCI-95.php">
            <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
                <div class="card-header border-bottom border-white mb-4">
                    <h5 class="text-center mt-2 mb-0"> FOR-S-CCI-95 - ROTURA DE CONDICIÓN LOCATIVA</h5>
                </div>
                <div class="container-fluid">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="formroturacondicion-tab" data-bs-toggle="tab" href="#formroturacondicion" role="tab" aria-controls="formroturacondicion" aria-selected="true">
                                            FORMATO
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="sendroturacondicion-tab" data-bs-toggle="tab" href="#sendroturacondicion" role="tab" aria-controls="sendroturacondicion" aria-selected="false">
                                            CONSULTAR CONTROL
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body" style="background-color: rgb(255 138 55);">
                                <div class="tab-content mt-3">

                                    <div class="tab-pane fade show active" id="formroturacondicion" role="tabpanel" aria-labelledby="formroturacondicion-tab">
                                        <div class="row" style="text-align:center; font-size:large; justify-content:center;">

                                            <div class="row" style="text-align: center; font-size: large;">
                                                <div class="col-md-6 mb-3">

                                                    <legend>Planta</legend>
                                                    <select class="form-select" id="plantaroturacondi" name="plantaChequeo1" required>
                                                        <option value="" selected hidden>Selecciona Planta</option>
                                                        <option value="Derivados Carnicos Pereira">DERIVADOS CARNICOS PEREIRA</option>
                                                        <option value="Beneficio y Produccion Pereira">BENEFICIO Y PRODUCCION PEREIRA</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">

                                                    <label>Áreas</label><br>
                                                    <select class="form-select" id="areasroturacondi" name="areasChequeo1" required>
                                                        <option value="" selected hidden>Selecciona Área</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row" style="text-align: center; font-size: large;">
                                                <div class="col-md-6 mb-3">
                                                    <legend>TIPO DE REPORTE</legend>
                                                    <select class="form-select" id="tipoReporte" name="tipoReporte" required>
                                                        <option value="" selected hidden>Selecciona</option>
                                                        <option value="Rotura">ROTURA</option>
                                                        <option value="Condicion locativa">CONDICIÓN LOCATIVA</option>
                                                        <option value="Afectacion al Producto">AFECTACION AL PRODUCTO</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label>TIPO DE ELEMENTO</label><br>
                                                    <select class="form-select" id="detalleReporte" name="detalleReporte" required>
                                                        <option value="" selected hidden>Selecciona</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div id="preguntasRotura" style="margin-top:15px;"></div>

                                            <div class="row justify-content-center">
                                                <div class="col-md-6 mb-3">
                                                    <i class='bx bx-spreadsheet'></i>
                                                    <label>¿Describa la naturaleza del evento?</label><br>
                                                    <input type="text" id="decripcionrotura" name="decripcionrotura" class="form-control" style="height: 62px;" required>
                                                </div>
                                            </div>

                                            <div class="row justify-content-center">
                                                <div class="col-md-6 mb-3">
                                                    <i class='bx bx-user-check'></i>
                                                    <label>Líder de proceso</label><br>
                                                    <input type="text" id="nombreProceso" name="nombreProceso" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de proceso" required>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <i class='bx bx-user-check'></i>
                                                    <label>Líder de calidad</label><br>
                                                    <input type="text" id="nombreCalidad" name="nombreCalidad" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de calidad" required>
                                                </div>
                                            </div>

                                            <div class="d-inline-flex align-items-center mb-5 justify-content-center">
                                                <label for="idRoturaCarga" class="me-2 mb-0">NUMERO DE REGISTRO:</label>

                                                <input type="number" id="idRoturaCarga" name="idRoturaCarga"
                                                    class="form-control"
                                                    style="height: 50px; width: 90px;">

                                                <button type="button" class="btn btn-light ms-2"
                                                    style="padding: 0.5rem 1rem; font-size: 0.9rem;"
                                                    onclick="cargarRoturaCondicion($('#idRoturaCarga').val())">
                                                    Cargar
                                                </button>
                                            </div>

                                            <div class="row justify-content-center">
                                                <div class="col-md-6 mb-3" id="contenedorAreaLiberada">
                                                    <label>Área instalación liberada</label><br>
                                                    <select class="form-select" id="areaLiberada" name="areaLiberada">
                                                        <option value="" selected hidden>Selecciona</option>
                                                        <option value="Si">SI</option>
                                                        <option value="No">NO</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3" id="contenedorAreacorreccion">
                                                    <label>Se corrige la condición locativa al momento del reporte? </label><br>
                                                    <select class="form-select" id="areasiono" name="areasiono">
                                                        <option value="" selected hidden>Selecciona</option>
                                                        <option value="Si">SI</option>
                                                        <option value="No">NO</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row justify-content-center">
                                                <div class="col-md-6 mb-3" id="descripcionno" style="display:none;">
                                                    <i class='bx bx-spreadsheet'></i>
                                                    <label for="comentarioArea">Acciones correctivas ejecutadas</label>
                                                    <input type="text" class="form-control" id="comentarioArea" name="comentarioArea" placeholder="Escribe las acciones realizadas...">
                                                </div>

                                                <div class="col-md-6 mb-3" id="descripcionno1" style="display:none;">
                                                    <label for="comentarioArea1">Porqué no se pudo corregir la condición?</label>
                                                    <input type="text" class="form-control" id="comentarioArea1" name="comentarioArea1" placeholder="Escribe el motivo...">
                                                </div>
                                                <div class="col-md-6 mb-3" id="descripcionno2" style="display:none;">
                                                    <label for="comentarioArea2">Mencione las acciones realizadas</label>
                                                    <input type="text" class="form-control" id="comentarioArea2" name="comentarioArea2" placeholder="Escribe las acciones realizadas...">
                                                </div>
                                                <div id="contenedorcomentarios" class="row">

                                                    <div class="col-md-6" id="descripcionno3" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea3">Correción Realizada</label>
                                                        <input type="text" class="form-control" id="comentarioArea3" name="comentarioArea3" placeholder="Escribe el motivo...">
                                                    </div>

                                                    <div class="col-md-6" id="descripcionno4" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea4">Causa Raiz del Evento Presentado</label>
                                                        <input type="text" class="form-control" id="comentarioArea4" name="comentarioArea4" placeholder="Escribe el motivo...">
                                                    </div>
                                                    <small class="card-title"
                                                        style="
                                                    display:none;
                                                    position: relative;
                                                    z-index: 9999; "
                                                        id="small"
                                                        name="small">
                                                        " PLANES DE ACCION PROPUESTOS (Que eliminen la Causa Raíz)"
                                                    </small>
                                                    <div class="col-md-6" id="descripcionno5" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea5">P1</label>
                                                        <input type="text" class="form-control" id="comentarioArea5" name="comentarioArea5" placeholder="Escribe el motivo...">
                                                    </div>

                                                    <div class="col-md-6" id="descripcionno6" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea6">P2</label>
                                                        <input type="text" class="form-control" id="comentarioArea6" name="comentarioArea6" placeholder="Escribe el motivo...">
                                                    </div>

                                                    <div class="col-md-6" id="descripcionno7" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea7">P3</label>
                                                        <input type="text" class="form-control" id="comentarioArea7" name="comentarioArea7" placeholder="Escribe el motivo...">
                                                    </div>

                                                    <div class="col-md-6" id="descripcionno8" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea8">P4</label>
                                                        <input type="text" class="form-control" id="comentarioArea8" name="comentarioArea8" placeholder="Escribe el motivo...">
                                                    </div>

                                                    <div class="col-md-6" id="descripcionno9" style="margin-top:10px; display:none;">
                                                        <label for="comentarioArea9">P5</label>
                                                        <input type="text" class="form-control" id="comentarioArea9" name="comentarioArea9" placeholder="Escribe el motivo...">
                                                    </div>
                                                    <div id="contenedorImagenLocativa" class="col-md-6" style="justify-content:center; display:none;">
                                                        <legend style="margin-top: 10px;">IMAGEN ANTES:</legend>
                                                        <input type="file" class="form-control" name="imagenLocativa" id="imagenLocativa" accept="image/*">

                                                        <div id="previewLocativa" style="margin-top: 10px; border: 1px solid #ccc; height: 200px; display: flex; justify-content: center; align-items: center; overflow: hidden; background: #f8f9fa;">
                                                            <span id="previewText" style="color:#6c757d;">Previsualización de Imagen</span>
                                                        </div>

                                                        <input type="hidden" name="base64condicionLocativa" id="base64condicionLocativa">
                                                        <input type="button" class="btn btn-light mt-2" id="clearBtncondicionLocativa" value="Limpiar Imagen">
                                                    </div>


                                                </div>

                                                <div id="contenedorImagenLocativa1" class="col-md-6" style="justify-content:center; display:none;">
                                                    <legend style="margin-top: 10px;">IMAGEN CIERRE:</legend>
                                                    <input type="file" class="form-control" name="imagenLocativa1" id="imagenLocativa1" accept="image/*">

                                                    <div id="previewLocativa1" style="margin-top: 10px; border: 1px solid #ccc; height: 200px; display: flex; justify-content: center; align-items: center; overflow: hidden; background: #f8f9fa;">
                                                        <span id="previewText1" style="color:#6c757d;">Previsualización de Imagen 2</span>
                                                    </div>

                                                    <input type="hidden" name="base64condicionLocativa1" id="base64condicionLocativa1">
                                                    <input type="button" class="btn btn-light mt-2" id="clearBtncondicionLocativa1" value="Limpiar Imagen">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="sendroturacondicion" role="tabpanel" aria-labelledby="sendroturacondicion-tab">
                                        <div class="text-center mb-3">
                                            <button class="btn btn-light btn-sm mb-4 btnroturacondicion" type="button">
                                                <i class='bx bx-table'></i> CARGAR TABLA
                                            </button>
                                        </div>
                                        <div style="overflow-x: auto;">
                                            <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblroturacondicion">
                                                <thead style="vertical-align:revert;">
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col" style="min-width:200px">Fecha</th>
                                                        <th scope="col" style="min-width:150px">Hora</th>
                                                        <th scope="col" style="min-width:200px">Planta</th>
                                                        <th scope="col" style="min-width:150px">Áreas</th>
                                                        <th scope="col" style="min-width:200px">Rotura condición</th>
                                                        <th scope="col" style="min-width:200px">Tipo reporte</th>
                                                        <th scope="col" style="min-width:500px">Preguntas Rotura</th>
                                                        <th scope="col" style="min-width:400px">Descripción</th>
                                                        <th scope="col" style="min-width:150px">Líder proceso</th>
                                                        <th scope="col" style="min-width:150px">Líder calidad</th>
                                                        <th scope="col" style="min-width:150px">Área liberada</th>
                                                        <th scope="col" style="min-width:150px">Área reporte</th>
                                                        <th scope="col" style="min-width:150px">Comentario</th>
                                                        <th scope="col" style="min-width:300px">Comentario no</th>
                                                        <th scope="col" style="min-width:300px">Comentario si</th>
                                                        <th scope="col" style="min-width:400px">correcion </th>
                                                        <th scope="col" style="min-width:400px">Causa raiz</th>
                                                        <th scope="col" style="min-width:300px">p1- </th>
                                                        <th scope="col" style="min-width:300px">p2 -</th>
                                                        <th scope="col" style="min-width:300px">p3- </th>
                                                        <th scope="col" style="min-width:300px">p4 -</th>
                                                        <th scope="col" style="min-width:300px">p5- </th>
                                                        <th scope="col" style="min-width:150px">Imagen antes</th>
                                                        <th scope="col" style="min-width:150px">Imagen Despues</th>
                                                        <th scope="col" style="min-width:150px">Fecha despues</th>
                                                        <th scope="col" style="min-width:150px">Hora despues</th>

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

                                <button type="submit" name="formRoturacondicion" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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

    <script src="../CONTROLTABLAS.JS/FOR-S-CCI-95.js"></script>
</body>
<script src="../INPUTS/FOR-S-CCI-95.js?v=<?php echo time(); ?>"></script>

<script src="../JS/permisos-global.js"></script>

</html>

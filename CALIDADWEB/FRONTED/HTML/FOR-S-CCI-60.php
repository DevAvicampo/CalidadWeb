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
    <title>CALIDADWEB - FOR-S-CCI-60</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
          <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    
    <style>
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
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh; /* Para que el fondo cubra toda la pantalla */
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
  <form id="formChequeoAreasExteriores" method="POST" action="../../BACKEND/controller/FOR-S-CCI-60.php">
    <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
      <div class="card-header border-bottom border-white mb-4">
        <h5 class="text-center mt-2 mb-0">FOR-S-CCI-60- LISTA DE CHEQUEO AREAS EXTERIORES</h5>
      </div>
      <div class="container-fluid">
        <div class="col-md-12">

          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="areasExteriores-tab" data-bs-toggle="tab" href="#tab-form" role="tab" aria-controls="tab-form" aria-selected="true">FORMATO</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="sendChequeoExteriores-tab" data-bs-toggle="tab" href="#sendChequeoExteriores" role="tab" aria-controls="sendChequeoExteriores" aria-selected="false">CONSULTAR CONTROL</a>
                </li>
              </ul>
            </div>
            <div class="card-body" style="background-color: rgb(255 138 55);">
              <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-form" role="tabpanel">
                  <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                    <div class="row" style="text-align: -webkit-center; align-items: baseline; justify-content:center">
                      <small class="card-title" style="text-shadow: 5px 5px 10px black; font-size:35px; margin-bottom:10px;">
                        " ASPECTOS A EVALUAR "
                      </small>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="plagasInstalaciones">Se evidencia presencia de plagas dentro de las instalaciones?
                            Mencione las plagas evidenciadas.</label><br>
                          <select class="form-select" name="plagasInstalaciones" id="plagasInstalaciones" data-textarea="observacionPlaga" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionPlaga">Observaciones</label>
                          <textarea name="observacionPlaga" id="observacionPlaga" class="form-control" rows="5"></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="drenajeDesagues">Los drenajes y desagües se encuentran limpios, con rejillas o mallas
                            y libres de basuras.</label><br>
                          <select class="form-select" name="drenajeDesagues" id="drenajeDesagues" data-textarea="observacionDrenaje" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionDrenaje">Observaciones</label><br>
                          <textarea name="observacionDrenaje" id="observacionDrenaje" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="areacafeteria">El área de cafetería se encuentra limpia, sin alimentos expuestos al
                            ambiente, empaques no roídos, rotos y controlando suciedades que atraigan roedores. </label><br>
                          <select class="form-select" name="areaCafeteria" id="areacafeteria" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionCafeteria">Observaciones</label><br>
                          <textarea name="observacionCafeteria" id="observacionCafeteria" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="bañosEvacuacion">Los baños se encuentran limpios sin empozamientos de aguas y
                            evacuación constante de residuos.</label><br>
                          <select class="form-select" name="bañosEvacuacion" id="bañosEvacuacion" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionBaños">Observaciones</label><br>
                          <textarea name="observacionBaños" id="observacionBaños" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="recipientesEmpozamiento">No se evidencia recipientes con empozamiento de aguas que
                            atraigan plagas.</label><br>
                          <select class="form-select" name="recipientesEmpozamiento" id="recipientesEmpozamiento" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionEmpozamiento">Observaciones</label><br>
                          <textarea name="observacionEmpozamiento" id="observacionEmpozamiento" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>

                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="estacionesLibres">Las estaciones de trampas de captura se encuentran libres sin
                            obstrucción y en buen estado.</label><br>
                          <select class="form-select" name="estacionesLibres" id="estacionesLibres" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionEstaciones">Observaciones</label><br>
                          <textarea name="observacionEstaciones" id="observacionEstaciones" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="almacenamientoSolido">El área de almacenamiento de residuos solidos se encuentra
                            organizado, las canecas sin exceso de basura, sin presencia de excrementos de plagas, cartón
                            debidamente recolectado.</label><br>
                          <select class="form-select" name="almacenamientoSolido" id="almacenamientoSolido" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionSolido">Observaciones</label><br>
                          <textarea name="observacionSolido" id="observacionSolido" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="insumosQuimicos">El almacén de insumos químicos se encuentra organizado y
                            limpio.</label><br>
                          <select class="form-select" name="insumosQuimicos" id="insumosQuimicos" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionQuimicos">Observaciones</label><br>
                          <textarea name="observacionQuimicos" id="observacionQuimicos" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">

                        <div class="col-md-6 mb-5 mt-4">
                          <label for="muellesCargue">El exterior de los muelles de cargue se encuentra libre de escombros,
                            residuos, empozamientos de agua y elementos en desuso que generen proliferación de plagas.
                          </label><br>
                          <select class="form-select" name="muellesCargue" id="muellesCargue" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionMuelle">Observaciones</label><br>
                          <textarea name="observacionMuelle" id="observacionMuelle" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="comedorLimpio">Después de los periodos de refrigerio, almuerzo y/o comidas el área de
                            comedor queda limpio y sin residuos.</label><br>
                          <select class="form-select" name="comedorLimpio" id="comedorLimpio" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionComedor">Observaciones</label><br>
                          <textarea name="observacionComedor" id="observacionComedor" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">

                        <div class="col-md-6 mb-5 mt-4">
                          <label for="insectosPlagas">El área de comedor se encuentra libre de insectos y
                            plagas.</label><br>
                          <select class="form-select" name="insectosPlagas" id="insectosPlagas" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionPlagas">Observaciones</label><br>
                          <textarea name="observacionPlagas" id="observacionPlagas" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="oficinasLimpias">Las oficinas se encuentran limpias, y canecas sin saturaciones de
                            residuos.</label><br>
                          <select class="form-select" name="oficinasLimpias" id="oficinasLimpias" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionOficinas">Observaciones</label><br>
                          <textarea name="observacionOficinas" id="observacionOficinas" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="areaPerimetral">Se evidencia presencia de plagas en alrededores o zonas verdes dentro
                            del área perimetral de la planta?</label><br>
                          <select class="form-select" name="areaPerimetral" id="areaPerimetral" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionArea">Observaciones</label><br>
                          <textarea name="observacionArea" id="observacionArea" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <div class="row">
                        <legend style="border-bottom: dotted;"> <br></legend>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="areaPodada">El área perimetral se encuentra podada, libre de maleza y
                            escombros.</label><br>
                          <select class="form-select" name="areaPodada" id="areaPodada" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionAreaPodada">Observaciones</label><br>
                          <textarea name="observacionAreaPodada" id="observacionAreaPodada" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="alrededorersLibres">Los alrededores están libres de basuras y empozamientos de agua
                            que atraigan las plagas, roedores y se encuentran organizado.</label><br>
                          <select class="form-select" name="alrededorersLibres" id="alrededorersLibres" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionAlrededores">Observaciones</label><br>
                          <textarea name="observacionAlrededores" id="observacionAlrededores" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="contenedorBasura">El contenedor de basura de proceso se encuenta en su sitio y no hay
                            basura a su alrededor </label><br>
                          <select class="form-select" name="contenedorBasura" id="contenedorBasura" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionContenedor">Observaciones</label><br>
                          <textarea name="observacionContenedor" id="observacionContenedor" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="trampas">Las trampas de capturas externas, cebaderos u otros mercanismos de control se
                            encuentran en buen estado y debidamente marcadas.</label><br>
                          <select class="form-select" name="trampas" id="trampas" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionTrampas">Observaciones</label><br>
                          <textarea name="observacionTrampas" id="observacionTrampas" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="tallerMantenimiento">El taller de mantenimiento se encuentra limpio y ordenado al
                            igual que su bodega.</label><br>
                          <select class="form-select" name="tallerMantenimiento" id="tallerMantenimiento" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionTaller">Observaciones</label><br>
                          <textarea name="observacionTaller" id="observacionTaller" class="form-control" rows="5"></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="contenedoresAlma">Los contenedores de almacenamiento de empaques se encuentran
                            limpios, ordenados y está correctamente organizado.</label><br>
                          <select class="form-select" name="contenedoresAlma" id="contenedoresAlma" onchange="cambiarColorChequeo(this);  toggleObservacion(this)">
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionAlma">Observaciones</label><br>
                          <textarea name="observacionAlma" id="observacionAlma" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="torreSubproductos">La torre de subproductos se encuentra despejada, puertas cerradas,
                            no se evidencian plagas al interior de la misma y se encuentra aseada y ordenada.</label><br>
                          <select class="form-select" name="torreSubproductos" id="torreSubproductos" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionTorre">Observaciones</label><br>
                          <textarea name="observacionTorre" id="observacionTorre" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="accionesCorrectivas">Las acciones correctivas de los reportes anteriores se ejecutaron
                            en su totalidad.</label><br>
                          <select class="form-select" name="accionesCorrectivas" id="accionesCorrectivas" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionCorrectivas">Observaciones</label><br>
                          <textarea name="observacionCorrectivas" id="observacionCorrectivas" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="sanitarioPlanta">Estado sanitario de la Planta de Hielo.</label><br>
                          <select class="form-select" name="sanitarioPlanta" id="sanitarioPlanta" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionSanitario">Observaciones</label><br>
                          <textarea name="observacionSanitario" id="observacionSanitario" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>
                      <div class="row">
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="tanques">Estado Sanirario de los Tanques de Agua Potable 1 y 2 que alimentan la red
                            hídrica de la Planta de Hielo.</label><br>
                          <select class="form-select" name="tanques" id="tanques" onchange="cambiarColorChequeo(this);  toggleObservacion(this)" required>
                            <option value="" selected hidden>Selecciona...</option>
                            <option value="Cumple">Cumple</option>
                            <option value="No Cumple">No cumple</option>
                            <option value="Cumple Parcialmente">Cumple parcialmente</option>
                          </select>
                        </div>
                        <div class="col-md-6 mb-5 mt-4">
                          <label for="observacionTanques">Observaciones</label><br>
                          <textarea name="observacionTanques" id="observacionTanques" class="form-control" rows="5" required></textarea>
                        </div>
                      </div>
                      <legend style="border-bottom: dotted;"> <br></legend>

                    </div>
                    <div class="col-md-6 mb-5 mt-4">
                      <label for="verificoChequeo">verifico</label><br>
                      <input type="text" id="verificoChequeo" name="verificoChequeo" class="form-control" style="height: 62px; text-transform:uppercase;" placeholder="Escribe la cédula del líder de proceso" required>
                    </div>


                    <div class="col-md-6">
                      <label for="aproboChequeo">Aprobó</label><br>
                      <input type="text" name="aproboChequeo" id="aproboChequeo" class="form-control" aria-describedby="helpId">
                    </div>
                  </div>
                </div>

                <div class="tab-pane" id="sendChequeoExteriores" role="tabpanel" aria-labelledby="sendChequeoExteriores-tab">
                  <button class="btn btn-light btn-sm mb-4 btnChequeoExteriores" type="button">CARGAR TABLA</button>
                  <div class="table-responsive" style="overflow-x: auto;">
                      <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblChequeoExteriores">
                        <thead style="vertical-align: revert;">
                          <tr>
                            <th scope="col">ID</th>
                            <th scope="col" style="min-width:100px">Fecha</th>
                            <th scope="col" style="min-width:250px">Se evidencia presencia de plagas dentro de las
                              instalaciones? Mencione las plagas evidenciadas.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Los drenajes y desagües se encuentran limpios, con rejillas
                              o mallas y libres de basuras.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El área de cafetería se encuentra limpia, sin alimentos
                              expuestos al ambiente, empaques no roídos, rotos y controlando suciedades que atraigan roedores.
                            </th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Los baños se encuentran limpios sin empozamientos de aguas y
                              evacuación constante de residuos.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">No se evidencia recipientes con empozamiento de aguas que
                              atraigan plagas.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Las estaciones de trampas de captura se encuentran libres
                              sin obstrucción y en buen estado.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El área de almacenamiento de residuos solidos se encuentra
                              organizado, las canecas sin exceso de basura, sin presencia de excrementos de plagas, cartón
                              debidamente recolectado.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El almacén de insumos químicos se encuentra organizado y
                              limpio.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El exterior de los muelles de cargue se encuentra libre de
                              escombros, residuos, empozamientos de agua y elementos en desuso que generen proliferación de
                              plagas.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Después de los periodos de refrigerio, almuerzo y/o comidas
                              el área de comedor queda limpio y sin residuos.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El área de comedor se encuentra libre de insectos y plagas.
                            </th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Las oficinas se encuentran limpias, y canecas sin
                              saturaciones de residuos.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Se evidencia presencia de plagas en alrededores o zonas
                              verdes dentro del área perimetral de la planta?</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El área perimetral se encuentra podada, libre de maleza y
                              escombros.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Los alrededores están libres de basuras y empozamientos de
                              agua que atraigan las plagas, roedores y se encuentran organizado.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El contenedor de basura de proceso se encuenta en su sitio y
                              no hay basura a su alrededor.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Las trampas de capturas externas, cebaderos u otros
                              mercanismos de control se encuentran en buen estado y debidamente marcadas.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">El taller de mantenimiento se encuentra limpio y ordenado al
                              igual que su bodega.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Los contenedores de almacenamiento de empaques se encuentran
                              limpios, ordenados y está correctamente organizado.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">La torre de subproductos se encuentra despejada, puertas
                              cerradas, no se evidencian plagas al interior de la misma y se encuentra aseada y ordenada.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Las acciones correctivas de los reportes anteriores se
                              ejecutaron en su totalidad.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Estado sanitario de la Planta de Hielo.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:250px">Estado Sanirario de los Tanques de Agua Potable 1 y 2 que
                              alimentan la red hídrica de la Planta de Hielo.</th>
                            <th scope="col" style="min-width:300px">Observaciones</th>
                            <th scope="col" style="min-width:300px">Verificó</th>
                            <th scope="col" style="min-width:250px">Aprobó</th>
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

                        <button type="submit" name="formChequeoAreasExteriores" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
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

  </form>


</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>



<script src="../JS/reloj.js"></script> 

<script src="../CONTROLTABLAS.JS/FOR-S-CCI-60.js?v=<?php echo time(); ?>"></script> 
<script src="../INPUTS/FOR-S-CCI-60.js"></script> 

<script src="../JS/permisos-global.js"></script>



</body>
</html>



            
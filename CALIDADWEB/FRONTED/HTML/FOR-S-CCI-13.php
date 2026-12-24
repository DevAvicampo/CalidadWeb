<?php 
// 1. CONEXIÓN
require_once __DIR__ . '/../../BACKEND/conexiones/config_bd.php';
$conexion = conectarMysqli();

// Iniciar sesión
if (session_status() !== PHP_SESSION_ACTIVE) { 
    session_start(); 
}

// Obtener usuario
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
    <title>CALIDADWEB - FOR-S-CCI-13</title>
    
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .form-control:focus { border-color: #ff8a37; box-shadow: 0 0 0 0.2rem rgba(255, 138, 55, 0.25); }
        .section-container { background-color: rgba(255, 255, 255, 0.1); border-radius: 10px; padding: 25px; margin-bottom: 20px; }
        .info-banner { background-color: rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 15px; margin-bottom: 25px; text-align: center; font-size: 1.1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); border: 2px solid rgba(255, 255, 255, 0.3); }
        .form-label { font-weight: 600; margin-bottom: 8px; }
        textarea.form-control { resize: vertical; }
        .nav-tabs .nav-link { color: white; }
        .nav-tabs .nav-link.active { color: #ff8a37 !important; font-weight: bold; background-color: rgba(255, 255, 255, 0.2) !important; }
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

  <form id="defectosCanalEvisceracion" method="POST" action="../../BACKEND/controller/FOR-S-CCI-13.php">
    <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

      <!-- HEADER DEL FORMULARIO -->
      <div class="card-header border-bottom border-white">
        <h5 class="text-center mt-2 mb-0">
          <i class='bx bx-droplet'></i> FOR-S-CCI-13-CLASIFICACION DE DEFECTOS DE CANAL - EVISCERACION
        </h5>
      </div>
      <div class="container-fluid">
        <div class="col-md-12">

          <div class="card">
            <!-- NAVEGACIÓN PRINCIPAL -->
            <div class="card-header">
              <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab" data-bs-target="#lesionesAsfixias" type="button" role="tab">
                    1. FRENTE
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link  " id="tab-escaldado" data-bs-toggle="tab" data-bs-target="#Reves" type="button" role="tab">
                    2. REVES
                  </button>
                </li>
              </ul>
            </div>

            <!-- CONTENIDO DEL FORMULARIO -->
            <div class="card-body" style="background-color: rgb(255 138 55);">
              <div class="tab-content mt-3" id="mainTabContent">
                <div class="tab-pane fade show active" id="lesionesAsfixias" role="tabpanel">
                  <div class="container-fluid">
                          <!-- SUB-NAVEGACIÓN PESAJE -->
                          <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-formato-principal" data-bs-toggle="tab" data-bs-target="#principal" type="button" role="tab">
                                  REGISTRO PRINCIPAL
                                </button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link  " id="tab-formato-defgranja" data-bs-toggle="tab" data-bs-target="#defGranja" type="button" role="tab">
                                  DEFECTOS DE GRANJA
                                </button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-formato-defproces" data-bs-toggle="tab" data-bs-target="#defProces" type="button" role="tab">
                                  DEFECTOS POR PROCESO
                                </button>
                              </li>
                            </ul>
                          </div>

                          <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content mt-3">
                              <div class="tab-pane active" id="principal" role="tabpanel">
                                <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-top:40px">
                                  <div class="col-md-3">

                                    <i class='bx bx-truck'></i>

                                    <label for="frentViaje">N° VIAJE</label><br>
                                    <input type="number" name="frentViaje" id="frentViaje">
                                  </div>
                                  <div class="col-md-3">
                                    <label for="frentSexo">SEXO</label><br>
                                    <select class="form-select" class="form-control" name="frentSexo" id="frentSexo" required>
                                      <option value="" selected>Selecciona</option>
                                      <option value="M">M</option>
                                      <option value="H">H</option>
                                      <option value="M/H">M/H</option>
                                    </select>
                                  </div>
                                  <div class="col-md-5">
                                    <label for="frentGranja">GRANJA</label><br>
                                    <select class="form-select" CLASS="form-control" name="frentGranja" id="frentGranja" required>
                                      <option value="" selected hidden>Seleccione una granja</option>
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
                                  <div class="col-md-3">
                                    <label for="frentNAvesGranja">N° AVES GRANJA</label><br>
                                    <input type="number" name="frentNAvesGranja" id="frentNAvesGranja" required>
                                  </div>
                                  <div class="col-md-5">
                                    <label for="tipoAveEvis">TIPO DE AVE</label><br>
                                    <select class="form-select" name="tipoAveEvis" id="tipoAveEvis" required>
                                      <option value="" selected hidden>Seleccione Ave</option>
                                      <?php
                                      $vv = "SELECT * FROM tipo_ave";
                                      $ave = mysqli_query($conexion, $vv);
                                      while ($aves = mysqli_fetch_row($ave)) { ?>
                                      <option value="<?php echo $aves[2]; ?>">
                                        <?php echo $aves[1]; ?>
                                      </option>
                                      <?php }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                              </div>
                              <div class="tab-pane" id="defGranja" role="tabpanel">
                                <div class="row" style="text-align: -webkit-center; margin-top:40px">
                                  <div class="col-md-6">
                                    <legend style="border-bottom: dotted;">RABADILLA <br></legend><br>
                                    <label for="dgranRLace">LACERACIONES</label><br>
                                    <input type="number" name="dgranRLace" id="dgranRLace" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <legend style="border-bottom: dotted;">PERNIL <br></legend><br>
                                    <label for="dgranPerHema">HEMATOMAS</label><br>
                                    <input type="number" name="dgranPerHema" id="dgranPerHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center;  margin-top:30px">
                                  <legend style="border-bottom: dotted;">ALA <br></legend><br>
                                  <div class="col-md-4">
                                    <label for="dgranAHema">HEMATOMAS</label><br>
                                    <input type="number" name="dgranAHema" id="dgranAHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dgranAFract">FRACTURAS</label><br>
                                    <input type="number" name="dgranAFract" id="dgranAFract" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dgranALuxa">LUXACIONES</label><br>
                                    <input type="number" name="dgranALuxa" id="dgranALuxa" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">PECHUGA <br></legend><br>
                                  <div class="col-md-6">
                                    <label for="dgranPechHema">HEMATOMAS</label><br>
                                    <input type="number" name="dgranPechHema" id="dgranPechHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="dgranPechGranu">GRANULOMA</label><br>
                                    <input type="number" name="dgranPechGranu" id="dgranPechGranu" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">OTROS <br></legend><br>
                                  <div class="col-md-4">
                                    <label for="dgranOGranuPlant">GRANULOMA PLANTAR</label><br>
                                    <input type="number" name="dgranOGranuPlant" id="dgranOGranuPlant" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4" style="margin-top:30px">
                                    <label for="dgranOAlimen">ALIMENTO</label><br>
                                    <input type="number" name="dgranOAlimen" id="dgranOAlimen" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" disabled><br>
                                  </div>
                                  <div class="col-md-4" style="margin-top:30px">
                                    <label for="dgranOHiGraso">HIGADO GRASO</label><br>
                                    <input type="number" name="dgranOHiGraso" id="dgranOHiGraso" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4" style="margin-top:30px">
                                    <label for="dgranOHiverde">HIGADO VERDE</label><br>
                                    <input type="number" name="dgranOHiverde" id="dgranOHiverde" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                              </div>
                              <div class="tab-pane" id="defProces" role="tabpanel">
                                <div class="row" style="text-align: -webkit-center; margin-top:40px">
                                  <legend style=" border-bottom: dotted;">PERNIL <br></legend><br>
                                  <div class="col-md-6">
                                    <label for="dproPerHema">HEMATOMA(COLGADO)</label><br>
                                    <input type="number" name="dproPerHema" id="dproPerHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="dproPerFract">FRACTURA</label><br>
                                    <input type="number" name="dproPerFract" id="dproPerFract" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">ALA <br></legend><br>
                                  <div class="col-md-3">
                                    <label for="dproAHema">HEMATOMA</label><br>
                                    <input type="number" name="dproAHema" id="dproAHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="dproAPuntaRoja">PUNTA ROJA</label><br>
                                    <input type="number" name="dproAPuntaRoja" id="dproAPuntaRoja" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="dproAFract">FRACTURA</label><br>
                                    <input type="number" name="dproAFract" id="dproAFract" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="dproALuxa">LUXACIONES</label><br>
                                    <input type="number" name="dproALuxa" id="dproALuxa" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="align-items: baseline; text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">PECHUGA <br></legend><br>
                                  <div class="col-md-6">
                                    <label for="dproPechHema">HEMATOMA</label><br>
                                    <input type="number" name="dproPechHema" id="dproPechHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="petequias">PETEQUIAS</label><br>
                                    <input type="number" name="petequias" id="petequias" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="align-items: baseline;text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">OTROS <br></legend><br>
                                  <div class="col-md-4">
                                    <label for="dproOPlumCanal">PLUMA EN CANAL</label><br>
                                    <input type="number" name="dproOPlumCanal" id="dproOPlumCanal" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="canalCuticulaOtro">CANAL CON CUTICULA</label><br>
                                    <input type="number" name="canalCuticulaOtro" id="canalCuticulaOtro" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dproORuptIntes">RUPTURA DE INTESTINOS</label><br>
                                    <input type="number" name="dproORuptIntes" id="dproORuptIntes" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dproOContaBili">CONTAMINACIÓN BILIAR</label><br>
                                    <input type="number" name="dproOContaBili" id="dproOContaBili" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dproOPoCampPig">POLLO CAMPESINO MAL PIGMENTADO</label><br>
                                    <input type="number" name="dproOPoCampPig" id="dproOPoCampPig" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-4">
                                    <label for="dproOPoCampPar">POLLO CAMPESINO PARCHUDO</label><br>
                                    <input type="number" name="dproOPoCampPar" id="dproOPoCampPar" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                              </div>
                            </div> 
                    </div> 
                  </div> 
                </div> 

                <div class="tab-pane" id="Reves" role="tabpanel">
                  <div class="container-fluid">
                          <!-- SUB-NAVEGACIÓN MEZCLADO -->
                          <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-formato-defcargue" data-bs-toggle="tab" data-bs-target="#defCargue" type="button" role="tab">
                                  DEFECTOS CARGUE
                                </button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-formato-varproceso" data-bs-toggle="tab" data-bs-target="#varProceso" type="button" role="tab">
                                  VARIABLES PROCESO
                                </button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link " id="tab-formato-registro" data-bs-toggle="tab" data-bs-target="#registro" type="button" role="tab">
                                  REGISTRO
                                </button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-registros-escaldado" data-bs-toggle="tab" data-bs-target="#tblFrente" type="button" role="tab">
                                  CONSULTA REGISTRO
                                </button>
                              </li>
                            </ul>
                          </div>
                          <div class="card-body" style="background-color: rgb(255 138 55);">
                            <div class="tab-content mt-3">
                              <div class="tab-pane active" id="defCargue" role="tabpanel">
                                <div class="row" style=" text-align: -webkit-center; margin-top:40px">
                                  <div class="col-md-6">
                                    <legend style="border-bottom: dotted;">RABADILLA <br></legend><br>
                                    <label for="dcarRLace">LACERACIONES</label><br>
                                    <input type="number" name="dcarRLace" id="dcarRLace" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <legend style="border-bottom: dotted;">PECHUGA <br></legend><br>
                                    <label for="dcarPechHema">HEMATOMAS</label><br>
                                    <input type="number" name="dcarPechHema" id="dcarPechHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">PERNIL <br></legend><br>
                                  <div class="col-md-6">
                                    <label for="dcarPerHema">HEMATOMAS</label><br>
                                    <input type="number" name="dcarPerHema" id="dcarPerHema" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="dcarPerFract">FRACTURAS</label><br>
                                    <input type="number" name="dcarPerFract" id="dcarPerFract" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px">
                                  <legend style="border-bottom: dotted;">ALA <br></legend><br>
                                  <div class="col-md-6">
                                    <label for="dcarAHemat">HEMATOMAS</label><br>
                                    <input type="number" name="dcarAHemat" id="dcarAHemat" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="dcarAFract">FRACTURAS</label><br>
                                    <input type="number" name="dcarAFract" id="dcarAFract" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                              </div>
                              <div class="tab-pane" id="varProceso" role="tabpanel">
                                <div class="row" style="text-align: -webkit-center; margin-top:40px">
                                  <div class="col-md-3">
                                    <label for="vproTEscal1">T° ESCALDADO 1</label><br>
                                    <input type="number" name="vproTEscal1" id="vproTEscal1" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproTEscal2">T° ESCALDADO 2</label><br>
                                    <input type="number" name="vproTEscal2" id="vproTEscal2" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproTEscalPatas">T° ESCALDADO PATAS</label><br>
                                    <input type="number" name="vproTEscalPatas" id="vproTEscalPatas" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproVoltAtur">VOLTAJE ATURDIDOR</label><br>
                                    <input type="number" name="vproVoltAtur" id="vproVoltAtur" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3" style="margin-top:30px">
                                    <label for="vproAmpAtur">AMPERAJE DE ATURDIDOR</label><br>
                                    <input type="number" name="vproAmpAtur" id="vproAmpAtur" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3" style="margin-top:30px">
                                    <label for="vproFrecAtur">FRECUENCIA ATURDIDOR</label><br>
                                    <input type="number" name="vproFrecAtur" id="vproFrecAtur" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="aleteoCorte">¿ALETEO MOMENTO DEL CORTE?</label><br>
                                    <input type="number" name="aleteoCorte" id="aleteoCorte" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="reflejosPalpebral">¿REFLEJOS PALPEBRAL, PUPILAR?</label><br>
                                    <input type="number" name="reflejosPalpebral" id="reflejosPalpebral" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="presenciaDeglucion">¿PRESENCIA DE DEGLUCION?</label><br>
                                    <input type="number" name="presenciaDeglucion" id="presenciaDeglucion" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproTiemEscal">TIEMPO DE ESCALDADO</label><br>
                                    <input type="number" name="vproTiemEscal" id="vproTiemEscal" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproTiemSangra">TIEMPO DE SANGRIA</label><br>
                                    <input type="number" name="vproTiemSangra" id="vproTiemSangra" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3">
                                    <label for="vproTiemPoVisce">TIEMPO AVE EVISCERADO</label><br>
                                    <input type="number" name="vproTiemPoVisce" id="vproTiemPoVisce" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                  <div class="col-md-3" style="margin-top:10px">
                                    <label for="vproVelCade">VELOCIDAD DE LA CADENA</label><br>
                                    <input type="number" name="vproVelCade" id="vproVelCade" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                                  </div>
                                </div>
                              </div>
                              <div class="tab-pane" id="registro" role="tabpanel">
                                <div class="row" style="text-align: -webkit-center; margin-top:40px">
                                  <div class="col-md-6">
                                    <label for="lesAsObservacion">OBSERVACIONES</label><br>
                                    <textarea class="form-control" style="border-radius: 15px;" name="lesAsObservacion" id="lesAsObservacion" cols="55" rows="4" required></textarea>
                                  </div>
                                  <div class="col-md-6">
                                    <label for="lesAsrealizo">REALIZÓ</label><br>
                                    <input type="text" name="lesAsrealizo" id="lesAsrealizo" required>
                                  </div>
                                </div>
                                <div class="row" style="text-align: -webkit-center; margin-top:30px; justify-content: center" required>
                                  <div class="col-md-6">
                                    <label for="lesAsAprobo">APROBÓ</label><br>
                                    <input type="text" name="lesAsAprobo" id="lesAsAprobo" required>
                                  </div>
                                </div>
                              </div>
                              <div class="tab-pane" id="tblFrente" role="tabpanel">
                                <button class="btn btn-light btn-sm mb-4 btnRegFrente" type="button">CARGAR TABLA</button>

                                <div class="table-responsive" style="overflow-x: auto;">
                                  <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblRegFrente">
                                    <thead style="vertical-align: revert;">
                                      <tr id="cabeceraDos">
                                        <td colspan="7" scope="col"></td>
                                        <td colspan="10">DEFECTOS DE GRANJA</td>
                                        <td colspan="14">DEFECTOS POR PROCESO</td>
                                        <td colspan="6">DEFECTOS DE CARGUE</td>
                                        <td colspan="13">VARIABLES DE PROCESO</td>
                                        <td colspan="7" scope="col"></td>
                                      </tr>
                                      <tr id="cabeceraDos">
                                        <td colspan="7" scope="col"></td>
                                        <td scope="col">RABADILLA</td>
                                        <td scope="col">PERNIL</td>
                                        <td colspan="3" scope="col">ALA</td>
                                        <td colspan="2" scope="col">PECHUGA</td>
                                        <td colspan="3" scope="col">OTROS</td>
                                        <td colspan="2" scope="col">PERNIL</td>
                                        <td colspan="4" scope="col">ALA</td>
                                        <td colspan="2" scope="col">PECHUGA</td>
                                        <td colspan="6" scope="col">OTROS</td>
                                        <td scope="col">RABADILLA</td>
                                        <td scope="col">PECHUGA</td>
                                        <td colspan="2">PERNIL</td>
                                        <td colspan="2">ALA</td>
                                        <td colspan="13" scope="col"></td>
                                        <td colspan="7" scope="col"></td>
                                      </tr>
                                      <tr id="cabeceraTres">
                                        <th scope="col">#</th>
                                        <th scope="col" style="min-width:100px">Fecha</th>
                                        <th scope="col">Viaje</th>
                                        <th scope="col">Sexo</th>
                                        <th scope="col">Granja</th>
                                        <th scope="col">N° Aves Granja</th>
                                        <th scope="col">Tipo De Ave</th>
                                        <th scope="col">Laceraciones Rabadilla (granja)</th>
                                        <th scope="col">Hematomas Pernil (granja)</th>
                                        <th scope="col">Hematomas Ala (granja)</th>
                                        <th scope="col">Fracturas Ala (granja)</th>
                                        <th scope="col">Luxaciones Ala (granja)</th>
                                        <th scope="col">Hematomas Pechuga (granja)</th>
                                        <th scope="col">Granuloma Pechuga (granja)</th>
                                        <th scope="col">Granuloma Plantar (granja)</th>
                                        <th scope="col">Alimento (granja)</th>
                                        <th scope="col">Higado Graso (granja)</th>
                                        <th scope="col">Higado Verde (granja)</th>
                                        <th scope="col">Hematomas (Colgados) Pernil (proceso)</th>
                                        <th scope="col">Fracturas Pernil (proceso)</th>
                                        <th scope="col">Hematomas Ala (proceso)</th>
                                        <th scope="col">Punta Roja Ala (proceso)</th>
                                        <th scope="col">Fracturas Ala (proceso)</th>
                                        <th scope="col">Luxaciones Ala (proceso)</th>
                                        <th scope="col">Hematomas Pechuga (proceso)</th>
                                        <th scope="col">Petequias Pechuga (proceso)</th>
                                        <th scope="col">Pluma en Canal (proceso)</th>
                                        <th scope="col">Canal Con Cuticula (proceso)</th>
                                        <th scope="col">Ruptura de Intestinos (proceso)</th>
                                        <th scope="col">Contaminación Biliar (proceso)</th>
                                        <th scope="col">Pollo Campesino Mal Pigmentado (proceso)</th>
                                        <th scope="col">Pollo Campesino Parchudo (proceso)</th>
                                        <th scope="col">Laceraciones rabadilla (cargue)</th>
                                        <th scope="col">Hematomas Pechuga (cargue)</th>
                                        <th scope="col">Fracturas Pernil (cargue)</th>
                                        <th scope="col">Hematomas Pernil (cargue)</th>
                                        <th scope="col">Fracturas Ala (cargue)</th>
                                        <th scope="col">Hematomas Ala (cargue)</th>
                                        <th scope="col">T° Escaldado 1</th>
                                        <th scope="col">T° Escaldado 2</th>
                                        <th scope="col">T° Escaldado Patas</th>
                                        <th scope="col">Voltaje Aturdidor</th>
                                        <th scope="col">Amperaje de Aturdidor</th>
                                        <th scope="col">Frecuencia Aturdidor</th>
                                        <th scope="col">¿Aleteo momento del corte</th>
                                        <th scope="col">¿Reflejos Palpebral, Pupilar?</th>
                                        <th scope="col">¿Presencia De Deglucion?</th>
                                        <th scope="col">Tiempo de Escaldado</th>
                                        <th scope="col">Tiempo de Sangre</th>
                                        <th scope="col">Tiempo Pollo Eviscerado</th>
                                        <th scope="col">Velocidad de la Cadena</th>
                                        <th scope="col" style="padding: 10px 50px;min-width: 400px;">Observaciones</th>
                                        <th scope="col" style="min-width:100px">Realizó</th>
                                        <th scope="col" style="min-width:100px">Aprobó</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div> <!-- CIERRE tab-content mt-3 -->
                          
                        </div> <!-- CIERRE card-body principal MEZCLADO -->
                  
                  </div> <!-- CIERRE container -->
                </div> <!-- CIERRE tab-pane Reves MEZCLADO -->

              </div> <!-- CIERRE tab-content mainTabContent -->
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
                <button type="submit" name="defectosCanalEvisceracion" id="controlEnviar" class="btn btn-light btn-lg shadow">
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>

<script src="../JS/reloj.js"></script> 
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-13.js?v=<?php echo time(); ?>"></script> 
<script src="../INPUTS/FOR-S-CCI-13.js"></script> 

<script src="../JS/permisos-global.js"></script>


</body>
</html>
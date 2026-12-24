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
    <title>CALIDADWEB - FOR-S-CCI-14</title>
    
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
    
           <form id="formgeneral" method="POST" action="../../BACKEND/controller/FOR-S-CCI-14.php">
                <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">
                    
                    <!-- HEADER -->
                  <div class="card-header border-bottom border-white mb-4">
                      <h5 class="text-center mt-2 mb-0">
                          <i class='bx bx-droplet'></i> FOR-S-CCI-14-INSPECCION VETERINARIA
                      </h5>
                  </div>
                  
              <div class="container-fluid">
                    <div class="col-md-12">
    
                        <div class="card">
                  <!-- TABS PRINCIPALES -->
                  <div class="card-header">
                      <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                          <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab" 
                                      data-bs-target="#anteMortem" type="button" role="tab">
                                  ANTE MORTEM
                              </button>
                          </li>
                          <li class="nav-item" role="presentation">
                              <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" 
                                      data-bs-target="#postMortem" type="button" role="tab">
                                 
                                POST MORTEM
                              </button>
                          </li>
                          <li class="nav-item" role="presentation">
                              <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" 
                                      data-bs-target="#tblAntemortem" type="button" role="tab">
                                 REGISTROS ANTE MORTEM
                              </button>
                          </li>
                          
                          <li class="nav-item" role="presentation">
                              <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" 
                                      data-bs-target="#tblPostmortem" type="button" role="tab">
                                 REGISTROS POST MORTEM
                              </button>
                          </li>
                          
                      </ul>
                  </div>

                    <!-- CONTENIDO TABS PRINCIPALES -->
                      <div class="card-body " style="background-color: rgb(255 138 55);">
                        <small style=" text-align: center; display:block;font-family: cursive;text-shadow: 5px 5px 10px white; " class="card-title">INSPECCIÓN VETERINARIA</small>
                        <div class="tab-content mt-3">
                          <div class="tab-pane active" id="anteMortem" role="tabpanel">
                            <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; justify-content:center">
                              <div class="col-md-3">
                                <i class='bx bx-barcode-reader'></i>
                                <label for="">LOTE PROD.</label><br>
                                <input type="text" name="antMorLotProduc" id="antMorLotProduc" class="form-control" aria-describedby="helpId"><br>
                              </div>
                              <div class="col-md-3 mt-5">
                                <span style='font-size: 20px;'>🐔</span>
                                <label for="">POLLO</label><br>
                                <input type="number" name="antMorPollo" id="antMorPollo">
                              </div>
                              <div class="col-md-3">
                                <span style='font-size: 24px;'>🦃</span>
                                <label for="">PAVO</label><br>
                                <input type="number" name="antMorPavo" id="antMorPavo">
                              </div>
                              <div class="col-md-3">
                                  <span style='font-size: 20px;'>🐔</span>
                                <label for="">GALLINA</label><br>
                                <input type="number" name="antMorGallina" id="antMorGallina">
                              </div>
                              <div class="col-md-3 mt-5">
                               <i class='bx bx-map-alt'></i>

                                <label for=""> VIAJE</label><br>
                                <input type="number" name="antMorViaje" id="antMorViaje">
                              </div>
                              <div class="col-md-3">
                                <i class='bx bx-landscape'></i>
                                
                                <label for="">GRANJA</label><br>
                                <select class="form-select" name="antMorGranja" id="antMorGranja">
                                  <option value="" selected hidden>Seleccione una granja</option>
                                  <?php
                                  $consulta = "SELECT granjas FROM Granjas ORDER BY  granjas ASC";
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
                                <label for="">SEXO</label><br>
                                <select class="form-select"  name="sex" id="sex">
                                  <option value="" selected></option>
                                  <option value="M">M</option>
                                  <option value="H">H</option>
                                  <option value="M/H">M/H</option>
                                </select>
                              </div>
                              <div class="col-md-3">
                                <label for=""> EDAD</label><br>
                                <input class="form-control" type="number" name="antMorEdad" id="antMorEdad">
                              </div>
                              <div class="col-md-3 mt-5">
                                <label for="">AVES EN CADENA</label><br>
                                <input type="number" class="form-control" name="antMorCadenaAves" id="antMorCadenaAves">
                              </div>
                              <div class="col-md-3">
                                <label for="">TOTAL TIEMPO AYUNO</label><br>
                                <input type="number" class="form-control" name="antMorAyuno" id="antMorAyuno">
                              </div>
                            </div>
                            <div class="row" style="display: flex; text-align:center;justify-content: center; font-size:larger; align-items: baseline; margin-top:30px">
                              <legend style="font-size:30px">ASPECTOS A EVALUAR<br></legend><br>
                              <div class="col-md-4">
                                <label for="">PLUMAS ERIZADAS</label><br>
                                <input type="number" name="plumasErizadas" id="plumasErizadas">
                              </div>
                              <div class="col-md-4">
                                <label for="">INFLAMACIÓN CABEZA Y OJOS</label><br>
                                <input type="number" name="inflamOjoCabe" id="inflamOjoCabe">
                              </div>
                              <div class="col-md-4">
                                <label for="">SECRECIONES NARIZ Y OJOS</label><br>
                                <input type="number" name="secreNarizOjo" id="secreNarizOjo">
                              </div>
                              <div class="col-md-4">
                                <label for="">EDEMA BARBILLA</label><br>
                                <input type="number" name="edemaBarbilla" id="edemaBarbilla">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">FALTA DE RESPUESTAS A ESTÍMULOS</label><br>
                                <input type="number" name="FaltaRespEstim" id="FaltaRespEstim">
                              </div>
                              <div class="col-md-4">
                                <label for="">ESTORNUDOS</label><br>
                                <input type="number" name="estornudo" id="estornudo">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">DESHIDRATACIÓN</label><br>
                                <input type="number" name="deshidratado" id="deshidratado">
                              </div>
                              <div class="col-md-4">
                                <label for="">LESIONES EN PIEL</label><br>
                                <input type="number" name="lesionPiel" id="lesionPiel">
                              </div>
                              <div class="col-md-4">
                                <label for="">HERIDAS SUPURANTES</label><br>
                                <input type="number" name="heridaSupurante" id="heridaSupurante">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">DIARREA Y ACUMULACIÓN <br> FECAL EN VIENTRE</label><br>
                                <input type="number" name="diarreaAcumulaFecal" id="diarreaAcumulaFecal">
                              </div>
                              <div class="col-md-4">
                                <label for="">SINTOMAS NERVIOSOS</label><br>
                                <input type="number" name="sintomaNervio" id="sintomaNervio">
                              </div>
                              <div class="col-md-4">
                                <label for="">GOLPES Y HEMATOMAS</label><br>
                                <input type="number" name="golpeHematoma" id="golpeHematoma">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">HUESOS ENGROSADOS</label><br>
                                <input type="number" name="huesoEngrosado" id="huesoEngrosado">
                              </div>
                              <div class="col-md-4">
                                <label for="asfis">TOTAL DE AVES <br> ASFIXIADAS</label><br>
                                <input type="number" name="asfis" id="asfis">
                              </div>
                              <div class="col-md-6" style="margin-top:30px">
                                <label for="">OBSERVACIONES</label><br>
                                <textarea class="form-control" style="border-radius: 15px;" name="antMorObserv" id="antMorObserv" cols="55" rows="4"></textarea>
                              </div>
                              <div class="col-md-6">
                                <label for="">ACCIONES CORRECTIVAS</label><br>
                                <textarea class="form-control" style="border-radius: 15px;" name="antMorCorrec" id="antMorCorrec" cols="55" rows="4"></textarea>
                              </div>
                              <div class="col-md-6">
                                <label for="">REALIZÓ</label><br>
                                <input type="text" name="Anterealizo" id="Anterealizo">
                              </div>
                              <div class="col-md-6">
                                <label for="">APROBÓ</label><br>
                                <input type="text" name="Anteaprobo" id="Anteaprobo">
                              </div>
                            </div>
                            <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                              <button type="submit" name="formInspVetAntemor" id="controlEnviar" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                               <i class='bx bx-send'></i> ENVIAR ANTE MORTEM
                              </button>
                            </div>
                          
                          </div>
                          <div class="tab-pane" id="postMortem" role="tabpanel" aria-labelledby="postMortem-tab">
                            <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline;">
                              <div class="col-md-4">
                                <label for="">POLLO</label><br>
                                <input type="number" name="postPollo" id="postPollo">
                              </div>
                              <div class="col-md-4">
                                <label for="">PAVO</label><br>
                                <input type="number" name="postPavo" id="postPavo">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">GALLINA</label><br>
                                <input type="number" name="postGallina" id="postGallina">
                              </div>
                              <div class="col-md-4">
                                <label for="">VIAJE</label><br>
                                <input type="number" name="postViaje" id="postViaje">
                              </div>
                            </div>
                            <div class="row" style="display: flex; text-align:center;justify-content: center; font-size:larger; align-items: baseline;">
                              <legend style="margin-top:30px; font-size:30px">ASPECTOS A EVALUAR<br></legend><br>
                              <div class="col-md-4">
                                <label for="">ABSCESOS</label><br>
                                <input type="number" name="absceso" id="absceso">
                              </div>
                              <div class="col-md-4">
                                <label for="">AEROSACULITIS</label><br>
                                <input type="number" name="aerosaculitis" id="aerosaculitis">
                              </div>
                              <div class="col-md-4">
                                <label for="">ASCITIS</label><br>
                                <input type="number" name="ascitis" id="ascitis">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">DERMATITIS</label><br>
                                <input type="number" name="dermatitis" id="dermatitis">
                              </div>
                              <div class="col-md-4">
                                <label for="">PROCESOS INFLAMATORIOS</label><br>
                                <input type="number" name="procesoInflamator" id="procesoInflamator">
                              </div>
                              <div class="col-md-4">
                                <label for="">TUMORES</label><br>
                                <input type="number" name="tumor" id="tumor">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">CONTAMINACIÓN</label><br>
                                <input type="number" name="contaminacion" id="contaminacion">
                              </div>
                              <div class="col-md-4">
                                <label for="">CIANOSIS</label><br>
                                <input type="number" name="cianosis" id="cianosis">
                              </div>
                              <div class="col-md-4">
                                <label for="">CAQUEXIA</label><br>
                                <input type="number" name="caquexia" id="caquexia">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">CONTUSIONES O FRACTURAS</label><br>
                                <input type="number" name="contusionFractura" id="contusionFractura">
                              </div>
                              <div class="col-md-4">
                                <label for="">ICTERICIA</label><br>
                                <input type="number" name="ictericia" id="ictericia">
                              </div>
                              <div class="col-md-4">
                                <label for="">MAREK</label><br>
                                <input type="number" name="marek" id="marek">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">SOBRE ESCALDADO</label><br>
                                <input type="number" name="sobreEscalado" id="sobreEscalado">
                              </div>
                              <div class="col-md-4">
                                <label for="">OLOR</label><br>
                                <input type="number" name="olor" id="olor">
                              </div>
                              <div class="col-md-4">
                                <label for="">OSTEOMIELITIS</label><br>
                                <input type="number" name="osteomielitis" id="osteomielitis">
                              </div>
                              <div class="col-md-4" style="margin-top:30px">
                                <label for="">SEPTICEMIA</label><br>
                                <input type="number" name="septicemia" id="septicemia">
                              </div>
                              <div class="col-md-4">
                                <label for="">POLLO MAL SANGRADO</label><br>
                                <input type="number" name="malSangrado" id="malSangrado">
                              </div>
                              <div class="col-md-4">
                                <label for="">TOTAL AVES DECOMISADAS</label><br>
                                <input type="number" name="avesDecomisadas" id="avesDecomisadas">
                              </div>
                              <div class="col-md-6" style="margin-top:30px">
                                <i class='bx bx-spreadsheet'></i>
                                <label for="">OBSERVACIONES</label><br>
                                <textarea class="form-control" style="border-radius: 15px;" name="postObservacion" id="postObservacion" cols="55" rows="4"></textarea>
                              </div>
                              <div class="col-md-6">
                                <i class='bx bx-spreadsheet'></i>
                                <label for="">ACCIONES CORRECTIVAS</label><br>
                                <textarea class="form-control" style="border-radius: 15px;" name="postCorrec" id="postCorrec" cols="55" rows="4"></textarea>
                              </div>
                              <div class="col-md-6" style="margin-top:20px">
                                <i class='bx bx-user'></i>
                                <label for="">APROBÓ</label><br>
                                <input type="text" name="postAprobo" id="postAprobo">
                              </div>
                              <legend><small style="font-size: 1rem;">NOTA: Procesos inflamatorios: Artritis, celulitis, dermatitis, salpingitis, colibacilosis, pericarditis, peritonitis, perihepatitis</small></legend><br>
                              <small></small>
                            </div>
                            <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                              <button type="submit" name="formInspVetPostmor" id="controlEnviar" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                               <i class='bx bx-send'></i> ENVIAR POS MORTEM
                              </button>
                            </div>
                            
                          
                          </div>
                          <div class="tab-pane" id="tblAntemortem" role="tabpanel" aria-labelledby="tblAntemortem-tab">

                            <button class="btn btn-light btn-sm mb-4 btnInspecAntemortem" type="button">CARGAR TABLA</button>

                            <div class="table-responsive" style="overflow-x: auto;">
                              <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblInspecAntemortem">
                                <thead style="vertical-align: revert;">
                                  <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Lote Produccion</th>
                                    <th scope="col">Pollo</th>
                                    <th scope="col">Pavo</th>
                                    <th scope="col">Gallina</th>
                                    <th scope="col">Viaje</th>
                                    <th scope="col">Granja</th>
                                    <th scope="col">Sexo</th>
                                    <th scope="col">Edad</th>
                                    <th scope="col">Aves en Cadena</th>
                                    <th scope="col">Tiempo Ayuno</th>
                                    <th scope="col">Plumas Erizadas</th>
                                    <th scope="col">Inflamacion Cabeza y Ojos</th>
                                    <th scope="col">Secreciones Nariz y Ojos</th>
                                    <th scope="col">Edema Barbilla</th>
                                    <th scope="col">Falta de Respuesta a Estimulos</th>
                                    <th scope="col">Estornudos</th>
                                    <th scope="col">Diarrea y Acumulacion Fecal en Vientre</th>
                                    <th scope="col">Lesiones en Piel</th>
                                    <th scope="col">Heridas Supurantes</th>
                                    <th scope="col">Deshidratacion</th>
                                    <th scope="col">Sintomas Nerviosos</th>
                                    <th scope="col">Golpes y Hematomas</th>
                                    <th scope="col">Huesos Engrosados</th>
                                    <th scope="col">Total Aves Asfisxiadas</th>
                                    <th scope="col" style="padding: 10px 50px;min-width: 300px;">Observaciones</th>
                                    <th scope="col" style="padding: 10px 50px;min-width: 200px;">Correctivas</th>
                                    <th scope="col">Realizó</th>
                                    <th scope="col">Aprobó</th>
                                  </tr>
                                </thead>
                                <tbody>

                                </tbody>
                              </table>
                            </div>
                          </div>
                          <div class="tab-pane" id="tblPostmortem" role="tabpanel" aria-labelledby="tblPostmortem-tab">

                            <button class="btn btn-light btn-sm mb-4 btnInspecPostmortem" type="button">CARGAR TABLA</button>

                            <div class="table-responsive" style="overflow-x: auto;">
                              <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblInspecPostmortem">
                                <thead style="vertical-align: revert;">
                                  <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col">Pollo</th>
                                    <th scope="col">Pavo</th>
                                    <th scope="col">Gallina</th>
                                    <th scope="col">Viaje</th>
                                    <th scope="col">Absesos</th>
                                    <th scope="col">Aerosaculitis</th>
                                    <th scope="col">Ascitis</th>
                                    <th scope="col">Dermatitis</th>
                                    <th scope="col">Procesos Inflamatorios</th>
                                    <th scope="col">Tumores</th>
                                    <th scope="col">Contaminacion</th>
                                    <th scope="col">Cianosis</th>
                                    <th scope="col">Caquexia</th>
                                    <th scope="col">Contusiones o Fracturas</th>
                                    <th scope="col">Ictericia</th>
                                    <th scope="col">Marek</th>
                                    <th scope="col">Sobre Escaldado</th>
                                    <th scope="col">Olor</th>
                                    <th scope="col">Osteomielitis</th>
                                    <th scope="col">Septicemia</th>
                                    <th scope="col">Pollo Mal Sangrado</th>
                                    <th scope="col">Total Aves Decomisadas</th>
                                    <th scope="col" style="padding: 10px 50px;min-width: 300px;">Observaciones</th>
                                    <th scope="col" style="padding: 10px 50px;min-width: 200px;">Correctivas</th>
                                    <th scope="col" >Aprobó</th>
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

                    <!-- FOOTER -->
                    <div class="card-footer border-top border-white">
                      <div class="row align-items-center g-3">
                      <div class="col-md-6">
                        <div class="reloj-container">
                          <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                          <p id="fecha" class="mb-2">Cargando fecha...</p>
                          <p class="mb-0 user-info">
                              <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                          </p>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="d-grid gap-2">
                         
                          
                          <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
                              <i class='bx bx-x'></i> CANCELAR
                          </button>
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

<script src="../CONTROLTABLAS.JS/FOR-S-CCI-14.js?v=<?php echo time(); ?>"></script> 
<script src="../INPUTS/FOR-S-CCI-14.js"></script> </body>

<script src="../JS/permisos-global.js"></script>

</html>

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
    <title>CALIDADWEB - FOR-S-CCI-89 </title>
    
    <link rel="stylesheet" href="../CSS/style_main.css">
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
    <form id="formGeneral" method="POST" action="../../BACKEND/controller/FOR-S-CCI-89.php">
      <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">


        <div class="card-header border-bottom border-white mb-4">
          <h5 class="text-center mt-2 mb-0">
            <i class='bx bx-droplet'></i> FOR-S-CCI-89-CONTROL DE PROCESO ENFRIAMIENTO DE CANAL
          </h5>
        </div>

        <div class="container-fluid">
          <div class="col-md-12">

            <div class="card">
              <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab"
                      data-bs-target="#controlReporte" type="button" role="tab">
                      MONITOREO
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#pccVerificaciones" type="button" role="tab">
                      VERIFICACIONES
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#conChillVerifi" type="button" role="tab">

                      CONSULTAR VERIFICACIONES
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab"
                      data-bs-target="#tabla" type="button" role="tab">
                      CONSULTAR MONITOREO
                    </button>
                  </li>

                </ul>
              </div>


              <div class="card-body " style="background-color: rgb(255 138 55);">
                <div class="tab-content mt-3">
                  <!-- <div class="tab-pane active" id="controlReporte" name="controlReporte" role="tabpanel"> -->
                  <div class="tab-pane fade show active" id="controlReporte" role="tabpanel" aria-labelledby="control-tab">
                    <div class="row" style="display: flex; text-align:center;">
                      <div class="col-md-4">
                        <label for="">HORA REGISTRO</label><br>
                        <input type="time" name="controlCb" id="controlCb" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-8">
                        <label for="">TIPO DE AVE</label><br>
                        <select class="form-select" id="tipoAvez" name="tipoAvez" aria-label="Default select example">
                          <option value="" disabled selected hidden>SELECCIONAR TIPO DE AVE</option>
                          <?php
                          $vv = "SELECT * FROM tipo_ave";
                          $ave = mysqli_query($conexion, $vv);
                          while ($aves = mysqli_fetch_row($ave)) { ?>
                            <option value="<?php echo $aves[2]; ?>"><?php echo $aves[1]; ?></option>
                          <?php }
                          ?>
                        </select>
                      </div>
                    </div>
                    <legend style="margin-top:40px">Temperatura de Canales <br><small style="font-size: 1rem;">(Limite de operacion maxima 3,8 °C)</small></legend><br>
                    <div class="row" style="text-align: center;">
                      <div class="col-md-3">
                        <label for="controlCa">C1</label><br>
                        <input type="number" name="controlCa" id="controlCa" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCz">C2</label><br>
                        <input type="number" name="controlCz" id="controlCz" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCc">C3</label><br>
                        <input type="number" name="controlCc" id="controlCc" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCd">C4</label><br>
                        <input type="number" name="controlCd" id="controlCd" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCe">C5</label><br>
                        <input type="number" name="controlCe" id="controlCe" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCf">C6</label><br>
                        <input type="number" name="controlCf" id="controlCf" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCg">C7</label><br>
                        <input type="number" name="controlCg" id="controlCg" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCh">C8</label><br>
                        <input type="number" name="controlCh" id="controlCh" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCi">C9</label><br>
                        <input type="number" name="controlCi" id="controlCi" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="controlCj">C10</label><br>
                        <input type="number" name="controlCj" id="controlCj" step="0.0001" class="form-control controlInput" oninput="calcular()" placeholder="°C" aria-describedby="helpId"><br>
                      </div>
                    </div>
                    <div class="row" style="text-align: center; justify-content:center; margin-top:30px">
                      <div class="col-md-5" style="margin-top:28px">
                        <label for="tempPromedio">TEMPERATURA PROMEDIO</label><br>
                        <div class="input-group mb-3">
                          <input type="number" value="0" step="0.0001" class="form-control" style="margin: 0px;font-size:x-large;" placeholder="" name="tempPromedio" id="tempPromedio" aria-describedby="basic-addon2" readonly>
                        </div>
                      </div>
                      <div class="col-md-5">
                        <label for="">PORCENTAJE DE CUMPLIMIENTO</label><br>
                        <div class="input-group mb-3" style="flex-wrap: inherit;">
                          <input type="number" value="100" step="0.0001" class="form-control" style="margin: 0px;font-size:x-large;" placeholder="" name="porcenCumplimiento" id="porcenCumplimiento" aria-describedby="basic-addon2" readonly>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label for="" style="margin-top:20px">TEMPERATURA DEL AGUA (°C)</label><br>
                        <input type="number" name="registroT" id="registroT" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-4" style="margin-top:32px">
                        <label for="" style="margin-top:15px">REGISTRO DE PH</label><br>
                        <input type="number" name="registroPh" id="registroPh" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-4">
                        <label for="" style="margin-top:20px">REGISTRO CLORO (2-5 PPM)</label><br>
                        <input type="number" name="prechiCloro" id="prechiCloro" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                    </div>
                    <div class="container-fluid" style="font-size: small; display:contents">
                      <div class="c">
                        <table class="table table-light table-striped table-hover" style="border: 1px; text-align:center; background-color:darkgray; margin-top:30px" id="tblReporNecropsia">
                          <thead style="border: 1px solid;vertical-align: middle">
                            <tr>
                              <th scope="col" style="border: 1px solid;">MUESTRA</th>
                              <th scope="col" style="border: 1px solid;">NO CONFORMIDAD</th>
                              <th scope="col" style="border: 1px solid;">CODIGO</th>
                              <th scope="col">CORRECCION</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <th rowspan="2" style="border: 1px solid;vertical-align: middle;">PRODUCTO</th>
                              <td>Canal de póllo, pavo liviano y mediano a la salida del chiller >4°.</td>
                              <td style="color:green; font-size: 20px">CH06</td>
                              <td>Aumentar el tiempo de retención en el chiller para la disminución de temperatura</td>
                            </tr>
                            <tr>
                              <td>Canal pavo pesado salida de chiller <10°C, <br> Canal pavo reproductor salida de chiller <15°C </td>
                              <td style="color: green; font-size: 20px">CH07</td>
                              <td>"Pavo pesado se envia choque frio a trolley o tunel Pavo reproductor se envia a choque frio a trolley o tunel por 2 horas o hasta estandarizar la temepratura ".</td>
                            </tr>
                            <tr>
                              <th rowspan="1" style="border: 1px solid;">AGUA</th>
                              <td style="border-bottom: 1px solid">Agua de enfriemianto en chiller >2°C </td>
                              <td style="color:green; font-size:20px">CH08</td>
                              <td>Abrir la entrada de agua para recircular y hacer adición de hielo.</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="row" style="display: flex; justify-content:center;  text-align:center;  align-items: baseline;">
                      <div class="col-md-4">
                        <label for="" style="margin-top:20px;">RESPONSABLE REGISTRO</label><br>
                        <input type="text" name="responsableRegis" id="responsableRegis" autocomplete="off" class="form-control" aria-describedby="helpId">
                      </div>
                      <div class="col-md-4">
                        <label for="" style=" line-height: 1rem; ">CODIGO<br>
                          <small style="font-size: 13px;">(De no haber acciones correctivas, dejar el número 0)</small></label><br>
                        <input type="text" class="form-control" name="chicanCodigo" id="chicanCodigo" style="text-transform:uppercase" aria-describedby="basic-addon2" placeholder="">
                      </div>
                      <div class="col-md-6">
                        <label for="" style="margin-top:20px;">OBSERVACIONES</label><br>
                        <textarea class="form-control" name="observacionesCpec" id="observacionesCpec" autocomplete="off" aria-describedby="helpId" placeholder="Ingresa las observaciones correspondientes"></textarea>
                      </div>
                      <div class="col-md-4">
                        <label for="" style="margin-top:20px;">APROBÓ</label><br>
                        <input type="text" name="aproboCpec" id="aproboCpec" autocomplete="off" class="form-control" aria-describedby="helpId">
                      </div>
                    </div>
                    <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                      <button type="submit" name="controlReporte" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-save'></i> ENVIAR CONTROL
                      </button>

                    </div>

                  </div>
                  <div class="tab-pane" id="pccVerificaciones" role="tabpanel" aria-labelledby="pccVerificaciones-tab">
                    <div class="row" style="justify-content: center;text-align: -webkit-center;">
                      <div class="col-md-5">
                        <label for="">TIPO DE AVE</label><br>
                        <select class="form-select" id="tipoAves" name="tipoAves" aria-label="Default select example">
                          <option select hidden>SELECCIONAR TIPO DE AVE</option>
                          <?php
                          $vv = "SELECT * FROM tipo_ave";
                          $ave = mysqli_query($conexion, $vv);
                          while ($aves = mysqli_fetch_row($ave)) { ?>
                            <option value="<?php echo $aves[2]; ?>"><?php echo $aves[1]; ?></option>
                          <?php }
                          ?>
                        </select>
                      </div>
                      <div class="col-md-5">
                        <label for="">HORA DE REGISTRO</label>
                        <input style="font-style: oblique;font-size: large;" type="time" name="chillConHRegis" id="chillConHRegis" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                    </div>
                    <div class="row" style="justify-content: center;text-align: -webkit-center;">
                      <legend style=" border-bottom: dotted; margin-top:25px">Temperaturas del Canal <br></legend><br>
                      <div class="col-md-3">
                        <label for="">C1</label><br>
                        <input type="number" name="chillConVC1" id="chillConVC1" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C2</label><br>
                        <input type="number" name="chillConVC2" id="chillConVC2" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C3</label><br>
                        <input type="number" name="chillConVC3" id="chillConVC3" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C4</label><br>
                        <input type="number" name="chillConVC4" id="chillConVC4" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C5</label><br>
                        <input type="number" name="chillConVC5" id="chillConVC5" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C6</label><br>
                        <input type="number" name="chillConVC6" id="chillConVC6" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C7</label><br>
                        <input type="number" name="chillConVC7" id="chillConVC7" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C8</label><br>
                        <input type="number" name="chillConVC8" id="chillConVC8" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C9</label><br>
                        <input type="number" name="chillConVC9" id="chillConVC9" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C10</label><br>
                        <input type="number" name="chillConVC10" id="chillConVC10" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C11</label><br>
                        <input type="number" name="chillConVC11" id="chillConVC11" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C12</label><br>
                        <input type="number" name="chillConVC12" id="chillConVC12" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C13</label><br>
                        <input type="number" name="chillConVC13" id="chillConVC13" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C14</label><br>
                        <input type="number" name="chillConVC14" id="chillConVC14" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C15</label><br>
                        <input type="number" name="chillConVC15" id="chillConVC15" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C16</label><br>
                        <input type="number" name="chillConVC16" id="chillConVC16" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-3">
                        <label for="">C17</label><br>
                        <input type="number" name="chillConVC17" id="chillConVC17" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                      <div class="col-md-5 mt-4">
                        <label for="trazabilidadEnfriamiento"> ¿Hay salida de canal en el Chiller?</label><br>
                        <select name="trazabilidadEnfriamiento" id="trazabilidadEnfriamiento" class="form-select">
                          <option value="" selected hidden> Selecciona..</option>
                          <option value="SI">SI</option>
                          <option value="NO">NO</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-5" style="margin-top:28px; text-align:center">
                      <label for="tempPromedio2">TEMPERATURA PROMEDIO</label><br>
                      <div class="input-group mb-3">
                        <input type="number" value="0" step="0.001" class="form-control" style="margin: 0px;font-size:x-large;" placeholder="" name="tempPromedio2" id="tempPromedio2" aria-describedby="basic-addon2" readonly>
                      </div>
                    </div>
                    <div class="row" style="justify-content: center;text-align: -webkit-center;align-items: center; margin-top:20px">
                      <div class="col-md-7">
                        <label for="" style="margin-top:25px">OBSERVACIONES</label><br>
                        <textarea class="form-control" style="border-radius: 5px;" name="chillConVObser" id="chillConVObser" rows="2" placeholder="Ingrese las observaciones correspondientes..."></textarea>
                      </div>
                      <div class="col-md-5">
                        <label for="">RESPONSABLE OBSERVACIONES</label><br>
                        <input type="text" name="chillConVResObs" id="chillConVResObs">
                      </div>
                      <div class="col-md-4" style="margin-top:30px">
                        <label for="tempPromedio2">APROBÓ</label><br>
                        <input type="text" class="form-control" name="chillConAprobo" id="chilConAprobo" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                      <button type="submit" name="formConChillVerif" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-save'></i> ENVIAR VERIFICACIÓN
                      </button>
                    </div>
                  </div>
                  <div class="tab-pane" id="conChillVerifi" role="tabpanel" aria-labelledby="conChillVerifi-tab">
                    <div class="container-fluid" style="font-size: small; display:contents">
                      <div class="c">
                        <button class="btn btn-light btn-sm mb-4 btnConChillVerifi" type="button">CARGAR TABLA</button>
                        <div class="table-responsive" style="overflow-x: auto;">
                          <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblconChillVerifi">
                            <thead style="vertical-align: revert;">
                              <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="min-width:100px">Fecha</th>
                                <th scope="col">Hora</th>
                                <th scope="col">Tipo de Ave</th>
                                <th scope="col">C1</th>
                                <th scope="col">C2</th>
                                <th scope="col">C3</th>
                                <th scope="col">C4</th>
                                <th scope="col">C5</th>
                                <th scope="col">C6</th>
                                <th scope="col">C7</th>
                                <th scope="col">C8</th>
                                <th scope="col">C9</th>
                                <th scope="col">C10</th>
                                <th scope="col">C11</th>
                                <th scope="col">C12</th>
                                <th scope="col">C13</th>
                                <th scope="col">C14</th>
                                <th scope="col">C15</th>
                                <th scope="col">C16</th>
                                <th scope="col">C17</th>
                                <th scope="col">Trazabilidad</th>
                                <th scope="col">Temperatura Promedio</th>
                                <th scope="col" style="min-width: 300px;">Observaciones</th>
                                <th scope="col">Resposable de Observaciones</th>
                                <th scope="col">Aprobó</th>
                              </tr>
                            </thead>
                            <tbody>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane" id="tabla" role="tabpanel" aria-labelledby="tabla-tab">
                    <div class="container-fluid" style="font-size: small; display:contents">
                      <div class="c">
                        <button class="btn btn-light btn-sm mb-4 btnConChiller" type="button">CARGAR TABLA</button>
                        <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblConChiller">
                          <thead style="vertical-align: revert;">
                            <tr id="cabeceraDos">
                              <td colspan="29" scope="col">CONTROL DE PCC EN CHILLERS DE CANALES</td>
                            </tr>
                            <tr>
                              <th style="border-left: 1px solid;" scope="col">#</th>
                              <th scope="col" style="min-width:100px">Fecha</th>
                              <th scope="col">Hora</th>
                              <th scope="col" style="min-width:60px">Tipo de Ave</th>
                              <th scope="col">C1</th>
                              <th scope="col">C2</th>
                              <th scope="col">C3</th>
                              <th scope="col">C4</th>
                              <th scope="col">C5</th>
                              <th scope="col">C6</th>
                              <th scope="col">C7</th>
                              <th scope="col">C8</th>
                              <th scope="col">C9</th>
                              <th scope="col">C10</th>
                              <th scope="col">T(°C) Prom</th>
                              <th scope="col">% cumplimineto</th>
                              <th scope="col">Ph</th>
                              <th scope="col">T° Agua</th>
                              <th scope="col">Cloro</th>
                              <th style="border-right:1px solid" scope="col">Resposable Registro</th>
                              <th style="border-right:1px solid" scope="col">Codigo</th>
                              <th style="border-right:1px solid; min-width:200px" scope="col">Observaciones</th>
                              <th style="border-right:1px solid; min-width:100px" scope="col">Aprobó</th>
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


      </div>

      <!-- FOOTER -->


  </div>
  </form>

  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>



  <script src="../JS/reloj.js"></script>

  <script src="../CONTROLTABLAS.JS/FOR-S-CCI-89.js?v=<?php echo time(); ?>"></script> </body>
<script src="../INPUTS/FOR-S-CCI-89.js?v=<?php echo time(); ?>"></script>  </body>

</body>

<script src="../JS/permisos-global.js"></script>

</html>
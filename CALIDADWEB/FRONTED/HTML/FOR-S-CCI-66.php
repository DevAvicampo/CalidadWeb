<?php 
// Asegúrate de que la sesión esté iniciada para acceder a $_SESSION["iduser"]
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALIDADWEB - FOR-S-CCI-66</title>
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
            font-size: 0.9rem;
            text-shadow: 1px 1px 5px black;
            text-decoration: underline;
        }
        #roturaCondicion {
            color: white; 
            display: block !important;
        }
        .card-body .nav-tabs {
            margin-bottom: 1rem !important;
        }
        
        /* SOLUCIÓN CORRECTA: Los tab-panes deben mostrarse/ocultarse correctamente */
        .tab-content > .tab-pane {
            display: none;
        }
        
        .tab-content > .active {
            display: block;
        }
        
        /* Dar espacio al contenedor de la tabla */
        #puntosDesinfec {
            padding: 20px 0;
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
  <form id="formcontrolDesinfec" method="POST" action="../../BACKEND/controller/FOR-S-CCI-66.php">
    <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">
      <div class="card-header border-bottom border-white mb-4">
        <h5 class="text-center mt-2 mb-0"> FOR-S-CCI-66- CONTROL CLORO RESIDUAL PUNTOS DE DESINFECCION</h5>
      </div>
      <div class="container-fluid">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs card-header-tabs" id="bologna-list" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="formcontrolDesinfec-tab" data-bs-toggle="tab" href="#pane-form-desinfec" role="tab" aria-controls="pane-form-desinfec" aria-selected="true">CONTROL</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="puntosDesinfec-tab" data-bs-toggle="tab" href="#puntosDesinfec" role="tab" aria-controls="puntosDesinfec" aria-selected="false">CONSULTAR REGISTROS</a>
                </li>
              </ul>
            </div>
            <div class="card-body" style="background-color: rgb(255 138 55);">
              <div class="tab-content">
                <div class="tab-pane fade show active" id="pane-form-desinfec" role="tabpanel" aria-labelledby="formcontrolDesinfec-tab">
                  <div class="row" style="display: flex; text-align:center; font-size:larger; margin:auto">
                    <div class="col-md-6">
                      <label>HORA/CUMPLIMIENTO</label><br>
                      <input type="time" id="horaCumplimiento" name="horaCumplimiento" class="form-control" style="font-size:larger; padding:9px" required>
                    </div>

                    <div class="col-md-6">
                      <label for="selectcloroPuntos">Selecciona módulo</label><br>
                      <select class="form-select" id="selectcloroPuntos" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="EMPAQUE VISCERA">EMPAQUE VISCERA</option>
                        <option value="EMPAQUE CANAL">EMPAQUE CANAL</option>
                        <option value="DESPRESE Y MARINADO">DESPRESE Y MARINADO</option>
                        <option value="CARNES MOLIDAS">CARNES MOLIDAS</option>
                        <option value="FILETEO POLLO">FILETEO POLLO</option>
                        <option value="FILETEO PAVOS">FILETEO PAVOS</option>
                        <option value="DESPACHOS">DESPACHOS</option>
                        <option value="POST PROCESO">POST PROCESO</option>
                      </select>
                    </div>
                  </div>


                  <div class="row" style="text-align: -webkit-center; align-items: baseline;justify-content: center; margin-top:40px">
                    <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:25px; " class="card-title">CONVENCIONES:</small>
                    <small style=" text-align: center;text-shadow: 5px 5px 10px black; font-size:25px; margin-bottom:30px" class="card-title">" PD(pediluvio), DS(dispensador), PC(poceta), ET(esterilizador), DC(ducha clorada) "</small>
                    <small style=" text-align: left;text-shadow: 5px 5px 10px black; font-size:25px; margin-bottom:30px" class="card-title"> DESINFECTANTE: " Hipoclorito De Sodio"</small>
                    <!-- simpere valor en todos  -->
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">PD. ZONA BLANCA</label><br>200 PPM
                      <select class="form-select" id="zonaBlanca" name="zonaBlanca" aria-label="Default select example" onchange="cambiarColor(this)" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ----------------------------EMPAQUE VISCERA----------------------------------------- -->
                    <div class="col-md-3">
                      <label for=""> DS. EMPAQUE VISCERA 1</label><br>50 PPM
                      <select class="form-select" id="empaqueViscera1" name="empaqueViscera1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. EMPAQUE VISCERA 2</label><br>50 PPM
                      <select class="form-select" id="empaqueViscera2" name="empaqueViscera2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. EMPAQUE VISCERA CUCHILLO</label><br>100 PPM
                      <select class="form-select" id="empaqueVisceraCuchillo" name="empaqueVisceraCuchillo" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. EMPAQUE VISCERA PALA</label><br>100 PPM
                      <select class="form-select" id="empaqueVisceraPala" name="empaqueVisceraPala" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- --------------------------------- EMPAQUE CANAL------------------------------------------------------ -->
                    <div class="col-md-3">
                      <label for="">DS. EMPAQUE CANAL 1</label><br>50 PPM
                      <select class="form-select" id="empaqueCanal1" name="empaqueCanal1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. EMPAQUE CANAL 2</label><br>50 PPM
                      <select class="form-select" id="empaqueCanal2" name="empaqueCanal2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. EMPAQUE CANAL 3</label><br>50 PPM
                      <select class="form-select" id="empaqueCanal3" name="empaqueCanal3" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">DS. EMPAQUE CANAL 4</label><br>50 PPM
                      <select class="form-select" id="empaqueCanal4" name="empaqueCanal4" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. PALA CHILLER</label><br>100 PPM
                      <select class="form-select" id="palaChiller" name="palaChiller" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ----------------------------DESPRESE Y MARINADO ----------------------------------------------------------------------- -->
                    <div class="col-md-3">
                      <label for="">DS. MARINADO 1</label><br>50 PPM
                      <select class="form-select" id="marinado1" name="marinado1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. MARINADO 2</label><br>50 PPM
                      <select class="form-select" id="marinado2" name="marinado2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">DS. MARINADO 3</label><br>50 PPM
                      <select class="form-select" class="form-control" id="marinado3" name="marinado3" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. MARINADO 4</label><br>50 PPM
                      <select class="form-select" id="marinado4" name="marinado4" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. MARINADO 5</label><br>50 PPM
                      <select class="form-select" id="marinado5" name="marinado5" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. MARINADO 6</label><br>50 PPM
                      <select class="form-select" id="marinado6" name="marinado6" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>

                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. MARINADO CUCHILLO 1</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo1" name="marinadoCuchillo1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. MARINADO CUCHILLO 2</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo2" name="marinadoCuchillo2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. MARINADO CUCHILLO 3</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo3" name="marinadoCuchillo3" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. MARINADO CUCHILLO 4</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo4" name="marinadoCuchillo4" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. MARINADO CUCHILLO 5</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo5" name="marinadoCuchillo5" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. MARINADO CUCHILLO 6</label><br>100 PPM
                      <select class="form-select" id="marinadoCuchillo6" name="marinadoCuchillo6" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ---------------------DUCHA CANASTILLAS------------------------------- -->
                    <div class="col-md-3">
                      <label for="">DC. DUCHA CANASTILLAS</label><br>200 PPM
                      <select class="form-select" id="duchaCanastillas" name="duchaCanastillas" aria-label="Default select example" onchange="cambiarColor(this)" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ----------------CARNES MOLIDAS--------------- -->
                    <div class="col-md-3">
                      <label for="">DS. CARNES MOLIDAS</label><br>50 PPM
                      <select class="form-select" id="carnesMolidas" name="carnesMolidas" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- -------------------DESPRESE Y MARINADO---------------------------- -->
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">DS. ENTRADA TROLLEY</label><br>50 PPM
                      <select class="form-select" id="entradaTrolley" name="entradaTrolley" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. SALIDA TROLLEY</label><br>50 PPM
                      <select class="form-select" id="salidaTrolley" name="salidaTrolley" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ----------------------------------FILETEO POLLO CUCHILLO------------------------------------------------- -->

                    <div class="col-md-3">
                      <label for="">DS. FILETEO POLLO</label><br>50 PPM
                      <select class="form-select" id="fileteoPollo" name="fileteoPollo" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO POLLO TABLAS</label><br>100 PPM
                      <select class="form-select" id="fileteoPolloTablas" name="fileteoPolloTablas" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>


                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO POLLO CUCHILLO 1</label><br>100 PPM
                      <select class="form-select" id="fileteoPolloCuchillo1" name="fileteoPolloCuchillo1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO POLLO CUCHILLO 2</label><br>100 PPM
                      <select class="form-select" id="fileteoPolloCuchillo2" name="fileteoPolloCuchillo2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO POLLO CUCHILLO 3</label><br>100 PPM
                      <select class="form-select" id="fileteoPolloCuchillo3" name="fileteoPolloCuchillo3" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO POLLO CUCHILLO 4</label><br>100 PPM
                      <select class="form-select" id="fileteoPolloCuchillo4" name="fileteoPolloCuchillo4" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- --------------------- BASCULA PRODUCCION PARA TODAS---------------------- -->

                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">DS. BASCULA PRODUCCION</label><br>50 PPM
                      <select class="form-select" id="basculaProduccion" name="basculaProduccion" aria-label="Default select example" onchange="cambiarColor(this)" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ---------------------------FILETEO PAVOS------------------------------------------------------------------ -->
                    <div class="col-md-3">
                      <label for="">DS. FILETEO PAVOS 1</label><br>50 PPM
                      <select class="form-select" id="fileteoPavos" name="fileteoPavos" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. FILETEO PAVOS 2</label><br>50 PPM
                      <select class="form-select" id="fileteoPavos2" name="fileteoPavos2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ---------------------------------FILETEO PAVOS CUCHILLO------------------------------------------------ -->
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 1</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo1" name="fileteoPavosCuchillo1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 2</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo2" name="fileteoPavosCuchillo2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 3</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo3" name="fileteoPavosCuchillo3" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 4</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo4" name="fileteoPavosCuchillo4" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 5</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo5" name="fileteoPavosCuchillo5" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 6</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo6" name="fileteoPavosCuchillo6" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 7</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo7" name="fileteoPavosCuchillo7" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 8</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo8" name="fileteoPavosCuchillo8" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 9</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo9" name="fileteoPavosCuchillo9" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 10</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo10" name="fileteoPavosCuchillo10" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 11</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo11" name="fileteoPavosCuchillo11" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 12</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo12" name="fileteoPavosCuchillo12" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 13</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo13" name="fileteoPavosCuchillo13" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. FILETEO PAVOS CUCHILLO 14</label><br>100 PPM
                      <select class="form-select" id="fileteoPavosCuchillo14" name="fileteoPavosCuchillo14" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- ----------------------------DESPACHOS---------------------------------- -->
                    <div class="col-md-3">
                      <label for="">DS. DESPACHOS</label><br>50 PPM
                      <select class="form-select" id="despachos" name="despachos" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. IQF</label><br>50 PPM
                      <select class="form-select" id="iqf" name="iqf" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">ET. CAMBIO EMPAQUE</label><br>100 PPM
                      <select class="form-select" id="cambioEmpaque" name="cambioEmpaque" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. IQF</label><br>50 PPM
                      <select class="form-select" id="iqf2" name="iqf2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. RESELECCION</label><br>50 PMM
                      <select class="form-select" id="reseleccion" name="reseleccion" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <!-- --------------------POST PROCESO ---------PARA TODAS HILELO HIOLO ---------------------------------- -->
                    <div class="col-md-3">
                      <label for="">PD. PEDILUVIO HIELO</label><br>200 PPM
                      <select class="form-select" id="pediluvioHielo" name="pediluvioHielo" aria-label="Default select example" onchange="cambiarColor(this)" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. PALA HIELO</label><br>100 PPM
                      <select class="form-select" id="palaHielo" name="palaHielo" aria-label="Default select example" onchange="cambiarColor(this)" required>
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>

                    <div class="col-md-3" style="margin-bottom: 20px;">
                      <label for="">PD. POSPROCESO 1</label><br>200 PPM
                      <select class="form-select" id="pediluvioPosproceso1" name="pediluvioPosproceso1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">PD.POSPROCESO 2</label><br>200 PPM
                      <select class="form-select" id="pediluvioPosproceso2" name="pediluvioPosproceso2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. POSPROCESO 1</label><br>50 PPM
                      <select class="form-select" id="posproceso1" name="posproceso1" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">DS. POSPROCESO 2</label><br>50 PPM
                      <select class="form-select" id="posproceso2" name="posproceso2" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">ET. POSPROCESO CUCHILLO</label><br>100 PPM
                      <select class="form-select" id="posprocesoCuchillo" name="posprocesoCuchillo" aria-label="Default select example" onchange="cambiarColor(this)">
                        <option value="" selected hidden>SELECCIONA</option>
                        <option value="CUMPLE">CUMPLE</option>
                        <option value="NO CUMPLE">NO CUMPLE</option>
                        <option value="NO CUMPLE POR LIMPIEZA">NO CUMPLE POR LIMPIEZA</option>
                        <option value="N/A">N/A</option>
                      </select>
                    </div>
                  </div>



                  <div class="row" style="text-align: center; justify-content: center; margin-top:40px">
                    <div class="col-md-6">
                      <label for="">CORRECTIVO/OBSERVACIONES</label><br>
                      <textarea class="form-control" style="margin: 0px;font-size:large;" placeholder="Escribe aqui correcciones u observaciones..." name="controlCorrectivo" id="controlCorrectivo" required></textarea>
                    </div>
                    <div class="col-md-6">
                      <label for="">VERIFICO</label><br>
                      <input type="text" id="controlVerifico" name="controlVerifico" style="font-size:larger" class="form-control" placeholder="" aria-describedby="helpId" required>
                    </div>
                    <div class="col-md-6" style="margin-top:20px">
                      <label for="">APROBÓ</label><br>
                      <input type="text" id="controlAprobo" name="controlAprobo" style="font-size:larger" class="form-control" placeholder="" aria-describedby="helpId" required>
                    </div>
                  </div>
                </div>



                <div class="tab-pane" id="puntosDesinfec" role="tabpanel">
                  <div class="container-fluid" style="font-size: small; padding: 0;">
                    <button class="btn btn-light btn-sm mb-3 btncontrolPuntos" type="button">CARGAR TABLA</button>
                   <div class="table-responsive" style="overflow-x: auto;">
                      <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblcontrolDesinfeccion">
                        <thead style="vertical-align: revert;">
                          <tr>
                            <th scope="col">#</th>
                            <th scope="col" style="min-width:100px">Fecha</th>
                            <th scope="col">Hora/cumplimiento</th>
                            <th scope="col">PD. zona blanca</th>
                            <th scope="col">DS. empaque viscera 1</th>
                            <th scope="col">DS. empaque viscera 2</th>
                            <th scope="col">ET. empaque viscera cuchillo</th>
                            <th scope="col">ET. empaque viscera pala</th>
                            <th scope="col">DS. empaque canal 1</th>
                            <th scope="col">DS. empaque canal 2</th>
                            <th scope="col">DS. empaque canal 3</th>
                            <th scope="col">DS. empaque canal 4</th>
                            <th scope="col">ET. pala chiller</th>
                            <th scope="col">DS. marinado 1</th>
                            <th scope="col">DS. marinado 2</th>
                            <th scope="col">DS. marinado 3</th>
                            <th scope="col">DS. marinado 4</th>
                            <th scope="col">DS. marinado 5</th>
                            <th scope="col">DS. marinado 6</th>
                            <th scope="col">ET. marinado cuchillo 1</th>
                            <th scope="col">ET. marinado cuchillo 2</th>
                            <th scope="col">ET. marinado cuchillo 3</th>
                            <th scope="col">ET. marinado cuchillo 4</th>
                            <th scope="col">ET. marinado cuchillo 5</th>
                            <th scope="col">ET. marinado cuchillo 6</th>
                            <th scope="col">DC. ducha canastillas</th>
                            <th scope="col">DS. carnes molidas</th>
                            <th scope="col">DS. entrada trolley</th>
                            <th scope="col">DS. salida trolley</th>
                            <th scope="col">DS. fileteo pollo</th>
                            <th scope="col">ET. fileteo pollo tablas</th>
                            <th scope="col">ET. fileteo pollo cuchillo 1</th>
                            <th scope="col">ET. fileteo pollo cuchillo 2</th>
                            <th scope="col">ET. fileteo pollo cuchillo 3</th>
                            <th scope="col">ET. fileteo pollo cuchillo 4</th>
                            <th scope="col">DS. bascula produccion</th>
                            <th scope="col">DS. fileteo pavos 1</th>
                            <th scope="col">DS. fileteo pavos 2</th>
                            <th scope="col">ET. fileteo pavos cuchillo 1</th>
                            <th scope="col">ET. fileteo pavos cuchillo 2</th>
                            <th scope="col">ET. fileteo pavos cuchillo 3</th>
                            <th scope="col">ET. fileteo pavos cuchillo 4</th>
                            <th scope="col">ET. fileteo pavos cuchillo 5</th>
                            <th scope="col">ET. fileteo pavos cuchillo 6</th>
                            <th scope="col">ET. fileteo pavos cuchillo 7</th>
                            <th scope="col">ET. fileteo pavos cuchillo 8</th>
                            <th scope="col">ET. fileteo pavos cuchillo 9</th>
                            <th scope="col">ET. fileteo pavos cuchillo 10</th>
                            <th scope="col">ET. fileteo pavos cuchillo 11</th>
                            <th scope="col">ET. fileteo pavos cuchillo 12</th>
                            <th scope="col">ET. fileteo pavos cuchillo 13</th>
                            <th scope="col">ET. fileteo pavos cuchillo 14</th>
                            <th scope="col">DS. despachos</th>
                            <th scope="col">DS. IQF</th>
                            <th scope="col">ET. cambio empaque</th>
                            <th scope="col">ET. IQF</th>
                            <th scope="col">DS. reseleccion</th>
                            <th scope="col">PD. pediluvio hielo</th>
                            <th scope="col">ET. pala hielo</th>
                            <th scope="col">PD. pediluvio posproceso 1</th>
                            <th scope="col">PD. pediluvio posproceso 2</th>
                            <th scope="col">DS. posproceso 1</th>
                            <th scope="col">DS. posproceso 2</th>
                            <th scope="col">ET. posproceso cuchillo</th>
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

              <button type="submit" name="formcontrolDesinfec" id="controlEnviar" class="btn btn-light btn-lg shadow-lg">
                <i class='bx bx-send'></i> ENVIAR REPORTE
              </button>

              <button type="button" class="btn btn-light" id="cancelarGeneral" onclick="window.location.href = '../mainJefe.php';">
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

<script src="../CONTROLTABLAS.JS/FOR-S-CCI-66.js?v=<?php echo time(); ?>"></script> 
<script src="../INPUTS/FOR-S-CCI-66.js"></script> 


<script src="../JS/permisos-global.js"></script>


</body>
</html>
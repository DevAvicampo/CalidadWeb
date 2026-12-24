<?php


  // Iniciar sesión
  if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
  }

  // Obtener usuario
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
    <title>CALIDADWEB - FOR-S-CCI-65 </title>

    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css"/>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

            <script>
              const esUsuarioAdmin = <?php echo json_encode($es_admin); ?>;
              const usuarioActualNombre = <?php echo json_encode($usuario_actual ?? ''); ?>;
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
  <form id="formGeneral"   method="POST" action="../../BACKEND/controller/FOR-S-CCI-65.php">
    <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

      <div class="card-header border-bottom border-white mb-4">
        <h5 class="text-center mt-2 mb-0">
          <i class='bx bx-droplet'></i>FOR-S-CCI-65-INSPECCION OPERATIVA POES
        </h5>
      </div>
      <div class="container-fluid">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs card-header-tabs" id="mainTabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab-plataforma" data-bs-toggle="tab" data-bs-target="#formInspeccionPoes1" type="button" role="tab">
                    FORMATO INPECCION POES
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" data-bs-target="#formDesinfeccionDelantales1" type="button" role="tab">
                    DESINFECCION DELANTALES
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" data-bs-target="#sendControl" type="button" role="tab">

                    CONSULTAR INSPECCION
                  </button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-escaldado" data-bs-toggle="tab" data-bs-target="#sendDesinfeccion" type="button" role="tab">
                    CONSULTAR DESINFECCION
                  </button>
                </li>

              </ul>
            </div>
            <div class="card-body " style="background-color: rgb(255 138 55);">
              <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="formInspeccionPoes1" name="formInspeccionPoes1" role="tabpanel">
                  <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                    <small style=" text-align: center; display:block;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:40px; margin-bottom: 30px" class="card-title">Acido Peracetico, concentracion de 160 ppm</small>
                    <legend style="border-bottom: dotted;margin-bottom:20px "> </legend>
                    <div class="row" style="justify-content:center">
                      <div class="col-md-6" style="justify-content:center">
                        <label for="inspeccionHora">HORA INICIAL</label><br>
                        <input type="time" name="inspeccionHora" id="inspeccionHora" class="form-control" placeholder="" aria-describedby="helpId"><br>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6" style="margin-top:20px">
                        <label style="margin-top: 10px; font-weight: bold;" for="FiltroPlanta">ELIGE LA PLANTA / PROCESO</label>
                        <select class="form-select" id="FiltroPlanta"  name="FiltroPlanta" style="width: 100%; margin-bottom: 15px;" onchange="filtrarAreas()">
                            <option value="" selected hidden>SELECCIONAR...</option>
                            <option value="BENEFICIO">BENEFICIO Y PRODUCCIÓN</option>
                            <option value="DERIVADOS">DERIVADOS CÁRNICOS</option>
                        </select>
                      </div>
                      <div class="col-md-6" style="margin-top:30px">
                        <label style="font-weight: bold;" for="Area">SELECCIONA EL AREA</label>
                        <select class="form-select" name="Area" id="Area" style="width: 100%;">
                          <option value="">-- ELIGE UNA PLANTA PRIMERO --</option>
                        </select>
                      </div>
                    </div>

                    <!-- Este contenedor se llenará dinámicamente con los checkboxes de superficies -->
                    <input type="hidden" name="superficiesData" id="superficiesInput" value="">

                    <div id="contenedorCheckboxes" name="contenedorCheckbox" style="margin-top: 20px;text-align:left; font-size:15px; "></div>
                    <div class="col-md-12"  style="justify-content:center; align-items: baseline; margin-top:30px">
                      <label  for="porcent">CUMPLIMIENTO %</label>
                      <input type="text" name="valorPorcentaje" id="porcent" class="form-control" style="margin-top: 15px; font-size: 100%; width: 50%" value="100" readonly>
                    </div>
                    <legend style="border-bottom: dotted; margin-top:30px "></legend>
                    <label style="margin-top: 10px;" for="area">REPORTE DE CORRECTIVOS</label>
                    <div class="col-md-6" style="margin-top:20px">
                      <label for="inspeccionCalidad" style="margin-top:2%">RESPONSABLE DE INSPECCION</label>
                      <input type="text" name="inspeccionResponsable" id="inspeccionCalidad" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>
                    <div class="col-md-6">
                      <label for="inspeccionObservaciones">OBSERVACIONES</label><br>
                      <textarea name="inspeccionObservaciones" id="inspeccionObservaciones" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="col-md-6 text-center" style="margin-left:0px">
                      <label>Firma de quien realice la corrección</label>
                      <canvas id="firmaCorrectivo" width="300" height="150" style="border:1px solid; cursor:crosshair; background:white; touch-action:none"></canvas>
                      <br>
                      <input type="hidden" name="base64Correctivo" value="" id="base64Correctivo">
                      <input type="button" class="btn btn-light btn-sm mt-2" id="clearBtnCorrectivo" value="Borrar Firma" style="margin-bottom:20px; margin-top:20px">
                    </div>
                    <div class="col-md-6">
                      <label for="inspeccionCalidad">APROBÓ</label>
                      <input type="text" name="inspeccionAprobo" id="inspeccionAprobo" class="form-control" placeholder="" aria-describedby="helpId" style="height: 55px; width: 100%; text-align:center; font-size:30px; ">
                    </div>
                  </div>
                  <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:100px;">
                    <button type="submit" name="formInspeccionPoes" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                      <i class='bx bx-send'></i> ENVIAR POES
                    </button>
                  </div>
                </div>
                <div class="tab-pane fade" id="formDesinfeccionDelantales1" name="formDesinfeccionDelantales1" role="tabpanel">
                  <div class="row" style="display: flex;  text-align:center; font-size:larger; align-items: baseline; margin-left: 0.5px;">
                    <small style=" text-align: center; display:block;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:20px; margin-bottom: 0px" class="card-title">Acido Peracetico, concentracion de 200 ppm</small>
                    <small style=" text-align: center; display:block;font-family: cursive;text-shadow: 5px 5px 10px black; font-size:20px; margin-bottom: 30px" class="card-title">Hipoclorito De Sodio , concentracion de 200 ppm</small>
                    <legend style="border-bottom: dotted; margin-bottom:20px; margin-top:px"></legend>
                    <div class="col-md-6">
                      <label for="">AREA</label><br>
                      <select class="form-select" name="Areas" id="Areas">
                        <option value="" selected hidden>SELECCIONAR AREA</option>
                        <option value="ENFRIAMIENTO Y EMPAQUE DE VISCERAS">ENFRIAMENTO Y EMPAQUE DE VISCERAS</option>
                        <option value="ENFRIAMIENTO Y EMPAQUE DE CANAL">ENFRIAMIENTO Y EMPAQUE DE CANAL</option>
                        <option value="DESPRESE Y MARINADO">DESPRESE Y MARINADO</option>
                        <option value="FILETEO DE POLLO">FILETEO DE POLLO</option>
                        <option value="DESPRESE Y FILETEO DE PAVOS">DESPRESE Y FILETEO DE PAVOS</option>
                        <option value="POST PROCESOS">POST PROCESO</option>
                        <option value="PLATAFORMA Y EVISCERACION">PLATAFORMA Y EVISCERACION</option>
                        <option value="OTROS">OTROS</option>
                      </select><br>
                    </div>
                    <div class="col-md-6">
                      <label for="">DESINFECTANTE</label><br>
                      <select class="form-select" name="desinfectante" id="desinfectante">
                        <option value="" selected hidden>SELECCIONAR DESINFECTANTE</option>
                        <option value="Acido Peracetico">Acido Peracetico</option>
                        <option value="Hipoclorito De Sodio">Hipoclorito De Sodio</option>
                      </select>
                    </div>
                    <div class="col-md-6" style="margin-top:40px">
                      <label for="">CONCENTRACION</label><br>
                      <select class="form-select" name="ControlConcentracion" id="ControlConcentracion">
                        <option value="" selected hidden>SELECCIONAR CONCENTRACION</option>
                        <option value=" 200 ppm"> 200 ppm</option>
                        <option value=" 160 ppm"> 160 ppm</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label for="">RESPONSABLE</label><br>
                      <input type="text" name="ControlResponsable" id="ControlResponsable" class="form-control" aria-describedby="helpId"><br>
                    </div>
                    <div class="col-md-6">
                      <label for="">OBSERVACIONES</label><br>
                      <textarea class="form-control" style="border-radius: 5px; width:85%; font-size:20px" name="ControlObservaciones" id="ControlObservaciones"></textarea>
                    </div>
                    <div class="col-md-6 mb-4">
                      <label for="">APROBÓ</label><br>
                      <input type="text" name="ControlAprobo" id="ControlAprobo" class="form-control" aria-describedby="helpId"><br>
                    </div>
                  </div>
                  <div class="col-md-4 offset-md-4 mt-4 mb-4 text-center" style="height:50px;">
                    <button type="submit" name="formDesinfeccionDelantales" class="btn btn-info btn-sm shadow" style="width: auto; padding: 8px 20px; font-weight: bold;">
                        <i class='bx bx-save'></i> ENVIAR DELANTALES
                    </button>
                  </div>
                </div>
                <div class="tab-pane fade" id="sendControl" role="tabpanel" aria-labelledby="sendControl-tab">
                  <div class="container-fluid" style="font-size: small; display:contents">
                    <button class="btn btn-light btn-sm mb-4 btnInspeccionOperativa" type="button" style="background-color:#008a0f; color:white" id="btnCargarInspeccion">CARGAR TABLA</button>
                    <table class="table table-light table-striped table-hover" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent;" id="tblInspeccionOperativa">
                      <thead style="vertical-align: revert;">
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Hora</th>
                          <th scope="col" style="min-width:100px">Fecha Inspeccion</th>
                          <th scope="col" style="min-width:150px">Area</th>
                          <th scope="col">Porcentaje Cumplimiento</th>
                          <th scope="col" style="min-width:200px">Observaciones</th>
                          <th scope="col">Responsable Inspeccion</th>
                          <th scope="col">Firma</th>
                          <th scope="col">Asentador</th>
                          <th scope="col">Baldes Recoleccion Visceras</th>
                          <th scope="col">Banda Cangilones</th>
                          <th scope="col">Banda Conos</th>
                          <th scope="col">Banda Empaque</th>
                          <th scope="col">Banda Pinchos</th>
                          <th scope="col">Banda Escurridor Salida Chiller</th>
                          <th scope="col">Banda Loteadora</th>
                          <th scope="col">Banda Transportadora Presas</th>
                          <th scope="col">Banda Transportadora Pavo</th>
                          <th scope="col">Bandeja Ingreso Canal Prechiller</th>
                          <th scope="col">Bandeja Tolerancia Cero</th>
                          <th scope="col">Campanas Protectoras Antebrazo</th>
                          <th scope="col">Cajones Empaque Producto</th>
                          <th scope="col">Canaleta Evisceración</th>
                          <th scope="col">Conos Metálicos</th>
                          <th scope="col">Cortadora Cabeza</th>
                          <th scope="col">Cuchillos Chairas</th>
                          <th scope="col">Delantales</th>
                          <th scope="col">Descolgador Pollo</th>
                          <th scope="col">Deshuesador</th>
                          <th scope="col">Desinfección Superficies y Ambientes</th>
                          <th scope="col">Despresadora Automática</th>
                          <th scope="col">Despresadora Manual</th>
                          <th scope="col">Embudos</th>
                          <th scope="col">Embutidos</th>
                          <th scope="col">Espátulas</th>
                          <th scope="col">Evisceradora</th>
                          <th scope="col">Escurridor Tambor</th>
                          <th scope="col">Extractora Cloaca</th>
                          <th scope="col">Extractora Pulmones</th>
                          <th scope="col">Extractora Tráquea y Buche</th>
                          <th scope="col">Estructura de embutidoras</th>
                          <th scope="col">Formadora Hamburguesas</th>
                          <th scope="col">Grameras</th>
                          <th scope="col">Ganchos LPG</th>
                          <th scope="col">Guantes Metálicos</th>
                          <th scope="col">Máquina Quiebre Cortacuello</th>
                          <th scope="col">Marinadora Presa</th>
                          <th scope="col">Mesa Colgado</th>
                          <th scope="col">Mesa Empaque</th>
                          <th scope="col">Mesa Fileteo</th>
                          <th scope="col">Mesa Inspección</th>
                          <th scope="col">Mesa Recuperación</th>
                          <th scope="col">Mesas</th>
                          <th scope="col">Mesas Corte</th>
                          <th scope="col">Mesas Embandejado</th>
                          <th scope="col">Mesas Recepción</th>
                          <th scope="col">Mesas Recibo Canal</th>
                          <th scope="col">Mesas Despresado</th>
                          <th scope="col">Molino Baader</th>
                          <th scope="col">LPG</th>
                          <th scope="col">Pala Hielo</th>
                          <th scope="col">Peladora Mollejas</th>
                          <th scope="col">Pistola Destronconadora</th>
                          <th scope="col">Pistola Extractora Cloaca</th>
                          <th scope="col">Pistola Succión Pulmones</th>
                          <th scope="col">Quebrantador Citalsa</th>
                          <th scope="col">Quebrantador Lima</th>
                          <th scope="col">Recipientes</th>
                          <th scope="col">Rejilla Caída Vísceras</th>
                          <th scope="col">Seleccionadora</th>
                          <th scope="col">Sierra</th>
                          <th scope="col">Soporte Grameras</th>
                          <th scope="col">Tablas Teflón</th>
                          <th scope="col">Termómetro Punzón</th>
                          <th scope="col">Tijeras</th>
                          <th scope="col">Tumbler</th>
                          <th scope="col">Aprobó</th>
                          <!-- derivados -->
                          <th scope="col">FILTRO PLANTA</th>
                          <th scope="col">ARCO DE DESINFECCIÓN DE CANASTAS</th>
                          <th scope="col">ÁREA DE VESTIERES</th>
                          <th scope="col">ASPERSORES DE DESINFECCIÓN</th>
                          <th scope="col">ASPIRADORES O EXTRACTORES</th>
                          <th scope="col">BAÑOS</th>
                          <th scope="col">BANDA DETECTOR METALES</th>
                          <th scope="col">BASCULA</th>
                          <th scope="col">BANDA TAJADORA</th>
                          <th scope="col">BANDA PICADOR</th>
                          <th scope="col">CAJÓN COMPUTADOR</th>
                          <th scope="col">CAJÓN DE ACERO INOXIDABLE</th>
                          <th scope="col">CANASTILLAS MULTICOLOR</th>
                          <th scope="col">CANECAS DE RESIDUOS</th>
                          <th scope="col">CARROS BASE DE CANASTA</th>
                          <th scope="col">CARROS DE ALMACENAMIENTO DE PT</th>
                          <th scope="col">CLIPEADORA</th>
                          <th scope="col">CARROS</th>
                          <th scope="col">COMPUERTA SALIDA CANASTAS</th>
                          <th scope="col">CORTINAS</th>
                          <th scope="col">CUARTO DE ALMACENAMIENTO DE EMPAQUES</th>
                          <th scope="col">CUARTO DE MATERIA PRIMA CONGELADA</th>
                          <th scope="col">CUARTO DE MATERIA PRIMA REFRIGERADA</th>
                          <th scope="col">CUARTO FRIO DE PRODUCTO EN PROCESO</th>
                          <th scope="col">CUARTO L&D</th>
                          <th scope="col">CUARTOS DE PRODUCTO TERMINADO</th>
                          <th scope="col">CUCHILLA TAJADORA</th>
                          <th scope="col">CUCHILLA PICADORA</th>
                          <th scope="col">DESAGUES, REJILLAS</th>
                          <th scope="col">DIFUSORES</th>
                          <th scope="col">DILUTORES</th>
                          <th scope="col">DISPENSADORES DE GEL Y JABÓN</th>
                          <th scope="col">DISPENSADORES DE TOALLA DE PAPEL</th>
                          <th scope="col">DOORWAY</th>
                          <th scope="col">EMULSIFICADOR</th>
                          <th scope="col">ESCALAS</th>
                          <th scope="col">ESCALERAS AUXILIARES</th>
                          <th scope="col">ESTANTERIA DE ALMACENAMIENTO</th>
                          <th scope="col">ESTANTERIA DE COLORANTES</th>
                          <th scope="col">ESTERILIZADORES DE CUCHILLOS</th>
                          <th scope="col">ESTERILIZADORES DE VARILLAS</th>
                          <th scope="col">ESTIBAS</th>
                          <th scope="col">ESTRUCTURA TAJADORA</th>
                          <th scope="col">ESTRUCTURA</th>
                          <th scope="col">EXTRACTORES</th>
                          <th scope="col">GABINETES PLÁSTICOS</th>
                          <th scope="col">HORNO</th>
                          <th scope="col">LÁMPARAS</th>
                          <th scope="col">LATERALES TERMO 145</th>
                          <th scope="col">LATERALES TERMO 105</th>
                          <th scope="col">LAVABOTAS</th>
                          <th scope="col">LAVADOR DE DELANTALES</th>
                          <th scope="col">LAVAMANOS</th>
                          <th scope="col">LOCKERS</th>
                          <th scope="col">LOTEADORA DE SALCHICHÓN</th>
                          <th scope="col">MANGUERAS</th>
                          <th scope="col">MÁQUINA LAVADORA DE CANASTAS</th>
                          <th scope="col">MESA EMPAQUE TERMO 145</th>
                          <th scope="col">MESA EMPAQUE TERMO 105</th>
                          <th scope="col">MESA DE CLIPEADORA</th>
                          <th scope="col">MEZCLADORA 1</th>
                          <th scope="col">MEZCLADORA 2</th>
                          <th scope="col">MESA RECEPCION DE TAJADO</th>
                          <th scope="col">MESA SOPORTE BARRAS</th>
                          <th scope="col">MOLINO</th>
                          <th scope="col">PIEZAS DE MOLINO</th>
                          <th scope="col">PAREDES Y PUERTAS</th>
                          <th scope="col">PEDILUVIOS</th>
                          <th scope="col">PESAJE DE CONDIMENTOS</th>
                          <th scope="col">PISOS</th>
                          <th scope="col">PISOS DE HORNOS</th>
                          <th scope="col">PISOS DE COCINA</th>
                          <th scope="col">SELLADORA</th>
                          <th scope="col">SHUT DE BASURAS</th>
                          <th scope="col">SOPORTE DE MANGUERAS</th>
                          <th scope="col">SOPORTE PELÍCULAS EMPAQUE</th>
                          <th scope="col">SOPORTE</th>
                          <th scope="col">TANQUE DE DESINFECCIÓN DE CANASTAS</th>
                          <th scope="col">TANQUE DE MAQUINA</th>
                          <th scope="col">TABLEROS TERMO 145</th>
                          <th scope="col">TABLEROS TERMO 105</th>
                          <th scope="col">TECHOS</th>
                          <th scope="col">TABLERO DE HORNOS</th>
                          <th scope="col">TERMOMETROS</th>
                          <th scope="col">TRITURADOR</th>
                          <th scope="col">PIEZAS DE TRITURADOR</th>
                          <th scope="col">UTENSILIOS DE ASEO</th>
                          <th scope="col">VARILLAS DE ARRASTRE</th>
                          <th scope="col">VARILLAS DE COLGADO</th>
                          <th scope="col">VESTIERES EMPAQUE</th>
                          <th scope="col">VESTIERES PRODUCCIÓN</th>
                          <th scope="col">VIDEO JET</th>
                          <th scope="col"></th>
                          <th scope="col"></th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
                <div class="tab-pane fade" id="sendDesinfeccion" role="tabpanel" aria-labelledby="sendControl-tab">
                  <button class="btn btn-light btn-sm mb-5 btnDesinfeccion" type="button" style="background-color:#008a0f; color:white" id="btnCargarDesinfeccion">CARGAR TABLA</button>
                  <table class="table table-light table-striped table-hover mb-4" style="display: block;overflow-x: auto;border-radius: 1em; text-align:center; border: 5px solid transparent; margin-top:-3%" id="tblDesinfeccion">
                    <thead style="vertical-align: revert;">
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">fecha Desinfeccion</th>
                        <th scope="col" style="min-width:150px">Areas</th>
                        <th scope="col">Desinfectante</th>
                        <th scope="col" style="min-width:200px">Observaciones</th>
                        <th scope="col">Concentracion</th>
                        <th scope="col">responsable Desinfeccion</th>
                        <th scope="col">Aprobó</th>
                      </tr>
                    </thead>
                  </table>
                </div>
              </div>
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
                      <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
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
  </form>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>
<script src="../JS/reloj.js"></script>
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-65.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-65.js?v=<?php echo time(); ?>"></script>
<script src="../JS/permisos-global.js"></script>
</html>

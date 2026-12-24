<?php 
// 1. CONEXIÓN (Corregida con la ruta relativa para evitar el Fatal Error)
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
    <title>CALIDADWEB - FOR-S-CCI-28</title>
    
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
<script>

    $(document).ready(function() {
        // Inicializar Select2 en los selectores de productos
        $('#tempDesPro1, #tempDesPro2, #tempDesPro3, #tempDesPro4, #tempDesPro5, #tempDesPro6, #tempDesPro7, #tempDesPro8, #tempDesPro9,#tempDesPro10,#tempDesPro11,#tempDesPro12,#tempDesPro13,#tempDesPro14,#tempDesPro15,#tempDesPro16,#tempDesPro17,#tempDesPro18,#tempDesPro19,#tempDesPro20').select2({
            placeholder: "Seleccionar Producto",
            allowClear: true,
            width: '100%'
        });
    });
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
  <form id="formTempDespa" method="POST" action="../../BACKEND/controller/FOR-S-CCI-28.php">
    <div class="card shadow-lg" style="background-color: rgb(255, 138, 55); color: white;">

      <div class="card-header border-bottom border-white mb-4">
        <h5 class="text-center mt-2 mb-0">
          <i class='bx bx-droplet'></i> FOR-S-CCI-28-CONTROL TEMPERATURA PRODUCTOS DESPACHADO
        </h5>
      </div>

      <div class="container-fluid">
        <div class="col-md-12">
          <div class="card">

            <div class="card-header">
              <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="formato-tab" data-bs-toggle="tab" href="#formato" role="tab" aria-controls="formato" aria-selected="true">
                    <i class='bx bx-edit'></i> FORMATO
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="tblTPD-tab" data-bs-toggle="tab" href="#tblTPD" role="tab" aria-controls="tblTPD" aria-selected="false">
                    <i class='bx bx-search'></i> CONSULTAR CONTROL
                  </a>
                </li>
              </ul>
            </div>

            <div class="card-body" style="background-color: rgb(255 138 55);">
              <div class="tab-content">
                <div class="tab-pane fade show active" id="formato" role="tabpanel" aria-labelledby="formato-tab">
                  <div class="row" style="display: flex; text-align:center; font-size:larger">
                    <div class="col-md-6">
                      <i class='bx bx-time'></i>
                      <label for="">HORA</label><br>
                      <input type="time" name="tpdHora" id="tpdHora" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-6">
                      <i class='bx bxs-thermometer'></i>
                      <label for="">TEMPERATURA AMBIENTE (ºC)</label><br>
                      <input type="number" name="tpdTempAmb" id="tpdTempAmb" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-6">
                      <label for="">DESTINO</label><br>
                      <input style="text-transform:uppercase;" type="text" name="tpdDestino" id="tpdDestino" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                      <label for="">PLACAS</label><br>
                      <input style="text-transform:uppercase;" type="text" name="tpdPlacas" id="tpdPlacas" class="form-control" required>
                    </div>
                  </div>
                  <div class="row" style="text-align: center; justify-content:center">
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro1" id="tempDesPro1">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote1" id="tpdLote1" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci1" id="tpdVenci1" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp1" id="tpdTemp1" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro2" id="tempDesPro2">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                            " - " .
                                          $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote2" id="tpdLote2" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci2" id="tpdVenci2" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp2" id="tpdTemp2" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro3" id="tempDesPro3">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                          " - " .
                                        $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote3" id="tpdLote3" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci3" id="tpdVenci3" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp3" id="tpdTemp3" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro4" id="tempDesPro4">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote4" id="tpdLote4" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci4" id="tpdVenci4" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp4" id="tpdTemp4" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro5" id="tempDesPro5">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                      " - " .
                                    $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote5" id="tpdLote5" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci5" id="tpdVenci5" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp5" id="tpdTemp5" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro6" id="tempDesPro6">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote6" id="tpdLote6" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci6" id="tpdVenci6" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp6" id="tpdTemp6" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro7" id="tempDesPro7">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                      " - " .
                                    $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote7" id="tpdLote7" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci7" id="tpdVenci7" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp7" id="tpdTemp7" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro8" id="tempDesPro8">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                          " - " .
                                          $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote8" id="tpdLote8" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci8" id="tpdVenci8" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp8" id="tpdTemp8" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro9" id="tempDesPro9">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote9" id="tpdLote9" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci9" id="tpdVenci9" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp9" id="tpdTemp9" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro10" id="tempDesPro10">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                    $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote10" id="tpdLote10" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci10" id="tpdVenci10" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp10" id="tpdTemp10" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro11" id="tempDesPro11">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                      " - " .
                                        $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote11" id="tpdLote11" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci11" id="tpdVenci11" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp11" id="tpdTemp11" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro12" id="tempDesPro12">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                        $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote12" id="tpdLote12" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci12" id="tpdVenci12" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp12" id="tpdTemp12" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro13" id="tempDesPro13">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                      " - " .
                                    $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote13" id="tpdLote13" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci13" id="tpdVenci13" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp13" id="tpdTemp13" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro14" id="tempDesPro14">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                      " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote14" id="tpdLote14" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci14" id="tpdVenci14" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp14" id="tpdTemp14" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro15" id="tempDesPro15">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote15" id="tpdLote15" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci15" id="tpdVenci15" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp15" id="tpdTemp15" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro16" id="tempDesPro16">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                        " - " .
                                      $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote16" id="tpdLote16" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci16" id="tpdVenci16" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp16" id="tpdTemp16" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-3">
                      <label for="">PRODUCTO-ITEM</label><br>
                      <select class="form-select" name="tempDesPro17" id="tempDesPro17">
                        <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
                        <?php
                                $PRO = mysqli_query($conexion, "SELECT * FROM itemss");
                                while ($ITEM = mysqli_fetch_row($PRO)) { ?>
                        <option value="<?php echo $ITEM[1] .
                                    " - " .
                                    $ITEM[2]; ?>">
                          <?php echo $ITEM[1] .
                                          " - " .
                                        $ITEM[2]; ?>
                        </option>
                        <?php }
                                ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="">LOTE</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdLote17" id="tpdLote17" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">VENCIMIENTO</label><br>
                      <input style="text-transform:uppercase; padding:15px" type="text" name="tpdVenci17" id="tpdVenci17" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                      <label for="">Tº (ªC)</label><br>
                      <input type="number" name="tpdTemp17" id="tpdTemp17" step="0.0001" class="form-control" placeholder="" aria-describedby="helpId" required><br>
                    </div>
                    <div class="col-md-4">
                      <label for="">REALIZÓ</label><br>
                      <input style="text-transform:uppercase;" type="text" name="tpdRealizo" id="tpdRealizo" class="form-control" require>
                    </div>
                    <div class="col-md-4">
                      <label for="">OBSERVACIONES</label><br>
                      <textarea class="form-control" style="border-radius: 15px;" name="tpdObserv" id="tpdObserv" cols="55" rows="2"></textarea>
                    </div>
                    <div class="col-md-4">
                      <label for="">CORRECTIVOS</label><br>
                      <textarea class="form-control" style="border-radius: 15px;" name="tpdCorrect" id="tpdCorrect" cols="55" rows="2"></textarea>
                    </div>
                    <div class="col-md-4" style="margin-top:20px">
                      <label for="">APROBÓ</label><br>
                      <input style="text-transform:uppercase;" type="text" name="tpdAprobo" id="tpdAprobo" class="form-control" required>
                    </div>
                  </div>
                </div>
                <div class="tab-pane " id="tblTPD" role="tabpanel" aria-labelledby="tblTPD-tab">
                  <div class="container-fluid" style="font-size: small; display:contents">

                    <div class="c">
                      <button class="btn btn-light btn-sm mb-4 btnConTPD" type="button">CARGAR TABLA</button>
                        <div class="table-responsive" style="overflow-x: auto;">
                          <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;" id="tblConTPD">
                            <thead style="vertical-align: revert;">
                              <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="min-width:100px">Fecha</th>
                                <th scope="col">Hora</th>
                                <th scope="col">Temperatura Ambiente (ºC)</th>
                                <th scope="col">Destino</th>
                                <th scope="col">Placas</th>
                                <th scope="col" style="min-width:200px">Producto 1</th>
                                <th scope="col" style="min-width:100px">Lote 1</th>
                                <th scope="col">Vencimiento 1</th>
                                <th scope="col">Temperatura 1</th>
                                <th scope="col" style="min-width:200px">Producto 2</th>
                                <th scope="col">Lote 2</th>
                                <th scope="col">Vencimiento 2</th>
                                <th scope="col">Temperatura 2</th>
                                <th scope="col" style="min-width:200px">Producto 3</th>
                                <th scope="col" style="min-width:100px">Lote 3</th>
                                <th scope="col">Vencimiento 3</th>
                                <th scope="col">Temperatura 3</th>
                                <th scope="col" style="min-width:200px">Producto 4</th>
                                <th scope="col" style="min-width:100px">Lote 4</th>
                                <th scope="col">Vencimiento 4</th>
                                <th scope="col">Temperatura 4</th>
                                <th scope="col" style="min-width:200px">Producto 5</th>
                                <th scope="col" style="min-width:100px">Lote 5</th>
                                <th scope="col">Vencimiento 5</th>
                                <th scope="col">Temperatura 5</th>
                                <th scope="col" style="min-width:200px">Producto 6</th>
                                <th scope="col" style="min-width:100px">Lote 6</th>
                                <th scope="col">Vencimiento 6</th>
                                <th scope="col">Temperatura 6</th>
                                <th scope="col" style="min-width:200px">Producto 7</th>
                                <th scope="col" style="min-width:100px">Lote 7</th>
                                <th scope="col">Vencimiento 7</th>
                                <th scope="col">Temperatura 7</th>
                                <th scope="col" style="min-width:200px">Producto 8</th>
                                <th scope="col" style="min-width:100px">Lote 8</th>
                                <th scope="col">Vencimiento 8</th>
                                <th scope="col">Temperatura 8</th>
                                <th scope="col" style="min-width:200px">Producto 9</th>
                                <th scope="col" style="min-width:100px">Lote 9</th>
                                <th scope="col">Vencimiento 9</th>
                                <th scope="col">Temperatura 9</th>
                                <th scope="col" style="min-width:200px">Producto 10</th>
                                <th scope="col" style="min-width:100px">Lote 10</th>
                                <th scope="col">Vencimiento 10</th>
                                <th scope="col">Temperatura 10</th>
                                <th scope="col" style="min-width:200px">Producto 11</th>
                                <th scope="col">Lote 11</th>
                                <th scope="col">Vencimiento 11</th>
                                <th scope="col">Temperatura 11</th>
                                <th scope="col" style="min-width:200px">Producto 12</th>
                                <th scope="col" style="min-width:100px">Lote 12</th>
                                <th scope="col">Vencimiento 12</th>
                                <th scope="col">Temperatura 12</th>
                                <th scope="col" style="min-width:200px">Producto 13</th>
                                <th scope="col" style="min-width:100px">Lote 13</th>
                                <th scope="col">Vencimiento 13</th>
                                <th scope="col">Temperatura 13</th>
                                <th scope="col" style="min-width:200px">Producto 14</th>
                                <th scope="col" style="min-width:100px">Lote 14</th>
                                <th scope="col">Vencimiento 14</th>
                                <th scope="col">Temperatura 14</th>
                                <th scope="col" style="min-width:200px">Producto 15</th>
                                <th scope="col" style="min-width:100px">Lote 15</th>
                                <th scope="col">Vencimiento 15</th>
                                <th scope="col">Temperatura 15</th>
                                <th scope="col" style="min-width:200px">Producto 16</th>
                                <th scope="col" style="min-width:100px">Lote 16</th>
                                <th scope="col">Vencimiento 16</th>
                                <th scope="col">Temperatura 16</th>
                                <th scope="col" style="min-width:200px">Producto 17</th>
                                <th scope="col">Lote 17</th>
                                <th scope="col">Vencimiento 17</th>
                                <th scope="col">Temperatura 17</th>
                                <th scope="col">Realizó</th>
                                <th scope="col">Observaciones</th>
                                <th scope="col">Correctivos</th>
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
                      <button type="submit" name="formTempDespa" id="controlEnviar" class="btn btn-light btn-lg shadow">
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
<script src="../CONTROLTABLAS.JS/FOR-S-CCI-28.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-S-CCI-28.js"></script> 

<script src="../JS/permisos-global.js"></script>

</body>
</html>
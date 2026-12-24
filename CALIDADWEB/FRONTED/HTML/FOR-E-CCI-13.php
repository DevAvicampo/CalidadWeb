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
    <title>CALIDADWEB - CONTRA MUESTRA</title>
    <link rel="shortcut icon" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">

     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
   <script>
function cargarContramuestraPorID(id) {
  if (!id || id.trim() === "") {
    Swal.fire("Atención", "Debes ingresar un ID válido", "warning");
    return;
  }

  $.ajax({
    url: "../../BACKEND/controltablas/FOR-E-CCI-13.php",
    type: "POST",
    dataType: "json",
    data: { opcion: 66, id: id },
    success: function(data) {
      if (data && data.id) {
        // 1. Llenar los campos con la información recibida
        $("#horacontraMuestra").val(data.hora);
        $("#productocontraMuestra").val(data.producto);
        $("#lotecontraMuestra").val(data.lote);
        $("#produccioncontraMuestra").val(data.fecha_produ);
        $("#vencimientocontraMuestra").val(data.fecha_venci);
        $("#pesocontraMuestra").val(data.peso_inicial);
        $("#colorcontraMuestra").val(data.color);
        $("#olorcontraMuestra").val(data.olor);
        $("#empaquecontraMuestra").val(data.empaque);
        $("#aparienciacontraMuestra").val(data.apariencia);
        $("#temperacontraMuestra").val(data.temperatura);
        $("#diascontraMuestra").val(data.dias_almace);
        $("#finalcontraMuestra").val(data.peso_final);
        $("#accionescontraMuestra").val(data.acciones_correcti);
        $("#verificadocontraMuestra").val(data.veri_por);
        $("#aprobocontraMuestra").val(data.aprobado);

        // 2. 🔒 BLOQUEAR campos iniciales (de HORA hasta PESO INICIAL)
        $("#horacontraMuestra, #productocontraMuestra, #lotecontraMuestra, #produccioncontraMuestra, #vencimientocontraMuestra, #pesocontraMuestra").each(function() {
          if ($(this).is('select')) {
            $(this).prop("disabled", true); // Los select van con disabled
          } else {
            $(this).prop("readonly", true).prop("disabled", false); // Los input van con readonly
          }
        });

        // 3. 🔓 DESBLOQUEAR campos a completar (de COLOR hasta APROBO)
        $("#colorcontraMuestra, #olorcontraMuestra, #empaquecontraMuestra, #aparienciacontraMuestra, #temperacontraMuestra, #diascontraMuestra, #finalcontraMuestra, #accionescontraMuestra, #verificadocontraMuestra, #aprobocontraMuestra")
          .prop("disabled", false)
          .prop("readonly", false)
          .prop("required", true);

        Swal.fire("Listo", "Datos cargados correctamente. Por favor, completa los campos faltantes.", "success");
      } else {
        Swal.fire("Atención", "No se encontró un registro con ese ID", "warning");
      }
    },
    error: function(xhr) {
      console.error("Error AJAX:", xhr.responseText);
      Swal.fire("Error", "No se pudo cargar la información", "error");
    }
  });
}
$(document).ready(function() {
  // 🔒 BLOQUEAR campos de COLOR hasta APROBO al cargar la página
  $("#colorcontraMuestra, #olorcontraMuestra, #empaquecontraMuestra, #aparienciacontraMuestra, #temperacontraMuestra, #diascontraMuestra, #finalcontraMuestra, #accionescontraMuestra, #verificadocontraMuestra, #aprobocontraMuestra")
    .prop("disabled", true)
    .prop("required", false);
});
   </script>
   <script>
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
            min-height: 100vh; /* Para que el fondo cubra toda la pantalla */
          }
        /* Estilos personalizados */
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
        /* Ajuste para inputs grandes */
        .form-control-lg-custom {
            height: 50px;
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

            <form id="contraMuestraform" method="POST" action="../../BACKEND/controller/FOR-E-CCI-13.php">
                <div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">

                    <div class="card-header border-bottom border-white">
                      <h5 class="text-center mt-2 mb-0"> FOR_E_CCI_13 CONTROL CONTRAMUESTRA</h5>
                    </div>
                 <div class="container">
                    <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="formcontraMuestra-tab" data-bs-toggle="tab" href="#formcontraMuestra" role="tab" aria-controls="formcontraMuestra" aria-selected="true">
                                    FORMATO
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="sendcontraMuestra-tab" data-bs-toggle="tab" href="#sendcontraMuestra" role="tab" aria-controls="sendcontraMuestra" aria-selected="false">
                                    CONSULTAR CONTROL
                                </a>
                            </li>
                        </ul>
                        </div>
                     <div class="card-body" style="background-color: rgb(255 138 55);">
                        <div class="tab-content mt-3">

                            <div class="tab-pane fade show active" id="formcontraMuestra" role="tabpanel" aria-labelledby="formcontraMuestra-tab">

                                <div class="row text-center justify-content-center">

                                    <legend style="border-bottom: dotted;"></legend><br>

                                    <div class="col-md-4 mb-3">
                                        <i class='bx bx-time'></i>
                                        <label for="horacontraMuestra" class="form-label">HORA</label>
                                        <input type="time" name="horacontraMuestra" id="horacontraMuestra" class="form-control form-control-lg-custom" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <i class='bx bx-box'></i>
                                        <label for="productocontraMuestra" class="form-label">PRODUCTO</label>
                                        <select id="productocontraMuestra" name="productocontraMuestra" class="form-select form-control-lg-custom" required>
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="P/A">P/A</option>
                                            <option value="M/C">M/C</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <i class='bx bx-barcode-reader'></i>
                                        <label for="lotecontraMuestra" class="form-label">LOTE</label>
                                        <input type="text" id="lotecontraMuestra" name="lotecontraMuestra" class="form-control form-control-lg-custom" required>
                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <i class='bx bx-calendar'></i>
                                        <label for="produccioncontraMuestra" class="form-label">FECHA PRODUCCIÓN</label>
                                        <input type="date" name="produccioncontraMuestra" id="produccioncontraMuestra" class="form-control form-control-lg-custom" required>
                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <i class='bx bx-calendar'></i>
                                        <label for="vencimientocontraMuestra" class="form-label">FECHA VENCIMIENTO</label>
                                        <input type="date" name="vencimientocontraMuestra" id="vencimientocontraMuestra" class="form-control form-control-lg-custom" required>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <i class='bx bxs-component'></i>
                                        <label for="pesocontraMuestra" class="form-label">PESO INICIAL</label>
                                        <input type="number" step="any" id="pesocontraMuestra" name="pesocontraMuestra" class="form-control form-control-lg-custom" required>
                                    </div>

                                    <hr class="mb-4 mt-2" style="border-top: dotted 8px black; width: 100%;">

                                    <small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
                                        " ASPECTOS A EVALUAR "
                                    </small>

                                    <div class="col-12 mb-4 mt-3">
                                       <i class='bx bx-hash'></i>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <label for="idRegistro" class="me-2 mb-0 fw-bold">NUMERO DE REGISTRO:</label>
                                            <input type="number" id="idRegistro" name="idRegistro" class="form-control" style="height: 40px; width: 120px;">
                                            <button type="button" class="btn btn-light ms-2 shadow-sm" onclick="cargarContramuestraPorID($('#idRegistro').val())">
                                                <i class='bx bx-search'></i> Cargar
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-droplet'></i>
                                        <label for="colorcontraMuestra" class="form-label">COLOR</label>
                                        <select id="colorcontraMuestra" name="colorcontraMuestra" class="form-select form-control-lg-custom" onchange="cambiarColor(this)">
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-wind'></i>
                                        <label for="olorcontraMuestra" class="form-label">OLOR</label>
                                        <select id="olorcontraMuestra" name="olorcontraMuestra" class="form-select form-control-lg-custom" onchange="cambiarColor(this)">
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-box'></i>
                                        <label for="empaquecontraMuestra" class="form-label">EMPAQUE</label>
                                        <select id="empaquecontraMuestra" name="empaquecontraMuestra" class="form-select form-control-lg-custom" onchange="cambiarColor(this)">
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-box'></i>
                                        <label for="aparienciacontraMuestra" class="form-label">APARIENCIA</label>
                                        <select id="aparienciacontraMuestra" name="aparienciacontraMuestra" class="form-select form-control-lg-custom" onchange="cambiarColor(this)">
                                            <option value="" selected hidden>Seleccionar...</option>
                                            <option value="CUMPLE">CUMPLE</option>
                                            <option value="NO CUMPLE">NO CUMPLE</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-thermometer'></i>

                                        <label for="temperacontraMuestra" class="form-label">TEMPERATURA</label>
                                        <select id="temperacontraMuestra" name="temperacontraMuestra" class="form-select form-control-lg-custom">
                                            <option value="">Seleccione temperatura</option>
                                            <option value="10.0">10.0°C</option><option value="9.9">9.9°C</option><option value="9.8">9.8°C</option><option value="9.7">9.7°C</option><option value="9.6">9.6°C</option><option value="9.5">9.5°C</option><option value="9.4">9.4°C</option><option value="9.3">9.3°C</option><option value="9.2">9.2°C</option><option value="9.1">9.1°C</option><option value="9.0">9.0°C</option>
                                            <option value="8.9">8.9°C</option><option value="8.8">8.8°C</option><option value="8.7">8.7°C</option><option value="8.6">8.6°C</option><option value="8.5">8.5°C</option><option value="8.4">8.4°C</option><option value="8.3">8.3°C</option><option value="8.2">8.2°C</option><option value="8.1">8.1°C</option><option value="8.0">8.0°C</option>
                                            <option value="7.9">7.9°C</option><option value="7.8">7.8°C</option><option value="7.7">7.7°C</option><option value="7.6">7.6°C</option><option value="7.5">7.5°C</option><option value="7.4">7.4°C</option><option value="7.3">7.3°C</option><option value="7.2">7.2°C</option><option value="7.1">7.1°C</option><option value="7.0">7.0°C</option>
                                            <option value="6.9">6.9°C</option><option value="6.8">6.8°C</option><option value="6.7">6.7°C</option><option value="6.6">6.6°C</option><option value="6.5">6.5°C</option><option value="6.4">6.4°C</option><option value="6.3">6.3°C</option><option value="6.2">6.2°C</option><option value="6.1">6.1°C</option><option value="6.0">6.0°C</option>
                                            <option value="5.9">5.9°C</option><option value="5.8">5.8°C</option><option value="5.7">5.7°C</option><option value="5.6">5.6°C</option><option value="5.5">5.5°C</option><option value="5.4">5.4°C</option><option value="5.3">5.3°C</option><option value="5.2">5.2°C</option><option value="5.1">5.1°C</option><option value="5.0">5.0°C</option>
                                            <option value="4.9">4.9°C</option><option value="4.8">4.8°C</option><option value="4.7">4.7°C</option><option value="4.6">4.6°C</option><option value="4.5">4.5°C</option><option value="4.4">4.4°C</option><option value="4.3">4.3°C</option><option value="4.2">4.2°C</option><option value="4.1">4.1°C</option><option value="4.0">4.0°C</option>
                                            <option value="3.9">3.9°C</option><option value="3.8">3.8°C</option><option value="3.7">3.7°C</option><option value="3.6">3.6°C</option><option value="3.5">3.5°C</option><option value="3.4">3.4°C</option><option value="3.3">3.3°C</option><option value="3.2">3.2°C</option><option value="3.1">3.1°C</option><option value="3.0">3.0°C</option>
                                            <option value="2.9">2.9°C</option><option value="2.8">2.8°C</option><option value="2.7">2.7°C</option><option value="2.6">2.6°C</option><option value="2.5">2.5°C</option><option value="2.4">2.4°C</option><option value="2.3">2.3°C</option><option value="2.2">2.2°C</option><option value="2.1">2.1°C</option><option value="2.0">2.0°C</option>
                                            <option value="1.9">1.9°C</option><option value="1.8">1.8°C</option><option value="1.7">1.7°C</option><option value="1.6">1.6°C</option><option value="1.5">1.5°C</option><option value="1.4">1.4°C</option><option value="1.3">1.3°C</option><option value="1.2">1.2°C</option><option value="1.1">1.1°C</option><option value="1.0">1.0°C</option>
                                            <option value="0.9">0.9°C</option><option value="0.8">0.8°C</option><option value="0.7">0.7°C</option><option value="0.6">0.6°C</option><option value="0.5">0.5°C</option><option value="0.4">0.4°C</option><option value="0.3">0.3°C</option><option value="0.2">0.2°C</option><option value="0.1">0.1°C</option><option value="0.0">0.0°C</option>
                                            <option value="-0.1">-0.1°C</option><option value="-0.2">-0.2°C</option><option value="-0.3">-0.3°C</option><option value="-0.4">-0.4°C</option><option value="-0.5">-0.5°C</option><option value="-0.6">-0.6°C</option><option value="-0.7">-0.7°C</option><option value="-0.8">-0.8°C</option><option value="-0.9">-0.9°C</option><option value="-1.0">-1.0°C</option>
                                            <option value="-1.1">-1.1°C</option><option value="-1.2">-1.2°C</option><option value="-1.3">-1.3°C</option><option value="-1.4">-1.4°C</option><option value="-1.5">-1.5°C</option><option value="-1.6">-1.6°C</option><option value="-1.7">-1.7°C</option><option value="-1.8">-1.8°C</option><option value="-1.9">-1.9°C</option><option value="-2.0">-2.0°C</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-history'></i>
                                        <label for="diascontraMuestra" class="form-label">DÍAS ALMACENADOS</label>
                                        <input type="number" id="diascontraMuestra" name="diascontraMuestra" class="form-control form-control-lg-custom">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bxs-component'></i>
                                        <label for="finalcontraMuestra" class="form-label">PESO FINAL</label>
                                        <input type="number" step="any" id="finalcontraMuestra" name="finalcontraMuestra" class="form-control form-control-lg-custom">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-error-alt'></i>
                                        <label for="accionescontraMuestra" class="form-label">ACCIONES CORRECTIVAS</label>
                                        <input type="text" id="accionescontraMuestra" name="accionescontraMuestra" class="form-control form-control-lg-custom">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-user'></i>
                                        <label for="verificadocontraMuestra" class="form-label">VERIFICADO POR</label>
                                        <input type="text" id="verificadocontraMuestra" name="verificadocontraMuestra" class="form-control form-control-lg-custom" <>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <i class='bx bx-user'></i>
                                        <label for="aprobocontraMuestra" class="form-label">APROBO</label>
                                        <input type="text" id="aprobocontraMuestra" name="aprobocontraMuestra" class="form-control form-control-lg-custom" >
                                    </div>

                                </div>
                            </div>

                            <div class="tab-pane fade" id="sendcontraMuestra" role="tabpanel" aria-labelledby="sendcontraMuestra-tab">
                                <div class="text-center mb-3">
                                    <button class="btn btn-light btn-sm btncontrolMuestra" type="button" >
                                        <i class='bx bx-table'></i> CARGAR TABLA
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-light table-striped table-hover"
                                        style="border-radius:1em; text-align:center; border:5px solid transparent;"
                                        id="tblcontrolMuestra">
                                        <thead style="vertical-align:revert;">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col" style="min-width:100px">Fecha</th>
                                                <th scope="col" style="min-width:100px">Hora</th>
                                                <th scope="col" >Producto</th>
                                                <th scope="col" style="min-width:100px">Lote</th>
                                                <th scope="col" style="min-width:100px">Fecha de Producción</th>
                                                <th scope="col" style="min-width:100px">Fecha de Vencimiento</th>
                                                <th scope="col" style="min-width:100px">Peso Inicial</th>
                                                <th scope="col" style="min-width:100px">Color</th>
                                                <th scope="col" style="min-width:100px">Olor</th>
                                                <th scope="col" >Empaque</th>
                                                <th scope="col" >Apariencia</th>
                                                <th scope="col" style="min-width:100px">T°</th>
                                                <th scope="col" >Días Almacenados</th>
                                                <th scope="col" style="min-width:100px">Peso Final</th>
                                                <th scope="col" style="min-width:250px">Correctivas</th>
                                                <th scope="col" >Verificado Por</th>
                                                <th scope="col" >Aprobo</th>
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

                                    <button type="submit" name="contraMuestraform" id="contraMuestraform" class="btn btn-light btn-lg shadow-lg">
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
<script src="../CONTROLTABLAS.JS/FOR-E-CCI-13.js?v=<?php echo time(); ?>"></script>
<script src="../INPUTS/FOR-E-CCI-13.js?v=<?php echo time(); ?>"></script>

<script src="../JS/permisos-global.js"></script>


</html>

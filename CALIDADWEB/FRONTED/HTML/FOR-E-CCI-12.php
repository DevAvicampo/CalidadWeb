<?php
// 1. GESTIÓN DE SESIÓN PHP
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}
// El ID de usuario se toma de la sesión
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
// ⬇️⬇️⬇️ SISTEMA DE PERMISOS - AGREGAR ESTAS LÍNEAS ⬇️⬇️⬇️
$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
// ⬆️⬆️⬆️ FIN SISTEMA DE PERMISOS ⬆️⬆️⬆️
// Título y código del formato (Ajustar si tienes un código específico para Salmuera)
$form_code = "FOR-E-CCI-12 CONTROL PREPARACION SALMUERA";
?>
<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CALIDADWEB -<?php echo $form_code; ?></title>
	<link rel="shortcut icon" href="../CSS/style_main.css">
	<link rel="shortcut icon" href="../img/avic.jpeg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
 <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>

	<script>
		// Función auxiliar para el cambio de pestaña (mantenida de tu código)
		function pequeño() {
			// Lógica de ajuste si es necesaria
		}
	</script>
	<style>
		body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh; /* Para que el fondo cubra toda la pantalla */
          }
		/* Estilos personalizados para la consistencia visual */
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

		/* Estilo para los inputs grandes */
		.form-control-lg {
			height: 62px;
			font-size: 1.25rem;
		}

		/* Ajuste para que los selectores de temperatura se vean bien en tamaño grande */
		.form-select-lg {
			height: 62px;
			font-size: 1.25rem;
		}

		/* Color de fondo del card body, coincidiendo con la tarjeta anterior */
		.card-body-custom {
			background-color: rgb(255 138 55);
			color: white;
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


				<form id="formRetiroVehiculo" method="POST" action="../../BACKEND/controller/FOR-E-CCI-12.php">

					<div class="card shadow-lg" style="background-color: rgb(255 138 55); color: white;">

						<div class="card-header border-bottom border-white mb-3">
							<h5 class="text-center mt-2">FOR-E-CCI-12 CONTROL PREPARACION SALMUERA</h5>
						</div>
                 <div class="container">
                    <div class="col-md-12">
						<div class="card">
							 <div class="card-header">
							<ul class="nav nav-tabs card-header-tabs" role="tablist" id="bologna-list-salmuera">
								<li class="nav-item">
									<a class="nav-link active" id="cPreparacionSalmuera-tab" data-bs-toggle="tab" href="#cPreparacionSalmuera" role="tab" aria-controls="cPreparacionSalmuera" aria-selected="true" onclick="pequeño()">
										FORMATO
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="sendPreparacionSalmuera-tab" data-bs-toggle="tab" href="#sendPreparacionSalmuera" role="tab" aria-controls="sendPreparacionSalmuera" aria-selected="false" onclick="pequeño()">
										CONSULTAR CONTROL
									</a>
								</li>
							</ul>
							 </div>
                        <div class="card-body" style="background-color: rgb(255 138 55);">
							<div class="tab-content mt-3">
								<div class="tab-pane fade show active" id="cPreparacionSalmuera" role="tabpanel" aria-labelledby="cPreparacionSalmuera-tab">
									<div class="row text-center justify-content-center" style="font-size:larger;">
										<small class="card-title mb-3" style="text-shadow: 5px 5px 10px black; font-size:25px;">
											" REGISTRO DE PREPARACIÓN DE SALMUERA "
										</small>
										<hr class="mb-4" style="border-top: dotted 8px black;">

										<div class="col-md-4 mb-3">
											<i class='bx bx-time'></i>
											<label for="horaSalmuera" class="form-label">HORA</label><br>
											<input type="time" name="horaSalmuera" id="horaSalmuera" class="form-control" required style="text-transform:uppercase;">
										</div>
										<div class="col-md-4 mb-3">
											<i class='bx bx-barcode-reader'></i>
											<label for="loteSalmuera" class="form-label">Lote Salmuera</label><br>
											<input type="text" class="form-control" name="loteSalmuera" id="loteSalmuera" required>
										</div>
										<div class="col-md-4 mb-3">
											<label for="kgSalmuera" class="form-label">Kg Salmuera</label><br>
											<input type="number" class="form-control" name="kgSalmuera" id="kgSalmuera" step="0.01" required>
										</div>

										<hr class="mt-3 mb-4" style="border-top: dotted 8px black;">

										<div class="col-md-4 mb-3 mt-5">
											<label for="litrosSalmuera" class="form-label">Litros Agua/Hielo</label><br>
											<input type="number" class="form-control" name="litrosSalmuera" id="litrosSalmuera" required>
										</div>
										<div class="col-md-4 mt-4" >

											<label for="">Temp Salmuera - (4°C a -2°C)</label><br>

											<select class="form-select" name="tempSalmuera" id="tempSalmuera">
												<option value="">Seleccione temperatura</option>
												<option value="4.0">4.0°C</option>
												<option value="3.9">3.9°C</option>
												<option value="3.8">3.8°C</option>
												<option value="3.7">3.7°C</option>
												<option value="3.6">3.6°C</option>
												<option value="3.5">3.5°C</option>
												<option value="3.4">3.4°C</option>
												<option value="3.3">3.3°C</option>
												<option value="3.2">3.2°C</option>
												<option value="3.1">3.1°C</option>
												<option value="3.0">3.0°C</option>
												<option value="2.9">2.9°C</option>
												<option value="2.8">2.8°C</option>
												<option value="2.7">2.7°C</option>
												<option value="2.6">2.6°C</option>
												<option value="2.5">2.5°C</option>
												<option value="2.4">2.4°C</option>
												<option value="2.3">2.3°C</option>
												<option value="2.2">2.2°C</option>
												<option value="2.1">2.1°C</option>
												<option value="2.0">2.0°C</option>
												<option value="1.9">1.9°C</option>
												<option value="1.8">1.8°C</option>
												<option value="1.7">1.7°C</option>
												<option value="1.6">1.6°C</option>
												<option value="1.5">1.5°C</option>
												<option value="1.4">1.4°C</option>
												<option value="1.3">1.3°C</option>
												<option value="1.2">1.2°C</option>
												<option value="1.1">1.1°C</option>
												<option value="1.0">1.0°C</option>
												<option value="0.9">0.9°C</option>
												<option value="0.8">0.8°C</option>
												<option value="0.7">0.7°C</option>
												<option value="0.6">0.6°C</option>
												<option value="0.5">0.5°C</option>
												<option value="0.4">0.4°C</option>
												<option value="0.3">0.3°C</option>
												<option value="0.2">0.2°C</option>
												<option value="0.1">0.1°C</option>
												<option value="0.0">0.0°C</option>
												<option value="-0.1">-0.1°C</option>
												<option value="-0.2">-0.2°C</option>
												<option value="-0.3">-0.3°C</option>
												<option value="-0.4">-0.4°C</option>
												<option value="-0.5">-0.5°C</option>
												<option value="-0.6">-0.6°C</option>
												<option value="-0.7">-0.7°C</option>
												<option value="-0.8">-0.8°C</option>
												<option value="-0.9">-0.9°C</option>
												<option value="-1.0">-1.0°C</option>
												<option value="-1.1">-1.1°C</option>
												<option value="-1.2">-1.2°C</option>
												<option value="-1.3">-1.3°C</option>
												<option value="-1.4">-1.4°C</option>
												<option value="-1.5">-1.5°C</option>
												<option value="-1.6">-1.6°C</option>
												<option value="-1.7">-1.7°C</option>
												<option value="-1.8">-1.8°C</option>
												<option value="-1.9">-1.9°C</option>
												<option value="-2.0">-2.0°C</option>
											</select>
										</div>
										<div class="col-md-4 mb-3 mt-5">
											<i class='bx bx-spreadsheet'></i>
											<label for="ObsSalmuera" class="form-label">Observaciones</label><br>
											<input type="text" name="ObsSalmuera" id="ObsSalmuera" class="form-control form-control-lg" aria-describedby="helpId">
										</div>

										<hr class="mt-3 mb-4" style="border-top: dotted 8px black;">

										<div class="col-md-6 mb-3">
											<i class='bx bx-user'></i>
											<label for="responsableSalmuera" class="form-label">RESPONSABLE</label><br>
											<input type="text" class="form-control form-control-lg" name="responsableSalmuera" id="responsableSalmuera" required>
										</div>
										<div class="col-md-6 mb-3">
											<i class='bx bx-user'></i>
											<label for="aproboSalmuera" class="form-label">APROBÓ</label><br>
											<input type="text" name="aproboSalmuera" id="aproboSalmuera" class="form-control form-control-lg" placeholder="" aria-describedby="helpId" required>
										</div>
									</div>
								</div>

								<div class="tab-pane fade" id="sendPreparacionSalmuera" role="tabpanel" aria-labelledby="sendPreparacionSalmuera-tab">
									<div class="text-center mb-3">
										<button class="btn btn-light btn-sm btnPreparacionSalmuera" type="button">
											<i class='bx bx-table'></i> CARGAR TABLA
										</button>
									</div>
									<div class="table-responsive" style="overflow-x: auto;">
                                        <table class="table table-light table-striped table-hover" style="border-radius: 1em; text-align:center; border: 5px solid transparent; width: 100%;"
											id="tblPreparacionSalmuera">
											<thead style="vertical-align:revert;">
												<tr>
													<th scope="col" style="min-width:50px">#</th>
													<th scope="col" style="min-width:100px">Fecha</th>
													<th scope="col" style="min-width:100px">Hora</th>
													<th scope="col" >Lote Salmuera</th>
													<th scope="col" >Kg Salmuera</th>
													<th scope="col" >Litros Agua/Hielo</th>
													<th scope="col" >Temp Salmuera</th>
													<th scope="col" style="min-width:200px">Observaciones</th>
													<th scope="col" >Responsable</th>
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
										<button type="submit" name="formPreparacionSalmuera" id="controlEnviarSalmuera" class="btn btn-light btn-lg shadow-lg">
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

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
	<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/datatables.min.js"></script>

	<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/jszip-2.5.0/dt-1.11.5/b-2.2.2/b-colvis-2.2.2/b-html5-2.2.2/b-print-2.2.2/r-2.2.9/sb-1.3.2/sp-2.0.0/datatables.min.js"></script>


	<script src="../JS/reloj.js"></script>
	<script src="../CONTROLTABLAS.JS/FOR-E-CCI-12.js?v=<?php echo time(); ?>"></script>
	<script src="../INPUTS/FOR-E-CCI-12.js"></script>

<script src="../JS/permisos-global.js"></script>


</body>

</html>

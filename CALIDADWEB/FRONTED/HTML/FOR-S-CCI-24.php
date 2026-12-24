<?php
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
    <title>CALIDADWEB - FOR-s-CCI-24</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.11.5/datatables.min.css"/>
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
          <script>
            const esUsuarioAdmin = <?php echo ($es_admin === true) ? 'true' : 'false'; ?>;
            const usuarioActualNombre = "<?php echo htmlspecialchars($usuario_actual); ?>";
        </script>
    <style>
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-custom {
            background-color: rgb(255, 138, 55);
            color: white;
            border-radius: 15px;
            border: none;
        }
        .section-white {
            background-color: white;
            color: #333;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
     
        .reloj-container {
            border: 2px solid white;
            border-radius: 10px;
            padding: 10px;
        }
 
        /* --- ESTILO MEJORADO DE LA TABLA --- */
        .table-julian {
            font-size: 0.82rem; 
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-julian thead {
            background-color: #ff8a37;
            color: white;
            text-transform: uppercase;
        }

        /* Columna de números de día (la primera) */
        .table-julian tbody td:first-child {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #ff8a37;
            border-right: 2px solid #dee2e6;
        }

        /* Filas intercaladas: Blanco y Naranja Suave */
        .table-julian tbody tr:nth-child(odd) {
            background-color: #ffffff; /* Blanco */
        }

        .table-julian tbody tr:nth-child(even) {
            background-color: #fff4e6; /* Naranja muy suave */
        }

        /* Efecto al pasar el mouse para no perderse */
        .table-julian tbody tr:hover {
            background-color: #ffe0b2 !important;
            transition: 0.2s;
        }

        .table-julian td, .table-julian th {
            padding: 6px 2px !important;
            border: 1px solid #eee;
            vertical-align: middle;
        }

        .nav-tabs .nav-link.active {
            background-color: #ff8a37 !important;
            color: white !important;
            border: none;
        }
    </style>
    <style>
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, #f8ae26 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-custom {
            background-color: rgb(255, 138, 55);
            color: white;
            border-radius: 15px;
            border: none;
        }
        .section-white {
            background-color: white;
            color: #333;
            border-radius: 12px;
            padding: 25px; /* Más espacio interno */
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
     
        .reloj-container {
            border: 2px solid white;
            border-radius: 10px;
            padding: 10px;
        }
 
        /* --- TABLA CON NÚMEROS MÁS GRANDES --- */
        .table-julian {
            font-size: 1.15rem; /* Aumentado de 0.82 a 1.15 */
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-julian thead th {
            background-color: #ff8a37;
            color: white;
            text-transform: uppercase;
            font-size: 1rem;
            padding: 12px 5px !important; /* Más alto el encabezado */
        }

        /* Columna de números de día (la primera) */
        .table-julian tbody td:first-child {
            background-color: #f8f9fa;
            font-weight: 800; /* Más gruesa */
            color: #ff8a37;
            border-right: 2px solid #dee2e6;
            font-size: 1.2rem;
        }

        /* Filas intercaladas: Blanco y Naranja Suave */
        .table-julian tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .table-julian tbody tr:nth-child(even) {
            background-color: #fff4e6;
        }

        /* Efecto al pasar el mouse */
        .table-julian tbody tr:hover {
            background-color: #ffe0b2 !important;
        }

        /* Celda individual */
        .table-julian td {
            padding: 10px 4px !important; /* Más espacio para que el número respire */
            border: 1px solid #eee;
            vertical-align: middle;
            font-weight: 500; /* Números un poco más gruesos */
            letter-spacing: 1px; /* Espacio entre dígitos (0 0 1) */
        }

        .nav-tabs .nav-link.active {
            background-color: #ff8a37 !important;
            color: white !important;
            border: none;
        }

        /* Badge de versión más grande */
        .badge-version {
            font-size: 0.9rem;
            padding: 8px 15px;
        }
    </style>
</head>

<body>

<div class="container-fluid mt-4 mb-5"> 
    <form id="formEmpaque" method="POST" action="../../BACKEND/controller/FOR-E-CTR-122.php">
        <div class="card card-custom shadow-lg">
            
            <div class="card-header border-bottom border-white p-3">
                <h4 class="text-center mb-0">
                    <i class='bx bx-calendar-event'></i> FOR-S-CCI-24 CALENDARIO JULIANO 
                </h4>
            </div>

            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-12"> 
                        <div class="section-white">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class='bx bx-table'></i> Calendario Juliano para trazabilidad de lote 
                                <span class="badge bg-warning text-dark float-end">V:6 | 7-NOV-2024</span>
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-julian text-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>DÍA</th>
                                            <?php 
                                            $meses = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
                                            foreach($meses as $m) echo "<th>$m</th>";
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody id="cuerpoTablaJuliana">
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer border-top border-white p-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="reloj-container">
                            <span id="tiempo" class="d-block h3 mb-1">00:00:00</span>
                            <p id="fecha" class="mb-2">Cargando fecha...</p>
                            <p class="mb-0">
                                <i class='bx bx-user-circle'></i> Usuario: <strong><?php echo $iduser; ?></strong>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                         <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-light btn-lg" onclick="window.location.href='../mainJefe.php';">
                                    <i class='bx bx-x'></i> REGRESAR AL MENÚ
                                </button>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="../JS/permisos-global.js"></script>


<script>
    function generarTablaReferencia() {
        const cuerpo = document.getElementById('cuerpoTablaJuliana');
        const diasPorMes = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        
        const year = new Date().getFullYear();
        // Ajuste año bisiesto
        if ((year % 4 == 0 && year % 100 != 0) || year % 400 == 0) diasPorMes[1] = 29;

        let contenidoHtml = "";
        for (let d = 1; d <= 31; d++) {
            let fila = `<tr><td>${d}</td>`; // Primera celda (Día)
            let acumulado = 0;
            
            for (let m = 0; m < 12; m++) {
                if (d <= diasPorMes[m]) {
                    let valorJuliano = acumulado + d;
                    // Aplicamos padStart para que siempre tenga 3 dígitos (ej: 001, 015)
                    fila += `<td>${valorJuliano.toString().padStart(3, '0')}</td>`;
                } else {
                    fila += `<td class="text-muted" style="opacity: 0.3">-</td>`;
                }
                acumulado += diasPorMes[m];
            }
            fila += `</tr>`;
            contenidoHtml += fila;
        }
        cuerpo.innerHTML = contenidoHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        generarTablaReferencia();
    });
</script>

<script src="../JS/reloj.js"></script>
</body>
</html>
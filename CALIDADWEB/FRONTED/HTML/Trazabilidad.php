<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$iduser = isset($_SESSION["iduser"]) ? htmlspecialchars($_SESSION["iduser"]) : 'No Ingresado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRAZABILIDAD Y VIDA ÚTIL - AVICAMPO</title>
    
    <link rel="stylesheet" href="../CSS/style_main.css">
    <link rel="shortcut icon" href="../img/avic.jpeg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --brand-orange: #ff8a37;
            --brand-yellow: #f8ae26;
            --dark-text: #333;
        }
        body {
            background: linear-gradient(135deg, #ffcf4d 0%, var(--brand-yellow) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 0;
        }
        .main-card {
            background-color: var(--brand-orange);
            color: white;
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }
        .content-container {
            background-color: white;
            color: var(--dark-text);
            border-radius: 15px;
            padding: 25px; /* Más espacio interno */
        }
        /* Estilos de Tablas */
        .table-custom { 
            font-size: 0.85rem; /* Un poco más grande para legibilidad */
            border: 1px solid #000; 
            width: 100%;
        }
        .table-custom thead th {
            background-color: var(--brand-yellow) !important;
            color: black !important;
            border: 1px solid #000;
            text-transform: uppercase;
            padding: 10px !important;
        }
        .table-custom td { 
            border: 1px solid #000; 
            padding: 8px !important; 
        }
        .table-section-title {
            background-color: #eee !important;
            font-weight: bold;
            text-align: center;
            color: #000;
            text-transform: uppercase;
        }
        
        /* Colores de Corbatas */
        .bg-blanco { background-color: #ffffff; color: #000; }
        .bg-azul { background-color: #0070c0; color: white; }
        .bg-beige { background-color: #f5f5dc; color: #000; }
        .bg-naranja { background-color: #ed7d31; color: white; }
        .bg-amarillo { background-color: #ffff00; color: #000; }
        .bg-verde { background-color: #00b050; color: white; }
        .bg-morado { background-color: #7030a0; color: white; }
        .bg-rojo { background-color: #ff0000; color: white; }

        /* Esquema Lote */
        .lote-container { 
            border: 2px solid var(--brand-yellow); 
            border-radius: 10px; 
            margin-bottom: 20px;
        }
        .lote-header { 
            background: var(--brand-yellow); 
            font-weight: bold; 
            padding: 8px; 
            color: black; 
            text-transform: uppercase;
        }
        .lote-item { border: 1px solid #ccc; padding: 5px; font-size: 0.75rem; background: #fff; }

        /* Ajuste de imágenes laterales */
        .logo-stack {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 25px;
            margin-top: 30px;
        }
        .logo-stack img {
            max-width: 80%;
            height: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .logo-stack img:hover {
            transform: scale(1.05);
        }

        .reloj-container {
            border: 2px solid white;
            border-radius: 10px;
            padding: 15px;
            background: rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <form id="formEmpaque" method="POST" action="../../BACKEND/controller/FOR-E-CTR-122.php">
        <div class="card main-card shadow-lg mx-auto" style="max-width: 1400px;">
            
            <div class="card-header border-bottom border-white py-3 text-center">
                <h2 class="mb-0 fw-bold">TRAZABILIDAD Y VIDA ÚTIL</h2>
            </div>

            <div class="card-body p-3">
                <div class="content-container shadow-sm">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="table-responsive">
                                <table class="table table-sm table-custom align-middle text-center">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle">PRODUCTO</th>
                                            <th colspan="2">CONSERVACIÓN</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 20%;">REFRIGERADO</th>
                                            <th style="width: 20%;">CONGELADO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td colspan="3" class="table-section-title">LINEA DE POLLO</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO BLANCO SIN MARINAR</td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO BLANCO MARINADO SIN VISCERA</td><td>12 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE POLLO SIN MARINAR</td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE POLLO MARINADAS</td><td>10 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO CAMPESINO MARINADO </td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO CAMPESINO SIN MARINAR </td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE DE POLLO MARINADO </td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE DE POLLO  SIN MARINAR </td><td>12 DIAS</td><td>11 MESES</td></tr>
                                        <tr><td class="text-start ps-3">VISCERAS  DE POLLO</td><td>10 DIAS</td><td>1O MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE POLLO DE SEGUNDA </td><td>8 DIAS</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PIEL DE POLLO </td><td>8 DIAS</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">HUESO DE POLLO  </td><td>8 DIAS</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PECHUGA SIN PIEL FRISBY </td><td>10 DIAS</td><td>---------</td></tr>

                                        <tr><td colspan="3" class="table-section-title">LINEA DE PRODUCTOS ESPECIALES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO ADOBADO</td><td>12 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO ENTERO ALIÑO </td><td>------</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE POLLO ADOBADAS </td><td>12 DIAS</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">POLLO DESPRESADO FRISBY</td><td>9 DIAS</td><td>60 DIAS</td></tr>
                                        <tr><td class="text-start ps-3">PINCHOS</td><td>----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">ALAS BBQ</td><td>----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">MEDALLONES DE PECHUGA FINAS HIERBAS</td><td>----</td><td>6 MESES</td></tr>
                                        <tr><td class="text-start ps-3">MEDALLONES DE PECHUGAMEDITERRANEA</td><td>----</td><td>6 MESES</td></tr>

                                        <tr><td colspan="3" class="table-section-title">LINEA DE PAVO</td></tr>
                                        <tr><td class="text-start ps-3">PAVO ENTERO SIN MARINAR</td><td>16 DIAS</td><td>15 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PAVO ENTERO MARINADO SIN VISCERA</td><td>-----</td><td>15 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PAVO ENTERO MARINADO CON VISCERA TERMOENCOGIDO</td><td>-----</td><td>19 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PAVO ENTERO CON VISCERA A GRANEL</td><td>-----</td><td>15 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PECHUGA DE PAVO MARINADO</td><td>-----</td><td>15 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE PAVO SIN MARINAR </td><td>16 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE PAVO MARINADAS </td><td>-----</td><td>15 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PECHUGA LISTA PARA HORNEAR</td><td>-----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PAVO LISTO PARA HORNEAR</td><td>-----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE DE PAVO MARINADO</td><td>16 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE DE PAVO SIN MARINAR </td><td>16 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE PAVO REF. EN BOLSA  </td><td>17 DIAS</td><td>-----</td></tr>
                                        <tr><td class="text-start ps-3">PRESAS DE PAVO SIN MARINAR SKIN - MAP </td><td>24 DIAS</td><td>-----</td></tr>
                                        <tr><td class="text-start ps-3">CARNE MOLIDA SIN MARINAR - MAP  </td><td>16 DIAS</td><td>-----</td></tr>
                                        <tr><td class="text-start ps-3">CARNE BLANCA MIXTA  </td><td>------</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE DE PECHUGA ZENU  </td><td> 18 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">FILETE CONTRAMUSLO ZENÚ  </td><td>18 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">CARNE OSCURA MOLIDA ZENÚ  </td><td>------</td><td>8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">CARNE BLANCA MOLIDA ZENÚ  </td><td>------</td><td>8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">CARNE OSCURA MOLIDA  </td><td>------</td><td>8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">CARNE BLANCA CHARQUEADA MIX  </td><td>------</td><td>10 MESES</td></tr>
                                        <tr><td class="text-start ps-3">BAADER DE PECHUGA Y CONTRAMUSLO  </td><td>16 DIAS</td><td>8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">VISCERAS DE PAVO </td><td>10 DIAS</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">VISCERA MIXTA DE PAVO </td><td>----</td><td>19 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PATA DE PAVO  </td><td>----</td><td> 8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PASTA DE PAVO </td><td>----</td><td>8  MESES</td></tr>
                                        <tr><td class="text-start ps-3">CARCASA / COSTILLAR DE PAVO  </td><td>10 DIAS</td><td>10  MESES</td></tr>
                                        <tr><td class="text-start ps-3">PIEL PAVO </td><td>-----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">TRITURADO / HUESO BLANCO DE PAVO  </td><td>-----</td><td>8 MESES</td></tr>
                                        <tr><td class="text-start ps-3">HAMBURGUESA DE PAVO</td><td>-----</td><td>12  MESES</td></tr>
                                        <tr><td class="text-start ps-3">ALA TROZADA DE PAVO BBQ  </td><td>-----</td><td>12  MESES</td></tr>
                                        <tr><td class="text-start ps-3">ALA TROZADA DE PAVO PICANTE  </td><td>-----</td><td>12 MESES</td></tr>
                                        <tr><td class="text-start ps-3">PINCHO DE PAVO</td><td>-----</td><td>12  MESES</td></tr>
                                        <tr><td class="text-start ps-3">CHURRASCO DE PAVO  </td><td>-----</td><td>12  MESES</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <h6 class="text-center fw-bold bg-warning p-2 mb-2 border border-dark text-dark">CÓDIGO DE COLORES (CORBATAS)</h6>
                            
                            <table class="table-custom mb-4 text-center fw-bold">
                                <thead>
                                    <tr>
                                        <th colspan="2">REFRIGERADO (DÍA)</th>
                                        <th colspan="2">CONGELADO (MES)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  <table border="1" style="border-collapse: collapse; text-align: center; width: 100%;">
                                        <thead>
                                            <tr style="background-color: #f2f2f2;">
                                                <th>Día</th>
                                                <th>Color Día</th>
                                                <th>Mes</th>
                                                <th>Color Mes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>LUNES</td>
                                                <td class="bg-blanco">BLANCO</td>
                                                <td>ENERO</td>
                                                <td class="bg-azul">AZUL</td>
                                            </tr>
                                            <tr>
                                                <td>MARTES</td>
                                                <td class="bg-azul">AZUL</td>
                                                <td>FEBRERO</td>
                                                <td class="bg-azul"></td>
                                            </tr>
                                            <tr>
                                                <td>MIÉRCOLES</td>
                                                <td class="bg-beige">BEIGE</td>
                                                <td>MARZO</td>
                                                <td class="bg-azul"></td>
                                            </tr>
                                            <tr>
                                                <td>JUEVES</td>
                                                <td class="bg-naranja">NARANJA</td>
                                                <td>ABRIL</td>
                                                <td class="bg-amarillo">AMARILLO</td>
                                            </tr>
                                            <tr>
                                                <td>VIERNES</td>
                                                <td class="bg-amarillo">AMARILLO</td>
                                                <td>MAYO</td>
                                                <td class="bg-amarillo"></td>
                                            </tr>
                                            <tr>
                                                <td>SÁBADO</td>
                                                <td class="bg-verde">VERDE</td>
                                                <td>JUNIO</td>
                                                <td class="bg-amarillo"></td>
                                            </tr>
                                            <tr>
                                                <td>DOMINGO</td>
                                                <td class="bg-morado">MORADO</td>
                                                <td>JULIO</td>
                                                <td class="bg-rojo">ROJO</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>AGOSTO</td>
                                                <td class="bg-rojo"></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>SEPTIEMBRE</td>
                                                <td class="bg-rojo"></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>OCTUBRE</td>
                                                <td class="bg-verde">VERDE</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>NOVIEMBRE</td>
                                                <td class="bg-verde"></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td>DICIEMBRE</td>
                                                <td class="bg-verde"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </tbody>
                            </table>

                            <div class="lote-container text-center shadow-sm">
                                <div class="lote-header">LOTE</div>
                                <div class="p-3">
                                    <span class="h3 fw-bold d-block text-dark mb-2">P - 25 - 220</span>
                                    <div class="row g-1 justify-content-center">
                                        <div class="col-4 lote-item text-dark fw-bold">UBICACIÓN</div>
                                        <div class="col-4 lote-item text-dark fw-bold">AÑO</div>
                                        <div class="col-4 lote-item text-dark fw-bold">DÍA JULIANO</div>
                                    </div>
                                </div>
                            </div>

                            <div class="border border-dark p-3 text-dark mb-3" style="border-radius:10px; background: #f9f9f9;">
                               <div class="row mb-2 align-items-center">
                                    <div class="col-5">
                                        <strong>FECHA BENEFICIO (FB)</strong>
                                    </div>
                                    <div class="col-7">
                                        <input type="text"  class="form-control form-control-sm border-dark text-center"  value="08-AGOSTO-2025"    style="font-size: 0.8rem; font-weight: bold;"readonly> 
      
      
    

                                        <small class="d-block text-center text-muted" style="font-size: 0.7rem;">DIA - MES - AÑO</small>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center">
                                    <div class="col-5">
                                        <strong>FECHA DE EMPAQUE (FE)</strong>
                                    </div>
                                    <div class="col-7">
                                        <input type="text"  class="form-control form-control-sm border-dark text-center" value="08-AGOSTO-2025"style="font-size: 0.8rem; font-weight: bold;" readonly>
   
 
      

                                        <small class="d-block text-center text-muted" style="font-size: 0.7rem;">DIA - MES - AÑO</small>
                                    </div>
                                </div>

                                <div class="bg-warning text-center fw-bold border border-dark mb-3 py-1">VENCIMIENTO</div>
                                <div class="row mb-2">
                                    <div class="col-5 small fw-bold">REFRIGERADO</div>
                                    <div class="col-7"><input type="text"  class="form-control form-control-sm border-dark text-center" placeholder="DIA-MES-AÑO" readonly></div>
                                </div>
                                <div class="row">
                                    <div class="col-5 small fw-bold">CONGELADO</div>
                                    <div class="col-7"><input type="text"  class="form-control form-control-sm border-dark text-center" placeholder="DIA-MES-AÑO" readonly></div>
                                </div>
                            </div>

                            <div class="logo-stack text-center mt-5">
                                <img src="../img/avic.jpeg" alt="Avicampo Logo" 
                                    style="max-height: 150px; width: auto; display: block; margin: 0 auto;">
                                
                                <img src="../imagenes/PAVOS.png" alt="Pavos Logo" 
                                    class="mt-3" 
                                    style="max-height: 180px; width: auto; display: block; margin: 0 auto;">
                                
                                <p class="h4 fw-bold text-dark mt-3">¡Para todos los días!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer border-top border-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="reloj-container">
                            <span id="tiempo" class="d-block h2 mb-1 fw-bold text-white">00:00:00</span>
                            <p id="fecha" class="mb-2 text-white-50">Cargando fecha...</p>
                            <p class="mb-0 user-info text-white">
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
    </form>
</div>

<script src="../JS/reloj.js"></script> 
</body>
</html>
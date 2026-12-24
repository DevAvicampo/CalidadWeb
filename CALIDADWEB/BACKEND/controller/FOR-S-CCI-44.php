<?php 
// 1. ELIMINA CUALQUIER ESPACIO O SALTO DE LÍNEA ANTES DE ESTA LÍNEA
// 2. Asegúrate de que session_start() se llama aquí o en un archivo incluido.
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
// ... el resto de tu código de includes y errores ...

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();


// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["formTemperaturaLiberacion"])) {
  // file_put_contents('debug.txt', "Formulario recibido: \n" . print_r($_POST, true), FILE_APPEND);
  $hora = $_POST["liberacionHora"];
  $tunel = $_POST["controlTunel"];
  $loteLiberacion = $_POST["loteLiberacion"];
  $productoLiberacion = $_POST["productoControlLiberacion"];
  $fechaVencimientoLiberacion = $_POST["liberacionFechaVencimiento"];
  $temperaturaLiberacion = $_POST["controlTempLiberacion"];
  $temperaturaTunel = $_POST["TempAmbienteTunel"];
  $loteLiberacion2 = $_POST["loteLiberacion2"];
  $productoLiberacion2 = $_POST["productoControlLiberacion2"];
  $fechaVencimientoLiberacion2 = $_POST["liberacionFechaVencimiento2"];
  $temperaturaLiberacion2 = $_POST["controlTempLiberacion2"];
  $observacionLiberacion = $_POST["liberacionTempObservaciones"];
  $responsable2 = $_POST["liberacionResponsable"];
  $aprobo = $_POST["liberacionAprobo"];

  $consult = "INSERT INTO `control_temperatura_liberacion`
                (`fecha`,`hora`, `tunel`, `lote`, `producto`, `fechaVencimiento`,
                 `temperaturaProducto`, `lote2`, `producto2`, `fechaVencimiento2`, `temperaturaProducto2`,  `temperaturaTunel`, `Observacion`, `responsable`,`aprobo`)
                VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $Empaque = $bdc->prepare($consult);
  $Empaque->execute([
    $hora,
    $tunel,
    $loteLiberacion,
    $productoLiberacion,
    $fechaVencimientoLiberacion,
    $temperaturaLiberacion,
    $loteLiberacion2,
    $productoLiberacion2,
    $fechaVencimientoLiberacion2,
    $temperaturaLiberacion2,
    $temperaturaTunel,
    $observacionLiberacion,
    $responsable2,
    $aprobo,
  ]);

  if ($Empaque->rowCount()) {
    $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
    // file_put_contents('debug.txt', "Insert exitoso\n", FILE_APPEND);
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
    // file_put_contents('debug.txt', "Insert fallido\n", FILE_APPEND);
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-44.php');
  exit;
} else {
  //file_put_contents('debug.txt', "No se recibió formTemperaturaliberacion\n", FILE_APPEND);
}
?>
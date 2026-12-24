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

if (isset($_POST["forminspeccionCalidad"])) {
  $hora = $_POST["horaInspeccionCalidad"];
  $productoInspeccion = $_POST["productoInspeccionCalidad"];
  $areaProducto = $_POST["productoterminado"];
  $tipoAveTerminado = $_POST["tipoAveTerminado"];
  $loteInspeccion = $_POST["loteInspeccionCalidad"];
  $fechaVencimiento = $_POST["fechaVencimientoCalidad"];
  $rotulacionIncompleta = $_POST["rotulacionCalidad"];
  $dislocacionInspeccion = $_POST["dislocacionInspeccionCalidad"];
  $residualInspeccion = $_POST["residualInspeccionCalidad"];
  $plumasInspeccion = $_POST["plumasInspeccionCalidad"];
  $pigmentacionInspeccion = $_POST["pigmentacionInspeccionCalidad"];
  $cuticulaInspeccion = $_POST["cuticulaInspeccionCalidad"];
  $hematomasInspeccion = $_POST["hematomasInspeccionCalidad"];
  $elementosInspeccion = $_POST["elementosInspeccionCalidad"];
  $embalajeInspeccion = $_POST["embalajeIncorrectocalidad"];
  $trazabilidadInspeccion = $_POST["trazabilidadInspeccionCalidad"];
  $rupturasInspeccion = $_POST["rupturasInspeccionCalidad"];
  $lixiviadoInspeccion = $_POST["lixiviadoInspeccionCalidad"];
  $selladoInspeccion = $_POST["selladoInspeccionCalidad"];
  $fueraInspeccion = $_POST["fueraInspeccionCalidad"];
  $muestraInspeccion = $_POST["muestrasInspeccionCalidad"];
  $responsableInspeccion = $_POST["ResponsableinspeccionCalidadProducto"];
  $observacionInspeccion = $_POST["ObservacionesinspeccionCalidadProducto"];
  $aproboInspeccion = $_POST["aproboInspeccionCalidadProducto"];
  $porcentajeInspeccion = $_POST["porcentajeInspeccion"];


  // Aquí empezamos a construir el log
  $log = "=== Nuevo intento de inserción en inspeccion_calidad ===\n";
  $log .= "Fecha: " . date("Y-m-d H:i:s") . "\n";
  $log .= "Datos recibidos:\n";
  $log .= print_r($_POST, true);
  $log .= "\n";

  try {
    $consult = "INSERT INTO `for-s-cci-20_inspeccion_calidad`(`fecha`,
            `hora`, `productoInspeccion`, `area`, `tipo_ave`, `loteInspeccion`, `fechaVencimiento`, `rotulacionIncompleta`,
            `dislocacionInspeccion`, `residualInspeccion`, `plumasInspeccion`, `pigmentacionInspeccion`,
            `cuticulaInspeccion`, `hematomasInspeccion`, `elementosInspeccion`,`embalajeInspeccion`, `trazabilidadInspeccion`,
            `rupturasInspeccion`, `lixiviadoInspeccion`, `selladoInspeccion`, `productoFueraBandeja`, `responsableInspeccion`,
            `observacionInspeccion`, `totalMuestras`,`aprobo`,`porcentajeInspeccion`) 
            VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $InspeccionC = $bdc->prepare($consult);
    $InspeccionC->execute([
      $hora,
      $productoInspeccion,
      $areaProducto,
      $tipoAveTerminado,
      $loteInspeccion,
      $fechaVencimiento,
      $rotulacionIncompleta,
      $dislocacionInspeccion,
      $residualInspeccion,
      $plumasInspeccion,
      $pigmentacionInspeccion,
      $cuticulaInspeccion,
      $hematomasInspeccion,
      $elementosInspeccion,
      $embalajeInspeccion,
      $trazabilidadInspeccion,
      $rupturasInspeccion,
      $lixiviadoInspeccion,
      $selladoInspeccion,
      $fueraInspeccion,
      $responsableInspeccion,
      $observacionInspeccion,
      $muestraInspeccion,
      $aproboInspeccion,
      $porcentajeInspeccion,
    ]);

    if ($InspeccionC->rowCount() > 0) {
      $_SESSION["mensaje"] = "Registro Inspeccion Calidad, Realizado de Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";

      $log .= "Resultado: Registro insertado exitosamente.\n";
    } else {
      $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";

      $log .= "Resultado: No se insertaron datos.\n";
    }
  } catch (PDOException $e) {
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";

    $log .= "Error de PDO: " . $e->getMessage() . "\n";
  }

  // Finalmente, escribimos el log en un archivo
  //file_put_contents("debug.txt", $log . "\n", FILE_APPEND);
}
header("Location: ../../FRONTED/HTML/FOR-S-CCI-20.php");  
exit();
?>
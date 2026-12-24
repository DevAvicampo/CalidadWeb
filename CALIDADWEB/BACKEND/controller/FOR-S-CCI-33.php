<?php
// 1. ELIMINA CUALQUIER ESPACIO O SALTO DE LÍNEA ANTES DE ESTA LÍNEA
// 2. Asegúrate de que session_start() se llama aquí o en un archivo incluido.
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
// ... el resto de tu código de includes y errores ...

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();


// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["formVerificacionCero"])) {
  $fechaVerificacion = $_POST["fechaVerificacionCero"];
  $concentracionTolerancia = $_POST["concentracionTolerancia"];
  $granjasVerificacion = $_POST["granjasVerificacion"];
  $viajeVerificacion = $_POST["viajeVerificacionCero"];
  $tipoAveVerificacion = $_POST["tipoAveVerificacion"];
  $materialFecalVerificacion = $_POST["materialFecalVerificacion"];

  $responsableVerificacion = $_POST["responsableVerificacionToleranciaCero"];

  $aproboTolerancia = $_POST["aproboVerificacionToleranciaCero"];

  try {
    $consult = "INSERT INTO `for-s-cci-33_verificacion_tolerancia_cero`(`fecha_Verificacion`,`concentracion`,`granja_verificacion`,`viaje_verificacion`,
        `tipo_ave`,`material_fecal`,`responsable_verificacion`,`aprobo`)
        VALUES (?,?,?,?,?,?,?,?)";

    $ToleranciaV = $bdc->prepare($consult);
    $ToleranciaV->execute([
      $fechaVerificacion,
      $concentracionTolerancia,
      $granjasVerificacion,
      $viajeVerificacion,
      $tipoAveVerificacion,
      $materialFecalVerificacion,

      $responsableVerificacion,

      $aproboTolerancia,
    ]);

    if ($ToleranciaV->rowCount() > 0) {
      $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    // Captura y muestra el error de PDO
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
  header('Location: ../../FRONTED/HTML/FOR-S-CCI-33.php');
  exit;
}


/*VERIFICACION DE CONTROL DE INSPECCIÓN DE TOLERANCIA CERO */

if (isset($_POST["forminspeccionToleranciaCero"])) {
  $fechaVerifcaTolerancia = $_POST["fechaToleranciaCero"];
  $granjaVerifcaTolerancia = $_POST["granjasTolerancia"];
  $viajeVerifcaTolerancia = $_POST["viajeToleranciaCero"];
  $tipoAveVerifcaTolerancia = $_POST["tipoAveTolerancia"];
  $materialFecalVerifcaTolerancia = $_POST["materialFecalToleranciaCero"];
  $monitoreoTolerancia = $_POST["monitoreoToleranciaCero"];
  $responsableTolerancia = $_POST["responsableToleranciaCero"];
  $aproboTolerancia = $_POST["aproboToleranciaCero"];

  try {
    $consult = "INSERT INTO `for-s-cci-33_tolerancia_cero`(`fechaVerifcaTolerancia`,`granjaVerifcaTolerancia`,`viajeVerifcaTolerancia`,
        `tipoAveVerifcaTolerancia`,`materialFecalVerifcaTolerancia`, `monitoreoTolerancia`,`responsableTolerancia`,`aprobo`)
        VALUES (?,?,?,?,?,?,?,?)";

    $ToleranciaV = $bdc->prepare($consult);
    $ToleranciaV->execute([
      $fechaVerifcaTolerancia,
      $granjaVerifcaTolerancia,
      $viajeVerifcaTolerancia,
      $tipoAveVerifcaTolerancia,
      $materialFecalVerifcaTolerancia,
      $monitoreoTolerancia,
      $responsableTolerancia,
      $aproboTolerancia,
    ]);

    if ($ToleranciaV->rowCount() > 0) {
      $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    // Captura y muestra el error de PDO
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
  header('Location: ../../FRONTED/HTML/FOR-S-CCI-33.php');
  exit;
}

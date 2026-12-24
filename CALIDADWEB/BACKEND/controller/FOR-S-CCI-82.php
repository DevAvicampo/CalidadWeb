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

if (isset($_POST["formVerificacionCanastas"])) {
  $plantaVerificacionC = $_POST["plantaVerificacionC"];
  $horaVerificacionC = $_POST["horaVerificacionC"];
  $areaVerificacionC = $_POST["areaVerificacionC"];
  $canastaVerificacionC = $_POST["canastaVerificacionC"];
  $numeroVerificacionC = $_POST["numeroVerificacionC"];
  $conformesVerificacionC = $_POST["conformesVerificacionC"];
  $desinfectadasVerificacionC = $_POST["desinfectadasVerificacionC"];
  $deterioroVerificacionC = $_POST["deterioroVerificacionC"];
  $limpiezaVerificacionC = $_POST["limpiezaVerificacionC"];
  $dVerificacionC = $_POST["dVerificacionC"];
  $concentracionVerificacionC = $_POST["concentracionVerificacionC"];
  $boquillasVerificacionC = $_POST["boquillasVerificacionC"];
  $accionesVerificacionC = $_POST["accionesVerificacionC"];
  $nombreProceso11 = $_POST["nombreProceso11"];
  $nombreProceso12 = $_POST["nombreProceso12"];
  $nombreProceso13 = $_POST["nombreProceso13"];
  $aproboVerificacionC = $_POST["aproboVerificacionC"];


  if (
    isset($_POST["correccion"]) &&
    is_array($_POST["correccion"]) &&
    count($_POST["correccion"]) > 0
  ) {
    $correccion = implode(",", $_POST["correccion"]); // convierte a string separado por comas
  } else {
    $correccion = "ninguna";
  }

  $consult = "INSERT INTO `for-s-cci-82_verificacion_canastillas`(`fecha`, `planta`, `hora`,`area`, `tipo_canasta`, `n_verificadas`, `n_conformes`, `n_desinfectadas`, `n_rechazada_deterioro`, `n_rechazada_limpieza`, `desinfectante`, `concentracion`, `boquillas`,
  `acciones`,`responsable`,`colaborador`,`verefico`,`aprobo`)
                VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $VerificacionC = $bdc->prepare($consult);
  $VerificacionC->execute([
    $plantaVerificacionC,
    $horaVerificacionC,
    $areaVerificacionC,
    $canastaVerificacionC,
    $numeroVerificacionC,
    $conformesVerificacionC,
    $desinfectadasVerificacionC,
    $deterioroVerificacionC,
    $limpiezaVerificacionC,
    $dVerificacionC,
    $concentracionVerificacionC,
    $boquillasVerificacionC,
    $accionesVerificacionC,
	  $nombreProceso11,
	  $nombreProceso12,
	  $nombreProceso13,
	  $aproboVerificacionC,

  ]);

  if ($VerificacionC->rowCount()) {
    $_SESSION["mensaje"] = "Verificación de limpieza y desinfección de Canastillas Realizada de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  } header('Location: ../../FRONTED/HTML/FOR-S-CCI-82.php');
    exit;
}

?>

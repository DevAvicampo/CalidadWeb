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
//---------- limpieza y desinfeccion de las agujas de las inyectoras ----------------------------------------------------------------

if (isset($_POST["formInyectadora"])) {
  $inyectadora = $_POST["inyectadora"];
  $horaInyectadora = $_POST["horaInyectadora"];
  $vAgujasInyectadora = $_POST["vAgujasInyectadora"];
  $condicionInyectadora = $_POST["condicionInyectadora"];
  $estadoInyectadora = $_POST["estadoInyectadora"];
  $LDInyectadora = $_POST["LDInyectadora"];
  $ObsInyectadora = $_POST["ObsInyectadora"];
  $correctivaInyectadora = $_POST["correctivaInyectadora"];
  $responsableInyectadora = $_POST["responsableInyectadora"];
  $aproboInyectadora = $_POST["aproboInyectadora"];

  if (
    isset($_POST["correccion"]) &&
    is_array($_POST["correccion"]) &&
    count($_POST["correccion"]) > 0
  ) {
    $correccion = implode(",", $_POST["correccion"]); // convierte a string separado por comas
  } else {
    $correccion = "ninguna";
  }

  $consult = "INSERT INTO `for-s-cci-74_desinfeccion_agujas_inyectora`(`fecha`, `hora`,`inyectora`, `agujas`, `condicion`, `estado`, `limpieza`, `observaciones`,`correccion`, `responsable`, `aprobo`)
                VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?)";

  $DesinfeccionG = $bdc->prepare($consult);
  $DesinfeccionG->execute([
	$horaInyectadora,
    $inyectadora,
    $vAgujasInyectadora,
    $condicionInyectadora,
    $estadoInyectadora,
    $LDInyectadora,
    $ObsInyectadora,
    $correctivaInyectadora,
    $responsableInyectadora,
    $aproboInyectadora,

  ]);

  if ($DesinfeccionG->rowCount()) {
    $_SESSION["mensaje"] = "Registro limpieza y desinfeccion de las agujas de las inyectoras Realizada de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  } header('Location: ../../FRONTED/HTML/FOR-S-CCI-74.php');
    exit;
}
?>



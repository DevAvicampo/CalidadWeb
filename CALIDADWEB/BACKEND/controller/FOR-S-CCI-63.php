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

if (isset($_POST["formVerificacionLockers"])) {
  $plantaLocker = $_POST["plantaLockers"];
  $numeroLocker = $_POST["numeroLocker"];
  $areaLockers = $_POST["areaLockers"];
  $generoLockers = $_POST["generoLockers"];
  $preseneciaAlimentos = $_POST["presenciaAlimentos"];
  $presenciaPlagas = $_POST["presenciaPlagas"];
  $presenciaOxido = $_POST["presenciaOxido"];
  $danosLocker = $_POST["danosLocker"];
  $presenciaImplementos = $_POST["presenciaImplementos"];
  $lockerCandado = $_POST["lockerCandado"];
  $lockerOrden = $_POST["lockerOrden"];
  $lockerCompartimiento = $_POST["lockerCompartimiento"];
  $observacionesLocker = $_POST["observacionesLocker"];
  $responsableLocker = $_POST["responsableLocker"];
  $aproboLocker = $_POST["aproboLocker"];

  if (
    isset($_POST["correccion"]) &&
    is_array($_POST["correccion"]) &&
    count($_POST["correccion"]) > 0
  ) {
    $correccion = implode(",", $_POST["correccion"]); // convierte a string separado por comas
  } else {
    $correccion = "ninguna";
  }

  $consult = "INSERT INTO `verificacion_lockers`(`fecha`, `planta`, `numeroLocker`, `area`, `genero`, `presenciaAlimentos`, `presenciaPlagas`, `presenciaOxido`, `danos`,
     `presenciaImplementos`, `lockerCandado`, `lockerCompartimiento`, `lockerOrden`, `observaciones`, `responsableVerificacion`, `aprobo`, `correccion`)
                VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $Empaque = $bdc->prepare($consult);
  $Empaque->execute([
    $plantaLocker,
    $numeroLocker,
    $areaLockers,
    $generoLockers,
    $preseneciaAlimentos,
    $presenciaPlagas,
    $presenciaOxido,
    $danosLocker,
    $presenciaImplementos,
    $lockerCandado,
    $lockerOrden,
    $lockerCompartimiento,
    $observacionesLocker,
    $responsableLocker,
    $aproboLocker,
    $correccion,
  ]);

  if ($Empaque->rowCount()) {
    $_SESSION["mensaje"] = "Registro Verificacion De Lockers Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-63.php');
    exit;
}
?>
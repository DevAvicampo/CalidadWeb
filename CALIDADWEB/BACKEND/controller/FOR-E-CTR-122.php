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
if (isset($_POST["formEmpaque"])) {
  $fecha = $_POST["ControlEmpaFecha"];
  $producto = $_POST["ControlEmpaProduct"];
  $lote_producto_terminado = $_POST["ControlEmpaTermi"];
  $fecha_de_vencimiento = $_POST["ControlEmpaFechaV"];
  $cantidad_unidades = $_POST["ControlEmpaCanti"];
  $registro_sanitario = $_POST["ControlEmpaRegis"];
  $material_de_empaque = $_POST["ControlEmpaMate"];
  $lote_material_de_empaque = $_POST["ControlEmpaLibe"];
  $observacion = $_POST["ControlEmpaObser"];
  $responsable = $_POST["ControlEmpaRespo"];
  $verifica = $_POST["ControlEmpaVerificado"];
  $aprobo = $_POST["ControlEmpaAprobó"];

  $consult = "INSERT INTO `for-e-ctr-122-control-material-empaque`(`fecha`, `producto`, `lote_producto_terminado`, `fecha_de_vencimiento`, `cantidad_unidades`, `registro_sanitario`,
     `material_de_empaque`, `lote_material_de_empaque`, `observacion`, `responsable`, `verifica`, `aprobo`) 
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

  $Empaque = $bdc->prepare($consult);
  $Empaque->execute([
    $fecha,
    $producto,
    $lote_producto_terminado,
    $fecha_de_vencimiento,
    $cantidad_unidades,
    $registro_sanitario,
    $material_de_empaque,
    $lote_material_de_empaque,
    $observacion,
    $responsable,
    $verifica,
    $aprobo,
  ]);

  //$Empaque -> execute();

  if ($Empaque->rowCount()) {
    $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
}header('Location: ../../FRONTED/HTML/FOR-E-CTR-122.php');
exit; 
?>
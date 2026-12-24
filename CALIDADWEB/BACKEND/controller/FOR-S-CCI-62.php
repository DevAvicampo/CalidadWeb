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

if (isset($_POST["formcontrolLimpiezaDesinfeccion"])) {
  $sustancia = $_POST["sustancia"];
  $areasConsumoSustancias = $_POST["areasConsumoSustancias"];
  $cantidadConsumo = $_POST["cantidadConsumo"];
  $observacionConsumo = $_POST["observacionConsumo"];
  $entregoConsumo = $_POST["entregoConsumo"];
  $aproboConsumo = $_POST["aproboConsumo"];

  $bdc->exec("SET NAMES utf8mb4");

  $consultar = "INSERT INTO `Control_Limpieza_Desinfeccion`(`fecha`, `sustancia`, `area`, `cantidad`, `observaciones`, `entrego`, `aprobo`) 
    VALUES (CURRENT_DATE(),'$sustancia','$areasConsumoSustancias','$cantidadConsumo','$observacionConsumo','$entregoConsumo','$aproboConsumo')";

  $consu = $bdc->prepare($consultar);
  $consu->execute();

  if ($consu->rowCount()) {
    $_SESSION["mensaje"] = "Registro Control de consumo de sustancias de limpieza y desinfeccion Operativa Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "$bdc->$errorInfo()";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-62.php');
    exit; 
}
?>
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
if (isset($_POST["formControlCloro"])) {
  try {
    $plantaCloro = $_POST["ControlCloroPlanta"];
    $fechaCloro = $_POST["ControlCloroFecha"];
    $horaCloro = $_POST["ControlCloroHora"];
    $muestraCloro = $_POST["ControlCloroMuestra"];
    $cloroCloro = $_POST["ControlCloroCloro"];
    $correctivasCloro = $_POST["ControlCloroCorrectivas"];
    $verificaCloro = $_POST["ControlCloroVerificado"];
    $aprobo = $_POST["ControlCloroAprobo"];

    $consultar = "INSERT INTO `for-e-ctr-22-control-cloro`
            (`planta`, `fecha`, `hora`, `muestra`, `cloro`, `correctivo`, `verifica`, `aprobo`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $consu = $bdc->prepare($consultar);
    $consu->execute([
      $plantaCloro,
      $fechaCloro,
      $horaCloro,
      $muestraCloro,
      $cloroCloro,
      $correctivasCloro,
      $verificaCloro,
      $aprobo,
    ]);

    if ($consu->rowCount()) {
      $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertaron registros.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    $_SESSION["mensaje"] = "Error: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
}header('Location: ../../FRONTED/HTML/FOR-S-CCI-21.php');
  exit;
?>

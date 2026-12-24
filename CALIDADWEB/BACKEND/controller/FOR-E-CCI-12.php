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
//------------------------Preparacion Salmuera ----------------------------------------------------------------

if (isset($_POST["formPreparacionSalmuera"])) {
  $horaSalmuera = $_POST["horaSalmuera"];	
  $loteSalmuera = $_POST["loteSalmuera"];
  $kgSalmuera = $_POST["kgSalmuera"];
  $litrosSalmuera = $_POST["litrosSalmuera"];
  $tempSalmuera = $_POST["tempSalmuera"];
  $ObsSalmuera = $_POST["ObsSalmuera"];
  $responsableSalmuera = $_POST["responsableSalmuera"];
  $aproboSalmuera = $_POST["aproboSalmuera"];

  if (
    isset($_POST["correccion"]) &&
    is_array($_POST["correccion"]) &&
    count($_POST["correccion"]) > 0
  ) {
    $correccion = implode(",", $_POST["correccion"]); // convierte a string separado por comas
  } else {
    $correccion = "ninguna";
  }

  $consult = "INSERT INTO `for-e-cci-12_preparacion_salmuera`(`fecha`, `hora`,`lote`, `kg`, `litros`, `temp`, `observaciones`, `responsable`, `aprobo`)
                VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?)";

  $DesinfeccionG = $bdc->prepare($consult);
  $DesinfeccionG->execute([
    $horaSalmuera,
    $loteSalmuera,
    $kgSalmuera,
    $litrosSalmuera,
    $tempSalmuera,
    $ObsSalmuera,
    $responsableSalmuera,
    $aproboSalmuera,

  ]);

  if ($DesinfeccionG->rowCount()) {
    $_SESSION["mensaje"] = "Registro control Preparacion Salmuera Realizada de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se pudo enviar el reporte";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-E-CCI-12.php');
    exit;
}
?>
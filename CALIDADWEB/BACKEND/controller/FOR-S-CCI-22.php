<?php
// 1. ESTA DEBE SER LA PRIMERA LÍNEA. No dejes espacios ni saltos de línea antes del <?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 2. Configuración de errores ANTES de cualquier lógica
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Asegúrate de que $bdc esté definido (conectarPDO en config_bd.php)
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formcontrolpeso"])) {

  $planta = $_POST["planta"] ?? null;
  $controlpeso = $_POST["controlpeso"] ?? null;
  $rango = $_POST["rango"] ?? null;
  $lote1 = $_POST["lote1"] ?? null;
  $fechaVencimiento = $_POST["fechaVencimiento"] ?? null;
  $promediopeso = $_POST["promediopeso"] ?? null;
  $pesoalto = $_POST["pesoalto"] ?? null;
  $pesonocumle = $_POST["pesonocumle"] ?? null;
  $nombreProcesopeso1 = $_POST["nombreProcesopeso1"] ?? null;
  $nombreCalidadpeso2 = $_POST["nombreCalidadpeso2"] ?? null;
  $totalPesado = $_POST["totalPesado"] ?? null;
  $correcciones = $_POST["correccionesControlPeso"] ?? null;

  $controlpeso2 = [];
  for ($i = 1; $i <= 100; $i++) {
    $key = "numero_" . $i;
    $controlpeso2[] = isset($_POST[$key]) ? $_POST[$key] : "0";
  }
  $valoresComoTexto = implode("-", $controlpeso2);


  try {
    $consult = "INSERT INTO `for_s_cci_22_peso`(
        `fecha`,
        `planta`,
        `controlpeso`,
        `rango`,
        `lote1`,
        `fechaVencimiento`,
        `promediopeso`,
        `pesoalto`,
        `pesonocumle`,
        `nombreProcesopeso1`,
        `nombreCalidadpeso2`,
        `valores_peso`,
        `totalPesado`,
        `correcciones`
    ) VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $controlpeso1 = $bdc->prepare($consult);
    $controlpeso1->execute([
        $planta,
        $controlpeso,
        $rango,
        $lote1,
        $fechaVencimiento,
        $promediopeso,
        $pesoalto,
        $pesonocumle,
        $nombreProcesopeso1,
        $nombreCalidadpeso2,
        $valoresComoTexto,
        $totalPesado,
        $correcciones
    ]);

    if ($controlpeso1->rowCount() > 0) {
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

  header('Location: ../../FRONTED/HTML/FOR-S-CCI-22.php');
  exit;
}
?>

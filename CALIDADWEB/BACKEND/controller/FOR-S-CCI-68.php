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

if (isset($_POST["formcontrolDesinfecPlataforma"])) {
  // Recibir los datos del formulario
  $hora = $_POST["horaCumplimientoPlataforma"] ?? null;
  $plataforma = $_POST["plataforma"] ?? null;
  $deguelle = $_POST["deguelle"] ?? null;
  $patas = $_POST["patas"] ?? null;
  $escaldadoDesinfeccion = $_POST["desinfeccionEscaldado"] ?? null;
  $controlCorrectivoP = $_POST["controlCorrectivoPlataforma"] ?? null;
  $controlVerificoP = $_POST["controlVerificoPlataforma"] ?? null;
  $controlAproboP = $_POST["controlAproboPlataforma"] ?? null;

  try {
    $consult = "INSERT INTO `desinfeccion_plataforma` 
                    (`fecha`, `Hora`, `plataforma`, `deguelle`, `patas`, `escaldado1`, `correctivo`, `verifico`, `aprobo`) 
                    VALUES 
                    (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?)";

    $InspeccionC = $bdc->prepare($consult);
    $InspeccionC->execute([
      $hora,
      $plataforma,
      $deguelle,
      $patas,
      $escaldadoDesinfeccion,
      $controlCorrectivoP,
      $controlVerificoP,
      $controlAproboP,
    ]);

    if ($InspeccionC->rowCount() > 0) {
      $_SESSION["mensaje"] =
        "Registro Cloro residual puntos desinfeccion plataforma realizado con éxito!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }  header('Location: ../../FRONTED/HTML/FOR-S-CCI-68.php');
   exit;
}
?>


<?php 
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formliberacionFrisby"])) {

  // Capturar campos del formulario
  $idReg = $_POST["idReg"] ?? null; // Si es nuevo, estará vacío
  $tunelFrisby = $_POST["tunelFrisby"] ?? null;
  $loteFrisby = $_POST["loteFrisby"] ?? null;
  $horaEntrada = $_POST["horaEntrada"] ?? null;
  $tempInicialPro = $_POST["tempInicialPro"] ?? null;
  $tempAmbiente = $_POST["tempAmbiente"] ?? null;
  $responsableFrisby = $_POST["responsableFrisby"] ?? null;
  $horaSalida = $_POST["horaSalida"] ?? null;
  $tempFinalPro = $_POST["tempFinalPro"] ?? null;
  $tempAmbienteFinal = $_POST["tempAmbienteFinal"] ?? null;
  $liberado = $_POST["liberado"] ?? null;
  $verificoFrisby = $_POST["verificoFrisby"] ?? null;
  $aproboFrisby = $_POST["aproboFrisby"] ?? null;

  try {
    if ($idReg && is_numeric($idReg)) {

      $sql = "UPDATE `for-e-cci-46-liberacion_frisby_tuneles` SET
                        hora_salida = ?, tempFinalPro = ?, tempAmbienFinal = ?, liberado = ?, verifico = ?, aprobo = ?
                    WHERE id = ?";
      $stmt = $bdc->prepare($sql);
      $stmt->execute([
        $horaSalida,
        $tempFinalPro,
        $tempAmbienteFinal,
        $liberado,
        $verificoFrisby,
        $aproboFrisby,
        $idReg
      ]);

      $_SESSION["mensaje"] = "Registro Liberacion de producto frisby en tuneles actualizado correctamente.";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      // INSERT
      $sql = "INSERT INTO `for-e-cci-46-liberacion_frisby_tuneles`
                    (`fecha`, `tunel`, `lote`, `hora_entrada`, `temp_inicial`, `temp_ambiente`, `responsable`)
                    VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?)";
      $stmt = $bdc->prepare($sql);
      $stmt->execute([
        $tunelFrisby,
        $loteFrisby,
        $horaEntrada,
        $tempInicialPro,
        $tempAmbiente,
        $responsableFrisby
      ]);

      // Guardar ID generado
      $idReg = $bdc->lastInsertId();

      // Mensaje para INSERT
      $_SESSION["mensaje"] = "Registro Liberacion de producto frisby en tuneles creado correctamente.";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";

    }
  } catch (PDOException $e) {
    $_SESSION["mensaje"] = "Error al guardar/actualizar en la base de datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-E-CCI-46.php');
    exit;
}

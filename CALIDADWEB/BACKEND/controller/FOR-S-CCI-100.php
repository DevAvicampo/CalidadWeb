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

if (isset($_POST["formDesinfeccionGuantes"])) {

    try {

        // ======================
        // CAPTURA DE VARIABLES
        // ======================
        $horaDesinfeccionG        = $_POST["horaDesinfeccionG"];
        $areaDesinfeccionG        = $_POST["areaDesinfeccionG"];
        $personaDesinfeccionG     = $_POST["personaDesinfeccionG"];
        $dDesinfeccionG           = $_POST["dDesinfeccionG"];
        $concentracionDesinfeccionG = $_POST["concentracionDesinfeccionG"];
        $ObsDesinfeccionG         = $_POST["ObsDesinfeccionG"];
        $nombreProceso14          = $_POST["nombreProceso14"];
        $nombreProceso15          = $_POST["nombreProceso15"];
        $nombreProceso16          = $_POST["nombreProceso16"];  // <- verefico
        $aproboDesinfeccionG      = $_POST["aproboDesinfeccionG"];

        // ======================
        // SQL CORRECTO
        // ======================
        $consult = "INSERT INTO `for-s-cci-100_desinfeccion_guantes`
        (`fecha`, `hora`, `area`, `cant_persona`, `desinfectante`, `concentracion`,
         `observaciones`, `responsable`, `colaborador`, `verefico`, `aprobo`)
        VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // ======================
        // EJECUCIÓN
        // ======================
        $stmt = $bdc->prepare($consult);
        $resultado = $stmt->execute([
            $horaDesinfeccionG,
            $areaDesinfeccionG,
            $personaDesinfeccionG,
            $dDesinfeccionG,
            $concentracionDesinfeccionG,
            $ObsDesinfeccionG,
            $nombreProceso14,
            $nombreProceso15,
            $nombreProceso16,
            $aproboDesinfeccionG
        ]);

        // ======================
        // MENSAJES AL USUARIO
        // ======================
        if ($resultado) {
            $_SESSION["mensaje"] = "Registro Desinfección de Guantes realizado con éxito";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        } else {
            $_SESSION["mensaje"] = "Error al guardar el registro";
            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }

    } catch (Exception $e) {

        // ERROR CRÍTICO
        error_log("[FOR-S-CCI-100] Error: " . $e->getMessage());

        $_SESSION["mensaje"] = "Error crítico: No se pudo guardar";
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }
}

  header('Location: ../../FRONTED/HTML/FOR-S-CCI-100.php');
  exit; 

?>
<?php
// Sin espacios ni líneas antes de <?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// PROCESAR MONITOREO (sin 1)
if (isset($_POST["formControlTemp"])) {
    $planta      = isset($_POST["plantaMonitoreo"]) ? htmlspecialchars($_POST["plantaMonitoreo"]) : '';
    $area        = isset($_POST["areaMonitoreo"]) ? htmlspecialchars($_POST["areaMonitoreo"]) : '';
    $temperatura = isset($_POST["tempMonitoreo"]) ? htmlspecialchars($_POST["tempMonitoreo"]) : '';
    $correctivas = isset($_POST["correctivasMonitoreo"]) ? htmlspecialchars($_POST["correctivasMonitoreo"]) : '';
    $verificado  = isset($_POST["verificadoMonitoreo"]) ? htmlspecialchars($_POST["verificadoMonitoreo"]) : '';
    $aprobo      = isset($_POST["aproboMonitoreo"]) ? htmlspecialchars($_POST["aproboMonitoreo"]) : '';

    try {
        $bdc->exec("SET NAMES utf8mb4");
        // Usamos CURRENT_DATE() para fecha y CURRENT_TIME() para hora sola
        $sql = "INSERT INTO `control_temperatura`
                (`fecha`, `hora`, `planta`, `area`, `temperatura`, `correctivas`, `verificado`, `aprobo`)
                VALUES (CURRENT_DATE(), CURRENT_TIME(), ?, ?, ?, ?, ?, ?)";
        $consu = $bdc->prepare($sql);
        $consu->execute([
            $planta,
            $area,
            $temperatura,
            $correctivas,
            $verificado,
            $aprobo
        ]);

        $_SESSION["mensaje"] = $consu->rowCount() > 0
            ? "Registro de Monitoreo Exitoso"
            : "No se pudo realizar el registro.";
        $_SESSION["tipo"] = $consu->rowCount() > 0 ? "success" : "warning";
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error BD (Monitoreo): " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
    }

    header("Location: ../../FRONTED/HTML/FOR-S-CCI-23.php");
    exit;
}

// PROCESAR VERIFICACIÓN (con 1)
if (isset($_POST["formControlTemp1"])) {
    $area1        = isset($_POST["areaVerificacion1"]) ? htmlspecialchars($_POST["areaVerificacion1"]) : '';
    $temperatura1 = isset($_POST["tempVerificacion1"]) ? htmlspecialchars($_POST["tempVerificacion1"]) : '';
    $correctivas1 = isset($_POST["correctivasVerificacion1"]) ? htmlspecialchars($_POST["correctivasVerificacion1"]) : '';
    $verificado1  = isset($_POST["verificadoVerificacion1"]) ? htmlspecialchars($_POST["verificadoVerificacion1"]) : '';
    $aprobo1      = isset($_POST["aproboVerificacion1"]) ? htmlspecialchars($_POST["aproboVerificacion1"]) : '';

    try {
        $bdc->exec("SET NAMES utf8mb4");
        // Mismo cambio: CURRENT_TIME() para hora sola
        $sql = "INSERT INTO `control_temperatura_23`
                (`fecha`, `hora`, `area`, `temperatura`, `correctivas`, `verificado`, `aprobo`)
                VALUES (CURRENT_DATE(), CURRENT_TIME(), ?, ?, ?, ?, ?)";
        $consu = $bdc->prepare($sql);
        $consu->execute([
            $area1,
            $temperatura1,
            $correctivas1,
            $verificado1,
            $aprobo1
        ]);

        $_SESSION["mensaje"] = $consu->rowCount() > 0
            ? "Registro de Verificación Exitoso"
            : "No se pudo realizar el registro.";
        $_SESSION["tipo"] = $consu->rowCount() > 0 ? "success" : "warning";
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error BD (Verificación): " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
    }

    header("Location: ../../FRONTED/HTML/FOR-S-CCI-23.php");
    exit;
}

// Si no se envió nada
header("Location: ../../FRONTED/HTML/FOR-S-CCI-23.php");
exit;
?>

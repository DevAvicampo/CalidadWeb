<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formTemperaturaCuartos"])) {
    // 1. Campos de texto (pueden ser 'N/A')
    $planta = $_POST["CcontrolTempPlanta"] ?? '';
    $hora = $_POST["CcontrolTempHora"] ?? '';
    $lugar = $_POST["controlLugar"] ?? '';
    $observacionTemp = $_POST["controlTempCorrecciones"] ?? '';
    $correccionTemp = $_POST["controlTempObservaciones"] ?? '';
    $responsable = $_POST["controlResponsable2"] ?? '';
    $controlAprobo = $_POST["controlAproboo"] ?? '';
    $loteTemperatura = $_POST["loteControlTemperatura"] ?? 'N/A';
    $productoTemp = $_POST["productoControlCuartos"] ?? 'N/A';
    $fechaVencimientoTemp = $_POST["ControlFechaVencimiento"] ?? 'N/A';
    $loteTemperatura2 = $_POST["loteControlTemperatura2"] ?? 'N/A';
    $productoTemp2 = $_POST["productoControlCuartos2"] ?? 'N/A';
    $fechaVencimientoTemp2 = $_POST["ControlFechaVencimiento2"] ?? 'N/A';
    $productoExpuesto = $_POST["productoExpControl"] ?? 'N/A';

    // Si el valor está vacío o es texto, lo convertimos a 0 para que SQL lo acepte.

    $numero = (isset($_POST["controlNumero"]) && is_numeric($_POST["controlNumero"])) ? $_POST["controlNumero"] : 0;

    $temperaturaProduc = (isset($_POST["controlTempProducto"]) && is_numeric($_POST["controlTempProducto"])) ? $_POST["controlTempProducto"] : 0;

    $temperaturaProduc2 = (isset($_POST["controlTempProducto2"]) && is_numeric($_POST["controlTempProducto2"])) ? $_POST["controlTempProducto2"] : 0;

    $temperaturaAmbiente = (isset($_POST["TempAmbienteCuarto"]) && is_numeric($_POST["TempAmbienteCuarto"])) ? $_POST["TempAmbienteCuarto"] : 0;

    $consult = "INSERT INTO `control_temperatura_cuartos`(`fecha`,`planta`,`hora`, `lugar`, `numeroLugar`, `lote`, `producto`, `fechaVencimiento`, `temperaturaProducto`,
                 `lote2`, `producto2`, `fechaVencimiento2`, `temperaturaProducto2`, `temperaturaAmbienteCuarto`, `productoExpuesto`, `Observacion`, `Correccion`, `responsable`,`aprobo`)
                 VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    try {
        $Empaque = $bdc->prepare($consult);
        $Empaque->execute([
            $planta, $hora, $lugar, $numero, $loteTemperatura, $productoTemp,
            $fechaVencimientoTemp, $temperaturaProduc, $loteTemperatura2,
            $productoTemp2, $fechaVencimientoTemp2, $temperaturaProduc2,
            $temperaturaAmbiente, $productoExpuesto, $observacionTemp, $correccionTemp,
            $responsable, $controlAprobo,
        ]);

        if ($Empaque->rowCount()) {
            $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        }
    } catch (Exception $e) {
        $_SESSION["mensaje"] = "Error en la base de datos: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    } header('Location: ../../FRONTED/HTML/FOR-S-CCI-26.php');
    exit;


}
?>

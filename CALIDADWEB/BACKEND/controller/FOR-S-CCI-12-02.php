<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//------------------------ FOR-S-CCI-12-02 CONTROL DE RECEPCION DE MATERIA PRIMA CARNICA ------------------------

// Devuelve el valor del POST sin espacios, o NULL si viene vacío o no existe
function campo($nombre)
{
    if (!isset($_POST[$nombre])) {
        return null;
    }
    $valor = trim($_POST[$nombre]);
    return $valor === "" ? null : $valor;
}

if (isset($_POST["formControlMPC"])) {

    // ---------- DATOS GENERALES ----------
    $materiaPrima = campo("materiaPrima");
    $proveedor    = campo("proveedor");
    $peso         = campo("peso");
    $lote         = campo("lote");
    $fechaV       = campo("fechaV");

    // ---------- ASPECTOS HIGIENICOS SANITARIOS DEL VEHICULO ----------
    $placa             = campo("placa");
    $thermoking        = campo("thermoking");
    $paredesTecho      = campo("paredesTecho");
    $puertasCortinas   = campo("puertasCortinas");
    $carnetManipulador = campo("carnetManipulador");

    // ---------- CARACTERISTICAS ORGANOLEPTICAS ----------
    $color          = campo("color");
    $olor           = campo("olor");
    $textura        = campo("textura");
    $empaque        = campo("empaque");
    $presenciaPluma = campo("presenciaPluma");
    $temperaturaCuarto = campo("temperaturaCuarto");

    // ---------- RECEPCION ----------
    $loteRecepcion      = campo("loteRecepcion");
    $aceptacionR        = campo("aceptacionR");
    $certificadoCalidad = campo("certificadoCalidad");
    $paisOrigen         = campo("paisOrigen");
    $consecutivo        = campo("consecutivo");

    // ---------- OBSERVACIONES Y FIRMAS ----------
    $correctivas   = campo("correctivas");
    $observaciones = campo("observaciones");
    $verificado    = campo("verificado");
    $aprobo        = campo("aprobo");

    try {
        $consult = "INSERT INTO `for-s-cci-12-02_CRMPC` (
                        `fecha`, `mpc`, `proveedor`, `peso`, `lote`, `fechaVenc`,
                        `placa`, `thermoking`, `paredesTecho`, `puertasCortinas`, `carnetManipulador`,
                        `color`, `olor`, `textura`, `empaque`, `presenciaPluma`, `temperaturaCuarto`,
                        `loteRecepcion`, `aceptacionR`, `certificadoCalidad`, `paisOrigen`, `consecutivo`,
                        `correctivas`, `observaciones`, `verificado`, `aprobo`
                    ) VALUES (
                        CURRENT_DATE(), ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?, ?,
                        ?, ?, ?, ?, ?,
                        ?, ?, ?, ?
                    )";

        $insertMPC = $bdc->prepare($consult);
        $insertMPC->execute([
            // Datos generales
            $materiaPrima, $proveedor, $peso, $lote, $fechaV,
            // Aspectos higiénicos del vehículo
            $placa, $thermoking, $paredesTecho, $puertasCortinas, $carnetManipulador,
            // Características organolépticas
            $color, $olor, $textura, $empaque, $presenciaPluma, $temperaturaCuarto,
            // Recepción
            $loteRecepcion, $aceptacionR, $certificadoCalidad, $paisOrigen, $consecutivo,
            // Observaciones y firmas
            $correctivas, $observaciones, $verificado, $aprobo,
        ]);

        if ($insertMPC->rowCount()) {
            $_SESSION["mensaje"] = "Registro control de recepcion de materia prima carnica realizado de manera exitosa!!!";
            $_SESSION["tipo"]    = "success";
        } else {
            $_SESSION["mensaje"] = "No se pudo enviar el reporte";
            $_SESSION["tipo"]    = "error";
        }
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error al guardar el reporte: " . $e->getMessage();
        $_SESSION["tipo"]    = "error";
    }

    header('Location: ../../FRONTED/HTML/FOR-S-CCI-12-02.php');
    exit;
}

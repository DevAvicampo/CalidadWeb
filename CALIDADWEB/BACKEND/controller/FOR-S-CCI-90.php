<?php
// NO debe haber NADA antes de esta línea
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Función para limpiar y validar valores numéricos
function cleanNumericValue($value)
{
    if ($value === '' || $value === null) {
        return null;
    }
    // Convertir a float y validar
    $cleaned = floatval($value);
    return $cleaned;
}

// Función para limpiar texto
function cleanTextValue($value)
{
    if ($value === '' || $value === null) {
        return null;
    }
    return trim($value);
}

if (isset($_POST["formPccEviscVerifi"])) {
    try {
        // Capturar y limpiar datos
        $evisVerifiHora = cleanTextValue($_POST["evisVerifiHora"]);

        // Higados (17 muestras)
        $VHM1 = cleanNumericValue($_POST["VHM1"] ?? null);
        $VHM2 = cleanNumericValue($_POST["VHM2"] ?? null);
        $VHM3 = cleanNumericValue($_POST["VHM3"] ?? null);
        $VHM4 = cleanNumericValue($_POST["VHM4"] ?? null);
        $VHM5 = cleanNumericValue($_POST["VHM5"] ?? null);
        $VHM6 = cleanNumericValue($_POST["VHM6"] ?? null);
        $VHM7 = cleanNumericValue($_POST["VHM7"] ?? null);
        $VHM8 = cleanNumericValue($_POST["VHM8"] ?? null);
        $VHM9 = cleanNumericValue($_POST["VHM9"] ?? null);
        $VHM10 = cleanNumericValue($_POST["VHM10"] ?? null);
        $VHM11 = cleanNumericValue($_POST["VHM11"] ?? null);
        $VHM12 = cleanNumericValue($_POST["VHM12"] ?? null);
        $VHM13 = cleanNumericValue($_POST["VHM13"] ?? null);
        $VHM14 = cleanNumericValue($_POST["VHM14"] ?? null);
        $VHM15 = cleanNumericValue($_POST["VHM15"] ?? null);
        $VHM16 = cleanNumericValue($_POST["VHM16"] ?? null);
        $VHM17 = cleanNumericValue($_POST["VHM17"] ?? null);
        $TrazabilidadH = ($_POST["trazabilidadHigados"]);
        $VHTemperaturaC = cleanNumericValue($_POST["VHTemperaturaC"] ?? null);

        // Mollejas (17 muestras)
        $VMM1 = cleanNumericValue($_POST["VMM1"] ?? null);
        $VMM2 = cleanNumericValue($_POST["VMM2"] ?? null);
        $VMM3 = cleanNumericValue($_POST["VMM3"] ?? null);
        $VMM4 = cleanNumericValue($_POST["VMM4"] ?? null);
        $VMM5 = cleanNumericValue($_POST["VMM5"] ?? null);
        $VMM6 = cleanNumericValue($_POST["VMM6"] ?? null);
        $VMM7 = cleanNumericValue($_POST["VMM7"] ?? null);
        $VMM8 = cleanNumericValue($_POST["VMM8"] ?? null);
        $VMM9 = cleanNumericValue($_POST["VMM9"] ?? null);
        $VMM10 = cleanNumericValue($_POST["VMM10"] ?? null);
        $VMM11 = cleanNumericValue($_POST["VMM11"] ?? null);
        $VMM12 = cleanNumericValue($_POST["VMM12"] ?? null);
        $VMM13 = cleanNumericValue($_POST["VMM13"] ?? null);
        $VMM14 = cleanNumericValue($_POST["VMM14"] ?? null);
        $VMM15 = cleanNumericValue($_POST["VMM15"] ?? null);
        $VMM16 = cleanNumericValue($_POST["VMM16"] ?? null);
        $VMM17 = cleanNumericValue($_POST["VMM17"] ?? null);
        $TrazabilidadM = ($_POST["trazabilidadMollejas"]);
        $VMTemperaturaC = cleanNumericValue($_POST["VMTemperaturaC"] ?? null);

        // Patas (17 muestras)
        $VPM1 = cleanNumericValue($_POST["VPM1"] ?? null);
        $VPM2 = cleanNumericValue($_POST["VPM2"] ?? null);
        $VPM3 = cleanNumericValue($_POST["VPM3"] ?? null);
        $VPM4 = cleanNumericValue($_POST["VPM4"] ?? null);
        $VPM5 = cleanNumericValue($_POST["VPM5"] ?? null);
        $VPM6 = cleanNumericValue($_POST["VPM6"] ?? null);
        $VPM7 = cleanNumericValue($_POST["VPM7"] ?? null);
        $VPM8 = cleanNumericValue($_POST["VPM8"] ?? null);
        $VPM9 = cleanNumericValue($_POST["VPM9"] ?? null);
        $VPM10 = cleanNumericValue($_POST["VPM10"] ?? null);
        $VPM11 = cleanNumericValue($_POST["VPM11"] ?? null);
        $VPM12 = cleanNumericValue($_POST["VPM12"] ?? null);
        $VPM13 = cleanNumericValue($_POST["VPM13"] ?? null);
        $VPM14 = cleanNumericValue($_POST["VPM14"] ?? null);
        $VPM15 = cleanNumericValue($_POST["VPM15"] ?? null);
        $VPM16 = cleanNumericValue($_POST["VPM16"] ?? null);
        $VPM17 = cleanNumericValue($_POST["VPM17"] ?? null);
        $TrazabilidadP = ($_POST["trazabilidadPatas"]);
        $VPTemperaturaC = cleanNumericValue($_POST["VPTemperaturaC"] ?? null);

        // Cabezas (17 muestras)
        $VCM1 = cleanNumericValue($_POST["VCM1"] ?? null);
        $VCM2 = cleanNumericValue($_POST["VCM2"] ?? null);
        $VCM3 = cleanNumericValue($_POST["VCM3"] ?? null);
        $VCM4 = cleanNumericValue($_POST["VCM4"] ?? null);
        $VCM5 = cleanNumericValue($_POST["VCM5"] ?? null);
        $VCM6 = cleanNumericValue($_POST["VCM6"] ?? null);
        $VCM7 = cleanNumericValue($_POST["VCM7"] ?? null);
        $VCM8 = cleanNumericValue($_POST["VCM8"] ?? null);
        $VCM9 = cleanNumericValue($_POST["VCM9"] ?? null);
        $VCM10 = cleanNumericValue($_POST["VCM10"] ?? null);
        $VCM11 = cleanNumericValue($_POST["VCM11"] ?? null);
        $VCM12 = cleanNumericValue($_POST["VCM12"] ?? null);
        $VCM13 = cleanNumericValue($_POST["VCM13"] ?? null);
        $VCM14 = cleanNumericValue($_POST["VCM14"] ?? null);
        $VCM15 = cleanNumericValue($_POST["VCM15"] ?? null);
        $VCM16 = cleanNumericValue($_POST["VCM16"] ?? null);
        $VCM17 = cleanNumericValue($_POST["VCM17"] ?? null);
        $TrazabilidadC = ($_POST["trazabilidadCabezas"]);
        $VCTemperaturaC = cleanNumericValue($_POST["VCTemperaturaC"] ?? null);

        // Otros campos
        $pccEviscObserv = cleanTextValue($_POST["pccEviscObserv"] ?? null);
        $pccEviscResposanble = cleanTextValue($_POST["pccEviscResposanble"] ?? null);
        $pccEviscAprobo = cleanTextValue($_POST["pccEviscAprobo"] ?? null);
        $general = cleanTextValue($_POST["generalsino"]  ?? '');

        $sqlEviVeri = "INSERT INTO `02hc-f02 verificacion_visceras`(`fecha`, `hora`, `hm1`, `hm2`, `hm3`, `hm4`,`hm5`,`hm6`,`hm7`,`hm8`,`hm9`,`hm10`,`hm11`,
            `hm12`,`hm13`,`hm14`,`hm15`,`hm16`,`hm17`, `TrazabilidadH`, `htemp`, `mm1`, `mm2`, `mm3`,`mm4`, `mm5`, `mm6`, `mm7`, `mm8`, `mm9`, `mm10`, `mm11`, `mm12`, `mm13`, `mm14`,
            `mm15`, `mm16`, `mm17`, `TrazabilidadM`, `mtemp`, `pm1`, `pm2`, `pm3`,`pm4`,`pm5`,`pm6`,`pm7`,`pm8`,`pm9`,`pm10`,`pm11`,`pm12`,`pm13`,`pm14`, `pm15`,`pm16`,`pm17`, `TrazabilidadP`,
            `ptemp`, `cm1`, `cm2`, `cm3`,`cm4`,`cm5`,`cm6`,`cm7`,`cm8`,`cm9`,`cm10`,`cm11`,`cm12`,`cm13`,`cm14`,`cm15`,`cm16`,`cm17`, `TrazabilidadC`, `ctemp`, `observacion`,
            `reponsable`, `aprobo`, `general`) 
            VALUES (CURRENT_DATE(),?, ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
            ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";


        $senEviVeri = $bdc->prepare($sqlEviVeri);

        $resultado = $senEviVeri->execute([
            $evisVerifiHora,

            // H
            $VHM1, $VHM2, $VHM3, $VHM4, $VHM5, $VHM6, $VHM7, $VHM8, $VHM9,
            $VHM10, $VHM11, $VHM12, $VHM13, $VHM14, $VHM15, $VHM16, $VHM17,
            $TrazabilidadH, $VHTemperaturaC,

            // M
            $VMM1, $VMM2, $VMM3, $VMM4, $VMM5, $VMM6, $VMM7, $VMM8, $VMM9,
            $VMM10, $VMM11, $VMM12, $VMM13, $VMM14, $VMM15, $VMM16, $VMM17,
            $TrazabilidadM, $VMTemperaturaC,

            // P
            $VPM1, $VPM2, $VPM3, $VPM4, $VPM5, $VPM6, $VPM7, $VPM8, $VPM9,
            $VPM10, $VPM11, $VPM12, $VPM13, $VPM14, $VPM15, $VPM16, $VPM17,
            $TrazabilidadP, $VPTemperaturaC,

            // C
            $VCM1, $VCM2, $VCM3, $VCM4, $VCM5, $VCM6, $VCM7, $VCM8, $VCM9,
            $VCM10, $VCM11, $VCM12, $VCM13, $VCM14, $VCM15, $VCM16, $VCM17,
            $TrazabilidadC, $VCTemperaturaC,

            // Observaciones
            $pccEviscObserv, $pccEviscResposanble, $pccEviscAprobo, $general
        ]);

        if ($senEviVeri->rowCount()) {
            $_SESSION["mensaje"] = "Verificacion Realizada de Manera Exitosa!!!";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        } else {
            $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error en la base de datos: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
        error_log("Error PDO Verificación: " . $e->getMessage());
    }

    header('Location: ../../FRONTED/HTML/FOR-S-CCI-90.php');
    exit;
}

if (isset($_POST["formPccEviscera"])) {
    try {
        // Capturar y limpiar datos
        $pccViscHora = cleanTextValue($_POST["pccViscHora"] ?? null);
        $tipoAveConVis = cleanTextValue($_POST["tipoAveConVis"] ?? null);
        $pccViscRespo = cleanTextValue($_POST["pccViscRespo"] ?? null);
        $pccVisclote = cleanTextValue($_POST["pccVisclote"] ?? null);

        // Higados (5 muestras)
        $HM01 = cleanNumericValue($_POST["HM01"] ?? null);
        $HM02 = cleanNumericValue($_POST["HM02"] ?? null);
        $HM03 = cleanNumericValue($_POST["HM03"] ?? null);
        $HM04 = cleanNumericValue($_POST["HM04"] ?? null);
        $HM05 = cleanNumericValue($_POST["HM05"] ?? null);
        $HTemperaturaC = cleanNumericValue($_POST["HTemperaturaC"] ?? null);
        $general = cleanTextValue($_POST["generalmoni1"] ?? null);

        // Mollejas (5 muestras)
        $MM01 = cleanNumericValue($_POST["MM01"] ?? null);
        $MM02 = cleanNumericValue($_POST["MM02"] ?? null);
        $MM03 = cleanNumericValue($_POST["MM03"] ?? null);
        $MM04 = cleanNumericValue($_POST["MM04"] ?? null);
        $MM05 = cleanNumericValue($_POST["MM05"] ?? null);
        $MTemperaturaC = cleanNumericValue($_POST["MTemperaturaC"] ?? null);
        $general2 = cleanTextValue($_POST["generalmoni2"] ?? null);

        // Patas (5 muestras)
        $PM01 = cleanNumericValue($_POST["PM01"] ?? null);
        $PM02 = cleanNumericValue($_POST["PM02"] ?? null);
        $PM03 = cleanNumericValue($_POST["PM03"] ?? null);
        $PM04 = cleanNumericValue($_POST["PM04"] ?? null);
        $PM05 = cleanNumericValue($_POST["PM05"] ?? null);
        $PTemperaturaC = cleanNumericValue($_POST["PTemperaturaC"] ?? null);
        $general3 = cleanTextValue($_POST["generalmoni3"] ?? null);

        // Cabezas (5 muestras)
        $CM01 = cleanNumericValue($_POST["CM01"] ?? null);
        $CM02 = cleanNumericValue($_POST["CM02"] ?? null);
        $CM03 = cleanNumericValue($_POST["CM03"] ?? null);
        $CM04 = cleanNumericValue($_POST["CM04"] ?? null);
        $CM05 = cleanNumericValue($_POST["CM05"] ?? null);
        $CTemperaturaC = cleanNumericValue($_POST["CTemperaturaC"] ?? null);
        $pccViscGeneral = cleanTextValue($_POST["generalmoni"] ?? null);

        // Otros campos
        $pccEvisCodigo = cleanTextValue($_POST["pccEvisCodigo"] ?? null);
        $pccObservaciones = cleanTextValue($_POST["pccObservaciones"] ?? null);
        $pccViscAprobo = cleanTextValue($_POST["pccViscAprobo"] ?? null);


        $sqlEvisc = "INSERT INTO `02hc_f02_visceras` 
            (`fecha`, `hora`, `tipoAve`, `responsable`, `lote`,
            `hm1`, `hm2`, `hm3`, `hm4`, `hm5`, `htemp`,
            `mm1`, `mm2`, `mm3`, `mm4`, `mm5`, `mtemp`,
            `pm1`, `pm2`, `pm3`, `pm4`, `pm5`, `ptemp`,
            `cm1`, `cm2`, `cm3`, `cm4`, `cm5`, `ctemp`,
            `codigo`, `observaciones`, `aprobo`, `general`, `generalmoni1`, `generalmoni2`, `generalmoni3`) 
            VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?,?)";

        $senEvisc = $bdc->prepare($sqlEvisc);

       $resultado = $senEvisc->execute([
            $pccViscHora,
            $tipoAveConVis,
            $pccViscRespo,
            $pccVisclote,

            // H
            $HM01, $HM02, $HM03, $HM04, $HM05,
            $HTemperaturaC,

            // M
            $MM01, $MM02, $MM03, $MM04, $MM05,
            $MTemperaturaC,

            // P
            $PM01, $PM02, $PM03, $PM04, $PM05,
            $PTemperaturaC,

            // C
            $CM01, $CM02, $CM03, $CM04, $CM05,
            $CTemperaturaC,

            // Información adicional
            $pccEvisCodigo,
            $pccObservaciones,
            $pccViscAprobo,
            $pccViscGeneral,
            $general,
            $general2,
            $general3
        ]);

        if ($senEvisc->rowCount()) {
            $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        } else {
            $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error en la base de datos: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
        error_log("Error PDO Control: " . $e->getMessage());
    }

    header('Location: ../../FRONTED/HTML/FOR-S-CCI-90.php');
    exit;
}

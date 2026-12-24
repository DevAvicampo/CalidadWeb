<?php
ob_start(); // MUY IMPORTANTE para ver errores aunque haya header

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

/* ===============================
   MOSTRAR ERRORES EN PANTALLA
================================ */
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);



/* ===============================
   VALIDAR SI ENTRA AL IF
================================ */
if (!isset($_POST["formPreOperativo"])) {
    die("ERROR: El formulario NO envió formPreOperativo");
}


/* ===============================
   BASE64 - VERIFICAR SI LLEGA
================================ */
$img = $_POST["base64"] ?? '';

if (empty($img)) {
    echo "<h2 style='color:red'>ERROR: La firma NO llegó al servidor</h2>";
    // Aquí podrías decidir si continuar o detener el proceso
    // Por ahora lo dejamos continuar pero puedes cambiar esto
}

/* ===============================
   PROCESAR DATOS DEL FORMULARIO
================================ */
if (isset($_POST["formPreOperativo"])) {
    // Procesar todos los campos del formulario
    $selectEsc = $_POST["selectEsc"] ?? [];
    $spfEsc = !empty($selectEsc) ? implode(" , ", $selectEsc) : '';
    $pcEscaldado = $_POST["pcEscaldado"] ?? '';
    $correctivoEscaldado = $_POST["correctivoEscaldado"] ?? '';
    $novedadEscaldado = $_POST["novedadEscaldado"] ?? '';

    $selectEscaldados = $_POST["selectEscaldados"] ?? [];
    $spfEscaldados = !empty($selectEscaldados) ? implode(" , ", $selectEscaldados) : '';
    $pcEscaldados = $_POST["pcEscaldados"] ?? '';
    $correctivoEscaldados = $_POST["correctivoEscaldados"] ?? '';
    $novedadEscaldados = $_POST["novedadEscaldados"] ?? '';

    $selectEvisc = $_POST["selectEvisc"] ?? [];
    $spfEvisc = !empty($selectEvisc) ? implode(" , ", $selectEvisc) : '';
    $pcEviscera = $_POST["pcEviscera"] ?? '';
    $correctivoEviscera = $_POST["correctivoEviscera"] ?? '';
    $novedadEviscera = $_POST["novedadEviscera"] ?? '';

    $selectViscera = $_POST["selectViscera"] ?? [];
    $spfViscera = !empty($selectViscera) ? implode(" , ", $selectViscera) : '';
    $pcVisceras = $_POST["pcVisceras"] ?? '';
    $correctivoVisceras = $_POST["correctivoVisceras"] ?? '';
    $novedadVisceras = $_POST["novedadVisceras"] ?? '';

    $selectEnfri = $_POST["selectEnfri"] ?? [];
    $spfEnfri = !empty($selectEnfri) ? implode(" , ", $selectEnfri) : '';
    $pcEnfriamiento = $_POST["pcEnfriamiento"] ?? '';
    $correctivoEnfriamiento = $_POST["correctivoEnfriamiento"] ?? '';
    $novedadEnfriamiento = $_POST["novedadEnfriamiento"] ?? '';

    $selectDespre = $_POST["selectDespre"] ?? [];
    $spfDesprese = !empty($selectDespre) ? implode(" , ", $selectDespre) : '';
    $pcDesprese = $_POST["pcDesprese"] ?? '';
    $correctivoDesprese = $_POST["correctivoDesprese"] ?? '';
    $novedadDesprese = $_POST["novedadDesprese"] ?? '';

    $selectDeshuese = $_POST["selectDeshuese"] ?? [];
    $spfDeshuese = !empty($selectDeshuese) ? implode(" , ", $selectDeshuese) : '';
    $pcDeshuese = $_POST["pcDeshuese"] ?? '';
    $correctivoDeshuese = $_POST["correctivoDeshuese"] ?? '';
    $novedadDeshuese = $_POST["novedadDeshuese"] ?? '';

    $selectFileteo = $_POST["selectFileteo"] ?? [];
    $spfFileteo = !empty($selectFileteo) ? implode(" , ", $selectFileteo) : '';
    $pcFileteo = $_POST["pcFileteo"] ?? '';
    $correctivoFileteo = $_POST["correctivoFileteo"] ?? '';
    $novedadFileteo = $_POST["novedadFileteo"] ?? '';

    $selectPosProc = $_POST["selectPosProc"] ?? [];
    $spfPosProc = !empty($selectPosProc) ? implode(" , ", $selectPosProc) : '';
    $pcProceso = $_POST["pcProceso"] ?? '';
    $correctivoProceso = $_POST["correctivoProceso"] ?? '';
    $novedadProceso = $_POST["novedadProceso"] ?? '';

    $selectHielo = $_POST["selectHielo"] ?? [];
    $spfHielo = !empty($selectHielo) ? implode(" , ", $selectHielo) : '';
    $pcHielo = $_POST["pcHielo"] ?? '';
    $correctivoHielo = $_POST["correctivoHielo"] ?? '';
    $novedadHielo = $_POST["novedadHielo"] ?? '';

    $selectAlimen = $_POST["selectAlimen"] ?? [];
    $spfAlimen = !empty($selectAlimen) ? implode(" , ", $selectAlimen) : '';
    $pcAlimenta = $_POST["pcAlimenta"] ?? '';
    $correctivoAlimentacion = $_POST["correctivoAlimentacion"] ?? '';
    $novedadAlimentacion = $_POST["novedadAlimentacion"] ?? '';

    $selectCanast = $_POST["selectCanast"] ?? [];
    $spfCanast = !empty($selectCanast) ? implode(" , ", $selectCanast) : '';
    $pcCanastilla = $_POST["pcCanastilla"] ?? '';
    $correctivoCanastilla = $_POST["correctivoCanastilla"] ?? '';
    $novedadCanastilla = $_POST["novedadCanastilla"] ?? '';

    $selectLavan = $_POST["selectLavan"] ?? [];
    $spfLavan = !empty($selectLavan) ? implode(" , ", $selectLavan) : '';
    $pcLavanderia = $_POST["pcLavanderia"] ?? '';
    $correctivoLavanderia = $_POST["correctivoLavanderia"] ?? '';
    $novedadLavanderia = $_POST["novedadLavanderia"] ?? '';

    $selectCarnes = $_POST['selectCarnes'] ?? [];
    $spfCarnes = !empty($selectCarnes) ? implode(" , ", $selectCarnes) : '';
    $pcCarnes = $_POST['pcCarnes'] ?? '';
    $correctivoCarnes = $_POST['correctivoCarnes'] ?? '';
    $novedadCarnes = $_POST['novedadCarnes'] ?? '';

    $calidadPreOpe = $_POST["calidadPreOpe"] ?? '';
    $cumplimientoFinal = $_POST["pCumplimientoPreOpe"] ?? '';
    $correctivoPreOpe = $_POST["correctivoPreOpe"] ?? '';
    $invimaPreOpe = $_POST["invimaPreOpe"] ?? '';
    $aproboPreOpe = $_POST["aproboPreOpe"] ?? '';

    // Verificar que al menos algunos datos esenciales llegaron

    $inserts = [
        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES(CURRENT_DATE(),'1','$spfEsc','$novedadEscaldado', '$correctivoEscaldado','$pcEscaldado','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES(CURRENT_DATE(),'2','$spfEscaldados','$novedadEscaldados', '$correctivoEscaldados','$pcEscaldados','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'3','$spfEvisc', '$novedadEviscera', '$correctivoEviscera','$pcEviscera','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'4','$spfViscera', '$novedadVisceras', '$correctivoVisceras','$pcVisceras','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'5','$spfEnfri', '$novedadEnfriamiento', '$correctivoEnfriamiento','$pcEnfriamiento','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'6','$spfDeshuese', '$novedadDeshuese', '$correctivoDeshuese','$pcDeshuese','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'7','$spfDesprese', '$novedadDesprese', '$correctivoDesprese','$pcDesprese','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'8','$spfFileteo', '$novedadFileteo', '$correctivoFileteo','$pcFileteo','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'9','$spfPosProc', '$novedadProceso', '$correctivoProceso','$pcProceso','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'10','$spfHielo', '$novedadHielo', '$correctivoHielo','$pcHielo','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'11','$spfAlimen', '$novedadAlimentacion', '$correctivoAlimentacion','$pcAlimenta','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'12','$spfCanast', '$novedadCanastilla', '$correctivoCanastilla','$pcCanastilla','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'13','$spfLavan', '$novedadLavanderia', '$correctivoLavanderia','$pcLavanderia','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')",

        "INSERT INTO `02ld-f01 pre_operativo`(`fecha`, `area`, `superficie`, `novedad`, `observacion`, `cumplimiento`, `cTotal`, `calidad`, `correccion`, `respon_invima`, `aprobo`, `firm_invima`) VALUES (CURRENT_DATE(),'14','$spfCarnes', '$novedadCarnes', '$correctivoCarnes','$pcCarnes','$cumplimientoFinal','$calidadPreOpe','$correctivoPreOpe','$invimaPreOpe','$aproboPreOpe','$img')"
    ];


    /* ===============================
       TRY / CATCH BD
    ================================ */
    try {
        $bdc->beginTransaction();

        foreach ($inserts as $i => $sql) {
            $stmt = $bdc->prepare($sql);
            $stmt->execute();
        }

        $bdc->commit();

        $_SESSION["mensaje"] = "Registro Realizado Correctamente";
        $_SESSION["tipo"] = "success";
        $_SESSION["icon"] = "check-circle-fill";

    } catch (PDOException $e) {
        $bdc->rollBack();
        error_log("[FOR-S-CCI-64] Error PDO: " . $e->getMessage());

        $_SESSION["mensaje"] = "Error al guardar: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }
}

header("Location: ../../FRONTED/HTML/FOR-S-CCI-64.php");
exit;
?>
<?php 
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formVeriFrenteBPM"])) {
    $inpNombreBPM = $_POST["inpNombreBPM"] ?? "";
    $QRCEDULA = $_POST["QRCEDULA"] ?? "";
    $inpCargoBPM = $_POST["inpCargoBPM"] ?? "";
    $inpCcostoBPM = $_POST["inpCcostoBPM"] ?? "";
    
    $selectFrenteBPM = $_POST["selectFrenteBPM"] ?? [];
    $sfBPM = is_array($selectFrenteBPM) ? implode(" , ", $selectFrenteBPM) : "";
    
    $pcBPM = $_POST["pcBPM"] ?? "";
    $responsableFrenteBPM = $_POST["responsableFrenteBPM"] ?? "";
    $apruebaFrenteBPM = $_POST["apruebaFrenteBPM"] ?? "";
    $planta = $_POST["plantaChequeo1"] ?? "";
    $area = $_POST["areasChequeo1"] ?? "";
    $firmabpm = $_POST["base64BPM"] ?? "";
    
    $selectRevesBPM = $_POST["selectRevesBPM"] ?? [];
    $sfBPM1 = is_array($selectRevesBPM) ? implode(" , ", $selectRevesBPM) : "";

    try {
        // SQL: 11 columnas enumeradas. 
        // VALUES: 6 signos '?' antes de la fecha, la función CURRENT_TIMESTAMP, y 4 signos '?' después.
        $consultar = "INSERT INTO `02ees_f02_frente_bpm` 
        (`nombre`, `cedula`, `cargo`, `ccosto`, `verificacion`, `cumplimiento`, `fecHora`, `responsable`, `aprueba`, `firma`, `correctivo`, `planta`, `area`)
        VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP(), ?, ?, ?, ?, ?, ?)";

        $consu = $bdc->prepare($consultar);
        
        // El array debe tener exactamente 13 elementos (la fecha no se cuenta porque usa CURRENT_TIMESTAMP)
        $consu->execute([
            $inpNombreBPM,          // 1. nombre
            $QRCEDULA,              // 2. cedula
            $inpCargoBPM,           // 3. cargo
            $inpCcostoBPM,          // 4. ccosto
            $sfBPM,                 // 5. verificacion
            $pcBPM,                 // 6. cumplimiento
           
            $responsableFrenteBPM,  // 7. responsable
            $apruebaFrenteBPM,      // 8. aprueba
            $firmabpm,              // 9. firma
            $sfBPM1,                // 10. correctivo
            $planta,                // 11. planta
            $area                   // 12. area
        ]);

        if ($consu->rowCount()) {
            $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        }
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error en BD: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }

    header('Location: ../../FRONTED/HTML/FOR-S-CCI-11.php');
    exit;
}
?>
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

/* VEHICULO POLLO Y PAVO EN PIE*/
if (isset($_POST["formbienestar"])) {
    // ... (Captura de variables) ...
    $bienestar1 = $_POST["bienestar1"];
    $bienestar2 = $_POST["bienestar2"];
    $bienestar3 = $_POST["bienestar3"];
    $bienestar4 = $_POST["bienestar4"];
    $bienestar5 = $_POST["bienestar5"];
    $bienestar6 = $_POST["bienestar6"];
    $bienestar7 = $_POST["bienestar7"];
    $aprobo = $_POST["aprobo"];
    $bienestar9 = $_POST["bienestar9"];
    $bienestar10 = $_POST["bienestar10"];
    $bienestar11 = $_POST["bienestar11"];
    $bienestar12 = $_POST["bienestar12"];
    $bienestar13 = $_POST["bienestar13"];
    $bienestar14 = $_POST["bienestar14"];
    $bienestar15 = $_POST["bienestar15"];
    $bienestar16 = $_POST["bienestar16"];
    $bienestar17 = $_POST["bienestar17"];
    $bienestar18 = $_POST["bienestar18"];
    $bienestar19 = $_POST["bienestar19"];
    $bienestar20 = $_POST["bienestar20"];
    $granja = $_POST["granjas"];
    $verifico = $_POST["verifico"];
    $tipoave = $_POST["tipoAves"];


    try {
        // ... (Tu código de INSERT) ...
        $sql = "INSERT INTO `for_s_cc_35_bienestar_animal`
                (`fecha`, `hora`, `bienestar1`, `bienestar2`, `bienestar3`, `bienestar4`, `bienestar5`, `bienestar6`, `bienestar7`, `aprobo`, `bienestar9`, `bienestar10`, `bienestar11`, `bienestar12`, `bienestar13`, `bienestar14`, `bienestar15`, `bienestar16`, `bienestar17`, `bienestar18`, `bienestar19`,`bienestar20`, `granja`, `verifico`, `tipoAves`)
                VALUES (CURRENT_DATE(), now(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?,?,?,?)";

        $bienestaranimal = $bdc->prepare($sql);
        $bienestaranimal->execute([
            $bienestar1,
            $bienestar2,
            $bienestar3,
            $bienestar4,
            $bienestar5,
            $bienestar6,
            $bienestar7,
            $aprobo,
            $bienestar9,
            $bienestar10,
            $bienestar11,
            $bienestar12,
            $bienestar13,
            $bienestar14,
            $bienestar15,
            $bienestar16,
            $bienestar17,
            $bienestar18,
            $bienestar19,
            $bienestar20,

            $granja,
            $verifico,
            $tipoave
           
        ]);

        if ($bienestaranimal->rowCount()) {
            $_SESSION["mensaje"] = "Reporte de Bienestar Animal guardado correctamente.";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        } else {
            $_SESSION["mensaje"] = "No se pudo enviar el reporte.";
            $_SESSION["tipo"] = "warning"; // Cambiado a 'warning' si no afecta filas
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }
        
    } catch (PDOException $e) {
        $_SESSION["mensaje"] = "Error de Conexión o Base de Datos: " . $e->getMessage(); // Mensaje más claro
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }
    
    // REDIRECCIÓN OBLIGATORIA DE VUELTA A LA PÁGINA DEL FORMULARIO
    // ESTA LÍNEA HACE QUE LA PÁGINA SE RECARGUE Y MUESTRE EL MENSAJE DE SESIÓN
    header('Location: ../../FRONTED/HTML/FOR-S-CCI-35.php');
    exit; // Detiene la ejecución para asegurar que la redirección funcione

}

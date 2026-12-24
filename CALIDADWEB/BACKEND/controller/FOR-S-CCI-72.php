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
if (isset($_POST["formRetiroVehiculo"])) {
    // ... (Captura de variables) ...
    $placaVehiculoestado = $_POST["placaVehiculoestado"];
    $horavehiculo = $_POST["horavehiculo"];
    $retiroEstadovehiculo = $_POST["retiroEstadovehiculo"];
    $retiroAccionesestado = $_POST["retiroAccionesestado"] ?? '';
    $retiroResponsablesestado = $_POST["retiroResponsablesestado"];
    $retiroVerificaestado = $_POST["retiroVerificaestado"];
    $retiroAproboestado = $_POST["retiroAproboestado"];

    try {
        // ... (Tu código de INSERT) ...
        $sql = "INSERT INTO `for_s_cci_72_retiro_solidos_enjuague_vehiculo`
                (`fecha`, `hora`, `placa`, `retiro_enjuague`, `acciones`, `responsables`, `verifica`,`aprobo`)
                VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?)";

        $RetiroVehiculo = $bdc->prepare($sql);
        $RetiroVehiculo->execute([
            $horavehiculo,
            $placaVehiculoestado,        
            $retiroEstadovehiculo,
            $retiroAccionesestado,
            $retiroResponsablesestado,
            $retiroVerificaestado,
            $retiroAproboestado
        ]);

        if ($RetiroVehiculo->rowCount()) {
            $_SESSION["mensaje"] = "Registro de Retiro de Sólidos y Enjuague del Vehículo realizado correctamente.";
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
    header('Location: ../../FRONTED/HTML/FOR-S-CCI-72.php');
    exit; // Detiene la ejecución para asegurar que la redirección funcione

}

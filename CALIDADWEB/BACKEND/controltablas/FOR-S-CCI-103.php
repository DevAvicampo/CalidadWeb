<?php
// 1. Iniciar el búfer para evitar errores de cabeceras
ob_start(); 

// 2. Cabeceras
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

// Recibir la opción por POST o GET para probar más fácil
$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : (isset($_GET["opcion"]) ? $_GET["opcion"] : "");

try {
    if ($opcion == 52) {
        $conexion = $objeto->Conectar();
        // Nota: Asegúrate de que la tabla 'material_extrano' tenga datos en los últimos 2 meses
        $consulta = "SELECT * FROM `material_extrano` WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY id DESC";

        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

        // Si data es null, enviamos array vacío para que DataTables no explote
        if (!$data) { $data = []; }

        echo json_encode(["data" => $data], JSON_UNESCAPED_UNICODE);
        exit();
    } else {
        // Si no es la opción 52, enviamos estructura básica
        echo json_encode(["data" => [], "message" => "Opción no válida"], JSON_UNESCAPED_UNICODE);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}


<?php
// Desactivar visualización de errores directos para no romper el JSON de DataTables
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';

try {
    $objeto = new Conexion();
    $conexion = $objeto->Conectar();

    $opcion = $_POST["opcion"] ?? 0;
    $id = $_POST['id'] ?? null;
    $response = null;

    switch ($opcion) {

        case 61:  // ← MOSTRAR PREPARACION SALMUERA (Últimos 2 meses)
            $consulta = "SELECT * FROM `for-e-cci-12_preparacion_salmuera` 
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $response = $resultado->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 1: // ELIMINAR
            if (!$id) {
                $response = ["error" => "ID no enviado"];
            } else {
                $stmt = $conexion->prepare("DELETE FROM `for-e-cci-12_preparacion_salmuera` WHERE id=?");
                $stmt->execute([$id]);
                $response = ["status" => "success"];
            }
            break;

        case 2: // ACTUALIZAR DINÁMICO
            if (!$id) {
                $response = ["error" => "ID no enviado"];
            } else {
                $camposPermitidos = [
                    'fecha', 'hora', 'lote', 'kg', 'litros', 
                    'temp', 'observaciones', 'responsable', 'aprobo'
                ];

                $campos = [];
                $valores = [];

                foreach ($camposPermitidos as $campo) {
                    if (isset($_POST[$campo])) {
                        $campos[] = "`$campo` = ?";
                        $valores[] = $_POST[$campo];
                    }
                }

                if (empty($campos)) {
                    $response = ["error" => "No hay datos para actualizar"];
                } else {
                    $valores[] = $id;
                    $sql = "UPDATE `for-e-cci-12_preparacion_salmuera` SET ".implode(", ", $campos)." WHERE id=?";
                    $stmt = $conexion->prepare($sql);
                    $stmt->execute($valores);
                    $response = ["status" => "success"];
                }
            }
            break;

        default:
            $response = []; // Respuesta vacía si no hay opción válida
            break;
    }

    // Único lugar donde se imprime el JSON
    echo json_encode($response !== null ? $response : [], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Si hay un error de base de datos, lo enviamos correctamente formateado
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    $conexion = null;
}
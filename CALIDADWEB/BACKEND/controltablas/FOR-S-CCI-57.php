<?php
// 1. Limpiar cualquier salida previa para evitar caracteres extra
ob_start();
header('Content-Type: application/json; charset=utf-8');

// 2. Ocultar errores para que no ensucien el JSON, pero capturarlos en el Catch
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = $_POST['id'] ?? null;

try {
    switch ($opcion) {

        // ================== MOSTRAR ==================
        case 16:
            // OJO: Verifica si en tu DB es "Fecha" (F mayúscula) o "fecha"
            $consulta = "SELECT * FROM `02sqr-f01-devoluciones` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            // Importante: Si no hay datos, enviar array vacío []
            echo json_encode($data ? $data : [], JSON_UNESCAPED_UNICODE);
            break;

        // ================== ELIMINAR ==================
        case 1:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no enviado"]);
                break;
            }
            $stmt = $conexion->prepare("DELETE FROM `02sqr-f01-devoluciones` WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["status" => "success"]);
            break;

        // ================== ACTUALIZAR ==================
        case 2:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no enviado"]);
                break;
            }

            $camposPermitidos = [
                'fecha', 'tipo_devol', 'producto', 'documento', 'nit', 
                'cliente', 'cantidad', 'unidad', 'lote', 'fv', 
                'temperatura', 'destino', 'causa_dest', 'causa', 'placa', 
                'ruta', 'vendedor', 'calidad', 'despachos', 'observacion'
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    // Usamos backticks `` por seguridad en los nombres de columnas
                    $campos[] = "`$campo` = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if (empty($campos)) {
                echo json_encode(["status" => "error", "message" => "No hay datos para actualizar"]);
                break;
            }

            $valores[] = $id; // El ID para el WHERE
            $sql = "UPDATE `02sqr-f01-devoluciones` SET " . implode(", ", $campos) . " WHERE id = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);

            echo json_encode(["status" => "success"]);
            break;

        default:
            echo json_encode(["status" => "error", "message" => "Opción no válida"]);
            break;
    }

} catch (Exception $e) {
    // Si algo falla, enviamos el error real en formato JSON
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conexion = null;
ob_end_flush(); // Enviar todo el contenido limpio
?>
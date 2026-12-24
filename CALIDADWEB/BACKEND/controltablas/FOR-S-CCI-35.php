<?php
// Evitar cualquier salida de texto antes del JSON
ob_start(); 
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Recibir la opción y el ID si existen
$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = isset($_POST['id']) ? $_POST['id'] : null;

try {
    switch ($opcion) {
        case 107: // LEER DATOS PARA DATATABLES
            $consulta = "SELECT * FROM `for_s_cc_35_bienestar_animal` 
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            
            // Importante: DataTables espera un array, si está vacío mandamos []
            echo json_encode($data ? $data : [], JSON_UNESCAPED_UNICODE);
            break;

        case 1: // ELIMINAR
            if ($id) {
                $consulta = "DELETE FROM for_s_cc_35_bienestar_animal WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 2: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado para actualizar"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            
            // Lista de campos que coinciden con tu base de datos y tu AJAX
            $camposPermitidos = [
                    'fecha', 'hora', 'tipoAves', 
                    'bienestar1', 'bienestar2', 'bienestar3', 'bienestar4', 'bienestar5', 
                    'bienestar6', 'bienestar7', 'bienestar9', 'bienestar10', 'bienestar11', 
                    'bienestar12', 'bienestar13', 'bienestar14', 'bienestar15', 'bienestar16', 
                    'bienestar17', 'bienestar18', 'bienestar19','granja','bienestar20',
                    'verifico', 'aprobo'
                ];
            
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }
            
            if (count($campos) > 0) {
                $consulta = "UPDATE for_s_cc_35_bienestar_animal SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No se recibieron datos para actualizar"]);
            }
            break;

        default:
            echo json_encode(["error" => "Opción $opcion no válida"]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

$conexion = null;
ob_end_flush(); // Envía el contenido del buffer
?>
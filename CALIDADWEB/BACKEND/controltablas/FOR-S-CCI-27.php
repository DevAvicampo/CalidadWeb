<?php
// 1. Limpieza total de salida previa
if (ob_get_level()) ob_end_clean();
ob_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = isset($_POST['id']) ? $_POST['id'] : null;

try {
    switch ($opcion) {
        case 38: // LEER
            // IMPORTANTE: Se agregaron comillas invertidas `auditoria-proceso` porque el guion causa error SQL
            $consulta = "SELECT `id`, `planta`, `area`, `categorias`, `aspectosCategoria`, `valorPorcentaje`,`observaciones`,`fecha_creacion`,`calidadResponsable`,`firma`, `aprobo`,`observaciones_categoria`,`porcentaje_categoria`
                         FROM `auditoria-proceso`
                         WHERE fecha_creacion BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            // DataTables espera un objeto o un array. Si no hay datos, enviamos array vacío.
            echo json_encode($data ? $data : [], JSON_UNESCAPED_UNICODE);
            break;

        case 39: // ELIMINAR
            if ($id) {
                // Se agregan comillas invertidas a la tabla
                $consulta = "DELETE FROM `auditoria-proceso` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 40: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            $camposPermitidos = [
                'fecha_creacion', 'area', 'categorias', 'aspectosCategoria',
                'valorPorcentaje', 'porcentaje_categoria', 'observaciones_categoria',
                'observaciones', 'calidadResponsable','aprobo'
            ];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo"; // Comillas invertidas en campos
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                // Se agregan comillas invertidas a la tabla
                $consulta = "UPDATE `auditoria-proceso` SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay datos para actualizar"]);
            }
            break;

        default:
            echo json_encode(["error" => "Opción $opcion no válida"]);
            break;
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

// Cerramos conexión de forma segura
$conexion = null;
?>

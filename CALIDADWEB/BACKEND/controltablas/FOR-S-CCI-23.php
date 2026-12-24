<?php
// Asegurar que no haya salida previa y definir tipo de contenido
ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;

try {
    switch ($opcion) {
        // ================= TABLA control_temperatura =================
        case 44:
            $consulta = "SELECT id, fecha, planta, area, temperatura, hora, correctivas, verificado, aprobo
                         FROM control_temperatura
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data ?: [], JSON_UNESCAPED_UNICODE);
            break;

        case 45: // ELIMINAR registro de control_temperatura
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $consulta = "DELETE FROM control_temperatura WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([':id' => $id]);
            echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            break;

        case 46: // ACTUALIZAR registro de control_temperatura
            $id = $_POST['id'];
            $campos = [];
            $valores = [':id' => $id];

            $camposPermitidos = ['fecha', 'hora', 'area', 'temperatura', 'correctivas', 'verificado', 'aprobo'];
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE control_temperatura SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

        // ================= TABLA control_temperatura_23 =================
        case 49: // LEER registros de control_temperatura_23
            $consulta = "SELECT id, fecha, area, temperatura, hora, correctivas, verificado, aprobo
                         FROM control_temperatura_23
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -6 MONTH) AND NOW()
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data ?: [], JSON_UNESCAPED_UNICODE);
            break;

        case 50: // ELIMINAR registro de control_temperatura_23
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $consulta = "DELETE FROM control_temperatura_23 WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([':id' => $id]);
            echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            break;

        case 51: // ACTUALIZAR registro de control_temperatura_23
            $id = $_POST['id'];
            $campos = [];
            $valores = [':id' => $id];

            $camposPermitidos = ['fecha', 'hora', 'area', 'temperatura', 'correctivas', 'verificado', 'aprobo'];
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE control_temperatura_23 SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

        // ================= OPCIÓN NO VÁLIDA =================
        default:
            echo json_encode(["error" => "Opción no válida"]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

$conexion = null;

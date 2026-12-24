<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexiones/config_bd.php';

$objeto = new Conexion();
$conexion = $objeto->Conectar();
$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
// ===================== INSPECCIÓN OPERATIVA (inspeccionpoes2) =====================
        case 39: // Cargar datos
            $consulta = "SELECT * FROM `inspeccionpoes2`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            // Convertir firma BLOB a base64
            foreach ($data as &$fila) {
                if (!empty($fila["firma"])) {
                    $fila["firma"] = "data:image/png;base64," . base64_encode($fila["firma"]);
                } else {
                    $fila["firma"] = "Sin firma";
                }
            }
            echo json_encode(["data" => $data], JSON_UNESCAPED_UNICODE);
            break;

        case 45: // Eliminar registro de inspeccionpoes2
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id > 0) {
                $consulta = "DELETE FROM `inspeccionpoes2` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                $resultado->execute();
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID inválido"]);
            }
            break;

        case 46: // Actualizar registro de inspeccionpoes2 (todos los campos)
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id === 0) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            // Obtener todas las columnas de la tabla para saber qué campos actualizar
            $stmt = $conexion->query("DESCRIBE `inspeccionpoes2`");
            $columnas = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $campos = [];
            $valores = [];
            foreach ($columnas as $col) {
                if ($col !== 'id' && isset($_POST[$col])) {
                    $campos[] = "`$col` = :$col";
                    $valores[$col] = $_POST[$col];
                }
            }

            if (count($campos) > 0) {
                $sql = "UPDATE `inspeccionpoes2` SET " . implode(", ", $campos) . " WHERE id = :id";
                $stmt = $conexion->prepare($sql);
                foreach ($valores as $campo => $valor) {
                    $stmt->bindValue(":$campo", $valor);
                }
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

// ===================== DESINFECCIÓN (desinfeccionpoes) ==============================================
        case 40: // Cargar datos
            $consulta = "SELECT *  FROM `desinfeccionpoes`
            WHERE fecha_desinfeccion BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
            ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(["data" => $data], JSON_UNESCAPED_UNICODE);
            break;

        case 41: // Eliminar registro de desinfeccionpoes
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id > 0) {
                $consulta = "DELETE FROM `desinfeccionpoes` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                $resultado->execute();
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID inválido"]);
            }
            break;

        case 42: // Actualizar registro de desinfeccionpoes
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id === 0) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            // Campos permitidos para esta tabla
            $camposPermitidos = ['fecha_Desinfeccion', 'Areas', 'Desinfectante',
                                 'Observaciones', 'Concentracion', 'responsable_Desinfeccion', 'aprobo'];
            $campos = [];
            $valores = [];
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo";
                    $valores[$campo] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $sql = "UPDATE `desinfeccionpoes` SET " . implode(", ", $campos) . " WHERE id = :id";
                $stmt = $conexion->prepare($sql);
                foreach ($valores as $campo => $valor) {
                    $stmt->bindValue(":$campo", $valor);
                }
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

        default:
            echo json_encode(["error" => "Opción no válida"]);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(["error" => "Error de base de datos: " . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(["error" => "Error general: " . $e->getMessage()]);
}

$conexion = null;
?>

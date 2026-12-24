<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexiones/config_bd.php';

$objeto = new Conexion();
$conexion = $objeto->Conectar();
$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        // ===================== INSPECCIÓN OPERATIVA (liberacion_for_s_cci_75) =====================
        case 39: // Cargar datos
            $consulta = "SELECT * FROM `liberacion_for_s_cci_75` 
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
  
            echo json_encode(["data" => $data], JSON_UNESCAPED_UNICODE);
            break;

        case 45: // Eliminar registro de liberacion_for_s_cci_75
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id > 0) {
                $consulta = "DELETE FROM `liberacion_for_s_cci_75` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                $resultado->execute();
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID inválido"]);
            }
            break;

        case 46: // Actualizar registro de liberacion_for_s_cci_75 (todos los campos)
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id === 0) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }
            
            // Obtener todas las columnas de la tabla para saber qué campos actualizar
            $stmt = $conexion->query("DESCRIBE `liberacion_for_s_cci_75`");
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
                $sql = "UPDATE `liberacion_for_s_cci_75` SET " . implode(", ", $campos) . " WHERE id = :id";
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

    }
} catch (PDOException $e) {
    echo json_encode(["error" => "Error de base de datos: " . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(["error" => "Error general: " . $e->getMessage()]);
}

$conexion = null;
?>
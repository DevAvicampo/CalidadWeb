<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        case 37: // LISTAR DATOS
            $consulta = "SELECT id, fecha, producto, lote_producto_terminado, fecha_de_vencimiento, 
                        cantidad_unidades, registro_sanitario, material_de_empaque, 
                        lote_material_de_empaque, observacion, responsable, verifica, aprobo 
                        FROM `for-e-ctr-122-control-material-empaque` ORDER BY id DESC";
            
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 38: // ACTUALIZAR (EDITAR)
            $id = $_POST['id'];
            
            // Construir dinámicamente la consulta UPDATE
            $campos = [];
            $valores = [];
            
            $camposPermitidos = ['fecha', 'producto', 'lote_producto_terminado', 'fecha_de_vencimiento', 
                                'cantidad_unidades', 'registro_sanitario', 'material_de_empaque', 
                                'lote_material_de_empaque', 'observacion', 'responsable', 'verifica', 'aprobo'];
            
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[$campo] = $_POST[$campo];
                }
            }
            
            if (count($campos) > 0) {
                $consulta = "UPDATE `for-e-ctr-122-control-material-empaque` SET " . 
                           implode(", ", $campos) . " WHERE id = :id";
                
                $resultado = $conexion->prepare($consulta);
                
                foreach ($valores as $campo => $valor) {
                    $resultado->bindValue(":$campo", $valor);
                }
                $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                
                $resultado->execute();
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

        case 39: // ELIMINAR
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $consulta = "DELETE FROM `for-e-ctr-122-control-material-empaque` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $id, PDO::PARAM_INT);
            $resultado->execute();
            
            echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            break;

        default:
            echo json_encode([]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
$conexion = null;
?>
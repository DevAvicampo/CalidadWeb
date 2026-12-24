<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        case 68:  // LISTAR
            // Las imágenes en base64 hacen que fetchAll + json_encode agoten la memoria,
            // así que se consulta sin buffer y se envía fila por fila.
            $conexion->setAttribute(Pdo\Mysql::ATTR_USE_BUFFERED_QUERY, false);
            $consulta = "SELECT * FROM `for_i_cci_95_rotura_condicion`
                        WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                        ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            echo "[";
            $primero = true;
            while ($fila = $resultado->fetch(PDO::FETCH_ASSOC)) {
                echo ($primero ? "" : ",") . json_encode($fila, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
                $primero = false;
            }
            echo "]";
            $resultado->closeCursor();
            break;

        case 69:  // ELIMINAR
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $consulta = "DELETE FROM `for_i_cci_95_rotura_condicion` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $id, PDO::PARAM_INT);
            $resultado->execute();
            echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            break;

        case 70:  // ACTUALIZAR
            $id = $_POST['id'];
            $campos = [];
            $valores = [];

            $camposPermitidos = ['fecha', 'hora', 'planta_recondi', 'areas_recondi', 'tipo_reporte',
                                'tipos_reportes', 'preguntas_rotura', 'decripcion', 'nombre_proceso',
                                'nombre_calidad', 'area_liberada', 'area_siono', 'descripcion_extra',
                                'descripcion_extra1', 'descripcion_extra2', 'descripcion_extra3',
                                'descripcion_extra4', 'descripcion_extra5', 'descripcion_extra6',
                                'descripcion_extra7', 'descripcion_extra8', 'descripcion_extra9',
                                'fecha_despues', 'hora_despues'];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[$campo] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE `for_i_cci_95_rotura_condicion` SET " .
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

        case 71:  // CARGAR POR ID (mantener para compatibilidad)
            $id = $_POST['id'];
            $consulta = "SELECT * FROM `for_i_cci_95_rotura_condicion` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);
            $data = $resultado->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 72:  // CIERRE COMPLETO (mantener para compatibilidad)
            $id = $_POST['id'];
            $imagen_a_guardar1 = $_POST['img_condicion1'];
            $descripcion_cierre = $_POST['descripcion_extra2'];
            $area_liberada = $_POST['area_liberada'];
            $area_siono = $_POST['area_siono'];

            $consulta = "UPDATE `for_i_cci_95_rotura_condicion`
                        SET fecha_despues = CURRENT_DATE(),
                            hora_despues = NOW(),
                            img_condicion1 = ?,
                            descripcion_extra2 = ?,
                            area_liberada = ?,
                            area_siono = ?
                        WHERE id = ?";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute([
                $imagen_a_guardar1,
                $descripcion_cierre,
                $area_liberada,
                $area_siono,
                $id
            ]);

            echo json_encode(["success" => true]);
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

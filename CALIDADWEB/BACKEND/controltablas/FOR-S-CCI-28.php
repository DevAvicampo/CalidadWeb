<?php
ob_start(); 
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = isset($_POST['id']) ? $_POST['id'] : null;

// Nombre de la tabla centralizado para evitar errores de escritura
$tabla = "`02tz-f01 temp_produc_despa`";

try {
    switch ($opcion) {
        case 17: // LEER
            $consulta = "SELECT * FROM $tabla WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -8 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 1: // ELIMINAR
            if ($id) {
                $consulta = "DELETE FROM $tabla WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 2: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            $camposPermitidos = [
                'fecha', 'hora', 'tempAmbiente', 'destino', 'placas',
                'producto1', 'lote1', 'vencimiento1', 'temperatura1',
                'producto2', 'lote2', 'vencimiento2', 'temperatura2',
                'producto3', 'lote3', 'vencimiento3', 'temperatura3',
                'producto4', 'lote4', 'vencimiento4', 'temperatura4',
                'producto5', 'lote5', 'vencimiento5', 'temperatura5',
                'producto6', 'lote6', 'vencimiento6', 'temperatura6',
                'producto7', 'lote7', 'vencimiento7', 'temperatura7',
                'producto8', 'lote8', 'vencimiento8', 'temperatura8',
                'producto9', 'lote9', 'vencimiento9', 'temperatura9',
                'producto10', 'lote10', 'vencimiento10', 'temperatura10',
                'producto11', 'lote11', 'vencimiento11', 'temperatura11',
                'producto12', 'lote12', 'vencimiento12', 'temperatura12',
                'producto13', 'lote13', 'vencimiento13', 'temperatura13',
                'producto14', 'lote14', 'vencimiento14', 'temperatura14',
                'producto15', 'lote15', 'vencimiento15', 'temperatura15',
                'producto16', 'lote16', 'vencimiento16', 'temperatura16',
                'producto17', 'lote17', 'vencimiento17', 'temperatura17',
                'realizo', 'observacion', 'correctivo', 'aprobo'
            ];
            
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }
            
            if (count($campos) > 0) {
                $consulta = "UPDATE $tabla SET " . implode(", ", $campos) . " WHERE id = :id";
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
    // Si algo falla, limpiamos el buffer para que solo salga el error JSON
    ob_clean();
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

$conexion = null;
?>
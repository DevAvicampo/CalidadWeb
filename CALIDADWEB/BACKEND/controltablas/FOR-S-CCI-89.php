<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    $conexion = $objeto->Conectar();

    switch ($opcion) {
        case 1: // LISTAR
            $consulta = "SELECT * FROM `02hc-f01 verificaciones` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY ID DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 3: // ELIMINAR (Coincide con tu AJAX opcion: 50)
            $ID = $_POST['id'] ?? 0; // El AJAX envía 'id' en minúscula dentro del objeto data
            $consulta = "DELETE FROM `02hc-f01 verificaciones` WHERE ID = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$ID]);
            echo json_encode(["status" => "success"]);
            break;

        case 4: // ACTUALIZAR (Coincide con tu AJAX opcion: 51)
            $ID = $_POST['id'] ?? null; // Recibimos el ID que enviamos en datosActualizados
            
            $camposPermitidos = [
                'Fecha',
                'HORA',
                'TIPOAVE',
                'C1',
                'C2',
                'C3',
                'C4',
                'C5',
                'C6',
                'C7',
                'C8',
                'C9',
                'C10',
                'C11',
                'C12',
                'C13',
                'C14',
                'C15',
                'C16',
                'C17',
                'Trazabilidad',
                'TempPromedio',
                'OBSERVACIONES',
                'RESPONS_OBSER',
                'aprobo',
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if ($campos && $ID) {
                $valores[] = $ID;
                $consulta = "UPDATE `02hc-f01 verificaciones` SET " . implode(", ", $campos) . " WHERE ID = ?";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "Faltan datos o ID"]);
            }
            break;
        case 2: // LISTAR
            $consulta = "SELECT * FROM `02hc-f01` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY ID DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 6: // ELIMINAR (Coincide con tu AJAX opcion: 50)
            $ID = $_POST['id'] ?? 0; // El AJAX envía 'id' en minúscula dentro del objeto data
            $consulta = "DELETE FROM `02hc-f01` WHERE ID = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$ID]);
            echo json_encode(["status" => "success"]);
            break;

        case 7: // ACTUALIZAR (Coincide con tu AJAX opcion: 51)
            $ID = $_POST['id'] ?? null; // Recibimos el ID que enviamos en datosActualizados
            
            $camposPermitidos = [
                'Fecha',
                'HORA',
                'TIPO_AVE',
                'C1',
                'C2',
                'C3',
                'C4',
                'C5',
                'C6',
                'C7',
                'C8',
                'C9',
                'C10',
                'TEMP_PROM',
                'PORCENT_CUMPLI',
                'PH',
                'TEMP_PRECHILL',
                'REGISCLORO',
                'RESPONS',
                'CODIGO',
                'observaciones',
                'aprobo',
                
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if ($campos && $ID) {
                $valores[] = $ID;
                $consulta = "UPDATE `02hc-f01` SET " . implode(", ", $campos) . " WHERE ID = ?";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "Faltan datos o ID"]);
            }
            break;

        default:
            echo json_encode(["status" => "no_option"], JSON_UNESCAPED_UNICODE);
            break;
    }

    $conexion = null;

} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
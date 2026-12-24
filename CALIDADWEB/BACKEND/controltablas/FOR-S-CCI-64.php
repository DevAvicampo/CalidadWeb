<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        // =====================================================
        // CASOS ORIGINALES 20 a 34 (SOLO CONSULTAS)
        // =====================================================
        case 20:
            # plataforma 1
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '1' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 21:
            # escaldados 14
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '2' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 22:
            # evisceracion 2
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '3' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 23:
            # empaque de visceras 3
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '4' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 24:
            # enfriamiento y seleccion 4
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '5' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 25:
            # Deshuesado y fileteo 5
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '6' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 26:
            # desprese y marinado 6
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '7' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 27:
            # fileteo pavo 7
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '8' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 28:
            # pos proceso 8
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '9' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 29:
            # cuarto hielo y salmuera 9
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '10' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 30:
            # alimentacion 10
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '11' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 31:
            # canastilla 11
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '12' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 32:
            # lavanderia 12
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '13' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 33:
            # area 14
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 pre_operativo` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() AND area = '14' ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 34:
            # preope_variable
            $conexion = $objeto->Conectar();
            $consulta =
                "SELECT * FROM `02ld-f01 preope_variable` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        // =====================================================
        // NUEVOS CASOS PARA EDITAR Y ELIMINAR (solo para el 64)
        // =====================================================
        case 40: // Eliminar registro
            $conexion = $objeto->Conectar();
            $id = $_POST['id'] ?? 0;
            $tipo = $_POST['tipo'] ?? ''; // 'preoperativo' o 'variable'

            if ($tipo === 'variable') {
                $tabla = "`02ld-f01 preope_variable`";
            } else {
                $tabla = "`02ld-f01 pre_operativo`";
            }

            $consulta = "DELETE FROM $tabla WHERE Id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $id, PDO::PARAM_INT);
            $resultado->execute();

            echo json_encode(["success" => true]);
            $conexion = null;
            break;

        case 41: // Actualizar registro
            $conexion = $objeto->Conectar();
            $id = $_POST['id'] ?? 0;
            $tipo = $_POST['tipo'] ?? '';

            // Campos permitidos para cada tabla
            $camposPreoperativo = ['fecha', 'superficie', 'novedad', 'observacion', 'cumplimiento', 'cTotal', 'calidad', 'correccion', 'respon_invima', 'aprobo'];
            $camposVariable = ['fecha', 'ptoMuestreo', 'hora', 'cloro', 'desinf', 'esteriliza'];

            $tabla = ($tipo === 'variable') ? "`02ld-f01 preope_variable`" : "`02ld-f01 pre_operativo`";
            $camposPermitidos = ($tipo === 'variable') ? $camposVariable : $camposPreoperativo;

            $sets = [];
            $params = [':id' => $id];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $sets[] = "$campo = :$campo";
                    $params[":$campo"] = $_POST[$campo];
                }
            }

            if (empty($sets)) {
                echo json_encode(["error" => "No hay campos para actualizar"]);
                break;
            }

            $consulta = "UPDATE $tabla SET " . implode(', ', $sets) . " WHERE Id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute($params);

            echo json_encode(["success" => true]);
            $conexion = null;
            break;

        default:
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
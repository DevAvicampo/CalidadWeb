<?php
// 1. Evitar que cualquier warning de PHP rompa el JSON
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';

try {
    $objeto = new Conexion();
    $conexion = $objeto->Conectar();

    // Captura de variables base
    $opcion = $_POST["opcion"] ?? 0;
    $id = $_POST['id'] ?? null;
    $response = null; // Variable única para la respuesta

    switch ($opcion) {

        case 65: // MOSTRAR ÚLTIMOS 2 MESES
            $consulta = "SELECT * FROM `for_e_cci_13_control_contramuestra` 
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $response = $resultado->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 66: // BUSCAR POR ID
            if (!$id) throw new Exception("ID no proporcionado");
            $consulta = "SELECT * FROM `for_e_cci_13_control_contramuestra` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);
            $response = $resultado->fetch(PDO::FETCH_ASSOC);
            break;

        case 67: // ACTUALIZACIÓN RÁPIDA (CASO ESPECÍFICO)
            if (!$id) throw new Exception("ID no enviado");
            $consulta = "UPDATE `for_e_cci_13_control_contramuestra` 
                        SET color = ?, olor = ?, empaque = ?, apariencia = ?, temperatura = ?, 
                            dias_almace = ?, peso_final = ?, acciones_correcti = ?, veri_por = ?, aprobado = ? 
                        WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([
                $_POST['color'], $_POST['olor'], $_POST['empaque'], $_POST['apariencia'], 
                $_POST['temperatura'], $_POST['dias'], $_POST['peso_final'], 
                $_POST['acciones'], $_POST['verificado'], $_POST['aprobado'], $id
            ]);
            $response = ["success" => true];
            break;

        case 1: // ELIMINAR
            if (!$id) throw new Exception("ID no enviado");
            $stmt = $conexion->prepare("DELETE FROM `for_e_cci_13_control_contramuestra` WHERE id=?");
            $stmt->execute([$id]);
            $response = ["status" => "success"];
            break;

        case 2: // ACTUALIZAR DINÁMICO
            if (!$id) throw new Exception("ID no enviado");
            
            $camposPermitidos = [
                'fecha', 'hora', 'producto', 'lote', 'fecha_produ', 'fecha_venci', 
                'peso_inicial', 'color', 'olor', 'empaque', 'apariencia', 
                'temperatura', 'dias_almace', 'peso_final', 'acciones_correcti', 
                'veri_por', 'aprobado'
            ];
            
            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if (empty($campos)) throw new Exception("No hay datos para actualizar");

            $valores[] = $id; // El ID va al final para el WHERE
            $sql = "UPDATE `for_e_cci_13_control_contramuestra` SET " . implode(", ", $campos) . " WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);
            $response = ["status" => "success"];
            break;

        default:
            $response = ["error" => "Opción no válida", "opcion_recibida" => $opcion];
            break;
    }

    // SALIDA ÚNICA DE JSON
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    // Si algo falla, devolvemos el error en formato JSON
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    $conexion = null; // Cerrar conexión
}
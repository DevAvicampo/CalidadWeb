<?php
// Bloqueamos cualquier error de texto que pueda ensuciar el JSON
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';

try {
    $objeto = new Conexion();
    $conexion = $objeto->Conectar();

    $opcion = $_POST["opcion"] ?? 0;
    $id = $_POST['id'] ?? null;
    $response = null;

    switch ($opcion) {

        case 35: // MOSTRAR BPM
            // DATE(fecHora) AS fecHora reemplaza la columna original: solo fecha, sin hora
            $consulta = "SELECT *, DATE(fecHora) AS fecHora FROM `02ees_f02_frente_bpm`
                         WHERE fechora BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            // Guardamos en response, NO imprimimos aquí
            $response = $resultado->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 1: // ELIMINAR
            if (!$id) {
                $response = ["error" => "ID no enviado"];
            } else {
                $stmt = $conexion->prepare("DELETE FROM `02ees_f02_frente_bpm` WHERE id=?");
                $stmt->execute([$id]);
                $response = ["status" => "success"];
            }
            break;

        case 2: // ACTUALIZAR DINÁMICO
            if (!$id) {
                $response = ["error" => "ID no enviado"];
            } else {
                $camposPermitidos = [
                    'nombre', 'cedula', 'cargo', 'verificacion', 'cumplimiento',
                    'fecHora', 'responsable', 'aprueba', 'correctivo', 'planta', 'area'
                ];

                $campos = [];
                $valores = [];

                foreach ($camposPermitidos as $campo) {
                    if (isset($_POST[$campo])) {
                        $campos[] = "`$campo` = ?";
                        $valores[] = $_POST[$campo];
                    }
                }

                if (empty($campos)) {
                    $response = ["error" => "No hay datos para actualizar"];
                } else {
                    $valores[] = $id;
                    $sql = "UPDATE `02ees_f02_frente_bpm` SET " . implode(", ", $campos) . " WHERE id=?";
                    $stmt = $conexion->prepare($sql);
                    $stmt->execute($valores);
                    $response = ["status" => "success"];
                }
            }
            break;

        default:
            $response = [];
            break;
    }

    // --- LA ÚNICA SALIDA DE TODO EL SCRIPT ---
    if ($response === null) {
        echo json_encode([]);
    } else {
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    $conexion = null;
}

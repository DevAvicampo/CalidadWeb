<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    // 1. LA CONEXIÓN DEBE ESTAR AQUÍ (Afuera del switch)
    $conexion = $objeto->Conectar();

    switch ($opcion) {
        case 67: // LISTAR
            $consulta = "SELECT * FROM `for-e-cci-46-liberacion_frisby_tuneles` ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 76: // BUSCAR POR ID
            $id = $_POST['id'] ?? 0;
            $consulta = "SELECT * FROM `for-e-cci-46-liberacion_frisby_tuneles` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);
            $data = $resultado->fetch(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 68: // ELIMINAR
            $id = $_POST['id'] ?? 0;
            $consulta = "DELETE FROM `for-e-cci-46-liberacion_frisby_tuneles` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);
            echo json_encode(["status" => "success"]);
            break;

        case 69: // ACTUALIZAR
            $id = $_POST['id'] ?? null;
            $camposPermitidos = [
                'fecha', 'tunel', 'lote', 'hora_entrada', 'temp_inicial',
                'temp_ambiente', 'responsable', 'hora_salida', 'tempFinalPro',
                'tempAmbienFinal', 'liberado', 'verifico', 'aprobo'
            ];
            
            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if ($campos && $id) {
                $valores[] = $id;
                $consulta = "UPDATE `for-e-cci-46-liberacion_frisby_tuneles` SET " . implode(", ", $campos) . " WHERE id = ?";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "Faltan datos o ID"]);
            }
            break;

        default:
            // EL DEFAULT SIEMPRE AL FINAL
            echo json_encode(["status" => "no_option"], JSON_UNESCAPED_UNICODE);
            break;
    }

    // Cerrar conexión
    $conexion = null;

} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
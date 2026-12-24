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
        case 41: // LISTAR
            $consulta = "SELECT * FROM `defectos_salida_chiller` WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY ID DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 42: // ELIMINAR (Coincide con tu AJAX opcion: 50)
            $ID = $_POST['id'] ?? 0; // El AJAX envía 'id' en minúscula dentro del objeto data
            $consulta = "DELETE FROM `defectos_salida_chiller` WHERE ID = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$ID]);
            echo json_encode(["status" => "success"]);
            break;

        case 43: // ACTUALIZAR (Coincide con tu AJAX opcion: 51)
            $ID = $_POST['id'] ?? null; // Recibimos el ID que enviamos en datosActualizados
            
            $camposPermitidos = [
                'fecha',
                'granjas',
                'viaje',
                'tipo_ave',
                'porcentaje_granja',
                'porcentaje_proceso',
                'porcentaje_global',
                'verificado',
                'aprobo',
                'defectos_granjas', 
                'deficiencia_proceso'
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
                $consulta = "UPDATE `defectos_salida_chiller` SET " . implode(", ", $campos) . " WHERE ID = ?";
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
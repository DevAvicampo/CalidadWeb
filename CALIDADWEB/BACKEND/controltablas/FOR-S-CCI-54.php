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
        case 75: // LISTAR
            $consulta = "SELECT * FROM `auditoria_almacen_pesaje` WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 76: // ELIMINAR
            $id = $_POST['id'] ?? 0;
            $consulta = "DELETE FROM `auditoria_almacen_pesaje` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);
            echo json_encode(["status" => "success"]);
            break;

        case 77: // ACTUALIZAR
            $id = $_POST['id'];
            $camposPermitidos = [
                'fecha',
                'planta',
                'area',
                'semana',
                'areaLimpia',
                'utensiliosEstado',
                'materialEmpaque',
                'almacenamientoInsumos',
                'insumosRotulo',
                'pilasEstibas',
                'elementosExtraños',
                'canecasDesignadas',
                'residuosOrganicos',
                'presenciaPlagas',
                'insumosPesados',
                'formulacionesEstablecidas',
                'registrosProcesos',
                'observacionControl',
                'accionesControl',
                'verificoControl',
                'aproboControl'
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if ($campos) {
                $valores[] = $id;
                $consulta = "UPDATE `auditoria_almacen_pesaje` SET " . implode(", ", $campos) . " WHERE id = ?";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "No hay datos"]);
            }
            break;

        default:
            // 2. EL DEFAULT SIEMPRE AL FINAL DE TODOS LOS CASES
            echo json_encode(["status" => "no_option"], JSON_UNESCAPED_UNICODE);
            break;
    }

    // Cerrar conexión
    $conexion = null;

} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>


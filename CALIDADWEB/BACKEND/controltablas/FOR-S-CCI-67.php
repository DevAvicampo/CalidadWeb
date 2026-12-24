<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = $_POST["opcion"] ?? "";

try {

    $conexion = $objeto->Conectar(); // ✅ CONEXIÓN GLOBAL

    switch ($opcion) {

        // ================= CONSULTAR =================
        case 60:
            $consulta = "SELECT * FROM `for-s-cci-67_desinfeccion_evisceracion`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data, JSON_UNESCAPED_UNICODE);
        break;

        // ================= ELIMINAR =================
        case 61:
            $id = $_POST['id'] ?? 0;

            $consulta = "DELETE FROM `for-s-cci-67_desinfeccion_evisceracion` WHERE id = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([$id]);

            echo json_encode(["status" => "success"]);
        break;

        // ================= ACTUALIZAR =================
        case 62:
            $id = $_POST['id'];

            $camposPermitidos = [
                'fecha','HoraInicio','HoraFin','evisceracion','colgado',
                'abdomen1','abdomen2','recuperacion','dsColgado',
                'higado','dcTolerancia','dsTolerancia',
                'correctivo','verifico','aprobo'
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
                $consulta = "UPDATE `for-s-cci-67_desinfeccion_evisceracion`
                             SET " . implode(", ", $campos) . " WHERE id = ?";

                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);

                echo json_encode(["status" => "success"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "No hay datos"]);
            }
        break;

        // ================= DEFAULT =================
        default:
            echo json_encode([]);
        break;
    }

} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()]);
}
?>

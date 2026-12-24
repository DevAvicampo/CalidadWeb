<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        case 59:  // LISTAR
            $consulta = "SELECT * FROM `FOR-S-CCI-82_verificacion_canastillas`
                        WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                        ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 60:  // ELIMINAR
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $consulta = "DELETE FROM `FOR-S-CCI-82_verificacion_canastillas` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $id, PDO::PARAM_INT);
            $resultado->execute();
            echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            break;

        case 61:  // ACTUALIZAR
            $id = $_POST['id'];
            $campos = [];
            $valores = [];

            $camposPermitidos = [
                'fecha',
                'planta',
                'hora',
                'area',
                'tipo_canasta',
                'n_verificadas',
                'n_conformes',
                'n_desinfectadas',
                'n_rechazada_deterioro',
                'n_rechazada_limpieza',
                'desinfectante',
                'concentracion',
                'boquillas',
                'acciones',
                'responsable',
                'colaborador',
                'verefico',
                'aprobo'
            ];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[$campo] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE `FOR-S-CCI-82_verificacion_canastillas` SET " .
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

        default:
            echo json_encode([]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
$conexion = null;
?>

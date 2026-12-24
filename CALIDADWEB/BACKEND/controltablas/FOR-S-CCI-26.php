<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = $_POST["opcion"] ?? 0;
$id = $_POST['id'] ?? null;

try {

    switch ($opcion) {

        case 48:

            $consulta = "SELECT id, hora, planta, fecha, lugar, numeroLugar, producto, lote, fechaVencimiento, temperaturaProducto,
                        producto2, lote2, fechaVencimiento2, temperaturaProducto2,
                        temperaturaAmbienteCuarto, Observacion, Correccion, productoExpuesto, responsable, aprobo
                        FROM control_temperatura_cuartos
                        WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                        ORDER BY id DESC";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute();

            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data);
            break;

        case 49: // ELIMINAR
            if ($id) {
                // Se agregan comillas invertidas a la tabla
                $consulta = "DELETE FROM `control_temperatura_cuartos` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 50: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            $camposPermitidos = [
                'hora',
                'planta',
                'fecha',
                'lugar',
                'numeroLugar',
                'producto',
                'lote',
                'fechaVencimiento',
                'temperaturaProducto',
                'producto2',
                'lote2',
                'fechaVencimiento2',
                'temperaturaProducto2',
                'temperaturaAmbienteCuarto',
                'Observacion',
                'productoExpuesto',
                'responsable',
                'aprobo'
            ];


            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo"; // Comillas invertidas en campos
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                // Se agregan comillas invertidas a la tabla
                $consulta = "UPDATE `control_temperatura_cuartos` SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No hay datos para actualizar"]);
            }
            break;
    }

} catch (Exception $e) {
    echo json_encode([
        "error" => true,
        "message" => $e->getMessage()
    ]);
}

$conexion = null;
?>

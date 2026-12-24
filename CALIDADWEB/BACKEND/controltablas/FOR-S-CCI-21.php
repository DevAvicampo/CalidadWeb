<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = $_POST["opcion"] ?? 0;
$id = $_POST['id'] ?? null;

try {

    switch ($opcion) {

        // MOSTRAR
        case 36:

            $consulta = "SELECT planta, id, fecha, hora, muestra, cloro, correctivo, verifica, aprobo
                         FROM `for-e-ctr-22-control-cloro`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";

            $stmt = $conexion->prepare($consulta);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data);
            exit;

        // ELIMINAR
        case 1:

            if (!$id) {
                echo json_encode(["error" => "ID no enviado"]);
                exit;
            }

            $stmt = $conexion->prepare("DELETE FROM `for-e-ctr-22-control-cloro` WHERE id=?");
            $stmt->execute([$id]);

            echo json_encode(["status" => "success"]);
            exit;

        // ACTUALIZAR
        case 2:

            if (!$id) {
                echo json_encode(["error" => "ID no enviado"]);
                exit;
            }

            $camposPermitidos = [
                'fecha',
                'hora',
                'muestra',
                'cloro',
                'correctivo',
                'verifica',
                'aprobo'
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if (!$campos) {
                echo json_encode(["error" => "No hay datos"]);
                exit;
            }

            $valores[] = $id;

            $sql = "UPDATE `for-e-ctr-22-control-cloro` SET ".implode(",", $campos)." WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);

            echo json_encode(["status" => "success"]);
            exit;
    }

    echo json_encode([]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

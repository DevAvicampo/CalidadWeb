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
        case 108:

            $consulta = "SELECT * FROM for_s_cci_22_peso WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data);
            exit;

        // ELIMINAR
        case 1:

            if (!$id) {
                echo json_encode(["error" => "ID no enviado"]);
                exit;
            }

            $stmt = $conexion->prepare("DELETE FROM for_s_cci_22_peso WHERE id=?");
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
                'fecha','controlpeso','rango','lote1','fechaVencimiento',
                'promediopeso','pesoalto','pesonocumle','valores_peso',
                'nombreProcesopeso1','nombreCalidadpeso2'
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

            $sql = "UPDATE for_s_cci_22_peso SET ".implode(",", $campos)." WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);

            echo json_encode(["status" => "success"]);
            exit;
    }

    echo json_encode([]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

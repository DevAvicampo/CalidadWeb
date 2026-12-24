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
        case 42:
            $consulta = "SELECT 
                id, hora, fecha, productoInspeccion, area, tipo_ave, loteInspeccion, fechaVencimiento,
                rotulacionIncompleta, dislocacionInspeccion, residualInspeccion, plumasInspeccion,
                pigmentacionInspeccion, cuticulaInspeccion, hematomasInspeccion, elementosInspeccion,
                embalajeInspeccion, trazabilidadInspeccion, rupturasInspeccion, lixiviadoInspeccion,
                selladoInspeccion, productoFueraBandeja, responsableInspeccion, observacionInspeccion,
                totalMuestras, aprobo, porcentajeInspeccion
            FROM `for-s-cci-20_inspeccion_calidad`
            WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
            ORDER BY id DESC";

            $stmt = $conexion->prepare($consulta);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            exit;

        // ELIMINAR
        case 1:
            if (!$id) {
                echo json_encode(["error" => "ID no enviado"]);
                exit;
            }

            $stmt = $conexion->prepare("DELETE FROM `for-s-cci-20_inspeccion_calidad` WHERE id=?");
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
                'hora','fecha','productoInspeccion','area','tipo_ave','loteInspeccion','fechaVencimiento',
                'rotulacionIncompleta','dislocacionInspeccion','residualInspeccion','plumasInspeccion',
                'pigmentacionInspeccion','cuticulaInspeccion','hematomasInspeccion','elementosInspeccion',
                'embalajeInspeccion','trazabilidadInspeccion','rupturasInspeccion','lixiviadoInspeccion',
                'selladoInspeccion','productoFueraBandeja','responsableInspeccion','observacionInspeccion',
                'totalMuestras','aprobo','porcentajeInspeccion'
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if (!$campos) {
                echo json_encode(["error" => "No hay datos"]);
                exit;
            }

            $valores[] = $id;

            $sql = "UPDATE `for-s-cci-20_inspeccion_calidad` SET ".implode(", ", $campos)." WHERE id=?";
            $stmt = $conexion->prepare($sql);
            $stmt->execute($valores);

            echo json_encode(["status" => "success"]);
            exit;
    }

    echo json_encode([]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

$conexion = null;

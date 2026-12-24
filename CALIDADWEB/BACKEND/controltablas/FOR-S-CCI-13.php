<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = $_POST['id'] ?? null;

try {

    switch ($opcion) {

        case 9:
            $consulta = "SELECT * FROM `02iv_f02_frente`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            break;

        case 10:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no enviado"]);
                break;
            }

            $consulta = "DELETE FROM `02iv_f02_frente` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([':id' => $id]);

            echo json_encode(["status" => "success"]);
            break;

        case 11:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID requerido"]);
                break;
            }

            $camposPermitidos = [
                'fecha', 'frentViaje', 'frentSexo', 'frentGranja', 
                'frentNAvesGranja', 'tipoAveEvis', 'dgranRLace', 'dgranPerHema', 
                'dgranAHema', 'dgranAFract', 'dgranALuxa', 'dgranPechHema', 
                'dgranPechGranu', 'dgranOGranuPlant', 'dgranOAlimen', 'dgranOHiGraso', 
                'dgranOHiverde', 'dproPerHema', 'dproPerFract', 'dproAHema', 
                'dproAPuntaRoja', 'dproAFract', 'dproALuxa', 'dproPechHema', 
                'petequias', 'dproOPlumCanal', 'canalCuticulaOtro', 'dproORuptIntes', 
                'dproOContaBili', 'dproOPoCampPig', 'dproOPoCampPar', 'dcarRLace', 
                'dcarPechHema', 'dcarPerFract', 'dcarPerHema', 'dcarAFract', 
                'dcarAHemat', 'vproTEscal1', 'vproTEscal2', 'vproTEscalPatas', 
                'vproVoltAtur', 'vproAmpAtur', 'vproFrecAtur', 'aleteoMomentoCorte', 
                'reflejosPalpebralPupilar', 'presenciaDeglucion', 'vproTiemEscal', 
                'vproTiemSangra', 'vproTiemPoVisce', 'vproVelCade', 'rvsObservacion', 
                'rvsRealiza', 'aprobo'
            ];

            $campos = [];
            $valores = [":id" => $id];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (!$campos) {
                echo json_encode(["status" => "error", "message" => "Sin datos"]);
                break;
            }

            $consulta = "UPDATE `02iv_f02_frente` SET " . implode(", ", $campos) . " WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute($valores);

            echo json_encode(["status" => "success"]);
            break;

        default:
            echo json_encode(["status" => "error", "message" => "Opción no válida"]);
            break;
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conexion = null;
ob_end_flush();
?>
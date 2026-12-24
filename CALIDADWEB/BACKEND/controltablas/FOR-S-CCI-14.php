<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id     = $_POST['id'] ?? null;

try {

    switch ($opcion) {

        case 7:
            $conexion = $objeto->Conectar();
            $consulta =
            "SELECT * FROM `02iv-f01 antemortem` where  fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 8:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no enviado"]);
                break;
            }

            $consulta = "DELETE FROM `02iv-f01 antemortem` WHERE ID = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([':id' => $id]);

            echo json_encode(["status" => "success"]);
            break;

        case 9:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID requerido"]);
                break;
            }

            $camposPermitidos = [
                'fecha','lotProduc','pollo','pavo','gallina','viaje','granja','sexo','edad',
                'avesCadena','tiempoAyuno','plumasErizadas','inflamacionCabezaOjos',
                'secrecionNarizOjos','edemaBarbilla','sinRespEstimulo','estornudos',
                'diarreaAcumulacionFecal','lesionPiel','heridaSupurante','deshidratacion',
                'sintomasNerviosos','golpesHematomas','huesosEngrosados','avesAsfixiadas',
                'observaciones','accionesCorrectivas','realiza','aprueba'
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

            $consulta = "UPDATE `02iv-f01 antemortem` SET " . implode(", ", $campos) . " WHERE ID = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute($valores);

            echo json_encode(["status" => "success"]);
            break;

        case 10:
             # code...
            $conexion = $objeto->Conectar();
            $consulta =
            "SELECT * FROM `02iv-f01 postmortem` where  fecha BETWEEN DATE_ADD(NOW(), INTERVAL -10 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            print json_encode($data, JSON_UNESCAPED_UNICODE);
            $conexion = null;
            break;

        case 11:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no enviado"]);
                break;
            }

            $consulta = "DELETE FROM `02iv-f01 postmortem` WHERE ID = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute([':id' => $id]);

            echo json_encode(["status" => "success"]);
            break;

        case 12:
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID requerido"]);
                break;
            }

            $camposPermitidos = [
                'fecha','pollo','pavo','gallina','viaje','absesos','aerosaculitis','ascitis',
                'dermatitis','procesoInflamatorio','tumor','contaminacion','cianosis','caquexia',
                'contusionFractura','ictericia','marek','sobreEscaldado','olor','osteomielitis',
                'septicemia','polloMalSangrado','totalAveDecomisada','observaciones',
                'accionesCorrectivas','aprobo'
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

            $consulta = "UPDATE `02iv-f01 postmortem` SET " . implode(", ", $campos) . " WHERE ID = :id";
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
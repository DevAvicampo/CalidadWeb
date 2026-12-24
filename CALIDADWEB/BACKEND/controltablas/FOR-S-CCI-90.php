<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();
$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        case 18: // LISTAR
            $consulta = "SELECT * FROM `02hc-f02 verificacion_visceras` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            echo json_encode($resultado->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
            break;

        case 19: // LISTAR
            $consulta = "SELECT * FROM `02hc_f02_visceras` WHERE Fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY Id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            echo json_encode($resultado->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
            break;

        case 20: // ELIMINAR
            $consulta = "DELETE FROM `02hc-f02 verificacion_visceras` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $_POST['id'], PDO::PARAM_INT);
            $resultado->execute();
            echo json_encode(["status" => "success"]);
            break;

        case 21: // ACTUALIZAR
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if ($id === 0) {
                echo json_encode(["status" => "error", "message" => "ID no válido"]);
                break;
            }

            $campos = [];
            $valores = [];
           $camposPermitidos = [
                'fecha', 'hora',
                
                'hm1', 'hm2', 'hm3', 'hm4', 'hm5', 'hm6', 'hm7', 'hm8', 'hm9',
                'hm10', 'hm11', 'hm12', 'hm13', 'hm14', 'hm15', 'hm16', 'hm17',
                
                'TrazabilidadH', 'htemp',
                
                'mm1', 'mm2', 'mm3', 'mm4', 'mm5', 'mm6', 'mm7', 'mm8', 'mm9',
                'mm10', 'mm11', 'mm12', 'mm13', 'mm14', 'mm15', 'mm16', 'mm17',
                
                'TrazabilidadM', 'mtemp',
                
                'pm1', 'pm2', 'pm3', 'pm4', 'pm5', 'pm6', 'pm7', 'pm8', 'pm9',
                'pm10', 'pm11', 'pm12', 'pm13', 'pm14', 'pm15', 'pm16', 'pm17',
                
                'TrazabilidadP', 'ptemp',
                
                'cm1', 'cm2', 'cm3', 'cm4', 'cm5', 'cm6', 'cm7', 'cm8', 'cm9',
                'cm10', 'cm11', 'cm12', 'cm13', 'cm14', 'cm15', 'cm16', 'cm17',
                
                'TrazabilidadC', 'ctemp',
                
                'observacion', 'reponsable', 'aprobo', 'general'
            ];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {

                    $valor = $_POST[$campo];

                    // Los campos vacíos se guardan como NULL
                    if ($valor === '') {
                        $valor = null;
                    }

                    $campos[] = "`$campo` = :$campo";
                    $valores[$campo] = $valor;
                }
            }

            if (count($campos) > 0) {
                try {
                    $consulta = "UPDATE `02hc-f02 verificacion_visceras` SET " . implode(", ", $campos) . " WHERE id = :id";
                    $resultado = $conexion->prepare($consulta);

                    foreach ($valores as $campo => $valor) {

                        if ($valor === null) {
                            $resultado->bindValue(":$campo", null, PDO::PARAM_NULL);
                        } else {
                            $resultado->bindValue(":$campo", $valor);
                        }
                    }
                    $resultado->bindValue(':id', $id, PDO::PARAM_INT);

                    if ($resultado->execute()) {
                        echo json_encode(["status" => "success"]);
                    } else {
                        echo json_encode(["status" => "error", "info" => $resultado->errorInfo()]);
                    }
                } catch (PDOException $e) {
                    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
            }
            break;

        case 22: // ELIMINAR
            $consulta = "DELETE FROM `02hc_f02_visceras` WHERE id = :id";
            $resultado = $conexion->prepare($consulta);
            $resultado->bindParam(':id', $_POST['id'], PDO::PARAM_INT);
            $resultado->execute();
            echo json_encode(["status" => "success"]);
            break;

        case 23: // ACTUALIZAR
            $id = $_POST['id'];
            $campos = [];
            $valores = [];
            $camposPermitidos = ['fecha', 'hora', 'tipoAve', 'lote', 'hm1', 'hm2', 'hm3', 'hm4', 'hm5', 'htemp', 'mm1', 'mm2', 'mm3', 'mm4', 'mm5', 'mtemp', 'pm1', 'pm2', 'pm3', 'pm4', 'pm5', 'ptemp', 'cm1', 'cm2', 'cm3', 'cm4', 'cm5', 'ctemp', 'codigo', 'responsable', 'observaciones', 'aprobo', 'general', 'generalmoni1', 'generalmoni2', 'generalmoni3'];
            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = :$campo";
                    $valores[$campo] = $_POST[$campo];
                }
            }
            if (count($campos) > 0) {
                $consulta = "UPDATE `02hc_f02_visceras` SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                foreach ($valores as $campo => $valor) {
                    $resultado->bindValue(":$campo", $valor);
                }
                $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                $resultado->execute();
                echo json_encode(["status" => "success"]);
            }
            break;

        default:
            echo json_encode([]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()]);
}
$conexion = null;

<?php
// 1. Iniciar buffer de salida para evitar espacios en blanco accidentales
ob_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Recibir parámetros
$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id = isset($_POST['id']) ? $_POST['id'] : null;

try {
    switch ($opcion) {
        /* ==========================================================
           TABLA: for-s-cci-33_tolerancia_cero (Opciones 107, 1, 2)
           ========================================================== */
        case 107: // LECTURA
            $consulta = "SELECT id, fechaVerifcaTolerancia, granjaVerifcaTolerancia, viajeVerifcaTolerancia, 
                               tipoAveVerifcaTolerancia, materialFecalVerifcaTolerancia, 
                               monitoreoTolerancia, responsableTolerancia, aprobo 
                         FROM `for-s-cci-33_tolerancia_cero` 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data ? $data : [], JSON_UNESCAPED_UNICODE);
            break;

        case 1: // ELIMINAR
            if ($id) {
                $consulta = "DELETE FROM `for-s-cci-33_tolerancia_cero` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Eliminado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 2: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            $camposPermitidos = [
                'fechaVerifcaTolerancia',
                'granjaVerifcaTolerancia',
                'viajeVerifcaTolerancia',
                'tipoAveVerifcaTolerancia',
                'materialFecalVerifcaTolerancia',
                'monitoreoTolerancia',
                'responsableTolerancia',
                'aprobo'
            ];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE `for-s-cci-33_tolerancia_cero` SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Actualizado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No se recibieron datos para actualizar"]);
            }
            break;

        /* =========================================================================
           TABLA: for-s-cci-33_verificacion_tolerancia_cero (Opciones 3, 4, 5)
           ========================================================================= */
        case 3: // LECTURA
            $consulta = "SELECT id, fecha_verificacion, concentracion, granja_verificacion, viaje_verificacion, 
                               tipo_ave, material_fecal,responsable_verificacion, 
                               aprobo 
                         FROM `for-s-cci-33_verificacion_tolerancia_cero` 
                         ORDER BY id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($data ? $data : [], JSON_UNESCAPED_UNICODE);
            break;

        case 4: // ELIMINAR
            if ($id) {
                $consulta = "DELETE FROM `for-s-cci-33_verificacion_tolerancia_cero` WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute([':id' => $id]);
                echo json_encode(["status" => "success", "message" => "Eliminado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
            }
            break;

        case 5: // ACTUALIZAR
            if (!$id) {
                echo json_encode(["status" => "error", "message" => "ID no proporcionado"]);
                break;
            }

            $campos = [];
            $valores = [':id' => $id];
            $camposPermitidos = [
                'fecha_verificacion',
                'concentracion',
                'granja_verificacion',
                'viaje_verificacion',
                'tipo_ave',
                'material_fecal',
                'monitoreo_verificacion',
                'responsable_verificacion',
                'concentracion_ducha',
                'aprobo'
            ];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "`$campo` = :$campo";
                    $valores[":$campo"] = $_POST[$campo];
                }
            }

            if (count($campos) > 0) {
                $consulta = "UPDATE `for-s-cci-33_verificacion_tolerancia_cero` SET " . implode(", ", $campos) . " WHERE id = :id";
                $resultado = $conexion->prepare($consulta);
                $resultado->execute($valores);
                echo json_encode(["status" => "success", "message" => "Actualizado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "message" => "No se recibieron datos"]);
            }
            break;

        default:
            echo json_encode(["error" => "Opción $opcion no válida"]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

$conexion = null;
ob_end_flush();

<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {

        case 69: // Tabla del medio: Frecuencia Inspección
            $conexion = $objeto->Conectar();

            $planta_raw     = $_POST['planta'] ?? '';
            $proceso_raw    = $_POST['proceso'] ?? '';
            $frecuencia_raw = $_POST['frecuencia'] ?? '';

            $planta     = trim(mb_strtolower($planta_raw, 'UTF-8'));
            $proceso    = "%" . trim(mb_strtolower($proceso_raw, 'UTF-8')) . "%";
            $frecuencia = trim(mb_strtolower($frecuencia_raw, 'UTF-8'));

            if ($planta === "" || $proceso === "%%" || $frecuencia === "") {
                echo json_encode([]);
                exit;
            }

            $consulta = "
                SELECT 
                    planta,
                    area,
                    detalle_material,
                    estado,
                    tipo_material,
                    frecuencia_inspeccion
                FROM tabla_frecuencia_inspeccion1
                WHERE 
                    LOWER(TRIM(planta)) = :planta
                AND LOWER(TRIM(area)) LIKE :proceso
                AND LOWER(TRIM(frecuencia_inspeccion)) = :frecuencia
                AND LOWER(TRIM(estado)) = 'uso'
                ORDER BY planta ASC
            ";

            try {
                $stmt = $conexion->prepare($consulta);
                $stmt->bindParam(':planta', $planta);
                $stmt->bindParam(':proceso', $proceso);
                $stmt->bindParam(':frecuencia', $frecuencia);
                $stmt->execute();

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($data as &$fila) {
                    $fila['cantidad']    = '';
                    $fila['ausentes']    = '';
                    $fila['incompletos'] = '';
                }

                echo json_encode([
                    'ok'     => true,
                    'sample' => $data
                ], JSON_UNESCAPED_UNICODE);

            } catch (PDOException $e) {
                error_log("[PDO ERROR Case 69]: " . $e->getMessage());
                echo json_encode([
                    "ok"   => false,
                    "error" => $e->getMessage()
                ]);
            } finally {
                $conexion = null;
            }
            break;

        case 70:  // ← FOR-s-CCI-17 Frecuencia Inspección
            $conexion = $objeto->Conectar();

            $consulta = 
                "SELECT id, fecha, planta, area, detalle_material, estado, tipo_material,
                    frecuencia_inspeccion, cantidad, ausentes, incompletos,nombreCalidadfrecuencia,nombreCalidadfrecuencia1
                FROM for_s_cci_17_frecuencia_inspeccion WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY id DESC";

            $resultado = $conexion->prepare($consulta);
            $resultado->execute();

            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);
            print json_encode($data, JSON_UNESCAPED_UNICODE);

            $conexion = null;
    break;
        default:
            // Retornar array vacío si no hay opción válida
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            break;
    }

} catch (Exception $e) {

    // En caso de error, retornar objeto con error
    echo json_encode([
        "error"   => true,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>

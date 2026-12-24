<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {

        case 100: // Tabla del medio: Frecuencia Inspección - CORREGIDO CON LEFT JOIN
            $conexion = $objeto->Conectar();

            $planta_raw     = $_POST['planta'] ?? '';
            $proceso_raw    = $_POST['proceso'] ?? '';
            $frecuencia_raw = $_POST['frecuencia'] ?? '';
            $aseo_raw = $_POST['aseo'] ?? '';

            $planta     = trim(mb_strtolower($planta_raw, 'UTF-8'));
            $proceso    = "%" . trim(mb_strtolower($proceso_raw, 'UTF-8')) . "%";
            $frecuencia = trim(mb_strtolower($frecuencia_raw, 'UTF-8'));
            $aseo       = trim(mb_strtolower($aseo_raw, 'UTF-8'));

            if ($planta === "" || $proceso === "%%" || $frecuencia === "") {
                echo json_encode([]);
                exit;
            }

            // ESTRATEGIA CON LEFT JOIN - Más confiable
            $consulta = "
                SELECT
                    tm.planta,
                    tm.area,
                    tm.nombre_operacion,
                    tm.num_item,
                    tm.frecuencia_inspeccion,
                    tm.tipo_operacion,
                    tm.codigo,
                    tm.tipo_aseo,
                    tm.item_descripcion,
                    tm.item,
                    tm.item_registro
                FROM tabla_maestro tm
                LEFT JOIN `for-s-cci-70-cuartos` fc
                    ON tm.item_registro = fc.item_registro
                    AND DATE(fc.fecha) = CURDATE()
                WHERE
                    LOWER(TRIM(tm.planta)) = :planta
                AND LOWER(TRIM(tm.area)) LIKE :proceso
                AND LOWER(TRIM(tm.frecuencia_inspeccion)) = :frecuencia
                AND LOWER(TRIM(tm.tipo_aseo)) = :aseo
                AND fc.id IS NULL
                ORDER BY tm.planta ASC
            ";

            try {
                $stmt = $conexion->prepare($consulta);
                $stmt->bindParam(':planta', $planta);
                $stmt->bindParam(':proceso', $proceso);
                $stmt->bindParam(':frecuencia', $frecuencia);
                $stmt->bindParam(':aseo', $aseo);
                $stmt->execute();

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode([
                    'ok'     => true,
                    'sample' => $data
                ], JSON_UNESCAPED_UNICODE);
            } catch (PDOException $e) {
                error_log("[PDO ERROR Case 100]: " . $e->getMessage());
                echo json_encode([
                    "ok"   => false,
                    "error" => $e->getMessage()
                ]);
            } finally {
                $conexion = null;
            }
            break;

        case 101:  // FOR-s-CCI-17 - HISTORIAL TOTAL (IGNORANDO FILTRO DE FECHA)
            $conexion = $objeto->Conectar();

            // Recibir filtros de texto (opcionales)
            $planta = $_POST['planta'] ?? '';
            $proceso = $_POST['proceso'] ?? '';
            $frecuencia = $_POST['frecuencia'] ?? '';
            $aseo = $_POST['aseo'] ?? '';

            // 1. Consulta Base sin el filtro DATE(fecha)
            $consulta = "
                SELECT fc.id, fc.fecha, fc.nombre_operacion, fc.tipo_operacion, fc.codigo,
                       fc.tipo_aseo, fc.item_registro,
                       fc.chebox1, fc.chebox3, fc.observacion1, fc.porcentaje1, fc.porcentaje2,
                       fc.porcentaje3, fc.porcentaje4,
                       fc.chebox2, fc.observacion2, fc.nombreCalidadfrecuencia,
                       fc.nombreCalidadfrecuencia1, fc.nombreCalidadfrecuencia2
                FROM `for-s-cci-70-cuartos` fc
                WHERE 1=1
            ";

            // 2. Si hay filtros de planta/proceso, los unimos con tabla_maestro
            if ($planta || $proceso || $frecuencia || $aseo) {
                $consulta .= "
                    AND fc.item_registro IN (
                        SELECT tm.item_registro
                        FROM tabla_maestro tm
                        WHERE 1=1
                ";

                if ($planta) {
                    $planta_lower = trim(mb_strtolower($planta, 'UTF-8'));
                    $consulta .= " AND LOWER(TRIM(tm.planta)) = :planta";
                }
                if ($proceso) {
                    $proceso_lower = "%" . trim(mb_strtolower($proceso, 'UTF-8')) . "%";
                    $consulta .= " AND LOWER(TRIM(tm.area)) LIKE :proceso";
                }
                if ($frecuencia) {
                    $frecuencia_lower = trim(mb_strtolower($frecuencia, 'UTF-8'));
                    $consulta .= " AND LOWER(TRIM(tm.frecuencia_inspeccion)) = :frecuencia";
                }
                if ($aseo) {
                    $aseo_lower = trim(mb_strtolower($aseo_raw, 'UTF-8'));
                    $consulta .= " AND LOWER(TRIM(tm.tipo_aseo)) = :aseo";
                }

                $consulta .= ")";
            }

            // 3. Ordenar para que lo más reciente aparezca arriba
            $consulta .= " ORDER BY fc.fecha DESC, fc.id DESC";

            $resultado = $conexion->prepare($consulta);

            // Bind de parámetros (solo si existen)
            if ($planta) $resultado->bindParam(':planta', $planta_lower);
            if ($proceso) $resultado->bindParam(':proceso', $proceso_lower);
            if ($frecuencia) $resultado->bindParam(':frecuencia', $frecuencia_lower);
            if ($aseo) $resultado->bindParam(':aseo', $aseo_lower);

            $resultado->execute();

            $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

            // 4. IMPORTANTE: Limpiar cualquier salida previa y enviar el JSON
            echo json_encode($data, JSON_UNESCAPED_UNICODE);

            $conexion = null;
            break;
        case 102: // VALIDAR ANTES DE GUARDAR
            $conexion = $objeto->Conectar();

            $item_registro = $_POST['item_registro'] ?? '';

            if ($item_registro === '') {
                echo json_encode([
                    'ok' => false,
                    'ya_existe' => false,
                    'message' => 'Item registro vacío'
                ]);
                exit;
            }

            // Verificar si ya existe HOY
            $consulta = "
                SELECT COUNT(*) as total
                FROM `for-s-cci-70-cuartos`
                WHERE item_registro = :item_registro
                AND DATE(fecha) = CURDATE()
            ";

            $stmt = $conexion->prepare($consulta);
            $stmt->bindParam(':item_registro', $item_registro);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            $ya_existe = $resultado['total'] > 0;

            echo json_encode([
                'ok' => true,
                'ya_existe' => $ya_existe,
                'puede_guardar' => !$ya_existe
            ], JSON_UNESCAPED_UNICODE);

            $conexion = null;
            break;

        case 103: // GUARDAR CON VALIDACIÓN
            $conexion = $objeto->Conectar();

            // Recibir todos los datos del formulario
            $item_registro = $_POST['item_registro'] ?? '';
            $nombre_operacion = $_POST['nombre_operacion'] ?? '';
            $tipo_operacion = $_POST['tipo_operacion'] ?? '';
            $codigo = $_POST['codigo'] ?? '';
            $tipo_aseo = $_POST['tipo_aseo'] ?? '';
            $chebox1 = $_POST['chebox1'] ?? '';
            $chebox3 = $_POST['chebox3'] ?? '';
            $observacion1 = $_POST['observacion1'] ?? '';
            $porcentaje1 = $_POST['porcentaje1'] ?? '';
            $porcentaje2 = $_POST['porcentaje2'] ?? '';
            $porcentaje3 = $_POST['porcentaje3'] ?? '';
            $porcentaje4 = $_POST['porcentaje4'] ?? '';
            $chebox2 = $_POST['chebox2'] ?? '';
            $observacion2 = $_POST['observacion2'] ?? '';
            $nombreCalidadfrecuencia = $_POST['nombreCalidadfrecuencia'] ?? '';
            $nombreCalidadfrecuencia1 = $_POST['nombreCalidadfrecuencia1'] ?? '';
            $nombreCalidadfrecuencia2 = $_POST['nombreCalidadfrecuencia2'] ?? '';

            // VALIDAR PRIMERO si ya existe HOY
            $consulta_validar = "
                SELECT COUNT(*) as total
                FROM `for-s-cci-70-cuartos`
                WHERE item_registro = :item_registro
                AND DATE(fecha) = CURDATE()
            ";

            $stmt_validar = $conexion->prepare($consulta_validar);
            $stmt_validar->bindParam(':item_registro', $item_registro);
            $stmt_validar->execute();
            $resultado_validar = $stmt_validar->fetch(PDO::FETCH_ASSOC);

            if ($resultado_validar['total'] > 0) {
                echo json_encode([
                    'ok' => false,
                    'message' => 'Este registro ya fue guardado hoy',
                    'ya_existe' => true
                ], JSON_UNESCAPED_UNICODE);
                $conexion = null;
                exit;
            }

            // Si NO existe, GUARDAR
            $consulta_insert = "
                INSERT INTO `for-s-cci-70-cuartos`
                (fecha, nombre_operacion, tipo_operacion, codigo, tipo_aseo, item_registro,
                chebox1, chebox3, observacion1, porcentaje1, porcentaje2, porcentaje3, porcentaje4,
                chebox2, observacion2, nombreCalidadfrecuencia, nombreCalidadfrecuencia1, nombreCalidadfrecuencia2)
                VALUES
                (NOW(), :nombre_operacion, :tipo_operacion, :codigo, :tipo_aseo, :item_registro,
                :chebox1, :chebox3, :observacion1, :porcentaje1, :porcentaje2, :porcentaje3, :porcentaje4,
                :chebox2, :observacion2, :nombreCalidadfrecuencia, :nombreCalidadfrecuencia1, :nombreCalidadfrecuencia2)
            ";

            $stmt_insert = $conexion->prepare($consulta_insert);
            $stmt_insert->bindParam(':nombre_operacion', $nombre_operacion);
            $stmt_insert->bindParam(':tipo_operacion', $tipo_operacion);
            $stmt_insert->bindParam(':codigo', $codigo);
            $stmt_insert->bindParam(':tipo_aseo', $tipo_aseo);
            $stmt_insert->bindParam(':item_registro', $item_registro);
            $stmt_insert->bindParam(':chebox1', $chebox1);
            $stmt_insert->bindParam(':chebox3', $chebox3);
            $stmt_insert->bindParam(':observacion1', $observacion1);
            $stmt_insert->bindParam(':porcentaje1', $porcentaje1);
            $stmt_insert->bindParam(':porcentaje2', $porcentaje2);
            $stmt_insert->bindParam(':porcentaje3', $porcentaje3);
            $stmt_insert->bindParam(':porcentaje4', $porcentaje4);
            $stmt_insert->bindParam(':chebox2', $chebox2);
            $stmt_insert->bindParam(':observacion2', $observacion2);
            $stmt_insert->bindParam(':nombreCalidadfrecuencia', $nombreCalidadfrecuencia);
            $stmt_insert->bindParam(':nombreCalidadfrecuencia1', $nombreCalidadfrecuencia1);
            $stmt_insert->bindParam(':nombreCalidadfrecuencia2', $nombreCalidadfrecuencia2);

            if ($stmt_insert->execute()) {
                echo json_encode([
                    'ok' => true,
                    'message' => 'Registro guardado exitosamente',
                    'id' => $conexion->lastInsertId()
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'ok' => false,
                    'message' => 'Error al guardar el registro'
                ], JSON_UNESCAPED_UNICODE);
            }

            $conexion = null;
            break;

        case 104: // VALIDAR MÚLTIPLES ITEMS (NUEVO)
            $conexion = $objeto->Conectar();

            $items_json = $_POST['items_registro'] ?? '[]';
            $items = json_decode($items_json, true);

            if (!is_array($items) || empty($items)) {
                echo json_encode([
                    'ok' => true,
                    'duplicados' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Crear placeholders para la consulta IN
            $placeholders = rtrim(str_repeat('?,', count($items)), ',');

            $consulta = "
                SELECT DISTINCT item_registro
                FROM `for-s-cci-70-cuartos`
                WHERE DATE(fecha) = CURDATE()
                AND item_registro IN ($placeholders)
            ";

            $stmt = $conexion->prepare($consulta);
            $stmt->execute($items);
            $duplicados = $stmt->fetchAll(PDO::FETCH_COLUMN);

            echo json_encode([
                'ok' => true,
                'duplicados' => $duplicados
            ], JSON_UNESCAPED_UNICODE);

            $conexion = null;
            break;

        default:
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        "error"   => true,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

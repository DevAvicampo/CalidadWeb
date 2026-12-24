<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Siempre devolver JSON
header('Content-Type: application/json; charset=utf-8');

error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formFrecuenciaInspeccion"])) {
    $nombreoperacion = $_POST["nombre_operacion"] ?? [];
    $tipo_operacion = $_POST["tipo_operacion"] ?? [];
    $codigo = $_POST["codigo"] ?? [];
    $tipoaseo = $_POST["tipo_aseo"] ?? [];
    $item_registro = $_POST["item_registro"] ?? [];
    $chebox1 = $_POST["chebox1"] ?? [];
    $chebox3 = $_POST["chebox3"] ?? [];
    $observacion1 = $_POST["observacion1"] ?? [];
    $porcentaje1 = $_POST["porcentaje1"] ?? [];
    $porcentaje2 = $_POST["porcentaje2"] ?? [];
    $porcentaje3 = $_POST["porcentaje3"] ?? [];
    $porcentaje4 = $_POST["porcentaje4"] ?? [];
    $chebox2 = $_POST["chebox2"] ?? [];
    $observacion2 = $_POST["observacion2"] ?? [];
    $nombreCalidadfrecuencia = $_POST["nombreCalidadfrecuencia"] ?? '';
    $nombreCalidadfrecuencia1 = $_POST["nombreCalidadfrecuencia1"] ?? '';
    $nombreCalidadfrecuencia2 = $_POST["nombreCalidadfrecuencia2"] ?? '';

    try {
        // ✅ PASO 1: VALIDAR DUPLICADOS - Verificar cuáles ya existen HOY
        $duplicados = [];
        if (!empty($item_registro)) {
            $placeholders = rtrim(str_repeat('?,', count($item_registro)), ',');
            $consulta_duplicados = "
                SELECT DISTINCT item_registro
                FROM `for-s-cci-70-cuartos`
                WHERE DATE(fecha) = CURDATE()
                AND item_registro IN ($placeholders)
            ";

            $stmt_duplicados = $bdc->prepare($consulta_duplicados);
            $stmt_duplicados->execute($item_registro);
            $duplicados = $stmt_duplicados->fetchAll(PDO::FETCH_COLUMN);
        }

        // ✅ PASO 2: OBTENER EL PRÓXIMO ID
        $stmt = $bdc->query("SELECT COALESCE(MAX(id), 0) + 1 as next_id FROM `for-s-cci-70-cuartos`");
        $next_id = $stmt->fetch(PDO::FETCH_ASSOC)['next_id'];

        // ✅ PASO 3: PREPARAR CONSULTA
        $consult = "INSERT INTO `for-s-cci-70-cuartos`
            (
                `id`,
                `fecha`, 
                `nombre_operacion`, 
                `tipo_operacion`, 
                `codigo`, 
                `tipo_aseo`, 
                `item_registro`, 
                `chebox1`, 
                `chebox3`, 
                `observacion1`, 
                `porcentaje1`, 
                `porcentaje2`, 
                `porcentaje3`, 
                `porcentaje4`, 
                `chebox2`, 
                `observacion2`, 
                `nombreCalidadfrecuencia`, 
                `nombreCalidadfrecuencia1`, 
                `nombreCalidadfrecuencia2`
            )
            VALUES (?, CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $fInspeccion = $bdc->prepare($consult);
        $total_filas = count($nombreoperacion);

        // Contadores
        $guardados = 0;
        $saltados = 0;

        // ✅ PASO 4: INSERTAR SOLO LOS QUE NO SON DUPLICADOS
        for ($i = 0; $i < $total_filas; $i++) {
            $item_actual = $item_registro[$i] ?? '';

            // Si el item ya existe HOY, saltarlo
            if (in_array($item_actual, $duplicados)) {
                $saltados++;
                continue; // Saltar este registro
            }

            // Guardar solo los NO duplicados
            $fInspeccion->execute([
                $next_id++,  // Auto-incrementar ID
                $nombreoperacion[$i] ?? '',
                $tipo_operacion[$i] ?? '',
                $codigo[$i] ?? '',
                $tipoaseo[$i] ?? '',
                $item_actual,
                $chebox1[$i] ?? '',
                $chebox3[$i] ?? '',
                $observacion1[$i] ?? '',
                $porcentaje1[$i] ?? '',
                $porcentaje2[$i] ?? '',
                $porcentaje3[$i] ?? '',
                $porcentaje4[$i] ?? '',
                $chebox2[$i] ?? '',
                $observacion2[$i] ?? '',
                $nombreCalidadfrecuencia,
                $nombreCalidadfrecuencia1,
                $nombreCalidadfrecuencia2
            ]);

            $guardados++;
        }

        // ✅ PASO 5: RESPUESTA JSON
        if ($guardados > 0) {
            $mensaje = "Se guardaron $guardados registro(s) correctamente.";
            if ($saltados > 0) {
                $mensaje .= " Se omitieron $saltados registro(s) duplicado(s).";
            }

            echo json_encode([
                'ok' => true,
                'message' => $mensaje,
                'guardados' => $guardados,
                'saltados' => $saltados
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'ok' => false,
                'message' => 'No se guardó ningún registro. Todos ya existían hoy.',
                'guardados' => 0,
                'saltados' => $saltados
            ], JSON_UNESCAPED_UNICODE);
        }
    } catch (PDOException $e) {
        error_log("[FOR-S-CCI-70] Error: " . $e->getMessage() . " | Line: " . $e->getLine());

        echo json_encode([
            'ok' => false,
            'message' => 'Error al guardar: ' . $e->getMessage(),
            'error' => true
        ], JSON_UNESCAPED_UNICODE);
    }
} else {
    echo json_encode([
        'ok' => false,
        'message' => 'Solicitud no válida'
    ], JSON_UNESCAPED_UNICODE);
}

<?php
// 1. ESTA DEBE SER LA PRIMERA LÍNEA. No dejes espacios ni saltos de línea antes del <?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Si la petición viene por AJAX (fetch desde el formulario) respondemos JSON y NO redirigimos,
// así el formulario no se recarga y el usuario no pierde lo que escribió.
$esAjax = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');

// 2. Configuración de errores ANTES de cualquier lógica
error_reporting(E_ALL);
ini_set('display_errors', $esAjax ? 0 : 1);

$respuestaEnviada = false;

function responder($ok, $mensaje, $errores = [])
{
  global $esAjax, $respuestaEnviada;
  $respuestaEnviada = true;

  if ($esAjax) {
    if (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($ok ? 200 : 422);
    echo json_encode(['ok' => $ok, 'mensaje' => $mensaje, 'errores' => $errores], JSON_UNESCAPED_UNICODE);
    exit;
  }

  $detalle = $errores ? "\n" . implode("\n", array_column($errores, 'mensaje')) : '';
  $_SESSION["mensaje"] = $mensaje . $detalle;
  $_SESSION["tipo"] = $ok ? "success" : "error";
  header('Location: ../../FRONTED/HTML/FOR-E-CCI-15.php');
  exit;
}

if ($esAjax) {
  // Captura cualquier salida inesperada (warnings, errores de conexión de config_bd.php, etc.)
  ob_start();
  register_shutdown_function(function () {
    global $respuestaEnviada;
    if ($respuestaEnviada) return;
    $salida = ob_get_level() > 0 ? trim(strip_tags(ob_get_clean())) : '';
    $fatal = error_get_last();
    $detalle = $salida ?: ($fatal['message'] ?? 'Error desconocido');
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
      'ok' => false,
      'mensaje' => 'Error en el servidor: ' . mb_substr($detalle, 0, 500),
      'errores' => [],
    ], JSON_UNESCAPED_UNICODE);
  });
}

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

if (!isset($bdc) || !($bdc instanceof PDO)) {
  responder(false, "No se pudo conectar con la base de datos. Intente de nuevo en unos segundos; sus datos NO se han perdido.");
}

$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Nombre legible y campo del formulario de cada columna, para mostrar errores entendibles
$columnas = [
  'lote1'                   => ['campo' => 'lote1',                   'label' => 'LOTE 1'],
  'lote2'                   => ['campo' => 'lote2',                   'label' => 'LOTE 2'],
  'lote1Fecha'              => ['campo' => 'lote1Fecha',              'label' => 'FECHA LOTE 1'],
  'lote2Fecha'              => ['campo' => 'lote2Fecha',              'label' => 'FECHA LOTE 2'],
  'fechaVencimiento'        => ['campo' => 'fechaVencimiento',        'label' => 'FECHA VENCIMIENTO'],
  'destino'                 => ['campo' => 'destino2',                'label' => 'DESTINO'],
  'cantidadTotal'           => ['campo' => 'cantidadTotal',           'label' => 'CANTIDAD TOTAL'],
  'pesoPromedioPechuga'     => ['campo' => 'cumplimientoFrisby',      'label' => 'PESO PROMEDIO PECHUGA'],
  'pesoPromedioContramuslo' => ['campo' => 'cumplimientoFrisby2',     'label' => 'PESO PROMEDIO CONTRAMUSLO'],
  'pesoPromedioMuslo'       => ['campo' => 'cumplimientoFrisby3',     'label' => 'PESO PROMEDIO MUSLO'],
  'pesoPromedioAla'         => ['campo' => 'cumplimientoFrisby4',     'label' => 'PESO PROMEDIO ALA'],
  'pechugaMalCortada'       => ['campo' => 'pechugasMalCortadas',     'label' => 'PECHUGAS MAL CORTADAS'],
  'contramusloMalCortado'   => ['campo' => 'contramuslosMalCortados', 'label' => 'CONTRAMUSLOS MAL CORTADOS'],
  'musloMalCortado'         => ['campo' => 'muslosMalCortados',       'label' => 'MUSLOS MAL CORTADOS'],
  'alaMalCortada'           => ['campo' => 'alasMalCortadas',         'label' => 'ALAS MAL CORTADAS'],
  'pechugaNocumplen'        => ['campo' => 'pechugasNocumple',        'label' => 'PECHUGAS QUE NO CUMPLEN PESO'],
  'contramusloNocumplen'    => ['campo' => 'contramuslosNocumplen',   'label' => 'CONTRAMUSLOS NO CUMPLEN PESO'],
  'musloNocumplen'          => ['campo' => 'muslosNocumplen',         'label' => 'MUSLOS QUE NO CUMPLEN PESO'],
  'alaNocumplen'            => ['campo' => 'alasNocumplen',           'label' => 'ALAS QUE NO CUMPLEN PESO'],
  'pesoPresasPechuga'       => ['campo' => 'numero_1',                'label' => 'PESOS DE PECHUGA'],
  'pesoPresasContramuslo'   => ['campo' => 'numero2_1',               'label' => 'PESOS DE CONTRAMUSLO'],
  'pesoPresasMuslo'         => ['campo' => 'numero3_1',               'label' => 'PESOS DE MUSLO'],
  'pesoPresasAla'           => ['campo' => 'numero4_1',               'label' => 'PESOS DE ALAS'],
  'observaciones'           => ['campo' => 'observacionesFrisby',     'label' => 'CORRECTIVAS/OBSERVACIONES'],
  'realizo'                 => ['campo' => 'realizoFrisby',           'label' => 'REALIZÓ'],
  'aprobo'                  => ['campo' => 'aproboFrisby',            'label' => 'APROBÓ'],
];

if (isset($_POST["formControlProductoFrisby"])) {
  // file_put_contents('debug.txt', "Formulario recibido: \n" . print_r($_POST, true), FILE_APPEND);
  $lote1Frisby = $_POST["lote1"] ?? null;
  $lote2Frisby = $_POST["lote2"] ?? null;
  $lote1Fecha = $_POST["lote1Fecha"] ?? null;
  $lote2Fecha = $_POST["lote2Fecha"] ?? null;
  $fechaVencimientoFrisby = $_POST["fechaVencimiento"] ?? null;
  $destino2Frisby = $_POST["destino2"] ?? null;
  $cantidadTotalFrisby = $_POST["cantidadTotal"] ?? null;
  $pesoPromedioFrisby = $_POST["cumplimientoFrisby"] ?? null;
  $pesoPromedioFrisby2 = $_POST["cumplimientoFrisby2"] ?? null;
  $pesoPromedioFrisby3 = $_POST["cumplimientoFrisby3"] ?? null;
  $pesoPromedioFrisby4 = $_POST["cumplimientoFrisby4"] ?? null;
  $pechugasMalCortadas = $_POST["pechugasMalCortadas"] ?? null;
  $contramuslosMalCortados = $_POST["contramuslosMalCortados"] ?? null;
  $muslosMalCortados = $_POST["muslosMalCortados"] ?? null;
  $alasMalCortadas = $_POST["alasMalCortadas"] ?? null;
  $pechugasNocumplen = $_POST["pechugasNocumple"] ?? null;
  $contramuslosNocumplen = $_POST["contramuslosNocumplen"] ?? null;
  $muslosNocumplen = $_POST["muslosNocumplen"] ?? null;
  $alasNocumplen = $_POST["alasNocumplen"] ?? null;
  $observacionesFrisby = $_POST["observacionesFrisby"] ?? null;
  $realizoFrisby = $_POST["realizoFrisby"] ?? null;
  $aproboFrisby = $_POST["aproboFrisby"] ?? null;

  $errores = [];

  // Valida que los pesos de las presas sean numéricos
  $prefijos = ['numero_' => 'PECHUGA', 'numero2_' => 'CONTRAMUSLO', 'numero3_' => 'MUSLO', 'numero4_' => 'ALA'];
  $pesos = [];
  foreach ($prefijos as $prefijo => $nombrePresa) {
    $pesos[$prefijo] = [];
    for ($i = 1; $i <= 100; $i++) {
      $key = $prefijo . $i;
      $valor = isset($_POST[$key]) ? trim($_POST[$key]) : "0";
      if ($valor !== "" && !is_numeric($valor)) {
        $errores[] = ['campo' => $key, 'mensaje' => "$nombrePresa #$i: el valor \"$valor\" no es un número válido."];
      }
      $pesos[$prefijo][] = $valor;
    }
  }
  $valoresComoTexto = implode("-", $pesos['numero_']);
  $valoresComoTexto2 = implode("-", $pesos['numero2_']);
  $valoresComoTexto3 = implode("-", $pesos['numero3_']);
  $valoresComoTexto4 = implode("-", $pesos['numero4_']);

  $valores = [
    'lote1' => $lote1Frisby,
    'lote2' => $lote2Frisby,
    'lote1Fecha' => $lote1Fecha,
    'lote2Fecha' => $lote2Fecha,
    'fechaVencimiento' => $fechaVencimientoFrisby,
    'destino' => $destino2Frisby,
    'cantidadTotal' => $cantidadTotalFrisby,
    'pesoPromedioPechuga' => $pesoPromedioFrisby,
    'pesoPromedioContramuslo' => $pesoPromedioFrisby2,
    'pesoPromedioMuslo' => $pesoPromedioFrisby3,
    'pesoPromedioAla' => $pesoPromedioFrisby4,
    'pechugaMalCortada' => $pechugasMalCortadas,
    'contramusloMalCortado' => $contramuslosMalCortados,
    'musloMalCortado' => $muslosMalCortados,
    'alaMalCortada' => $alasMalCortadas,
    'pechugaNocumplen' => $pechugasNocumplen,
    'contramusloNocumplen' => $contramuslosNocumplen,
    'musloNocumplen' => $muslosNocumplen,
    'alaNocumplen' => $alasNocumplen,
    'pesoPresasPechuga' => $valoresComoTexto,
    'pesoPresasContramuslo' => $valoresComoTexto2,
    'pesoPresasMuslo' => $valoresComoTexto3,
    'pesoPresasAla' => $valoresComoTexto4,
    'observaciones' => $observacionesFrisby,
    'realizo' => $realizoFrisby,
    'aprobo' => $aproboFrisby,
  ];

  // Valida largo y tipo contra la definición real de la tabla, para avisar ANTES de insertar
  try {
    $info = $bdc->query("SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH
                         FROM INFORMATION_SCHEMA.COLUMNS
                         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'controlProductoFrisby'")
                ->fetchAll(PDO::FETCH_ASSOC);
    $tiposNumericos = ['int', 'tinyint', 'smallint', 'mediumint', 'bigint', 'decimal', 'float', 'double'];
    foreach ($info as $col) {
      $nombreCol = $col['COLUMN_NAME'];
      if (!array_key_exists($nombreCol, $valores) || $valores[$nombreCol] === null || $valores[$nombreCol] === '') continue;
      $valor = (string) $valores[$nombreCol];
      $meta = $columnas[$nombreCol] ?? ['campo' => $nombreCol, 'label' => $nombreCol];
      $max = $col['CHARACTER_MAXIMUM_LENGTH'];

      if ($max !== null && mb_strlen($valor) > (int) $max) {
        $errores[] = ['campo' => $meta['campo'], 'mensaje' => "{$meta['label']}: tiene " . mb_strlen($valor) . " caracteres y el máximo permitido es $max."];
      }
      if (in_array(strtolower($col['DATA_TYPE']), $tiposNumericos) && !is_numeric($valor)) {
        $errores[] = ['campo' => $meta['campo'], 'mensaje' => "{$meta['label']}: debe ser un número (se recibió \"$valor\")."];
      }
    }
  } catch (PDOException $e) {
    // Si no se puede leer la estructura, seguimos; la BD validará al insertar
  }

  if ($errores) {
    responder(false, "Hay campos con errores. Corríjalos y vuelva a enviar (sus datos NO se han perdido).", $errores);
  }

  try {
    $consult = "INSERT INTO `controlProductoFrisby`(`fecha`,`lote1`,`lote2`,`lote1Fecha`,`lote2Fecha`, `fechaVencimiento`,`destino`,`cantidadTotal`,
        `pesoPromedioPechuga`,`pesoPromedioContramuslo`,`pesoPromedioMuslo`,`pesoPromedioAla`,`pechugaMalCortada`,`contramusloMalCortado`,`musloMalCortado`,
        `alaMalCortada`,`pechugaNocumplen`,`contramusloNocumplen`,`musloNocumplen`,`alaNocumplen`,`pesoPresasPechuga`,`pesoPresasContramuslo`,`pesoPresasMuslo`,
        `pesoPresasAla`,`observaciones`,`realizo`,`aprobo`)
        VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $ToleranciaV = $bdc->prepare($consult);
    $ToleranciaV->execute(array_values($valores));

    if ($ToleranciaV->rowCount() > 0) {
      responder(true, "Registro Realizado de Manera Exitosa!!!");
    } else {
      responder(false, "No se insertaron datos en la base de datos.");
    }
  } catch (PDOException $e) {
    // Traduce los errores más comunes de MySQL a un mensaje entendible
    $codigo = $e->errorInfo[1] ?? null;
    $mensajeBD = $e->getMessage();
    $campoError = [];
    if (preg_match("/column '([^']+)'/i", $mensajeBD, $m)) {
      $meta = $columnas[$m[1]] ?? ['campo' => $m[1], 'label' => $m[1]];
      $campoError = ['campo' => $meta['campo'], 'label' => $meta['label']];
    }

    switch ($codigo) {
      case 1406: // Data too long
        $texto = "El campo " . ($campoError['label'] ?? '') . " tiene demasiados caracteres.";
        break;
      case 1366: // Incorrect value
      case 1265: // Data truncated
      case 1292: // Incorrect date/number
        $texto = "El campo " . ($campoError['label'] ?? '') . " tiene un valor o caracteres no válidos.";
        break;
      case 1048: // Column cannot be null
        $texto = "El campo " . ($campoError['label'] ?? '') . " es obligatorio.";
        break;
      case 2002:
      case 2006:
      case 2013:
        $texto = "Se perdió la conexión con la base de datos. Intente enviar de nuevo.";
        break;
      default:
        $texto = "Error al insertar datos: " . $mensajeBD;
    }

    $errores = $campoError ? [['campo' => $campoError['campo'], 'mensaje' => $texto]] : [];
    responder(false, $texto . " (Sus datos NO se han perdido.)", $errores);
  }
}
?>

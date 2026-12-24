<?php
session_start();
require_once __DIR__ . '/../conexiones/config_bd.php';

$fecha = $_POST['inspeccionfecha'] ?? '';
$area = $_POST['Area'] ?? '';
$superficiesJSON = $_POST['superficiesData'] ?? '{}';
$porcentaje = $_POST['valorPorcentaje'] ?? '0%';
$responsable = $_POST['inspeccionResponsable'] ?? '';
$responsableCorreccion = $_POST['inspeccionResponsable1'] ?? '';
$observaciones = $_POST['inspeccionObservaciones'] ?? '';
$aprobo = $_POST['inspeccionAprobo'] ?? '';
$verifico = $_POST['inspeccionVerifico'] ?? '';

// Mapeo de nombre de superficie (español) a columna en BD
$map = [
    'Banda transportadora de seleccionadora' => 'bandaTransportadoraSeleccionadora',
    'Pateadores de teflón de seleccionadora' => 'pateadoresTeflonSeleccionadora',
    'Embudos' => 'embudos',
    'Mesa de tiqueteado' => 'mesaTiqueteado',
    'Tiqueteadoras' => 'tiqueteadoras',
    'Seleccionadora' => 'seleccionadora',
    'Mesas de despacho' => 'mesasDespacho',
    'Carritos' => 'carritos',
    'Varillas' => 'varillas',
    'Básculas / grameras' => 'basculasGrameras',
    'Canecas de basura' => 'canecasBasura',
    'Cortinas' => 'cortinas',
    'Estibas' => 'estibas',
    'Estibadores' => 'estibadores',
    'Selladora' => 'selladora',
    'Máquina de paletizado' => 'maquinaPaletizado',
    'Delantales' => 'delantales',
    'Puertas de cuartos, túneles y containers' => 'puertasCuartosTunelesContainers',
    'Paredes' => 'paredes',
    'Pisos, desagües y rejillas' => 'pisosDesaguesRejillas',
    'Estructura y recipiente de punto de desinfección' => 'estructuraRecipientePuntoDesinfeccion',
    'Techos(Condensacion)' => 'techoscondesacion',
    'Manguera y soporte' => 'manguerasoporte',
    'Muelle' => 'muelle',
    'Area exterior del muelle' => 'areamuelle',
    'Lamparas' => 'lamparas',
];

$superficies = json_decode($superficiesJSON, true);
if (!is_array($superficies)) $superficies = [];

$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Construir columnas y valores dinámicamente
$columnas = ['fecha', 'area', 'porcentaje', 'observaciones',
             'responsableInspeccion', 'responsableInspeccion1', 'aprobo', 'verifico'];
$valores = [
    ':fecha' => $fecha,
    ':area' => $area,
    ':porcentaje' => $porcentaje,
    ':observaciones' => $observaciones,
    ':responsableInspeccion' => $responsable,
    ':responsableInspeccion1' => $responsableCorreccion,
    ':aprobo' => $aprobo,
    ':verifico' => $verifico
];

// Inicializar TODAS las columnas del mapeo con valor '1' (porque no seleccionado = 1)
foreach ($map as $nombre => $col) {
    $columnas[] = "`$col`";
    $valores[":$col"] = '1';
}

// Los datos que sí lleguen del formulario sobrescriben los '1' iniciales
foreach ($superficies as $nombre => $estado) {
    if (isset($map[$nombre])) {
        $col = $map[$nombre];
        $valores[":$col"] = $estado; // 0 o 1 según la nueva lógica
    }
}

$sql = "INSERT INTO liberacion_for_s_cci_75 (" . implode(', ', $columnas) . ") VALUES (" . implode(', ', array_keys($valores)) . ")";
$stmt = $conexion->prepare($sql);
foreach ($valores as $param => $value) {
    $stmt->bindValue($param, $value);
}

if ($stmt->execute()) {
    $_SESSION['mensaje'] = 'Inspección guardada correctamente.';
    $_SESSION['tipo'] = 'success';
} else {
    $_SESSION['mensaje'] = 'Error al guardar.';
    $_SESSION['tipo'] = 'error';
}

// Redirección con salida limpia
header('Location: ../../FRONTED/HTML/FOR-S-CCI-75.php');
exit;
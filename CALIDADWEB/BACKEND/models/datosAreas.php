<?php
require_once __DIR__ . '/../conexiones/config_bd.php';
$mysqli = conectarMysqli();
header('Content-Type: application/json; charset=utf-8');

// Filtro opcional por planta (?planta=...)
$planta = isset($_GET['planta']) ? strtoupper(trim($_GET['planta'])) : '';

switch ($planta) {
    case 'BENEFICIO Y PRODUCCION':
        $sql = "SELECT id, areas FROM areas WHERE (id BETWEEN 1 AND 10 OR id = 14) ORDER BY id";
        break;
    case 'DERIVADOS CARNICOS':
        $sql = "SELECT id, areas FROM areas WHERE id IN (11, 12, 13) ORDER BY id";
        break;
    default:
        $sql = "SELECT id, areas FROM areas"; // sin planta: todas las áreas
        break;
}

$result = $mysqli->query($sql);

$areas = [];
while ($row = $result->fetch_assoc()) {
    $areas[] = [
        'id' => $row['id'],
        'areas' => $row['areas']
    ];
}
echo json_encode($areas, JSON_UNESCAPED_UNICODE);

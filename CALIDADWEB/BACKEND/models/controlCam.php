<?php
// Aseguramos que no haya texto extra antes del JSON
header('Content-Type: application/json');

$conexionFile = __DIR__ . '/../conexiones/config_bd.php';

if (file_exists($conexionFile)) {
    require_once $conexionFile;
} else {
    echo json_encode(["error" => "No se encontró el archivo de conexión"]);
    exit;
}

$objeto = new Conexion2();
$conexion = $objeto->Conectar();

$qrCedula = (isset($_POST['qrCedula'])) ? trim($_POST['qrCedula']) : '';

$json = []; // Inicializamos el array vacío

if (!empty($qrCedula)) {
    // Usamos marcadores (?) para evitar inyección SQL y errores de formato
    $consulta = "SELECT nombre, cedula, descripcion FROM empleados WHERE cedula = ?";
    $resultado = $conexion->prepare($consulta);
    $resultado->execute([$qrCedula]);
    
    $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

    foreach ($data as $dat) {
        $json[] = array(
            'nombre' => $dat['nombre'],
            'cedula' => $dat['cedula'],
            'descripcion' => $dat['descripcion'],
        );
    }
}

// Enviamos el resultado (aunque sea un array vacío si no hay resultados)
echo json_encode($json, JSON_UNESCAPED_UNICODE);

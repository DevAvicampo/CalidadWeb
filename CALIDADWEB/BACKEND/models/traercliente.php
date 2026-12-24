<?php
if (isset($_GET['nit'])) {
    $nit = $_GET['nit'];
    // Conecta a la base de datos y busca el nombre del cliente
    require_once __DIR__ . '/../conexiones/config_bd.php';
    $conexion = conectarMysqli();

    $sql = "SELECT cliente FROM clientes WHERE nit = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $nit);
    $stmt->execute();
    $stmt->bind_result($clientName);
    $stmt->fetch();

    if ($clientName) {
        echo json_encode(['clientName' => $clientName]);
    } else {
        echo json_encode(['clientName' => '']);
    }

    $stmt->close();
    $conexion->close();
}

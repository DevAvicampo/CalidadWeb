<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = $_POST["opcion"] ?? "";

try {

    switch ($opcion) {

        // ================== MOSTRAR ==================
        case 43:
            $conexion = $objeto->Conectar();

            $consulta = "SELECT * FROM puntosDesinfeccion 
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY ID DESC";

            $stmt = $conexion->prepare($consulta);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode($data, JSON_UNESCAPED_UNICODE);
        break;


        // ================== ELIMINAR ==================
        case 44:
            $conexion = $objeto->Conectar();
            $ID = $_POST['id'] ?? null;  // ✅ Recibe 'id' del JavaScript

            if (!$ID) {
                echo json_encode(["status" => "error", "msg" => "ID no especificado"]);
                exit;
            }

            $consulta = "DELETE FROM puntosDesinfeccion WHERE ID = ?";
            $stmt = $conexion->prepare($consulta);
            $resultado = $stmt->execute([$ID]);

            if ($resultado) {
                echo json_encode(["status" => "success", "msg" => "Eliminado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "No se pudo eliminar"]);
            }
        break;


        // ================== EDITAR/ACTUALIZAR ==================
        case 45:
            $conexion = $objeto->Conectar();
            $ID = $_POST['id'] ?? null;  // ✅ Recibe 'id' del JavaScript

            if (!$ID) {
                echo json_encode(["status" => "error", "msg" => "ID no especificado"]);
                exit;
            }

            $camposPermitidos = [
                'fecha','Hora','zona_blanca','empaque_viscera1','empaque_viscera2',
                'empaque_viscera_cuchillo','empaque_viscera_pala','empaque_canal1',
                'empaque_canal2','empaque_canal3','empaque_canal4','pala_chiller',
                'marinado1','marinado2','marinado3','marinado4','marinado5','marinado6',
                'marinado_cuchillo1','marinado_cuchillo2','marinado_cuchillo3',
                'marinado_cuchillo4','marinado_cuchillo5','marinado_cuchillo6',
                'ducha_canastillas','carnes_molidas','entrada_trolley','salida_trolley',
                'fileteo_pollo','fileteo_pollo_tablas','fileteo_pollo_cuchillo1',
                'fileteo_pollo_cuchillo2','fileteo_pollo_cuchillo3','fileteo_pollo_cuchillo4',
                'bascula_produccion','fileteo_pavos','fileteo_pavos2',
                'fileteo_pavos_cuchillo1','fileteo_pavos_cuchillo2','fileteo_pavos_cuchillo3',
                'fileteo_pavos_cuchillo4','fileteo_pavos_cuchillo5','fileteo_pavos_cuchillo6',
                'fileteo_pavos_cuchillo7','fileteo_pavos_cuchillo8','fileteo_pavos_cuchillo9',
                'fileteo_pavos_cuchillo10','fileteo_pavos_cuchillo11','fileteo_pavos_cuchillo12',
                'fileteo_pavos_cuchillo13','fileteo_pavos_cuchillo14','despachos',
                'iqf','cambio_empaque','iqf2','reseleccion','pediluvio_hielo','pala_hielo',
                'pediluvio_posproceso1','pediluvio_posproceso2','posproceso1','posproceso2',
                'posproceso_cuchillo','correctivo','verifico','aprobo'
            ];

            $campos = [];
            $valores = [];

            foreach ($camposPermitidos as $campo) {
                if (isset($_POST[$campo])) {
                    $campos[] = "$campo = ?";
                    $valores[] = $_POST[$campo];
                }
            }

            if (empty($campos)) {
                echo json_encode(["status" => "error", "msg" => "Sin datos para actualizar"]);
                exit;
            }

            // Agregar el ID al final para la cláusula WHERE
            $valores[] = $ID;

            $consulta = "UPDATE puntosDesinfeccion 
                         SET " . implode(", ", $campos) . " 
                         WHERE ID = ?";

            $stmt = $conexion->prepare($consulta);
            $resultado = $stmt->execute($valores);

            if ($resultado) {
                echo json_encode(["status" => "success", "msg" => "Actualizado correctamente"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "No se pudo actualizar"]);
            }
        break;


        default:
            echo json_encode(["status" => "error", "msg" => "Opción no válida"]);
        break;
    }

} catch (Exception $e) {
    echo json_encode(["error" => true, "message" => $e->getMessage()]);
}
?>
<?php
// FOR-S-CCI-12-02 CONTROL DE RECEPCION DE MATERIA PRIMA CARNICA - CONSULTA / ELIMINAR / EDITAR
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

// Nombre de la tabla (el mismo que usa el controller que guarda)
const TABLA_MPC = "`for-s-cci-12-02_CRMPC`";

// Columnas que se pueden editar desde la tabla (deben coincidir con el JS)
const CAMPOS_EDITABLES = [
    'mpc', 'proveedor', 'peso', 'lote', 'fechaVenc',
    'placa', 'thermoking', 'paredesTecho', 'puertasCortinas', 'carnetManipulador',
    'color', 'olor', 'textura', 'empaque', 'presenciaPluma', 'temperaturaCuarto',
    'loteRecepcion', 'aceptacionR', 'certificadoCalidad', 'paisOrigen', 'consecutivo',
    'correctivas', 'observaciones', 'verificado', 'aprobo',
];

$opcion = isset($_POST["opcion"]) ? (int) $_POST["opcion"] : 0;

try {
    $conexion = $objeto->Conectar();
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    switch ($opcion) {
        // ---------- LISTAR (últimos 2 meses) ----------
        case 41:
            // t.id AS ID: el JS siempre recibe el id como "ID" (mayúscula), sin importar cómo se llame en la BD
            $consulta = "SELECT t.*, t.id AS ID FROM " . TABLA_MPC . " t
                         WHERE t.fecha >= DATE_SUB(CURRENT_DATE(), INTERVAL 2 MONTH)
                         ORDER BY t.id DESC";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute();
            echo json_encode($resultado->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
            break;

        // ---------- ELIMINAR ----------
        case 42:
            $ID = $_POST['id'] ?? null;
            if (!$ID) {
                echo json_encode(["status" => "error", "msg" => "Falta el ID"]);
                break;
            }
            $resultado = $conexion->prepare("DELETE FROM " . TABLA_MPC . " WHERE ID = ?");
            $resultado->execute([$ID]);
            echo json_encode(["status" => "success"]);
            break;

        // ---------- ACTUALIZAR ----------
        case 43:
            $ID = $_POST['id'] ?? null;
            $campos = [];
            $valores = [];

            foreach (CAMPOS_EDITABLES as $campo) {
                if (array_key_exists($campo, $_POST)) {
                    $campos[] = "`$campo` = ?";
                    $valor = trim($_POST[$campo]);
                    $valores[] = $valor === "" ? null : $valor;
                }
            }

            if (!$ID || !$campos) {
                echo json_encode(["status" => "error", "msg" => "Faltan datos o ID"]);
                break;
            }

            $valores[] = $ID;
            $consulta = "UPDATE " . TABLA_MPC . " SET " . implode(", ", $campos) . " WHERE ID = ?";
            $resultado = $conexion->prepare($consulta);
            $resultado->execute($valores);
            echo json_encode(["status" => "success"]);
            break;

        default:
            echo json_encode(["status" => "no_option"], JSON_UNESCAPED_UNICODE);
            break;
    }

    $conexion = null;

} catch (Exception $e) {
    echo json_encode(["status" => "error", "msg" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

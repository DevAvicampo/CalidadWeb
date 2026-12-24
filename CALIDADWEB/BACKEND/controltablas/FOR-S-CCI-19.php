<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

// Ocultar errores HTML (para que DataTables no se rompa)
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();
$conexion = $objeto->Conectar();

// Recibir parámetros
$opcion = isset($_POST["opcion"]) ? (int)$_POST["opcion"] : 0;
$id     = $_POST['id'] ?? null;

try {

  switch ($opcion) {

    /* ======================================================
           TABLA: 02tz-f02 verificaciones
        ====================================================== */

    // ================== MOSTRAR ==================
    case 5:

      $consulta = "SELECT * FROM `02tz-f02 verificaciones`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW()
                         ORDER BY id DESC";

      $resultado = $conexion->prepare($consulta);
      $resultado->execute();
      $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

      echo json_encode($data, JSON_UNESCAPED_UNICODE);
      break;


    // ================== ELIMINAR ==================
    case 1:
      if (!$id) {
        echo json_encode(["status" => "error", "message" => "ID no enviado"]);
        break;
      }

      $consulta = "DELETE FROM `02tz-f02 verificaciones` WHERE id = :id";
      $resultado = $conexion->prepare($consulta);
      $resultado->execute([':id' => $id]);

      echo json_encode(["status" => "success"]);
      break;


    // ================== ACTUALIZAR ==================
    case 2:

      if (!$id) {
        echo json_encode(["status" => "error", "message" => "ID requerido"]);
        break;
      }

      $camposPermitidos = [
        'fecha',
        'horaVerifi',
        'areaVeri',
        'observaHalla',
        'muestraProducto',
        'muestraTemp1',
        'muestraTem2',
        'muestraTem3',
        'muestraTem4',
        'muestraTem5',
        'muestraTem6',
        'muestraTem7',
        'muestraTem8',
        'muestraTem9',
        'muestraTem10',
        'muestraTem11',
        'muestraTem12',
        'muestraTem13',
        'muestraTem14',
        'muestraTem15',
        'muestraTem16',
        'muestraTem17',
        'trazabilidadProceso',
        'trazabiliLote',
        'trazabiliFV',
        'supervisor',
        'coordCalidad',
        'aprobo',
        'mari1',
        'mari2',
        'mari3',
        'estadopro',
        'lote',
        'tipoave'


      ];

      $campos = [];
      $valores = [":id" => $id];

      foreach ($camposPermitidos as $campo) {
        if (isset($_POST[$campo])) {
          $campos[] = "`$campo` = :$campo";
          $valores[":$campo"] = $_POST[$campo];
        }
      }

      if (!$campos) {
        echo json_encode(["status" => "error", "message" => "Sin datos"]);
        break;
      }

      $consulta = "UPDATE `02tz-f02 verificaciones` SET " . implode(", ", $campos) . " WHERE id = :id";
      $resultado = $conexion->prepare($consulta);
      $resultado->execute($valores);

      echo json_encode(["status" => "success"]);
      break;



    /* ======================================================
           TABLA: 02tz-f02
        ====================================================== */

    // ================== MOSTRAR ==================
    case 15:

      $consulta = "SELECT * FROM `02tz-f02`
                         WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -6 MONTH) AND NOW()
                         ORDER BY id DESC";

      $resultado = $conexion->prepare($consulta);
      $resultado->execute();
      $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

      echo json_encode($data, JSON_UNESCAPED_UNICODE);
      break;


    // ================== ELIMINAR ==================
    case 16:
      if (!$id) {
        echo json_encode(["status" => "error", "message" => "ID no enviado"]);
        break;
      }

      $consulta = "DELETE FROM `02tz-f02` WHERE id = :id";
      $resultado = $conexion->prepare($consulta);
      $resultado->execute([':id' => $id]);

      echo json_encode(["status" => "success"]);
      break;


    // ================== ACTUALIZAR ==================
    case 17:

      if (!$id) {
        echo json_encode(["status" => "error", "message" => "ID requerido"]);
        break;
      }

      $camposPermitidos = [
        'fecha',
        'hora',
        'area',
        'muestraProducto',
        'muestraTemp1',
        'muestraTem2',
        'muestraTem3',
        'muestraTem4',
        'muestraTem5',
        'ambienTemp',
        'trazabiliLote',
        'trazabiliFV',
        'observacion',
        'accionCorrectiva',
        'responsable',
        'aprobo',
        'mari1',
        'mari2',
        'mari3',
        'estado',
        'lote',
        'tipoave'
      ];

      $campos = [];
      $valores = [":id" => $id];

      foreach ($camposPermitidos as $campo) {
        if (isset($_POST[$campo])) {
          $campos[] = "`$campo` = :$campo";
          $valores[":$campo"] = $_POST[$campo];
        }
      }

      if (!$campos) {
        echo json_encode(["status" => "error", "message" => "Sin datos"]);
        break;
      }

      $consulta = "UPDATE `02tz-f02` SET " . implode(", ", $campos) . " WHERE id = :id";
      $resultado = $conexion->prepare($consulta);
      $resultado->execute($valores);

      echo json_encode(["status" => "success"]);
      break;



    // ================== DEFAULT ==================
    default:
      echo json_encode(["status" => "error", "message" => "Opción no válida"]);
      break;
  }
} catch (Exception $e) {
  echo json_encode([
    "status" => "error",
    "message" => $e->getMessage()
  ]);
}

$conexion = null;
ob_end_flush();

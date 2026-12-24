<?php
// Devolver siempre JSON
header('Content-Type: application/json; charset=utf-8');

// Incluir conexión usando ruta relativa segura
require_once __DIR__ . '/../conexiones/config_bd.php';
$objeto = new Conexion();

$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

try {
    switch ($opcion) {
        case 55:
        # code...
        $conexion = $objeto->Conectar();
        $consulta =
        "SELECT * FROM `desinfeccion_plataforma`  WHERE fecha BETWEEN DATE_ADD(NOW(), INTERVAL -2 MONTH) AND NOW() ORDER BY id DESC";
        $resultado = $conexion->prepare($consulta);
        $resultado->execute();
        $data = $resultado->fetchAll(PDO::FETCH_ASSOC);

        print json_encode($data, JSON_UNESCAPED_UNICODE);
        $conexion = null;
        break;

       default:
        // Retornar array vacío si no hay opción válida
        echo json_encode([], JSON_UNESCAPED_UNICODE);
        break;
      case 56:  // ELIMINAR
              $conexion = $objeto->Conectar(); // 🔥 FALTA ESTO

              $id = isset($_POST['id']) ? $_POST['id'] : '';
              $consulta = "DELETE FROM `desinfeccion_plataforma` WHERE id = :id";
              $resultado = $conexion->prepare($consulta);
              $resultado->bindParam(':id', $id, PDO::PARAM_INT);
              $resultado->execute();

              echo json_encode(["status" => "success", "message" => "Registro eliminado"]);
              break;


          case 57:  // ACTUALIZAR
              $conexion = $objeto->Conectar(); // 🔥 FALTA ESTO

              $id = $_POST['id'];
              $campos = [];
              $valores = [];

              $camposPermitidos = [
                  'fecha',
                  'hora',
                  'placa',
                  'plataforma',
                  'deguelle',
                  'patas',
                  'escaldado1',
                  'correctivo',
                  'verifico',
                  'aprobo'


                
              ];

              foreach ($camposPermitidos as $campo) {
                  if (isset($_POST[$campo])) {
                      $campos[] = "$campo = :$campo";
                      $valores[$campo] = $_POST[$campo];
                  }
              }

              if (count($campos) > 0) {

                  $consulta = "UPDATE `desinfeccion_plataforma`
                      SET " . implode(", ", $campos) . " 
                      WHERE id = :id";

                  $resultado = $conexion->prepare($consulta);

                  foreach ($valores as $campo => $valor) {
                      $resultado->bindValue(":$campo", $valor);
                  }

                  $resultado->bindParam(':id', $id, PDO::PARAM_INT);
                  $resultado->execute();

                  echo json_encode(["status" => "success", "message" => "Registro actualizado"]);
              } else {
                  echo json_encode(["status" => "error", "message" => "No hay campos para actualizar"]);
              }
              break;
  }
} catch (Exception $e) {
  // En caso de error, retornar objeto con error (DataTables manejará) o un array vacío
  echo json_encode(["error" => true, "message" => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

?>
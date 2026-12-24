<?php 
// 1. ELIMINA CUALQUIER ESPACIO O SALTO DE LÍNEA ANTES DE ESTA LÍNEA
// 2. Asegúrate de que session_start() se llama aquí o en un archivo incluido.
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
// ... el resto de tu código de includes y errores ...

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();


// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["forminventarioAlmacenamiento"])) {
  $categoriasA = $_POST["aspectosAlmacenamiento"] ?? null;
  $auditoriaCuarto = $_POST["auditoriaCuarto"] ?? null;
  $responsableInventario = $_POST["responsableAlmacenam"] ?? null;
  $observacionInventario = $_POST["observacionesInventario"] ?? null;
  $aproboAlmacenam = $_POST["aproboAlmacenam"] ?? null;

  $aspectos = [
    "El area se encuentra limpia y ordenada, no hay condensacion" => "areaLimpiaOrdenada",
    "Los utensilios de aseo estan en buen estado y en su sitio cuando no se estan utilizando" =>
      "utensiliosEstado",
    "Cumplen con el lavado y desinfeccion segun cronograma" => "lavadoCronograma",
    "La temperatura del producto en almacenamiento y despacho cumple con lo exigido en normatividad vigente (<4°C refrigerado y -18°C congelado)" =>
      "temperaturaAlmacenamientoNormatividad",
    "En el cuarto se evidencia buena circulación y capacidad moderada" =>
      "cuartoCirculacionModerada",
    "El producto que cae al suelo es desinfectado en las pocetas del área" =>
      "productoDesinfectado",
    "El rotulo del empaque concuerda con la referencia empacada y contiene trazabilidad" =>
      "rotuloTrazabilidad",
    "El almacenamienTo cumple con las rotaciones adecuadas, (PEPS)" => "almacenamientoRotaciones",
    "Las canasta para empaque de producto se encuentran limpia, se usa base canasta o estiba." =>
      "canastaProductoLimpia",
    "Los implementos de trabajo se les da el uso adecuado y se almacenan correctamente (grameras, cuchillos, baldes)" =>
      "implementosAlmacena",
    "Todos los utensilios empleados (Canastas, basecanastas,  carros de transporte interno) permanecen limpios y en buen estado" =>
      "utensiliosLimpios",
    "El piso esta libre de suciedad (corbatas, material de empaque, residuos organicos)" =>
      "pisoSuciedad",
    "Los canales de desagüe  se encuentran limpios, libres de residuos orgánicos y protegidas con sus respectivas rejillas" =>
      "canalesLimpiosOrganicos",
    "El piso esta sin lixiviados." => "pisoLixiviados",
  ];

  if (isset($_POST["superficiesData2"])) {
    $superficiesArray = json_decode($_POST["superficiesData2"], true);
  } else {
    exit();
  }

  $columnasAspectos = "";
  $valoresAspectos = "";
  $paramsAspectos = [];

  foreach ($superficiesArray as $nombreAspecto => $valor) {
    if (isset($aspectos[$nombreAspecto])) {
      $columnaBD = $aspectos[$nombreAspecto];
      $columnasAspectos .= ", `$columnaBD`";
      $valoresAspectos .= ", :$columnaBD";
      $paramsAspectos[":$columnaBD"] = $valor;
    }
  }
/*  */
  if (!empty($_POST["productoAlmacenamiento"])) {
    foreach ($_POST["productoAlmacenamiento"] as $i => $producto) {
      if (empty($producto)) {
        continue;
      }

      $lote = $_POST["loteAlmacenamiento"][$i] ?? null;
      $fechaBeneficio = $_POST["fechaBeneficio"][$i] ?? null;
      $fechaEmpaque = $_POST["fechaEmpaque"][$i] ?? null;
      $fechaVencimiento = $_POST["fechaVencimientoAuditoria"][$i] ?? null;
      $cantidad = $_POST["cantidadAlmacenamiento"][$i] ?? null;

      $sql = "INSERT INTO `auditoria_cuartos_inventario`
              (`fecha`, `categoria`, `numeroCuarto`, `producto`, `lote`, `fechaBeneficio`, 
               `fechaEmpaque`, `fechaVencimiento`, `cantidad`, `responsable`, `observaciones`, 
               `aprobo` $columnasAspectos)
              VALUES (CURRENT_DATE(), :categoria, :numeroCuarto, :producto, :lote, :fechaBeneficio, 
               :fechaEmpaque, :fechaVencimiento, :cantidad, :responsable, :observaciones, 
               :aprobo $valoresAspectos)";

      $stmt = $bdc->prepare($sql);

      $params =
        [
          ":categoria" => $categoriasA,
          ":numeroCuarto" => $auditoriaCuarto,
          ":producto" => $producto,
          ":lote" => $lote,
          ":fechaBeneficio" => $fechaBeneficio,
          ":fechaEmpaque" => $fechaEmpaque,
          ":fechaVencimiento" => $fechaVencimiento,
          ":cantidad" => $cantidad,
          ":responsable" => $responsableInventario,
          ":observaciones" => $observacionInventario,
          ":aprobo" => $aproboAlmacenam,
        ] + $paramsAspectos; // unir con los dinámicos

      $stmt->execute($params);
    }
  }

  $_SESSION["mensaje"] =
    "Registro Realizado Inventario Auditoria Cuartos Almacenamiento de Manera Exitosa!!!";
  $_SESSION["tipo"] = "success";
  $_SESSION["icon"] = "check-circle-fill";
} header('Location: ../../FRONTED/HTML/FOR-S-CCI-45.php');
    exit;
?>
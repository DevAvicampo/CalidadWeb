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
if (isset($_POST["formMaterialExtraño"])) {
  // file_put_contents('debug.txt', "Formulario recibido: \n" . print_r($_POST, true), FILE_APPEND);
  try {
    $bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bdc->beginTransaction();
    $id_registro = uniqid(); // registro unico para los datos

    // 🧾 Valores generales
    $planta = $_POST["plantaChequeo"] ?? "Desconocida";
    $area = $_POST["areasChequeo"] ?? "Desconocida";
    $nombreMaterial = $_POST["inpNombreMaterial"] ?? "Desconocida";
    $cedulaLista = $_POST["QRcedulaLista"] ?? "Desconocida";
    $aproboLista = $_POST["aproboListaChequeo"] ?? "Desconocida";
    $porcentajeGlobal = isset($_POST["globalArea"]) ? (float) $_POST["globalArea"] : 0;

    // 📥 Datos del formulario
    $items = $_POST["itemArray"] ?? [];
    $porcentajes = $_POST["porcentajes"] ?? [];
    $porcentajesCategoria = $_POST["porcentajeC"] ?? [];
    $observaciones = $_POST["observacionesLista"] ?? [];
    $aplica = $_POST["aplica"] ?? [];
    $criteriosPOST = $_POST["criterios"] ?? [];

    // 🧩 Relación de ítems con criterios
    $criteriosPorItemNombre = [
      "Area" => [
        "criterio1",
        "criterio2",
        "criterio3",
        "criterio4",
        "criterio5",
        "criterio6",
        "criterio99",
        "criterio100",
        "criterio101",
      ],
      "Gabinetes-Armarios" => [
        "criterio7",
        "criterio9",
        "criterio10",
        "criterio11",
        "criterio12",
        "criterio13",
      ],
      "Superficies generales-Bandas transportadoras" => [
        "criterio14",
        "criterio15",
        "criterio16",
        "criterio17",
        "criterio18",
        "criterio19",
      ],
      "Integridad" => ["criterio20", "criterio21", "criterio22", "criterio23", "criterio24"],
      "Visualizadores y tablero de control" => [
        "criterio25",
        "criterio26",
        "criterio27",
        "criterio28",
        "criterio29",
        "criterio30",
      ],
      "Estado de techos y estrucutras colgantes" => [
        "criterio31",
        "criterio32",
        "criterio33",
        "criterio34",
        "criterio35",
        "criterio8",
      ],
      "Integridad de paredes y pisos" => [
        "criterio36",
        "criterio37",
        "criterio38",
        "criterio39",
        "criterio40",
        "criterio88",
        "criterio103",
      ],
      "Luminarias y ventanas" => ["criterio41", "criterio42", "criterio43", "criterio44"],
      "Cultura Inocuidad Mantenimiento" => [
        "criterio45",
        "criterio46",
        "criterio47",
        "criterio48",
        "criterio49",
        "criterio50",
        "criterio51",
        "criterio52",
      ],
      "Objetos metalicos-quebradizos" => [
        "criterio53",
        "criterio54",
        "criterio55",
        "criterio56",
        "criterio57",
        "criterio58",
      ],
      "Dotacion" => ["criterio60", "criterio61", "criterio62", "criterio63", "criterio64"],
      "Mesas de proceso" => ["criterio65", "criterio66", "criterio67", "criterio68", "criterio69"],
      "Canastillas y estibas" => ["criterio70", "criterio71", "criterio72", "criterio102"],
      "Baldes-Tanques-Palas" => [
        "criterio73",
        "criterio74",
        "criterio75",
        "criterio76",
        "criterio77",
      ],
      "Cuchillos-chairas-Asentadores-Esterilizadores" => [
        "criterio78",
        "criterio79",
        "criterio80",
        "criterio81",
        "criterio82",
        "criterio83",
        "criterio104",
      ],
      "Instrumentos de medicion" => ["criterio84", "criterio85", "criterio86", "criterio87"],
      "Idoneidad e inocuidad del producto" => [
        "criterio89",
        "criterio90",
        "criterio91",
        "criterio92",
        "criterio93",
        "criterio94",
        "criterio95",
        "criterio96",
        "criterio97",
        "criterio98",
      ],
    ];

    // 🗺️ Mapeo de nombres HTML => columnas BD
    $criteriosMap = [];
    for ($i = 1; $i <= 103; $i++) {
      $criteriosMap["criterio" . $i] = "C" . $i;
    }

    // 🧱 Categorías y cantidad de ítems por cada una
    $catMap = [
      "Areas en general" => 2,
      "Equipos" => 3,
      "Instalaciones" => 3,
      "Intervenciones mantenimiento" => 1,
      "Personal" => 2,
      "Superficies" => 2,
      "Utensilios de proceso" => 3,
      "Producto en proceso" => 1,
    ];

    // 🔁 Recorremos categorías e ítems
    $itemIndex = 0;
    $catIndex = 0;

    foreach ($catMap as $categoria => $cantidadItems) {
      $porcentajeCatRaw = $porcentajesCategoria[$catIndex] ?? 0;
      $porcentajeCat = $porcentajeCatRaw === "N/A" ? null : (float) $porcentajeCatRaw;

      $aplicaCat = isset($aplica[$catIndex]) ? $aplica[$catIndex] : "si";

      for ($i = 0; $i < $cantidadItems; $i++) {
        $porcentajeItemRaw = $porcentajes[$itemIndex] ?? 0;
        $porcentajeItem = $porcentajeItemRaw === "N/A" ? null : (float) $porcentajeItemRaw;
        $observacionRaw = $observaciones[$itemIndex] ?? "";
        $observacion = $observacionRaw === "N/A" ? null : $observacionRaw;

        // Mapeo de criterios por ítem
        $itemNombre = $items[$itemIndex] ?? "";
        $criteriosRelacionados = $criteriosPorItemNombre[$itemNombre] ?? [];

        $datosCriterios = [];

        foreach ($criteriosMap as $nombreHtml => $columnaBD) {
          if ($aplicaCat === "no") {
            $datosCriterios[$columnaBD] = null;
          } elseif (in_array($nombreHtml, $criteriosRelacionados)) {
            // Si está marcado (existe y su valor es "0"), cumple
            if (
              isset($criteriosPOST[$nombreHtml][$itemIndex]) &&
              $criteriosPOST[$nombreHtml][$itemIndex] === "0"
            ) {
              $datosCriterios[$columnaBD] = 0;
            } else {
              // Si no está marcado, no cumple (1)
              $datosCriterios[$columnaBD] = 1;
            }
          } else {
            // Criterio no aplica a este ítem
            $datosCriterios[$columnaBD] = null;
          }
        }

        $columnasExtra = implode(", ", array_keys($datosCriterios));
        $placeholdersExtra = implode(", ", array_fill(0, count($datosCriterios), "?"));
        $valoresExtra = array_values($datosCriterios);

        $sql = "INSERT INTO `material_extrano`
            (`fecha`, `responsable`, `cedula`, `planta`, `area`, `item`, `porcentajeItem`, `porcentajeCategoria`,
             `observaciones`, `aplica`, `categoria`, `porcentajeGlobal`, `id_registro`, `aprobo`, $columnasExtra)
            VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, $placeholdersExtra)";

        $stmt = $bdc->prepare($sql);
        $stmt->execute(
          array_merge(
            [
              $nombreMaterial,
              $cedulaLista,
              $planta,
              $area,
              $items[$itemIndex] ?? "",
              $porcentajeItem,
              $porcentajeCat,
              $observacion,
              $aplicaCat,
              $categoria,
              $porcentajeGlobal,
              $id_registro,
              $aproboLista,
            ],
            $valoresExtra
          )
        );

        $itemIndex++;
      }

      $catIndex++;
    }
    $bdc->commit();

    $_SESSION["mensaje"] =
      count($items) . " registros guardados correctamente de Material Extraño!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } catch (PDOException $e) {
    $bdc->rollBack();
    $_SESSION["mensaje"] = "Error en BD: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
    error_log("Error BD: " . $e->getMessage());
  } catch (Exception $e) {
    $bdc->rollBack();
    $_SESSION["mensaje"] = "Error: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
}header('Location: ../../FRONTED/HTML/FOR-S-CCI-103.php');
  exit; 

?>
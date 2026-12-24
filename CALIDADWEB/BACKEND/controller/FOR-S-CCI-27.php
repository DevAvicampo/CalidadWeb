<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Asegúrate de que $bdc esté definido (conectarPDO en config_bd.php)
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["formAuditoriaProceso"])) {

  // DATOS GENERALES (se repiten en todas las filas)
  $area = $_POST["area"];
  $planta = $_POST["planta"];
  $observacionesGenerales = $_POST["observaciones"] ?? ""; // ← OBSERVACIONES GENERALES
  $auditoriaFecha = isset($_POST["fecha_creacion"]) ? $_POST["fecha_creacion"] : date("Y-m-d");
  $auditoriaCalidad = $_POST["calidadResponsable"];
  $porcentajeGlobal = $_POST["porcentaje"]; // ← PORCENTAJE GLOBAL
  $firma = isset($_POST["base64Auditoria"]) ? $_POST["base64Auditoria"] : null;
  $aprobo = $_POST["calidadAprobo"];

  // =============================================
  // DECODIFICAR JSON CON DETALLE DE CATEGORÍAS
  // =============================================
  $detalle_json = $_POST["detalle_categorias_json"] ?? "";
  $categorias_array = json_decode($detalle_json, true);

  if (!$categorias_array || !is_array($categorias_array) || empty($categorias_array)) {
    $_SESSION["mensaje"] = "No hay categorías para guardar.";
    $_SESSION["tipo"] = "warning";
    $_SESSION["icon"] = "exclamation-triangle-fill";
    exit;
  }

  try {
    // =============================================
    // PREPARAR INSERT
    // =============================================
    $consultar = "INSERT INTO `auditoria-proceso`
             (`planta`, `area`, `categorias`, `observaciones`, `observaciones_categoria`,
              `fecha_creacion`, `calidadResponsable`, `aspectosCategoria`,
              `valorPorcentaje`, `porcentaje_categoria`, `firma`, `aprobo`)
             VALUES
             (:planta, :area, :categorias, :observaciones, :observaciones_categoria,
              :fecha_creacion, :calidadResponsable, :aspectosCategoria,
              :valorPorcentaje, :porcentaje_categoria, :firma, :aprobo)";

    $stmt = $bdc->prepare($consultar);

    $registrosInsertados = 0;

    // =============================================
    // RECORRER CADA CATEGORÍA Y HACER UN INSERT
    foreach ($categorias_array as $categoria_detalle) {

      $nombreCategoria = $categoria_detalle['categoria'];
      $porcentajeDeEstaCategoria = $categoria_detalle['porcentaje']; // ← % DE ESTA CATEGORÍA
      $observacionesDeEstaCategoria = $categoria_detalle['observaciones'] ?? ""; // ← OBS DE ESTA CATEGORÍA

      // Obtener aspectos específicos de esta categoría
      $aspectosArray = $categoria_detalle['aspectos'] ?? [];
      $aspectos_string = empty($aspectosArray)
        ? "Sin incumplimiento de aspectos"
        : implode(", ", $aspectosArray);

      // EJECUTAR INSERT PARA ESTA CATEGORÍA
      $stmt->bindParam(":planta", $planta);
      $stmt->bindParam(":area", $area);
      $stmt->bindParam(":categorias", $nombreCategoria);
      $stmt->bindParam(":observaciones", $observacionesGenerales); // ← Obs GENERALES
      $stmt->bindParam(":observaciones_categoria", $observacionesDeEstaCategoria); // ← Obs DE LA CATEGORÍA
      $stmt->bindParam(":aspectosCategoria", $aspectos_string);
      $stmt->bindParam(":fecha_creacion", $auditoriaFecha);
      $stmt->bindParam(":calidadResponsable", $auditoriaCalidad);
      $stmt->bindParam(":valorPorcentaje", $porcentajeGlobal); // ← % GLOBAL
      $stmt->bindParam(":porcentaje_categoria", $porcentajeDeEstaCategoria); // ← % DE LA CATEGORÍA
      $stmt->bindParam(":firma", $firma);
      $stmt->bindParam(":aprobo", $aprobo);

      $stmt->execute();
      $registrosInsertados++;
    }

    if ($registrosInsertados > 0) {
      $_SESSION["mensaje"] = "Registro de AUDITORIA DE PROCESO Realizado De Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertó ningún registro.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    die("Error en el INSERT: " . $e->getMessage());
  }
} else {
  $_SESSION["mensaje"] = "No se enviaron datos del formulario.";
  $_SESSION["tipo"] = "warning";
  $_SESSION["icon"] = "exclamation-triangle-fill";
}header('Location: ../../FRONTED/HTML/FOR-S-CCI-27.php');
  exit;

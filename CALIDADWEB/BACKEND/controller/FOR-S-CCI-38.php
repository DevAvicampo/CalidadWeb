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
if (isset($_POST["formControlDefectosCanal"])) {
  // Recibir datos del formulario
  $granjas = $_POST["granjas"] ?? null;
  $viaje = $_POST["controlViaje"] ?? null;
  $tipoAve = $_POST["tipoAve"] ?? null;
  $verificaCanal = $_POST["canalVerificado"] ?? null;
  $porcentajeGranja = $_POST["granjaPorcentaje"];
  $porcentajeProceso = $_POST["defectosPorcentaje"];
  $porcentajeGlobal = $_POST["porcentajeGlobal"];
  $aprobo = $_POST["canalAprobo"];

  // Recoger los defectos y convertirlos en un solo string o JSON
  $defectos = [
    "Decomiso Parcial" => $_POST["decomisoParcial"] ?? 0,
    "Baja Pigmentación" => $_POST["pigmentacion"] ?? 0,
    "Hematoma Pechuga" => $_POST["hematomaPechuga"] ?? 0,
    "Hematoma Pernil" => $_POST["hematomaPernil"] ?? 0,
    "Hematoma Ala" => $_POST["hematomaAla"] ?? 0,
  ];

  $defectos2 = [
    "Parchudo" => $_POST["parchudo"] ?? 0,
    "Fractura Ala" => $_POST["fracturaAla"] ?? 0,
    "punta Ala" => $_POST["puntaAla"] ?? 0,
    "Canal Viscera" => $_POST["canalViscera"] ?? 0,
    "Canal Plumas" => $_POST["canalPlumas"] ?? 0,
    "Canal Cuticula" => $_POST["canalCuticula"] ?? 0,
    "Daño Equipo" => $_POST["dañoEquipo"] ?? 0,
  ];
  // Convertir a formato JSON para almacenarlo en la columna defectos_granjas
  $defectosJson = json_encode($defectos);
  $defectos2Json = json_encode($defectos2);

  // Consulta preparada segura con marcadores de posición
  $consultar = "INSERT INTO `defectos_salida_chiller` (`fecha`, `granjas`, `viaje`, `tipo_ave`, `verificado`,`porcentaje_granja`,`porcentaje_proceso`,`porcentaje_global`,`aprobo`,
    `defectos_granjas`,`deficiencia_proceso`)
        VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

  $consu = $bdc->prepare($consultar);

  // Ejecutar la consulta con los valores
  $ejecutado = $consu->execute([
    $granjas,
    $viaje,
    $tipoAve,
    $verificaCanal,
    $porcentajeGranja,
    $porcentajeProceso,
    $porcentajeGlobal,
    $aprobo,
    $defectosJson,
    $defectos2Json,
  ]);

  // Confirmar si se guardó en la base de datos

  if ($bdc->lastInsertId()) {
    $_SESSION["mensaje"] = "Registro Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
} header('Location: ../../FRONTED/HTML/FOR-S-CCI-38.php');
    exit;

?>
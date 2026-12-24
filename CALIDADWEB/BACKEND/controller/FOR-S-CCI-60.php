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

if (isset($_POST["formChequeoAreasExteriores"])) {
  $plagasInstalaciones = $_POST["plagasInstalaciones"];
  $observacionPlaga = $_POST["observacionPlaga"];
  $drenajeDesagues = $_POST["drenajeDesagues"];
  $observacionDrenaje = $_POST["observacionDrenaje"];
  $areaCafeteria = $_POST["areaCafeteria"];
  $observacionCafeteria = $_POST["observacionCafeteria"];
  $bañosEvacuacion = $_POST["bañosEvacuacion"];
  $observacionBaños = $_POST["observacionBaños"];
  $recipientesEmpozamiento = $_POST["recipientesEmpozamiento"];
  $observacionEmpozamiento = $_POST["observacionEmpozamiento"];
  $estacionesLibres = $_POST["estacionesLibres"];
  $observacionEstaciones = $_POST["observacionEstaciones"];
  $almacenamientoSolido = $_POST["almacenamientoSolido"];
  $observacionSolido = $_POST["observacionSolido"];
  $insumosQuimicos = $_POST["insumosQuimicos"];
  $observacionQuimicos = $_POST["observacionQuimicos"];
  $muellesCargue = $_POST["muellesCargue"];
  $observacionMuelle = $_POST["observacionMuelle"];
  $comedorLimpio = $_POST["comedorLimpio"];
  $observacionComedor = $_POST["observacionComedor"];
  $insectosPlagas = $_POST["insectosPlagas"];
  $observacionPlagas = $_POST["observacionPlagas"];
  $oficinasLimpias = $_POST["oficinasLimpias"];
  $observacionOficinas = $_POST["observacionOficinas"];
  $areaPerimetral = $_POST["areaPerimetral"];
  $observacionArea = $_POST["observacionArea"];
  $areaPodada = $_POST["areaPodada"];
  $observacionAreaPodada = $_POST["observacionAreaPodada"];
  $alrededorersLibres = $_POST["alrededorersLibres"];
  $observacionAlrededores = $_POST["observacionAlrededores"];
  $contenedorBasura = $_POST["contenedorBasura"];
  $observacionContenedor = $_POST["observacionContenedor"];
  $trampas = $_POST["trampas"];
  $observacionTrampas = $_POST["observacionTrampas"];
  $tallerMantenimiento = $_POST["tallerMantenimiento"];
  $observacionTaller = $_POST["observacionTaller"];
  $contenedoresAlma = $_POST["contenedoresAlma"];
  $observacionAlma = $_POST["observacionAlma"];
  $torreSubproductos = $_POST["torreSubproductos"];
  $observacionTorre = $_POST["observacionTorre"];
  $accionesCorrectivas = $_POST["accionesCorrectivas"];
  $observacionCorrectivas = $_POST["observacionCorrectivas"];
  $sanitarioPlanta = $_POST["sanitarioPlanta"];
  $observacionSanitario = $_POST["observacionSanitario"];
  $tanques = $_POST["tanques"];
  $observacionTanques = $_POST["observacionTanques"];
  $verifico = $_POST["verificoChequeo"];
  $aprobo = $_POST["aproboChequeo"];
  
  $bdc->exec("SET NAMES utf8mb4");

  $consultar = "INSERT INTO `listaChequeoAreasExteriores`(`fecha`, `plagasInstalaciones`, `observacionPlaga`, `drenajeDesagues`, `observacionDrenaje`, `areaCafeteria`, `observacionCafeteria`, `banosEvacuacion`,
   `observacionBanos`, `recipientesEmpozamiento`, `observacionEmpozamiento`, `estacionesLibres`, `observacionEstaciones`, `almacenamientoSolido`, `observacionSolido`, `insumosQuimicos`, `observacionQuimicos`,
   `muellesCargue`, `observacionMuelle`, `comedorLimpio`, `observacionComedor`, `insectosPlagas`, `observacionPlagas`, `oficinasLimpias`, `observacionOficinas`, `areaPerimetral`, `observacionArea`, `areaPodada`,
    `observacionAreaPodada`, `alrededorersLibres`, `observacionAlrededores`, `contenedorBasura`, `observacionContenedor`, `trampas`, `observacionTrampas`, `tallerMantenimiento`, `observacionTaller`, `contenedoresAlma`,
     `observacionAlma`, `torreSubproductos`, `observacionTorre`, `accionesCorrectivas`, `observacionCorrectivas`, `sanitarioPlanta`, `observacionSanitario`, `tanques`, `observacionTanques`, `verifico`, `aprobo`) 
    VALUES (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $consu = $bdc->prepare($consultar);

    $ok = $consu->execute([
      $plagasInstalaciones,
      $observacionPlaga,
      $drenajeDesagues,
      $observacionDrenaje,
      $areaCafeteria,
      $observacionCafeteria,
      $bañosEvacuacion,
      $observacionBaños,
      $recipientesEmpozamiento,
      $observacionEmpozamiento,
      $estacionesLibres,
      $observacionEstaciones,
      $almacenamientoSolido,
      $observacionSolido,
      $insumosQuimicos,
      $observacionQuimicos,
      $muellesCargue,
      $observacionMuelle,
      $comedorLimpio,
      $observacionComedor,
      $insectosPlagas,
      $observacionPlagas,
      $oficinasLimpias,
      $observacionOficinas,
      $areaPerimetral,
      $observacionArea,
      $areaPodada,
      $observacionAreaPodada,
      $alrededorersLibres,
      $observacionAlrededores,
      $contenedorBasura,
      $observacionContenedor,
      $trampas,
      $observacionTrampas,
      $tallerMantenimiento,
      $observacionTaller,
      $contenedoresAlma,
      $observacionAlma,
      $torreSubproductos,
      $observacionTorre,
      $accionesCorrectivas,
      $observacionCorrectivas,
      $sanitarioPlanta,
      $observacionSanitario,
      $tanques,
      $observacionTanques,
      $verifico,
      $aprobo
    ]);

      if ($ok) {
     $_SESSION["mensaje"] = "✅ Registro Lista de chequeo areas exteriores guardado correctamente.";
     $_SESSION["tipo"] = "success";
     $_SESSION["icon"] = "check-circle-fill";
    } else {
      $error = $consu->errorInfo();
      $_SESSION["mensaje"] = $error[2];
      $_SESSION["tipo"] = "danger";
    }header('Location: ../../FRONTED/HTML/FOR-S-CCI-60.php');
    exit; 
}
?>
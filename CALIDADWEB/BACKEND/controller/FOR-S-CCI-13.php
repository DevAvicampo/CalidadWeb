<?php 
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["defectosCanalEvisceracion"])) {
  $Frente1 = $_POST["frentViaje"] ?? null;
  $Frente2 = $_POST["frentSexo"] ?? null;
  $Frente3 = $_POST["frentGranja"] ?? null;
  $Frente4 = $_POST["frentNAvesGranja"] ?? null;
  $Frente5 = $_POST["tipoAveEvis"] ?? null;
  $Frente6 = $_POST["dgranRLace"] ?? null;
  $Frente7 = $_POST["dgranPerHema"] ?? null;
  $Frente8 = $_POST["dgranAHema"] ?? null;
  $Frente9 = $_POST["dgranAFract"] ?? null;
  $Frente10 = $_POST["dgranALuxa"] ?? null;
  $Frente11 = $_POST["dgranPechHema"] ?? null;
  $Frente12 = $_POST["dgranPechGranu"] ?? null;
  $Frente13 = $_POST["dgranOGranuPlant"] ?? null;
  $Frente15 = $_POST["dgranOAlimen"] ?? null;
  $Frente16 = $_POST["dgranOHiGraso"] ?? null;
  $Frente30 = $_POST["dgranOHiverde"] ?? null;
  $Frente17 = $_POST["dproPerHema"] ?? null;
  $Frente18 = $_POST["dproPerFract"] ?? null;
  $Frente19 = $_POST["dproAHema"] ?? null;
  $Frente20 = $_POST["dproAPuntaRoja"] ?? null;
  $Frente21 = $_POST["dproAFract"] ?? null;
  $Frente22 = $_POST["dproALuxa"] ?? null;
  $Frente23 = $_POST["dproPechHema"] ?? null;
  $Frente29 = $_POST["petequias"] ?? null;
  $Frente24 = $_POST["dproOPlumCanal"] ?? null;
  $Frente14 = $_POST["canalCuticulaOtro"] ?? null;
  $Frente25 = $_POST["dproORuptIntes"] ?? null;
  $Frente26 = $_POST["dproOContaBili"] ?? null;
  $Frente27 = $_POST["dproOPoCampPig"] ?? null;
  $Frente28 = $_POST["dproOPoCampPar"] ?? null;
  $Reves2 = $_POST["dcarRLace"] ?? null;
  $Reves3 = $_POST["dcarPerHema"] ?? null;
  $Reves4 = $_POST["dcarPerFract"] ?? null;
  $Reves5 = $_POST["dcarAHemat"] ?? null;
  $Reves6 = $_POST["dcarAFract"] ?? null;
  $Reves7 = $_POST["dcarPechHema"] ?? null;
  $Reves8 = $_POST["vproTEscal1"] ?? null;
  $Reves9 = $_POST["vproTEscal2"] ?? null;
  $Reves10 = $_POST["vproTEscalPatas"] ?? null;
  $Reves11 = $_POST["vproVoltAtur"] ?? null;
  $Reves12 = $_POST["vproAmpAtur"] ?? null;
  $Reves13 = $_POST["vproFrecAtur"] ?? null;
  $Reves1 = $_POST["aleteoCorte"] ?? null;
  $Reves18 = $_POST["reflejosPalpebral"] ?? null;
  $Reves20 = $_POST["presenciaDeglucion"] ?? null;
  $Reves14 = $_POST["vproTiemEscal"] ?? null;
  $Reves15 = $_POST["vproTiemSangra"] ?? null;
  $rvs16 = $_POST["vproTiemPoVisce"] ?? null;
  $Reves17 = $_POST["vproVelCade"] ?? null;
  $Reves19 = $_POST["lesAsObservacion"] ?? null;
  $Reves21 = $_POST["lesAsrealizo"] ?? null;
  $Reves22 = $_POST["lesAsAprobo"] ?? null;

  $consult = "INSERT INTO `02iv_f02_frente` ( `fecha`, `frentViaje`, `frentSexo`, `frentGranja`, `frentNAvesGranja`, `tipoAveEvis`, `dgranRLace`,
`dgranPerHema`, `dgranAHema`, `dgranAFract`, `dgranALuxa`, `dgranPechHema`, `dgranPechGranu`, `dgranOGranuPlant`,
`dgranOAlimen`,`dgranOHiGraso`, `dgranOHiverde`, `dproPerHema`, `dproPerFract`, `dproAHema`, `dproAPuntaRoja`, `dproAFract`, `dproALuxa`, `dproPechHema`, `petequias`,
`dproOPlumCanal`, `canalCuticulaOtro`, `dproORuptIntes`, `dproOContaBili`, `dproOPoCampPig`, `dproOPoCampPar`, `dcarRLace`, `dcarPerHema`, `dcarPerFract`,
 `dcarAHemat`, `dcarAFract`, `dcarPechHema`, `vproTEscal1`, `vproTEscal2`, `vproTEscalPatas`, `vproVoltAtur`, `vproAmpAtur`, `vproFrecAtur`,
  `aleteoMomentoCorte`, `reflejosPalpebralPupilar`, `presenciaDeglucion`, `vproTiemEscal`, `vproTiemSangra`, `vproTiemPoVisce`, `vproVelCade`,
   `rvsObservacion`, `rvsRealiza`, `aprobo`)  
VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $InspeccionC = $bdc->prepare($consult);
  try {
    $InspeccionC->execute([
      $Frente1,
      $Frente2,
      $Frente3,
      $Frente4,
      $Frente5,
      $Frente6,
      $Frente7,
      $Frente8,
      $Frente9,
      $Frente10,
      $Frente11,
      $Frente12,
      $Frente13,
      $Frente15,
      $Frente16,
      $Frente30,
      $Frente17,
      $Frente18,
      $Frente19,
      $Frente20,
      $Frente21,
      $Frente22,
      $Frente23,
      $Frente29,
      $Frente24,
      $Frente14,
      $Frente25,
      $Frente26,
      $Frente27,
      $Frente28,
      $Reves2,
      $Reves3,
      $Reves4,
      $Reves5,
      $Reves6,
      $Reves7,
      $Reves8,
      $Reves9,
      $Reves10,
      $Reves11,
      $Reves12,
      $Reves13,
      $Reves1,
      $Reves18,
      $Reves20,
      $Reves14,
      $Reves15,
      $rvs16,
      $Reves17,
      $Reves19,
      $Reves21,
      $Reves22,
    ]);

    // Verificar si la consulta fue exitosa
    if ($InspeccionC->rowCount() > 0) {
      $_SESSION["mensaje"] = "Registro realizado con éxito!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "No se insertaron datos en la base de datos.";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    // Capturar el error y mostrarlo
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
    // Imprimir el error completo para depurar
    echo "Error: " . $e->getMessage();
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-13.php');
    exit;
}
?>
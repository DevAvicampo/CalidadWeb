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

if (isset($_POST["formTempDespa"])) {
  $tpdHora = $_POST["tpdHora"];
  $tpdTempAmb = $_POST["tpdTempAmb"];
  $tpdDestino = $_POST["tpdDestino"];
  $tpdPlacas = $_POST["tpdPlacas"];

  $tempDesPro1 = $_POST["tempDesPro1"];
  $tpdLote1 = $_POST["tpdLote1"];
  $tpdVenci1 = $_POST["tpdVenci1"];
  $tpdTemp1 = $_POST["tpdTemp1"];

  $tempDesPro2 = $_POST["tempDesPro2"];
  $tpdLote2 = $_POST["tpdLote2"];
  $tpdVenci2 = $_POST["tpdVenci2"];
  $tpdTemp2 = $_POST["tpdTemp2"];

  $tempDesPro3 = $_POST["tempDesPro3"];
  $tpdLote3 = $_POST["tpdLote3"];
  $tpdVenci3 = $_POST["tpdVenci3"];
  $tpdTemp3 = $_POST["tpdTemp3"];

  $tempDesPro4 = $_POST["tempDesPro4"];
  $tpdLote4 = $_POST["tpdLote4"];
  $tpdVenci4 = $_POST["tpdVenci4"];
  $tpdTemp4 = $_POST["tpdTemp4"];

  $tempDesPro5 = $_POST["tempDesPro5"];
  $tpdLote5 = $_POST["tpdLote5"];
  $tpdVenci5 = $_POST["tpdVenci5"];
  $tpdTemp5 = $_POST["tpdTemp5"];

  $tempDesPro6 = $_POST["tempDesPro6"];
  $tpdLote6 = $_POST["tpdLote6"];
  $tpdVenci6 = $_POST["tpdVenci6"];
  $tpdTemp6 = $_POST["tpdTemp6"];

  $tempDesPro7 = $_POST["tempDesPro7"];
  $tpdLote7 = $_POST["tpdLote7"];
  $tpdVenci7 = $_POST["tpdVenci7"];
  $tpdTemp7 = $_POST["tpdTemp7"];

  $tempDesPro8 = $_POST["tempDesPro8"];
  $tpdLote8 = $_POST["tpdLote8"];
  $tpdVenci8 = $_POST["tpdVenci8"];
  $tpdTemp8 = $_POST["tpdTemp8"];

  $tempDesPro9 = $_POST["tempDesPro9"];
  $tpdLote9 = $_POST["tpdLote9"];
  $tpdVenci9 = $_POST["tpdVenci9"];
  $tpdTemp9 = $_POST["tpdTemp9"];

  $tempDesPro10 = $_POST["tempDesPro10"];
  $tpdLote10 = $_POST["tpdLote10"];
  $tpdVenci10 = $_POST["tpdVenci10"];
  $tpdTemp10 = $_POST["tpdTemp10"];

  $tempDesPro11 = $_POST["tempDesPro11"];
  $tpdLote11 = $_POST["tpdLote11"];
  $tpdVenci11 = $_POST["tpdVenci11"];
  $tpdTemp11 = $_POST["tpdTemp11"];

  $tempDesPro12 = $_POST["tempDesPro12"];
  $tpdLote12 = $_POST["tpdLote12"];
  $tpdVenci12 = $_POST["tpdVenci12"];
  $tpdTemp12 = $_POST["tpdTemp12"];

  $tempDesPro13 = $_POST["tempDesPro13"];
  $tpdLote13 = $_POST["tpdLote13"];
  $tpdVenci13 = $_POST["tpdVenci13"];
  $tpdTemp13 = $_POST["tpdTemp13"];

  $tempDesPro14 = $_POST["tempDesPro14"];
  $tpdLote14 = $_POST["tpdLote14"];
  $tpdVenci14 = $_POST["tpdVenci14"];
  $tpdTemp14 = $_POST["tpdTemp14"];

  $tempDesPro15 = $_POST["tempDesPro15"];
  $tpdLote15 = $_POST["tpdLote15"];
  $tpdVenci15 = $_POST["tpdVenci15"];
  $tpdTemp15 = $_POST["tpdTemp15"];

  $tempDesPro16 = $_POST["tempDesPro16"];
  $tpdLote16 = $_POST["tpdLote16"];
  $tpdVenci16 = $_POST["tpdVenci16"];
  $tpdTemp16 = $_POST["tpdTemp16"];

  $tempDesPro17 = $_POST["tempDesPro17"];
  $tpdLote17 = $_POST["tpdLote17"];
  $tpdVenci17 = $_POST["tpdVenci17"];
  $tpdTemp17 = $_POST["tpdTemp17"];

  $tpdRealizo = $_POST["tpdRealizo"];
  $tpdObserv = $_POST["tpdObserv"];
  $tpdCorrect = $_POST["tpdCorrect"];
  $tpdAprobo = $_POST["tpdAprobo"];

  /* ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- */
  $sqlTempDesp = "INSERT INTO `02tz-f01 temp_produc_despa`(`fecha`, `hora`, `tempAmbiente`, `destino`, `placas`, `producto1`, `lote1`, `vencimiento1`, `temperatura1`,
     `producto2`, `lote2`, `vencimiento2`, `temperatura2`, `producto3`, `lote3`, `vencimiento3`, `temperatura3`, `producto4`, `lote4`, `vencimiento4`, `temperatura4`,
      `producto5`, `lote5`, `vencimiento5`, `temperatura5`, `producto6`, `lote6`, `vencimiento6`, `temperatura6`, `producto7`, `lote7`, `vencimiento7`, `temperatura7`,
       `producto8`, `lote8`, `vencimiento8`, `temperatura8`, `producto9`, `lote9`, `vencimiento9`, `temperatura9`, `producto10`, `lote10`, `vencimiento10`, `temperatura10`,
       `producto11`, `lote11`, `vencimiento11`, `temperatura11`, `producto12`, `lote12`, `vencimiento12`, `temperatura12`, `producto13`, `lote13`, `vencimiento13`, `temperatura13`,
       `producto14`, `lote14`, `vencimiento14`, `temperatura14`, `producto15`, `lote15`, `vencimiento15`, `temperatura15`, `producto16`, `lote16`, `vencimiento16`, `temperatura16`,
        `producto17`, `lote17`, `vencimiento17`, `temperatura17`, `realizo`, `observacion`, `correctivo`, `aprobo`) 
        VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $senTempDesp = $bdc->prepare($sqlTempDesp);
  $car = $senTempDesp;

  $senTempDesp->execute([
    $tpdHora,
    $tpdTempAmb,
    $tpdDestino,
    $tpdPlacas,
    $tempDesPro1,
    $tpdLote1,
    $tpdVenci1,
    $tpdTemp1,
    $tempDesPro2,
    $tpdLote2,
    $tpdVenci2,
    $tpdTemp2,
    $tempDesPro3,
    $tpdLote3,
    $tpdVenci3,
    $tpdTemp3,
    $tempDesPro4,
    $tpdLote4,
    $tpdVenci4,
    $tpdTemp4,
    $tempDesPro5,
    $tpdLote5,
    $tpdVenci5,
    $tpdTemp5,
    $tempDesPro6,
    $tpdLote6,
    $tpdVenci6,
    $tpdTemp6,
    $tempDesPro7,
    $tpdLote7,
    $tpdVenci7,
    $tpdTemp7,
    $tempDesPro8,
    $tpdLote8,
    $tpdVenci8,
    $tpdTemp8,
    $tempDesPro9,
    $tpdLote9,
    $tpdVenci9,
    $tpdTemp9,
    $tempDesPro10,
    $tpdLote10,
    $tpdVenci10,
    $tpdTemp10,
    $tempDesPro11,
    $tpdLote11,
    $tpdVenci11,
    $tpdTemp11,
    $tempDesPro12,
    $tpdLote12,
    $tpdVenci12,
    $tpdTemp12,
    $tempDesPro13,
    $tpdLote13,
    $tpdVenci13,
    $tpdTemp13,
    $tempDesPro14,
    $tpdLote14,
    $tpdVenci14,
    $tpdTemp14,
    $tempDesPro15,
    $tpdLote15,
    $tpdVenci15,
    $tpdTemp15,
    $tempDesPro16,
    $tpdLote16,
    $tpdVenci16,
    $tpdTemp16,
    $tempDesPro17,
    $tpdLote17,
    $tpdVenci17,
    $tpdTemp17,
    $tpdRealizo,
    $tpdObserv,
    $tpdCorrect,
    $tpdAprobo,
  ]);

  if ($senTempDesp->rowCount()) {
    $_SESSION["mensaje"] =
      "¡¡¡Control Temperatura Productos Despachados Realizada de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-28.php');
  exit; 
}header('Location: ../../FRONTED/HTML/FOR-S-CCI-28.php');
  exit;
?>

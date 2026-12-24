<?php
// 1. ELIMINA CUALQUIER ESPACIO O SALTO DE LÍNEA ANTES DE ESTA LÍNEA
// 2. Asegúrate de que session_start() se llama aquí o en un archivo incluido.
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
// ... el resto de tu código de includes y errores ...

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();


// Habilitar errores de PDO para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
/*-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- */
/*ENVIO DE FORMULARIO VERIFICACION CONTROL PROCESO DE ENFRIAMIENTO DE CANAL
 /*---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------*/

 if (isset($_POST["formConChillVerif"])) {
  // PROTECCIÓN: Si el campo está vacío en el POST, le asignamos un valor por defecto (0 o cadena vacía)
  $chillConHRegis = $_POST["chillConHRegis"] ?? date("H:i:s");
  $chillConVC1  = !empty($_POST["chillConVC1"]) ? $_POST["chillConVC1"] : 0;
  $chillConVC2  = !empty($_POST["chillConVC2"]) ? $_POST["chillConVC2"] : 0;
  $chillConVC3  = !empty($_POST["chillConVC3"]) ? $_POST["chillConVC3"] : 0;
  $chillConVC4  = !empty($_POST["chillConVC4"]) ? $_POST["chillConVC4"] : 0;
  $chillConVC5  = !empty($_POST["chillConVC5"]) ? $_POST["chillConVC5"] : 0;
  $chillConVC6  = !empty($_POST["chillConVC6"]) ? $_POST["chillConVC6"] : 0;
  $chillConVC7  = !empty($_POST["chillConVC7"]) ? $_POST["chillConVC7"] : 0;
  $chillConVC8  = !empty($_POST["chillConVC8"]) ? $_POST["chillConVC8"] : 0;
  $chillConVC9  = !empty($_POST["chillConVC9"]) ? $_POST["chillConVC9"] : 0;
  $chillConVC10 = !empty($_POST["chillConVC10"]) ? $_POST["chillConVC10"] : 0;
  $chillConVC11 = !empty($_POST["chillConVC11"]) ? $_POST["chillConVC11"] : 0;
  $chillConVC12 = !empty($_POST["chillConVC12"]) ? $_POST["chillConVC12"] : 0;
  $chillConVC13 = !empty($_POST["chillConVC13"]) ? $_POST["chillConVC13"] : 0;
  $chillConVC14 = !empty($_POST["chillConVC14"]) ? $_POST["chillConVC14"] : 0;
  $chillConVC15 = !empty($_POST["chillConVC15"]) ? $_POST["chillConVC15"] : 0;
  $chillConVC16 = !empty($_POST["chillConVC16"]) ? $_POST["chillConVC16"] : 0;
  $chillConVC17 = !empty($_POST["chillConVC17"]) ? $_POST["chillConVC17"] : 0;
  
  $chillConVObser  = $_POST["chillConVObser"] ?? '';
  $chillConVResObs = $_POST["chillConVResObs"] ?? '';
  $TipoAves        = $_POST["tipoAves"] ?? 'No especificado';
  $tempPromedio    = !empty($_POST["tempPromedio2"]) ? $_POST["tempPromedio2"] : 0;
  $aprobo          = $_POST["chillConAprobo"] ?? 'NO';
  $trazabilidadEnfri = $_POST["trazabilidadEnfriamiento"] ?? '';

  $VVV = "INSERT INTO `02hc-f01 verificaciones`(`FECHA`, `HORA`, `C1`, `C2`, `C3`, `C4`, `C5`, `C6`, `C7`, `C8`, `C9`, `C10`, `C11`, `C12`, `C13`, `C14`,
       `C15`, `C16`, `C17`, `OBSERVACIONES`, `RESPONS_OBSER`, `TIPOAVE`, `tempPromedio`,`aprobo`,`trazabilidad`) 
       VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
       
  $senteV = $bdc->prepare($VVV);
  
  // Ejecutamos pasando las variables ya validadas
  $resultado = $senteV->execute([
      $chillConHRegis, $chillConVC1, $chillConVC2, $chillConVC3, $chillConVC4, 
      $chillConVC5, $chillConVC6, $chillConVC7, $chillConVC8, $chillConVC9, 
      $chillConVC10, $chillConVC11, $chillConVC12, $chillConVC13, $chillConVC14, 
      $chillConVC15, $chillConVC16, $chillConVC17, $chillConVObser, $chillConVResObs, 
      $TipoAves, $tempPromedio, $aprobo, $trazabilidadEnfri
  ]);

  if ($resultado) {
      $_SESSION["mensaje"] = "¡¡¡Verificaciones Realizadas de Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
  } else {
      $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
  }
  
  header('Location: ../../FRONTED/HTML/FOR-S-CCI-89.php');
  exit;
}
if (isset($_POST["controlReporte"])) {
  $hour = $_POST["controlCb"];
  $ave = $_POST["tipoAvez"];
  $c1 = $_POST["controlCa"];
  $c2 = $_POST["controlCz"];
  $c3 = $_POST["controlCc"];
  $c4 = $_POST["controlCd"];
  $c5 = $_POST["controlCe"];
  $c6 = $_POST["controlCf"];
  $c7 = $_POST["controlCg"];
  $c8 = $_POST["controlCh"];
  $c9 = $_POST["controlCi"];
  $c10 = $_POST["controlCj"];
  $tempProm = $_POST["tempPromedio"];
  $porcenCumplimiento = $_POST["porcenCumplimiento"];
  $registroPh = $_POST["registroPh"];
  $registroT = $_POST["registroT"];
  $prechiCloro = $_POST["prechiCloro"];
  $responsableRegis = $_POST["responsableRegis"];
  $chicanCodigo = $_POST["chicanCodigo"];
  $observacionesCpec = $_POST["observacionesCpec"];
  $aproboCpec = $_POST["aproboCpec"];

  $lll = "INSERT INTO `02hc-f01`( `FECHA`, `HORA`, `TIPO_AVE`, `C1`, `C2`, `C3`, `C4`, `C5`, `C6`, `C7`, `C8`, `C9`, `C10`,`TEMP_PROM`,
     `PORCENT_CUMPLI`, `PH`, `TEMP_PRECHILL`, `REGISCLORO`, `RESPONS`, `CODIGO`, `observaciones`, `aprobo`)
     VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
  $sente = $bdc->prepare($lll);
  $sente->execute([
    $hour,
    $ave,
    $c1,
    $c2,
    $c3,
    $c4,
    $c5,
    $c6,
    $c7,
    $c8,
    $c9,
    $c10,
    $tempProm,
    $porcenCumplimiento,
    $registroPh,
    $registroT,
    $prechiCloro,
    $responsableRegis,
    $chicanCodigo,
    $observacionesCpec,
    $aproboCpec,
  ]);

  if ($sente->rowCount()) {
    $_SESSION["mensaje"] = "¡¡¡Registro Realizado de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }
  header('Location: ../../FRONTED/HTML/FOR-S-CCI-89.php');
  exit;
}

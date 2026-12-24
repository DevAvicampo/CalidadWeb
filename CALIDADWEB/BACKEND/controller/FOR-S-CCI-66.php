<?php 
// 1. ESTA DEBE SER LA PRIMERA LÍNEA. No dejes espacios ni saltos de línea antes del <?php
if (session_status() !== PHP_SESSION_ACTIVE) { 
    session_start(); 
}

// 2. Configuración de errores ANTES de cualquier lógica
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

// Asegúrate de que $bdc esté definido (conectarPDO en config_bd.php)
$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//-------------------------------------------------- FOR-S-CCI-66-CONTROL CLORO RESIDUAL PUNTOS DE DESINFECCION-------------//----------------------------------------------------------------
if (isset($_POST["formcontrolDesinfec"])) {
  // Recibir los datos del formulario
  $hora = $_POST["horaCumplimiento"] ?? null;
  $zonaBlanca = $_POST["zonaBlanca"] ?? "N/A";
  $empaqueViscera1 = $_POST["empaqueViscera1"] ?? "N/A";
  $empaqueViscera2 = $_POST["empaqueViscera2"] ?? "N/A";
  $empaqueVisceraCuchillo = $_POST["empaqueVisceraCuchillo"] ?? "N/A";
  $empaqueVisceraPala = $_POST["empaqueVisceraPala"] ?? "N/A";
  $empaqueCanal1 = $_POST["empaqueCanal1"] ?? "N/A";
  $empaqueCanal2 = $_POST["empaqueCanal2"] ?? "N/A";
  $empaqueCanal3 = $_POST["empaqueCanal3"] ?? "N/A";
  $empaqueCanal4 = $_POST["empaqueCanal4"] ?? "N/A";
  $palaChiller = $_POST["palaChiller"] ?? "N/A";
  $marinado1 = $_POST["marinado1"] ?? "N/A";
  $marinado2 = $_POST["marinado2"] ?? "N/A";
  $marinado3 = $_POST["marinado3"] ?? "N/A";
  $marinado4 = $_POST["marinado4"] ?? "N/A";
  $marinado5 = $_POST["marinado5"] ?? "N/A";
  $marinado6 = $_POST["marinado6"] ?? "N/A";
  $marinadoCuchillo1 = $_POST["marinadoCuchillo1"] ?? "N/A";
  $marinadoCuchillo2 = $_POST["marinadoCuchillo2"] ?? "N/A";
  $marinadoCuchillo3 = $_POST["marinadoCuchillo3"] ?? "N/A";
  $marinadoCuchillo4 = $_POST["marinadoCuchillo4"] ?? "N/A";
  $marinadoCuchillo5 = $_POST["marinadoCuchillo5"] ?? "N/A";
  $marinadoCuchillo6 = $_POST["marinadoCuchillo6"] ?? "N/A";
  $duchaCanastillas = $_POST["duchaCanastillas"] ?? "N/A";
  $carnesMolidas = $_POST["carnesMolidas"] ?? "N/A";
  $entradaTrolley = $_POST["entradaTrolley"] ?? "N/A";
  $salidaTrolley = $_POST["salidaTrolley"] ?? "N/A";
  $fileteoPollo = $_POST["fileteoPollo"] ?? "N/A";
  $fileteoPolloTablas = $_POST["fileteoPolloTablas"] ?? "N/A";
  $fileteoPolloCuchillo1 = $_POST["fileteoPolloCuchillo1"] ?? "N/A";
  $fileteoPolloCuchillo2 = $_POST["fileteoPolloCuchillo2"] ?? "N/A";
  $fileteoPolloCuchillo3 = $_POST["fileteoPolloCuchillo3"] ?? "N/A";
  $fileteoPolloCuchillo4 = $_POST["fileteoPolloCuchillo4"] ?? "N/A";
  $basculaProduccion = $_POST["basculaProduccion"] ?? "N/A";
  $fileteoPavos = $_POST["fileteoPavos"] ?? "N/A";
  $fileteoPavos2 = $_POST["fileteoPavos2"] ?? "N/A";
  $fileteoPavosCuchillo1 = $_POST["fileteoPavosCuchillo1"] ?? "N/A";
  $fileteoPavosCuchillo2 = $_POST["fileteoPavosCuchillo2"] ?? "N/A";
  $fileteoPavosCuchillo3 = $_POST["fileteoPavosCuchillo3"] ?? "N/A";
  $fileteoPavosCuchillo4 = $_POST["fileteoPavosCuchillo4"] ?? "N/A";
  $fileteoPavosCuchillo5 = $_POST["fileteoPavosCuchillo5"] ?? "N/A";
  $fileteoPavosCuchillo6 = $_POST["fileteoPavosCuchillo6"] ?? "N/A";
  $fileteoPavosCuchillo7 = $_POST["fileteoPavosCuchillo7"] ?? "N/A";
  $fileteoPavosCuchillo8 = $_POST["fileteoPavosCuchillo8"] ?? "N/A";
  $fileteoPavosCuchillo9 = $_POST["fileteoPavosCuchillo9"] ?? "N/A";
  $fileteoPavosCuchillo10 = $_POST["fileteoPavosCuchillo10"] ?? "N/A";
  $fileteoPavosCuchillo11 = $_POST["fileteoPavosCuchillo11"] ?? "N/A";
  $fileteoPavosCuchillo12 = $_POST["fileteoPavosCuchillo12"] ?? "N/A";
  $fileteoPavosCuchillo13 = $_POST["fileteoPavosCuchillo13"] ?? "N/A";
  $fileteoPavosCuchillo14 = $_POST["fileteoPavosCuchillo14"] ?? "N/A";
  $despachos = $_POST["despachos"] ?? "N/A";
  $iqf = $_POST["iqf"] ?? "N/A";
  $cambioEmpaque = $_POST["cambioEmpaque"] ?? "N/A";
  $iqf2 = $_POST["iqf2"] ?? "N/A";
  $reseleccion = $_POST["reseleccion"] ?? "N/A";
  $pediluvioHielo = $_POST["pediluvioHielo"] ?? "N/A";
  $palaHielo = $_POST["palaHielo"] ?? "N/A";
  $pediluvioPosproceso1 = $_POST["pediluvioPosproceso1"] ?? "N/A";
  $pediluvioPosproceso2 = $_POST["pediluvioPosproceso2"] ?? "N/A";
  $posproceso1 = $_POST["posproceso1"] ?? "N/A";
  $posproceso2 = $_POST["posproceso2"] ?? "N/A";
  $posprocesoCuchillo = $_POST["posprocesoCuchillo"] ?? "N/A";
  $controlCorrectivo = $_POST["controlCorrectivo"] ?? null;
  $controlVerifico = $_POST["controlVerifico"] ?? null;
  $controlAprobo = $_POST["controlAprobo"] ?? null;

  try {
    // Consulta SQL

    $consult = "INSERT INTO `puntosDesinfeccion` 
                    (`fecha`, `Hora`, `zona_blanca`, `empaque_viscera1`, `empaque_viscera2`, `empaque_viscera_cuchillo`, `empaque_viscera_pala`, `empaque_canal1`, `empaque_canal2`, `empaque_canal3`,
                     `empaque_canal4`, `pala_chiller`, `marinado1`, `marinado2`, `marinado3`, `marinado4`, `marinado5`, `marinado6`,  `marinado_cuchillo1`, `marinado_cuchillo2`, 
                     `marinado_cuchillo3`, `marinado_cuchillo4`, `marinado_cuchillo5`, `marinado_cuchillo6`, `ducha_canastillas`, `carnes_molidas`, `entrada_trolley`, 
                     `salida_trolley`, `fileteo_pollo`, `fileteo_pollo_tablas`, `fileteo_pollo_cuchillo1`, `fileteo_pollo_cuchillo2`, `fileteo_pollo_cuchillo3`, `fileteo_pollo_cuchillo4`, 
                     `bascula_produccion`, `fileteo_pavos`,`fileteo_pavos2`, `fileteo_pavos_cuchillo1`, `fileteo_pavos_cuchillo2`, `fileteo_pavos_cuchillo3`, `fileteo_pavos_cuchillo4`, 
                     `fileteo_pavos_cuchillo5`, `fileteo_pavos_cuchillo6`, `fileteo_pavos_cuchillo7`, `fileteo_pavos_cuchillo8`, `fileteo_pavos_cuchillo9`, `fileteo_pavos_cuchillo10`,                      
                     `fileteo_pavos_cuchillo11`,`fileteo_pavos_cuchillo12`,`fileteo_pavos_cuchillo13`,`fileteo_pavos_cuchillo14`,`despachos`, `iqf`, `cambio_empaque`,`iqf2`, `reseleccion`, `pediluvio_hielo`,`pala_hielo`, `pediluvio_posproceso1`, `pediluvio_posproceso2`, `posproceso1`, `posproceso2`, 
                     `posproceso_cuchillo`, `correctivo`, `verifico`,`aprobo`) 
                    VALUES 
                    (CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                     ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $InspeccionC = $bdc->prepare($consult);
    $InspeccionC->execute([
      $hora,
      $zonaBlanca,
      $empaqueViscera1,
      $empaqueViscera2,
      $empaqueVisceraCuchillo,
      $empaqueVisceraPala,
      $empaqueCanal1,
      $empaqueCanal2,
      $empaqueCanal3,
      $empaqueCanal4,
      $palaChiller,
      $marinado1,
      $marinado2,
      $marinado3,
      $marinado4,
      $marinado5,
      $marinado6,
      $marinadoCuchillo1,
      $marinadoCuchillo2,
      $marinadoCuchillo3,
      $marinadoCuchillo4,
      $marinadoCuchillo5,
      $marinadoCuchillo6,
      $duchaCanastillas,
      $carnesMolidas,
      $entradaTrolley,
      $salidaTrolley,
      $fileteoPollo,
      $fileteoPolloTablas,
      $fileteoPolloCuchillo1,
      $fileteoPolloCuchillo2,
      $fileteoPolloCuchillo3,
      $fileteoPolloCuchillo4,
      $basculaProduccion,
      $fileteoPavos,
      $fileteoPavos2,
      $fileteoPavosCuchillo1,
      $fileteoPavosCuchillo2,
      $fileteoPavosCuchillo3,
      $fileteoPavosCuchillo4,
      $fileteoPavosCuchillo5,
      $fileteoPavosCuchillo6,
      $fileteoPavosCuchillo7,
      $fileteoPavosCuchillo8,
      $fileteoPavosCuchillo9,
      $fileteoPavosCuchillo10,
      $fileteoPavosCuchillo11,
      $fileteoPavosCuchillo12,
      $fileteoPavosCuchillo13,
      $fileteoPavosCuchillo14,
      $despachos,
      $iqf,
      $cambioEmpaque,
      $iqf2,
      $reseleccion,
      $pediluvioHielo,
      $palaHielo,
      $pediluvioPosproceso1,
      $pediluvioPosproceso2,
      $posproceso1,
      $posproceso2,
      $posprocesoCuchillo,
      $controlCorrectivo,
      $controlVerifico,
      $controlAprobo,
    ]);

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
    $_SESSION["mensaje"] = "Error al insertar datos: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  } header("Location: ../../FRONTED/HTML/FOR-S-CCI-66.php");
    exit;
}
?>
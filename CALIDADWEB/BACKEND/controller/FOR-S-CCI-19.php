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
if (isset($_POST["formcontrolVerifiProcesos"])) {
  $cProcVHora = $_POST["cProcVHora"];
  $cProcVArea = $_POST["cProcVArea"];
  $cProcVObHalla = $_POST["cProcVObHalla"];
  $cProcVMuesProd = $_POST["cProcVMuesProd"];
  $cProcVMuestTem1 = $_POST["cProcVMuestTem1"];
  $cProcVMuesTem2 = $_POST["cProcVMuesTem2"];
  $cProcVMuesTem3 = $_POST["cProcVMuesTem3"];
  $cProcVMuesTem4 = $_POST["cProcVMuesTem4"];
  $cProcVMuesTem5 = $_POST["cProcVMuesTem5"];
  $cProcVMuesTem6 = $_POST["cProcVMuesTem6"];
  $cProcVMuesTem7 = $_POST["cProcVMuesTem7"];
  $cProcVMuesTem8 = $_POST["cProcVMuesTem8"];
  $cProcVMuesTem9 = $_POST["cProcVMuesTem9"];
  $cProcVMuesTem10 = $_POST["cProcVMuesTem10"];
  $cProcVMuesTem11 = $_POST["cProcVMuesTem11"];
  $cProcVMuesTem12 = $_POST["cProcVMuesTem12"];
  $cProcVMuesTem13 = $_POST["cProcVMuesTem13"];
  $cProcVMuesTem14 = $_POST["cProcVMuesTem14"];
  $cProcVMuesTem15 = $_POST["cProcVMuesTem15"];
  $cProcVMuesTem16 = $_POST["cProcVMuesTem16"];
  $cProcVMuesTem17 = $_POST["cProcVMuesTem17"];
  $trazabilidadProceso = $_POST["trazabilidadProceso"];
  $mari1 = $_POST["mari1"];
  $mari2 = $_POST["mari2"];
  $mari3 = $_POST["mari3"];
  $estadopro = $_POST["estadopro"];

  $cProcVLote = $_POST["cProcVLote"];
  $cProcVFv = $_POST["cProcVFv"];
  $cProcVSuperv = $_POST["cProcVSuperv"];
  $cProcVCoordCali = $_POST["cProcVCoordCali"];
  $cProcAproboo = $_POST["cProcAproboo"];
  $lote4 = $_POST["lote4"];
  $tipoave = $_POST["tipoave1"];


  $sql = "INSERT INTO `02tz-f02 verificaciones`(`fecha`, `horaVerifi`, `areaVeri`, `observaHalla`, 
    `muestraProducto`, `muestraTemp1`, `muestraTem2`, `muestraTem3`, `muestraTem4`, `muestraTem5`, `muestraTem6`,`muestraTem7`,`muestraTem8`,`muestraTem9`,`muestraTem10`,
    `muestraTem11`,`muestraTem12`,`muestraTem13`,`muestraTem14`,`muestraTem15`,`muestraTem16`,`muestraTem17`, `trazabilidadProceso`,
    `trazabiliLote`, `trazabiliFV`, `supervisor`, `coordCalidad`, `aprobo`,mari1,mari2,mari3,estadopro,lote,tipoave) 
    VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

  $sentencia = $bdc->prepare($sql);

  $sentencia->execute([
    $cProcVHora,
    $cProcVArea,
    $cProcVObHalla,
    $cProcVMuesProd,
    $cProcVMuestTem1,
    $cProcVMuesTem2,
    $cProcVMuesTem3,
    $cProcVMuesTem4,
    $cProcVMuesTem5,
    $cProcVMuesTem6,
    $cProcVMuesTem7,
    $cProcVMuesTem8,
    $cProcVMuesTem9,
    $cProcVMuesTem10,
    $cProcVMuesTem11,
    $cProcVMuesTem12,
    $cProcVMuesTem13,
    $cProcVMuesTem14,
    $cProcVMuesTem15,
    $cProcVMuesTem16,
    $cProcVMuesTem17,
    $trazabilidadProceso,

    $cProcVLote,
    $cProcVFv,
    $cProcVSuperv,
    $cProcVCoordCali,
    $cProcAproboo,
    $mari1,
    $mari2,
    $mari3,
    $estadopro,
    $lote4,
    $tipoave

  ]);

  if ($sentencia->rowCount()) {
    $_SESSION["mensaje"] = "¡¡¡Verificaciones Realizadas de Manera Exitosa!!!";
    $_SESSION["tipo"] = "success";
    $_SESSION["icon"] = "check-circle-fill";
  } else {
    $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envio del Formulario";
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header('Location: ../../FRONTED/HTML/FOR-S-CCI-19.php');
    exit;
}


if (isset($_POST["formcontrolProcesos"])) {
    // Recibir datos del formulario (texto)
    $cProsHoraR = $_POST["cProsHoraR"];
    $cProcArea = $_POST["area"];
    $cProcMuesProd = $_POST["cProcMuesProd"];
    $cProcMuesTem1 = $_POST["cProcMuesTem1"];
    $cProcMuesTem2 = $_POST["cProcMuesTem2"];
    $cProcMuesTem3 = $_POST["cProcMuesTem3"];
    $cProcMuesTem4 = $_POST["cProcMuesTem4"];
    $cProcMuesTem5 = $_POST["cProcMuesTem5"];
    $cProcLote = $_POST["cProcLote"];
    $cProcFv = $_POST["cProcFv"];
    $cProcObserva = $_POST["cProcObserva"];
    $cProcAccCorrec = $_POST["cProcAccCorrec"];
    $cProcRespon = $_POST["cProcRespon"];
    $cProcAprobo = $_POST["cProcAprobo"];
    $mari1 = $_POST["marinadora1"];
    $mari2 = $_POST["marinadora2"];
    $mari3 = $_POST["marinadora3"];
    $estado = $_POST["estado"];
    $loteo = $_POST["loteo"];
    $tipoave = $_POST["tipoave"];

    // Campo numérico opcional: si está vacío o no existe, asignar 0 (número)
    $cProcAmbiTemp = isset($_POST["cProcAmbiTemp"]) && $_POST["cProcAmbiTemp"] !== '' 
                 ? floatval($_POST["cProcAmbiTemp"]) 
                 : null;

    // Consulta SQL: 21 columnas, 21 marcadores (después de CURRENT_DATE)
    $sql = "INSERT INTO `02tz-f02`(
                `fecha`, `hora`, `area`, `muestraProducto`, `muestraTemp1`, 
                `muestraTem2`, `muestraTem3`, `muestraTem4`, `muestraTem5`, 
                `ambienTemp`, `trazabiliLote`, `trazabiliFV`, `observacion`, 
                `accionCorrectiva`, `responsable`, `aprobo`, `mari1`, `mari2`, 
                `mari3`, `estado`, `lote`,`tipoave`
            ) VALUES (
                CURRENT_DATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?
            )";

    $sentencia = $bdc->prepare($sql);

    // Ejecutar con los 21 valores en el mismo orden
    $sentencia->execute([
        $cProsHoraR,
        $cProcArea,
        $cProcMuesProd,
        $cProcMuesTem1,
        $cProcMuesTem2,
        $cProcMuesTem3,
        $cProcMuesTem4,
        $cProcMuesTem5,
        $cProcAmbiTemp,  // Ahora es número (0 si estaba vacío)
        $cProcLote,
        $cProcFv,
        $cProcObserva,
        $cProcAccCorrec,
        $cProcRespon,
        $cProcAprobo,
        $mari1,
        $mari2,
        $mari3,
        $estado,
        $loteo,
        $tipoave

    ]);

    // Mensajes de sesión según el resultado
    if ($sentencia->rowCount() > 0) {
        $_SESSION["mensaje"] = "¡¡¡Registro Realizado de Manera Exitosa!!!";
        $_SESSION["tipo"] = "success";
        $_SESSION["icon"] = "check-circle-fill";
    } else {
        $_SESSION["mensaje"] = "Ha Ocurrido Un Error En El Envío del Formulario";
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }

    // Redireccionar
    header('Location: ../../FRONTED/HTML/FOR-S-CCI-19.php');
    exit;
}
?>
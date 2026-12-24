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

if (isset($_POST["formauditoriaAlmacenPesaje"])) {

    // Campos básicos
    $plantaAuditoria   = $_POST["plantaAuditoria"] ?? '';
    $areaAuditoria   = $_POST["areaAuditoria"] ?? '';
    $semanaAuditoria = $_POST["semanaAuditoria"] ?? '';

    // Normalización de checkboxes (si el checkbox está marcado llega algo, si no, no llega nada)
    $areaLimpia               = isset($_POST["area_limpia"]) ? 1 : 0;
    $utensiliosEstado         = isset($_POST["utensilios_estado"]) ? 1 : 0;
    $materialEmpaque          = isset($_POST["material_empaque"]) ? 1 : 0;
    $almacenamiento           = isset($_POST["almacenamiento_insumos"]) ? 1 : 0;
    $insumos                  = isset($_POST["insumos_rotulo"]) ? 1 : 0;
    $pilasEstibas             = isset($_POST["pilas_estibas"]) ? 1 : 0;
    $elementos                = isset($_POST["elementos_extraños"]) ? 1 : 0;
    $canecas                  = isset($_POST["canecas_designadas"]) ? 1 : 0;
    $residuos                 = isset($_POST["residuos_organicos"]) ? 1 : 0;
    $presenciaPlagas          = isset($_POST["presencia_plagas"]) ? 1 : 0;
    $insumosPesados           = isset($_POST["insumos_pesados"]) ? 1 : 0;
    $formulaciones            = isset($_POST["formulaciones_establecidas"]) ? 1 : 0;
    $registros                = isset($_POST["registros_procesos"]) ? 1 : 0;

    // Campos de texto
    $observacionC = $_POST["observacionControl"] ?? '';
    $accionesC    = $_POST["accionesControl"] ?? '';
    $verificoC    = $_POST["verificoControl"] ?? '';
    $aproboC      = $_POST["aproboControl"] ?? '';

    // Config UTF8
    $bdc->exec("SET NAMES utf8mb4");

    // Query corregida
    $sql = "INSERT INTO auditoria_almacen_pesaje
            (fecha, planta, area, semana, areaLimpia, utensiliosEstado, materialEmpaque, almacenamientoInsumos, insumosRotulo,
             pilasEstibas, elementosExtraños, canecasDesignadas, residuosOrganicos, presenciaPlagas, insumosPesados,
             formulacionesEstablecidas, registrosProcesos, observacionControl, accionesControl, verificoControl, aproboControl)
            VALUES
            (CURRENT_DATE(), :planta, :area, :semana, :areaLimpia, :utensiliosEstado, :materialEmpaque, :almacenamiento,
             :insumos, :pilasEstibas, :elementos, :canecas, :residuos, :presenciaPlagas, :insumosPesados,
             :formulaciones, :registros, :observacionC, :accionesC, :verificoC, :aproboC)";

    $stmt = $bdc->prepare($sql);

    $ok = $stmt->execute([
        ":planta"           => $plantaAuditoria,
        ":area"             => $areaAuditoria,
        ":semana"           => $semanaAuditoria,
        ":areaLimpia"       => $areaLimpia,
        ":utensiliosEstado" => $utensiliosEstado,
        ":materialEmpaque"  => $materialEmpaque,
        ":almacenamiento"   => $almacenamiento,
        ":insumos"          => $insumos,
        ":pilasEstibas"     => $pilasEstibas,
        ":elementos"        => $elementos,
        ":canecas"          => $canecas,
        ":residuos"         => $residuos,
        ":presenciaPlagas"  => $presenciaPlagas,
        ":insumosPesados"   => $insumosPesados,
        ":formulaciones"    => $formulaciones,
        ":registros"        => $registros,
        ":observacionC"     => $observacionC,
        ":accionesC"        => $accionesC,
        ":verificoC"        => $verificoC,
        ":aproboC"          => $aproboC
    ]);

    if ($ok) {
        $_SESSION["mensaje"] = "Registro de Auditoría de Almacén y Pesaje realizado exitosamente.";
        $_SESSION["tipo"] = "success";
        $_SESSION["icon"] = "check-circle-fill";
    } else {
        $_SESSION["mensaje"] = "Error en el registro: " . implode(" | ", $stmt->errorInfo());
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }
}header('Location: ../../FRONTED/HTML/FOR-S-CCI-54.php');
    exit;
?>

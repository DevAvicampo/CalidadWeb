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

if (isset($_POST["formInspeccionPoes"])) {
  $hora = $_POST["inspeccionHora"];
  $area = $_POST["Area"];
  $filtroPlanta = $_POST["FiltroPlanta"];
  $observaciones = $_POST["inspeccionObservaciones"];
  //$Fecha = isset($_POST["fechaInspeccion"]) ? $_POST["fechaInspeccion"] : date("Y-m-d");
  $inspeccionResponsable = $_POST["inspeccionResponsable"];
  $porcentaje = $_POST["valorPorcentaje"];
  $aprobo = $_POST["inspeccionAprobo"];

  // Obtener la firma en base64 desde el POST
  $firma = $_POST["base64Correctivo"] ?? null;

if (empty($firma)) {
    $firmaBinaria = null;

} elseif (strpos($firma, "data:image") === false) {
    $firmaBinaria = null;

} else {

    $firmaBase64 = explode(",", $firma)[1];
    $firmaBinaria = base64_decode($firmaBase64);

}


  // Verificar que la firma no esté vacía y tiene el formato correcto
  if ($firma && strpos($firma, "data:image/png;base64,") === 0) {
    // Extraer solo los datos binarios sin el encabezado
    $firmaBase64 = explode(",", $firma)[1];
    // Decodificar el base64 a binario
    $firmaBinaria = base64_decode($firmaBase64);
  } else {
    $firmaBinaria = null; // En caso de que no haya firma, asignamos null
  }

  // Mapa de superficies visibles => nombres reales de columnas
  $mapaSuperficies = [
    /* beneficio */
    "Asentador" => "asentador",
    "Baldes de recolección de víscera" => "baldesRecoleccionVisceras",
    "Banda de Cangilones" => "bandaCangilones",
    "Banda de cangilones entrada de canal al chiller" => "bandaCangilonesEntradaChiller",
    "Banda de conos" => "bandaConos",
    "Banda de empaque" => "bandaEmpaque",
    "Banda de pinchos" => "bandaPinchos",
    "Banda escurridor salida chiller" => "bandaEscurridorsalidaChiller",
    "Banda Transportadora de Pavo" => "bandaTransportadoraPavo",
    "Banda transportadora de presas" => "bandaTransportadoraPresas",
    "Bandeja de ingreso de canal a prechiller" => "bandejaIngresoCanalPrechiller",
    "Bandeja tolerancia cero" => "bandejaToleranciaCero",
    "Cajones de empaque de producto" => "cajonesEmpaqueProducto",
    "Campanas Protectoras de Antebrazo" => "campanasProtectorasAntebrazo",
    "Canaleta de evisceración (separación de vísceras)" => "canaletaEvisceracion",
    "Conos metálicos" => "conosMetalicos",
    "Cortadora de Cabeza" => "cortadoraCabeza",
    "Cuchillos, Chairas" => "cuchillosChairas",
    "Delantales" => "delantales",
    "Descolgador de pollo" => "descolgadorPollo",
    "Deshuesador" => "deshuesador",
    "Desinfección de superficies y ambientes" => "desinfeccionSuperficiesAmbientes",
    "Despresadora automatica (cuchilla y guías metálicas)" => "despresadoraAutomatica",
    "Despresadora manual (cuchilla y guías metálicas)" => "despresadoraManual",
    "Embudos" => "embudos",
    "Escurridor de tambor" => "escurridorTambor",
    "Espátulas" => "espatulas",
    "Evisceradora (sujetador de canal, guía de posición, paleta de remoción)" => "evisceradora",
    "Extractora de cloaca (Cuchilla, Guía de canal)" => "extractoraCloaca",
    "Extractora de Pulmones" => "extractoraPulmones",
    "Extractora tráquea y buche (cabezal)" => "extractoraTraqueaBuche",
    "Formadora de hamburguesas" => "formadoraHamburguesas",
    "Grameras" => "grameras",
    "Guantes metálicos" => "guantesMetalicos",
    "Maquina de quiebre y corta cuello" => "maquinaQuiebreCortacuello",
    "Marinadora de presa (agujas, banda, cortinas y pie de bloque)" => "marinadoraPresa",
    "Mesa de colgado" => "mesaColgado",
    "Mesa de corte" => "mesasCorte",
    "Mesa de inspección" => "mesainspeccion",
    "Mesa de recuperación" => "mesaRecuperacion",
    "Mesa" => "mesas",
    "Mesas de embandejado" => "mesasEmbandejado",
    "Mesas de empaque" => "mesaEmpaque",
    "Mesas de fileteo" => "mesaFileteo",
    "Mesas de recepción" => "mesasRecepcion",
    "Mesas de recibo de canal" => "mesasReciboCanal",
    "Mesas despresado (conos)" => "mesasDespresado",
    "Molino (Baader)" => "molinoBaader",
    "Pala de hielo" => "palaHielo",
    "Peladora de mollejas (rodillos)" => "peladoraMollejas",
    "Pistola Destronconadora" => "pistolaDestronconadora",
    "Pistola Extractora de Cloaca" => "pistolaExtractoraCloaca",
    "Pistola Succión Pulmones" => "pistolaSuccionPulmones",
    "Quebrantador (citalsa)" => "quebrantadorCitalsa",
    "Quebrantador (lima)" => "quebrantadorLima",
    "Recipientes (tazas inox y/o baldes)" => "recipientes",
    "Rejilla caída de víscera" => "rejillaCaidaViscera",
    "seleccionadora (banda y pateadora de teflón)" => "seleccionadora",
    "Sierra" => "sierra",
    "Soporte Grameras" => "soporteGrameras",
    "Tablas de teflón" => "tablasTeflon",
    "Termómetro de Punzón" => "termometroPunzon",
    "Tijeras" => "tijeras",
    "Tumbler" => "tumbler",

    /* derivados ------------------------------------------------------------------------------*/
      "EMBUTIDOS" => "embutidos",
      "FiltroPlanta" => "filtroPlanta",
      "ARCO DE DESINFECCIÓN DE CANASTAS" => "arcoDesinfeccionCanastas",
      "ÁREA DE VESTIERES" => "areaVestieres",
      "LPG" => "Lpg",
      "ASPIRADORES O EXTRACTORES" => "aspiradoresOExtractores",
      "BAÑOS" => "banos",
      "BASCULA" => "bascula",
      "BANDA LOTEADORA" => "bandaLoteadora",
      "BANDA TAJADORA" => "bandaTajadora",//tajado
      "BANDA DETECTOR METALES" => "bandaDetectorMetales",//
      "BANDA PICADOR" => "bandaPicador",// picado
      "CAJÓN COMPUTADOR" => "cajonComputador",
      "GANCHOS LPG" => "ganchosLpg",
      "CANASTILLAS MULTICOLOR" => "canastillasMulticolor",
      "MESA" => "mesas",
      "CARROS BASE DE CANASTA" => "carrosBaseCanasta",
      "CARROS" => "carros",// mezclado
      "CARROS DE ALMACENAMIENTO DE PT" => "carrosAlmacenamientoPt",
      "CLIPEADORA" => "clipeadora",//
      "COMPUERTA SALIDA CANASTAS" => "compuertaSalidaCanastas",
      "CORTINAS" => "cortinas",
      "CUARTO DE ALMACENAMIENTO DE EMPAQUES" => "cuartoAlmacenamientoEmpaques",
      "CUARTO DE MATERIA PRIMA CONGELADA" => "cuartoMateriaPrimaCongelada",
      "CUARTO DE MATERIA PRIMA REFRIGERADA" => "cuartoMateriaPrimaRefrigerada",
      "CUARTO FRIO DE PRODUCTO EN PROCESO" => "cuartoFrioProductoEnProceso",
      "CUARTO L&D" => "cuartoLyd",
      "CUARTOS DE PRODUCTO TERMINADO" => "cuartosProductoTerminado",
      "CUCHILLA TAJADORA" => "cuchillaTajadora",// tajado
      "CUCHILLA PICADORA" => "cuchillaPicadora",// picado
      "DESAGUES, REJILLAS" => "desaguesRejillas",
      "DIFUSORES" => "difusores",
      "DILUTORES" => "dilutores",
      "DISPENSADORES DE GEL Y JABÓN" => "dispensadoresGelYJabon",
      "DISPENSADORES DE TOALLA DE PAPEL" => "dispensadoresToallaDePapel",
      "DOORWAY" => "doorway",
      "EMULSIFICADOR" => "emulsificador",//mezclado
      "ESCALAS" => "escalas",
      "ESCALERAS AUXILIARES" => "escalerasAuxiliares",
      "ESTANTERIA DE ALMACENAMIENTO" => "estanteriaAlmacenamiento",
      "ESTANTERIA DE COLORANTES" => "estanteriaColorantes",
      "ESTERILIZADORES DE CUCHILLOS" => "esterilizadoresCuchillos",
      "ESTERILIZADORES DE VARILLAS" => "esterilizadoresVarillas",
      "ESTIBAS" => "estibas",
      "ESTRUCTURA TAJADORA" => "estructuraTajadora",//tajado
      "ESTRUCTURA" => "estructura",//picado
      "EXTRACTORES" => "extractores",
      "GABINETES PLÁSTICOS" => "gabinetesPlasticos",
      "GRAMERA" => "grameras",
      "HORNO" => "horno",
      "ESTRUCTURA DE EMBUTIDORAS" => "estructuraEmbutidoras",
      "LAVABOTAS" => "lavabotas",
      "LAVADOR DE DELANTALES" => "lavadorDelantales",
      "LAVAMANOS" => "lavamanos",
      "LATERALES TERMO 145" => "lateralesTermo145",//
      "LATERALES TERMO 105" => "lateralesTermo105",//
      "TABLEROS TERMO 145" => "tablerosTermo145",//
      "TABLEROS TERMO 105" => "tablerosTermo105",//
      "LOCKERS" => "lockers",
      "LOTEADORA DE SALCHICHÓN" => "loteadoraSalchichon",
      "MANGUERAS" => "mangueras",
      "MESAS" => "mesas",
      "MESA EMPAQUE TERMO 145" => "mesaEmpaqueTermo145",//
      "MESA EMPAQUE TERMO 105" => "mesaEmpaqueTermo105",//
      "MESA DE LA CLIPEADORA" => "mesaClipeadora",//
      "MESA SOPORTE BARRAS" => "mesaSoporteBarras",//tajado
      "MESA RECEPCION TAJADO" => "mesaRecepcionTajado",//tajado
      "MEZCLADORA 1" => "mezcladora1",//mezclado
      "MEZCLADORA 2" => "mezcladora2",// mezclado
      "MOLINO" => "molino",//molienda
      "PIEZAS DE MOLINO" => "piezasMolino",//molienda
      "TRITURADOR" => "triturador",//molienda
      "PIEZAS DE TRITURADOR" => "piezasTriturador",//molienda
      "MÁQUINA LAVADORA DE CANASTAS" => "maquinaLavadoraCanastas",
      "PAREDES Y PUERTAS" => "paredesYPuertas",
      "PEDILUVIOS" => "pediluvios",
      "PESAJE DE CONDIMENTOS" => "pesajeCondimentos",
      "PISOS" => "pisos",
      "PISOS DE HORNOS" => "pisosHornos",//
      "PISOS DE COCINA" => "pisosCocina",//
      "SELLADORA" => "selladora",
      "SHUT DE BASURAS" => "shutBasuras",
      "SOPORTE DE MANGUERAS" => "soporteMangueras",
      "SOPORTE PELÍCULAS EMPAQUE" => "soportePeliculasEmpaque",
      "SOPORTE" => "soporte",//PICADO
      "TANQUE DE DESINFECCIÓN DE CANASTAS" => "tanqueDesinfeccionCanastas",
      "TANQUE DE MAQUINA" => "tanqueMaquina",
      "TABLERO DE HORNOS" => "tableroHornos",//
      "TECHOS" => "techos",
      "TIJERAS" => "tijeras",//
      "TERMOMETROS" => "termometros",//
      "UTENSILIOS DE ASEO" => "utensiliosAseo",
      "VARILLAS DE ARRASTRE" => "varillasArrastre",
      "VARILLAS DE COLGADO" => "varillasColgado",
      "VESTIERES EMPAQUE" => "vestieresEmpaque",
      "VESTIERES PRODUCCIÓN" => "vestieresProduccion",
      "VIDEO JET" => "videoJet",
  ];

  // Validar que 'superficiesData' esté presente en el POST
  if (isset($_POST["superficiesData"])) {
    $superficiesArray = json_decode($_POST["superficiesData"], true);
  } else {
    // Si no se reciben superficies, escribimos en el archivo debug.txt
    // file_put_contents('debug.txt', "Error: No se han recibido datos de superficies\n", FILE_APPEND);
    exit();
  }

  // Inicializar columnas y valores dinámicos
  $columnasSuperficies = "";
  $valoresSuperficies = "";
  $paramsSuperficies = [];

  // Array de superficies válidas (por ejemplo, puedes tener un array predefinido o validarlo dinámicamente)
  $superficiesValidas = array_keys($mapaSuperficies);

  // Iterar sobre las superficies seleccionadas y agregar a la consulta
  foreach ($superficiesArray as $nombreSuperficie => $valor) {
    if (
      in_array($nombreSuperficie, $superficiesValidas) &&
      isset($mapaSuperficies[$nombreSuperficie])
    ) {
      $columnaBD = $mapaSuperficies[$nombreSuperficie];
      $columnasSuperficies .= ", `$columnaBD`";
      $valoresSuperficies .= ", :$columnaBD";
      $paramsSuperficies[$columnaBD] = $valor;
    }
  }

  try {
    // Armar consulta final con superficies dinámicas
    $consultar = "INSERT INTO `inspeccionpoes2`
                  (`hora`, `area`,`filtroPlanta`, `observaciones`, `fecha`, `responsableInspeccion`, `porcentaje`, `firma`, `aprobo`$columnasSuperficies)
                  VALUES
                  (:hora, :area, :filtroPlanta, :observaciones, CURDATE(), :responsableInspeccion, :porcentaje, :firma, :aprobo$valoresSuperficies)";

    $stmt = $bdc->prepare($consultar);

    // Bind de campos fijos
    $stmt->bindParam(":hora", $hora);
    $stmt->bindParam(":area", $area);
    $stmt->bindParam(":filtroPlanta", $filtroPlanta);
    $stmt->bindParam(":observaciones", $observaciones);
    $stmt->bindParam(":responsableInspeccion", $inspeccionResponsable);
    $stmt->bindParam(":porcentaje", $porcentaje);
    $stmt->bindParam(":aprobo", $aprobo);

    // Bind de la firma (usando el binario decodificado)
    $stmt->bindParam(":firma", $firmaBinaria, PDO::PARAM_LOB);

    // Bind de columnas dinámicas (superficies)
    foreach ($paramsSuperficies as $col => $val) {
      $stmt->bindValue(":$col", $val);
    }

    // Ejecutar la consulta
    $stmt->execute();


    // Mensaje de éxito
    if ($stmt->rowCount()) {
      $_SESSION["mensaje"] = "Registro de inspeccion POES Realizado De Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "Hubo un error al ingresar el registro";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    // Manejo de errores
    error_log("[FOR-S-CCI-65] Error: " . $e->getMessage());
    $_SESSION["mensaje"] = "Error: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header("Location: ../../FRONTED/HTML/FOR-S-CCI-65.php");
    exit;
}


//----------------------------------------------------------------------------------------------------------------------------

if (isset($_POST["formDesinfeccionDelantales"])) {
  // Recibir los datos del formulario
  $desinfectante = $_POST["desinfectante"];
  $area = $_POST["Areas"];
  $observaciones = $_POST["ControlObservaciones"];
  //$Fecha = isset($_POST['fechaDesinfeccion']) ? $_POST['fechaDesinfeccion'] : date('y-m-d');
  $desinfeccionResponsable = $_POST["ControlResponsable"];
  $concentracion = $_POST["ControlConcentracion"];
  $aprobo = $_POST["ControlAprobo"];

  // Conexión a la base de datos (asegúrate de que la conexión esté realizada antes)
  try {
    // Preparar la consulta SQL
    $consultar = "INSERT INTO `desinfeccionpoes` (`fecha_Desinfeccion`, `Areas`, `Desinfectante`, `Observaciones`, `responsable_Desinfeccion`, `Concentracion`, `aprobo`)
                          VALUES ( CURRENT_DATE(),:Areas, :Desinfectante, :Observaciones, :responsable_Desinfeccion, :Concentracion, :aprobo)";

    // Preparar la sentencia
    $stmt = $bdc->prepare($consultar);

    // Vincular los parámetros

    $stmt->bindParam(":Areas", $area);
    $stmt->bindParam(":Desinfectante", $desinfectante);
    $stmt->bindParam(":Observaciones", $observaciones);
    $stmt->bindParam(":responsable_Desinfeccion", $desinfeccionResponsable);
    $stmt->bindParam(":Concentracion", $concentracion);
    $stmt->bindParam(":aprobo", $aprobo);

    // Ejecutar la consulta
    $stmt->execute();

    if ($stmt->rowCount()) {
      $_SESSION["mensaje"] = "Registro Desinfeccion Delantales Realizado De Manera Exitosa!!!";
      $_SESSION["tipo"] = "success";
      $_SESSION["icon"] = "check-circle-fill";
    } else {
      $_SESSION["mensaje"] = "Hubo un error al ingresar el registro";
      $_SESSION["tipo"] = "danger";
      $_SESSION["icon"] = "exclamation-triangle-fill";
    }
  } catch (PDOException $e) {
    $_SESSION["mensaje"] = "Error: " . $e->getMessage();
    $_SESSION["tipo"] = "danger";
    $_SESSION["icon"] = "exclamation-triangle-fill";
  }header("Location: ../../FRONTED/HTML/FOR-S-CCI-65.php");
    exit;
}
?>

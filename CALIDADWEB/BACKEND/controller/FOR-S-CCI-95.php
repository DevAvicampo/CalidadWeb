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
/*--------------------------------FOR_S_CCI_95 ROTURA Y CONDICION ----------------------------------------*/
if (isset($_POST["formRoturacondicion"])) {
    try {
        
        $bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $bdc->beginTransaction();
   
        $idRoturaCarga = $_POST["idRoturaCarga"] ?? null; 

        
        $planta = $_POST["plantaChequeo1"] ?? "Desconocida";
        $area = $_POST["areasChequeo1"] ?? "Desconocida";
        $tipoReporte = $_POST["tipoReporte"] ?? "Desconocido";
        $detalleReporte = $_POST["detalleReporte"] ?? "Desconocido"; 
        $descripcion = $_POST["decripcionrotura"] ?? "";
        $nombreproceso = $_POST["nombreProceso"] ?? "";
        $nombrecalidad = $_POST["nombreCalidad"] ?? "";
        $arealiberada = $_POST["areaLiberada"] ?? "";
        $areasiono = $_POST["areasiono"] ?? "";
        $preguntas = $_POST["preguntasRotura"] ?? "";
        $descripcion1 = $_POST["comentarioArea"] ?? "";
        $descripcion2 = $_POST["comentarioArea1"] ?? "";
        $descripcion3 = $_POST["comentarioArea2"] ?? ""; // <--- Este es descripcion_extra2
        $descripcion4 = $_POST["comentarioArea3"] ?? "";
        $descripcion5 = $_POST["comentarioArea4"] ?? "";
        $descripcion6 = $_POST["comentarioArea5"] ?? "";
        $descripcion7 = $_POST["comentarioArea6"] ?? "";
        $descripcion8 = $_POST["comentarioArea7"] ?? "";
        $descripcion9 = $_POST["comentarioArea8"] ?? "";
        $descripcion10 = $_POST["comentarioArea9"] ?? "";

        
        $roturacondicion = $_POST["base64condicionLocativa"] ?? null;
        $imagen_a_guardar = null;
        if ($roturacondicion && strpos($roturacondicion, "data:image/") === 0) {
            $imagen_a_guardar = $roturacondicion;
        }

        
        $roturacondicion1 = $_POST["base64condicionLocativa1"] ?? null; 
        $imagen_a_guardar1 = null;
        if ($roturacondicion1 && strpos($roturacondicion1, "data:image/") === 0) {
            $imagen_a_guardar1 = $roturacondicion1;
        }

        
        $preguntasSeleccionadas = isset($_POST["preguntasRotura"]) ? implode(", ", $_POST["preguntasRotura"]) : "";
        
        if ($tipoReporte === "Condicion locativa") {
            $arealiberada = "N/A";
            $preguntasSeleccionadas = "N/A";
            $descripcion = "N/A"; 
            $descripcion1 = "N/A";
           
        } elseif ($tipoReporte === "Rotura" || $tipoReporte === "Afectacion al Producto") {
            $areasiono = "N/A";
            $descripcion2 = "N/A";
           
            
            
        }

        try {
            if ($idRoturaCarga) {
                
                // Si el ID existe, hace el UPDATE en la misma fila (CIERRE)
                $sql = "UPDATE `for_i_cci_95_rotura_condicion` SET
                            fecha_despues = CURRENT_DATE(), 
                            hora_despues = NOW(), 
                            area_liberada = ?, 
                            area_siono = ?, 
                            descripcion_extra2 = ?,
                            img_condicion1 = ?
                        WHERE id = ?"; 

                
                $stmt = $bdc->prepare($sql);
                $stmt->execute([
                    $arealiberada,      // 1. Estatus (Si/No)
                    $areasiono,         // 2. Estatus (Si/No)
                    $descripcion3,      // 3. Comentario de cierre (comentarioArea2)
                    $imagen_a_guardar1, // 4. Foto de después (base64condicionLocativa1)
                    $idRoturaCarga      // 5. ID del registro a actualizar
                ]);
                

                $_SESSION["mensaje"] = "Registro actualizado correctamente.";
                $_SESSION["tipo"] = "success";
                $_SESSION["icon"] = "check-circle-fill";

            } else {
                // Si el ID NO existe, hace el INSERT (REPORTE INICIAL)
                
                $sql = "INSERT INTO for_i_cci_95_rotura_condicion
                    (fecha, hora, planta_recondi, areas_recondi, 
                    tipo_reporte, tipos_reportes, decripcion, preguntas_rotura,
                    nombre_proceso, nombre_calidad, area_liberada,area_siono,descripcion_extra,descripcion_extra1,descripcion_extra2,descripcion_extra3,descripcion_extra4,descripcion_extra5,descripcion_extra6,descripcion_extra7,
                    descripcion_extra8,descripcion_extra9,img_condicion,img_condicion1)
                    VALUES (CURRENT_DATE(), NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                
                $stmt = $bdc->prepare($sql);
                $stmt->execute([
                    $planta, $area, $tipoReporte, $detalleReporte,$descripcion,$preguntasSeleccionadas, $nombreproceso,$nombrecalidad, $arealiberada,$areasiono,$descripcion1, $descripcion2,
                    $descripcion3,$descripcion4, $descripcion5, $descripcion6, $descripcion7,$descripcion8, $descripcion9, $descripcion10,$imagen_a_guardar, $imagen_a_guardar1
                
                ]);
                
                $idRoturaCarga = $bdc->lastInsertId();
                
                $_SESSION["mensaje"] = "✅ Registro de Rotura / Condición Locativa guardado correctamente.";
                $_SESSION["tipo"] = "success";
                $_SESSION["icon"] = "check-circle-fill";
            }
            
            
            $bdc->commit();

        } catch (PDOException $e) {
            
            $bdc->rollBack();
            $_SESSION["mensaje"] = "❌ Error en la base de datos: " . $e->getMessage();
            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
            error_log("Error BD Rotura/Condición: " . $e->getMessage());
        }

    } catch (Exception $e) {
        
        if ($bdc->inTransaction()) {
             $bdc->rollBack();
        }
        $_SESSION["mensaje"] = "❌ Error general: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
        $_SESSION["icon"] = "exclamation-triangle-fill";
    }header('Location: ../../FRONTED/HTML/FOR-S-CCI-95.php');
  exit; 
}

?>

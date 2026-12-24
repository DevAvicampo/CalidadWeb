<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formProductoNoconforme"])) {

    $responsableNoconforme = $_POST["responsableNoconforme"] ?? null;
    $verificoNoconforme = $_POST["verificoNoconforme"] ?? null;
    $observacion = $_POST["observacionNoconforme"] ?? null;
    $aproboNoconforme = $_POST["aproboNoconforme"] ?? null;

    // Verificamos que existan productos
    if (!empty($_POST["itemNoconforme"])) {

        try {

            $bdc->beginTransaction();

            $consult = "
                INSERT INTO producto_no_conforme
                (
                    fecha,
                    item,
                    procedencia,
                    cantidad,
                    unidades,
                    lote,
                    vencimiento,
                    destino,
                    causa,
                    responsable,
                    verifico,
                    observacion,
                    aprobo,
                    destino1,
                    area
                )
                VALUES
                (
                    CURRENT_DATE(),
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?
                )
            ";

            $Empaque = $bdc->prepare($consult);


            // ============================================================
            // RECORRER PRODUCTOS
            // ============================================================
            foreach ($_POST["itemNoconforme"] as $i => $producto) {

                if (empty($producto)) {
                    continue;
                }


                // --------------------------------------------------------
                // DATOS DEL PRODUCTO
                // --------------------------------------------------------
                $procedencia = $_POST["area_destino"][$i] ?? null;
                $cantidad = $_POST["cantidadNoconforme"][$i] ?? null;
                $unidades = $_POST["unidadesNoconforme"][$i] ?? null;
                $lote = $_POST["loteNoconforme"][$i] ?? null;
                $vencimiento = $_POST["vencimientoNoconforme"][$i] ?? null;
                $destino = $_POST["destinoNoconforme"][$i] ?? null;
                $planta = $_POST["planta"][$i] ?? null;
                $causa = $_POST["causaNoconforme"][$i] ?? null;


                // --------------------------------------------------------
                // ID DE PLANTA RECIBIDO DESDE EL FORMULARIO
                // --------------------------------------------------------
                $id_recibido = $_POST["planta_id"][$i] ?? null;


                // --------------------------------------------------------
                // CONVERTIR ID DE PLANTA A NOMBRE COMPLETO
                // --------------------------------------------------------
                $nombres_completos = [
                    "1" => "DERIVADOS CARNICOS PEREIRA",
                    "2" => "BENEFICIO Y PRODUCCION PEREIRA"
                ];


                if (array_key_exists($id_recibido, $nombres_completos)) {

                    $area_destino = $nombres_completos[$id_recibido];

                } else {

                    $area_destino = "PLANTA NO IDENTIFICADA";
                }


                // --------------------------------------------------------
                // INSERTAR PRODUCTO
                // --------------------------------------------------------
                $Empaque->execute([
                    $producto,
                    $procedencia,
                    $cantidad,
                    $unidades,
                    $lote,
                    $vencimiento,
                    $destino,
                    $causa,
                    $responsableNoconforme,
                    $verificoNoconforme,
                    $observacion,
                    $aproboNoconforme,
                    $planta,
                    $area_destino
                ]);
            }


            // ============================================================
            // CONFIRMAR TODO
            // ============================================================
            $bdc->commit();


            $_SESSION["mensaje"] =
                "Registro realizado. Producto no conforme de manera exitosa.";

            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";


        } catch (Exception $e) {

            // ============================================================
            // SI ALGO FALLA, DESHACER TODO
            // ============================================================
            if ($bdc->inTransaction()) {
                $bdc->rollBack();
            }

            $_SESSION["mensaje"] =
                "Error al registrar el producto no conforme: " . $e->getMessage();

            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }
    }
}

header('Location: ../../FRONTED/HTML/FOR-S-CCI-99.php');
exit;

?>

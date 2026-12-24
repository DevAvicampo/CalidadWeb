<?php 
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

require_once __DIR__ . '/../conexiones/config_bd.php';
$bdc = conectarPDO();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$bdc->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (isset($_POST["formDevoluciones"])) {
    $tipo           = $_POST["devolReco"] ?? [];
    $productos      = $_POST["devolProduc"] ?? [];

    $causaDestino   = $_POST["devolCausaDestino"] ?? [];
    $observaciones  = $_POST["ObservDevol"] ?? [];

    $registrosInsertados = 0;

    try {
        $sql = "INSERT INTO `02sqr-f01-devoluciones` (fecha, tipo_devol, producto, documento, nit, cliente, cantidad, unidad, lote, fv, temperatura, destino, causa, causa_dest, placa, ruta, vendedor, calidad, despachos, observacion) VALUES (CURRENT_DATE(),?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
        $stmt = $bdc->prepare($sql);

        for ($i = 0; $i < count($productos); $i++) {
            $resultado = $stmt->execute([
                $_POST["devolReco"][$i] ?? null,
                $productos[$i] ?? null,
                $_POST["devolDocum"][$i] ?? null,
                $_POST["clientNit"][$i] ?? null,
                $_POST["devolClient"][$i] ?? null,
                $_POST["devolCant"][$i] ?? null,
                $_POST["devolUnidad"][$i] ?? null,
                $_POST["devolLot"][$i] ?? null,
                $_POST["devolFv"][$i] ?? null,
                $_POST["devolTemp"][$i] ?? null,
                $_POST["devolDestino"][$i] ?? null,
                $_POST["devolCausa"][$i] ?? null,
                $causaDestino[$i] ?? null,
                $_POST["devolPlaca"][$i] ?? null,
                $_POST["devolRuta"][$i] ?? null,
                $_POST["vendedor"][$i] ?? null,
                $_POST["devolRespCali"][$i] ?? null,
                $_POST["devolRespDesp"][$i] ?? null,
                $observaciones[$i] ?? null,
            ]);

            // --- PASO 2: Incrementar si la ejecución fue exitosa ---
            if ($resultado) {
                $registrosInsertados++;
            }
        }

        if ($registrosInsertados > 0) {
            $_SESSION["mensaje"] = "¡$registrosInsertados Registro(s) Realizados De Manera Exitosa!";
            $_SESSION["tipo"] = "success";
            $_SESSION["icon"] = "check-circle-fill";
        } else {
            $_SESSION["mensaje"] = "No se insertó ningún registro.";
            $_SESSION["tipo"] = "danger";
            $_SESSION["icon"] = "exclamation-triangle-fill";
        }

    } catch (PDOException $e) {
        // Es mejor guardar el error en sesión que usar die() para no romper el redireccionamiento
        $_SESSION["mensaje"] = "Error en la base de datos: " . $e->getMessage();
        $_SESSION["tipo"] = "danger";
    }
} else {
    $_SESSION["mensaje"] = "No se enviaron datos del formulario.";
    $_SESSION["tipo"] = "warning";
}


header('Location: ../../FRONTED/HTML/FOR-S-CCI-57.php');
exit; 
?>
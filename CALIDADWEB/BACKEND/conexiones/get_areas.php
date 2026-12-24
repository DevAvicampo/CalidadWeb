<?php
require_once __DIR__ . '/config_bd.php';
$conexion = conectarMysqli();
if (isset($_POST['id_planta'])) {
    $id_planta = $_POST['id_planta'];
    
    // Consultamos solo los destinos que tienen ese id_planta
    $query = mysqli_query($conexion, "SELECT * FROM destino_list1 WHERE id_planta = '$id_planta'");
    
    echo '<option value="" selected hidden>SELECCIONAR ORIGEN</option>';
    
    while ($row = mysqli_fetch_row($query)) {
        echo '<option value="'.$row[1].'">'.$row[1].'</option>';
    }
}
?>
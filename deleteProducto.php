<?php
include 'conexion.php';
$id = $_GET['id'];
$sqli =$conexion->query("DELETE FROM productos WHERE id='$id'");
if($sqli){
    echo "Producto eliminado con éxito.";
    header("Location: Inventario.php");
} else {
    echo "Error al eliminar el producto: " . $conexion->error;
}
?>
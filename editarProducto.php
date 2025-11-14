<?php
include 'conexion.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];
$sqli = $conexion->query("UPDATE productos SET nombre='$nombre', precio='$precio', cantidad='cantidad' WHERE id='$id'");
if($sqli){
    echo "Producto modificado con éxito.";
    header("Location: Inventario.php");
} else {
    echo "Error al modificar el producto: " . $conexion->error;
}
}
?>
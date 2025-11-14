<?php
session_start();
include ('conexion.php'); 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'] ;
    $cantidad = $_POST['cantidad'];
    $query = "INSERT INTO productos (nombre, precio, cantidad) VALUES (?, ?, ?)";
  
    if ($stmt = $conexion->prepare($query)) {
        $stmt->bind_param("sdi", $nombre, $precio, $cantidad); 
        
        if ($stmt->execute()) {
         
            $_SESSION['mensajes'] = " Producto registrado con éxito.";
            $_SESSION['tipomensaje'] = "exito";
        } else {
            $_SESSION['mensajes'] = " Error al registrar el producto: " . $conexion->error;
            $_SESSION['tipomensaje'] = "error";
        }
        $stmt->close();
    } else {
        $_SESSION['mensajes'] = " Error en la preparación de la consulta.";
        $_SESSION['tipomensaje'] = "error";
    }

    $conexion->close();


    header("Location: RegistrarProducto.php");
    exit();
} else {

    header("Location: RegistrarProducto.php");
    exit();
}
?>
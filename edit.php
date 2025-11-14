<?php
include 'conexion.php';
$id = $_POST['id'];
$nombre = $_POST['nombre']; 
$correo = $_POST['correo'];
$contrasena = $_POST['contraseña'];
$sqli = $conexion->query( "UPDATE users SET nombre='$nombre', correo='$correo', contraseña='$contrasena' WHERE id='$id'" );
if($sqli){
    echo "Usuario modificado con éxito.";
    header("Location: gestion_usuarios.php");
} else {
    echo "Error al modificar el usuario: " . $conexion->error;
}
?>
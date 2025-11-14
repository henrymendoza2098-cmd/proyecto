<?php
session_start();
include 'conexion.php';
if (!isset($_GET['id'])) {
    header("Location: Inventario.php");
    exit();
}
$id = $_GET['id'];
$stmt =$conexion->prepare("DELETE FROM users WHERE id=?");

  if ($stmt) {
        $stmt->bind_param("i",$id); 
        if ($stmt->execute()) {
         
            $_SESSION['mensaje'] = " Usuario Eliminado  con éxito.";
            $_SESSION['tipo_mensaje'] = "exito";
        } else {
            $_SESSION['mensaje'] = " Error al Eliminar el Usuario: " . $conexion->error;
            $_SESSION['tipo_mensaje'] = "error";
        }
        $stmt->close();

$conexion->close();
header("Location: gestion_usuarios.php");
    }

?>
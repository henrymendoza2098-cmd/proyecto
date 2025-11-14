<?php
 session_start();
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nombre = $_POST['nombre'];
$contrasena = $_POST['contraseña'];
$sqli = "SELECT * FROM users WHERE nombre = ?";

 $stmt = $conexion->prepare($sqli);
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
 
        if (password_verify($contrasena, $row['contraseña'])) {
            $_SESSION['usuario'] = $row['nombre'];
  
        } else {
            echo "Contraseña incorrecta.";
           exit();
        }
    } else {
        echo "Usuario no encontrado.";  
        exit();
     
    }
 
    $stmt->close();
    $conexion->close();
    echo "Bienvenido";
    
}

?>
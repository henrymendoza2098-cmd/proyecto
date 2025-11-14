<?php
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena_plana = $_POST['contraseña']; 

   $resultado = $conexion->query("SELECT id, nombre, correo, contraseña FROM users");

 
   while($fila=mysqli_fetch_array($resultado)):
        if($fila['nombre']==$nombre){
            echo "El nombre ya existe";
            exit();
            
        }else if($correo==$fila['correo']){
            echo "El correo ya existe";
            exit();
        }endwhile;
  
   
    $contrasena_hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (nombre, correo, contraseña) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    
    if ($stmt === false) {
        die('Error en la preparación de la consulta: ' . $conexion->error);
    }

    $stmt->bind_param("sss", $nombre, $correo, $contrasena_hash);

    if ($stmt->execute()) {
        echo "Usuario registrado";
    } else {
        echo "Error al registrar el usuario: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();

}
?>

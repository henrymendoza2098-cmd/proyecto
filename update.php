<?php
include 'conexion.php';
$id = $_GET['id'];
$sqli = $conexion->query("SELECT * FROM users WHERE id='$id'");
$row = mysqli_fetch_array($sqli);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <form action="edit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" placeholder="Nombre" name="nombre" required value="<?php echo $row['nombre']; ?>">
        <input type="email" placeholder="Correo Electrónico" name="correo" required value="<?php echo $row['correo']; ?>">
        <input type="password" placeholder="Contraseña" name="contraseña" required value="<?php echo $row['contraseña']; ?>">
        <button type="submit">modificar</button>
    </form>

    
</body>
</html>
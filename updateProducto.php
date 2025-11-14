<?php
include 'conexion.php';
$id = $_GET['id'];
$sqli = $conexion->query("SELECT * FROM productos WHERE id='$id'");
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
    <h1>Actualizar producto</h1>
    <form action="editarProducto.php" method="POST">
        <input type="hidden" placeholder="ID del producto" name="id" required value="<?php echo $row['id'];?>">
        <input type="text" placeholder="Nombre del producto" name="nombre" required value="<?php echo $row['nombre'];?>">
        <input type="number" placeholder="Precio" name="precio" required value="<?php echo $row['precio'];?>">
        <input type="number" placeholder="Cantidad" name="cantidad" required value="<?php echo $row['cantidad'];?>">
        <button type="submit">Actualizar</button>
    </form>

    
</body>
</html>
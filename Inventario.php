<?php
include 'conexion.php';
$dolar=" $";
session_start();

$sqli = $conexion->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="css/Inventario.css">
    <title>Document</title>
</head>
<body>
    <h1>Inventario</h1>
    <nav>
    <a id="ac"  href="">Actualizar Stock</a> 
    <a id="ex"  href="">Generar reportes</a> 
    <a  id="reg"  href="RegistrarProducto.php">Registrar Producto</a>
    </nav>
  
   
    <table>
        <thead>
             <tr>
                 <th>ID</th>
                 <th>Nombre del producto</th>
                 <th>Precio</th>
                 <th>Cantidad</th>
                 <th colspan="2"><input type="search" placeholder="Buscar Producto"></th>
             </tr>
        </thead>  
        <tbody>
        <?php while($row=mysqli_fetch_array($sqli)):?>
            <tr>
            <td><?=$row['id']?></td>   <td><?=$row['nombre']?></td>
            <td><?=$row['precio'].$dolar?></td>
            <td><?=$row['cantidad']?></td>

            <?php if(5<1){?><td><a href="updateProducto.php?id=<?=$row['id']?>">Editar</a></td><?php } ;?>
            <td><a href="deleteProducto.php?id=<?=$row['id']?>">Eliminar</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table> </body>
</html>
</html>
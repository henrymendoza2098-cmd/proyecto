<?php
session_start();
$mensaje = $_SESSION['mensaje'] ?? null;
$tipo = $_SESSION['tipo_mensaje'] ?? null;
unset($_SESSION['mensaje']);
unset($_SESSION['tipo_mensaje']);


include 'conexion.php';

$usuario = $_SESSION['usuario'] ;
$resultado = $conexion->query("SELECT id, nombre, correo, contraseña FROM users");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/GestionUsers.css">
    <title>Document</title>
</head>
<body>
    <h1>Registrar Empleado</h1>

    <form action="insertarUsuario.php" method="POST" class="registraUsuario">
        <input type="text" placeholder="Nombre" name="nombre" required>
        <input type="email" placeholder="Correo Electrónico" name="correo" required>
        <input type="password" placeholder="Contraseña" name="contraseña" required>
        <button type="submit">Registrar</button>
        <p id="mostrar"></p>
    </form>
    <script src="js/registradoUsuario.js"></script>
    

    <h1>Empleados Registrados</h1>
    <table>
        <thead>
         <tr>
            <th>ID</th>
            <th>Nombre del Empleado</th>
            <th>Correo Electrónico</th>
            <th>Contraseña</th>
        </tr>
       
        
        <tbody>
             <?php
        while ($row =mysqli_fetch_array($resultado)):?>
        <tr>
            <th><?=$row['id']?></th>
            <th><?=$row['nombre']?></th>
            <th><?=$row['correo']?></th>
            <th><?=$row['contraseña']?></th>

            <th><a href="update.php?id=<?=$row['id']?>">Editar</a></th>
            <th><a href="delete.php?id=<?=$row['id']?>">Eliminar</a></th>
            </tr>
            <?php endwhile;?>
        </tbody>
       
    </thead>
    </table>
    <?php if ($mensaje): ?>
        <section class="mensaje-<?php echo htmlspecialchars($tipo); ?>" 
             style="padding: 10px; border: 1px solid; margin-bottom: 15px; background-color: 
             <?php echo $tipo == 'exito' ? '#d4edda' : '#f8d7da'; ?>
             ; color: 
             <?php echo $tipo == 'exito' ? '#155724' : '#721c24'; ?>
             ; border-color: 
             <?php echo $tipo == 'exito' ? '#c3e6cb' : '#f5c6cb'; ?>;">
            <p><?php echo $mensaje; ?></p>
    </section>
    <?php endif; ?>
    
</body>
</html>

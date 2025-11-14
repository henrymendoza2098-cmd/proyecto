<?php
session_start();

$mensaje = $_SESSION['mensajes'] ?? null;
$tipo = $_SESSION['tipomensaje'] ?? null;

unset($_SESSION['mensajes']);
unset($_SESSION['tipomensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/RegistrarProducto.css">
    <title>Document</title>
</head>
<body>
    <h1>Registrar producto</h1>
    

    <form action="insertarProducto.php" method="POST">
        <input type="text" placeholder="Nombre del producto" name="nombre" required>
        <input type="number" placeholder="Precio" name="precio" step="0.01" required>
        <input type="number" placeholder="Cantidad" name="cantidad" required>
        <button type="submit">Registrar</button>
    </form>
<?php if ($mensaje): ?>
        <section class="mensajes-<?php echo htmlspecialchars($tipo); ?>" 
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
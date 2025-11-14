
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/InicioSeccion.css">
    <title>Document</title>
</head>
<body>
   
    <form action="verificarUsuario.php" method="POST" class="formInicioSeccion">
         <h1>Iniciar Seccion</h1>
        <label for="">Nombre</label>
        <br>
        <input type="text" placeholder="Nombre" name="nombre" required autocomplete="username">
        <br>
        <label for="">Contraseña</label>
        <br>
        <input type="password" placeholder="Contraseña" name="contraseña" required>
        <br>
        <button type="submit">Entrar</button>
         <p id="error"></p>
    </form>
   
    <script src="js/verificarUsuario.js"></script>

</body>
</html>
<?php
session_start();
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
} else {
    header("Location: InicioSeccion.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <base target="_top">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/EstiloIndex.css">
    <title>Sistema de Inventario </title>
    
    
</head>
<body>
    <header id="content-header">
           <div class="cabecera">
            
            <span class="nombre-usuario"><?php echo $usuario ?></span>
            <img src="img/admin.webp"  class="profile-picture">
           </div>
 
    </header>
     <div class="dropdown-menu">
                    <div class="dropdown-wrapper">
                        <div class="user-info">
                            <h2>Admin</h2>
                        </div>
                        <hr>
                        <div class="menu-options">
                            <div >
                                <img src="img/perfil.jpg" alt="imagen" class="perfil">
                                <p><a href="perfil" class="opcion">Perfil</a></p>
                                
                            </div>
                              <div >
                                <img src="img/ajustes.png" alt="imagen">
                                <p><a href="Ajustes.php" class="opcion">ajustes</a></p>
                                
                            </div>
                              <div >
                                <img src="img/cerrar.png" alt="imagen">
                                <p><a href="logout.php" class="opcion" >salir</a></p>
                               
                            </div>
                            <script>
   const menu = document.querySelector('.profile-picture');
   const dropdownMenu = document.querySelector('.dropdown-menu');

menu.addEventListener('click', () => {
 dropdownMenu.classList.toggle('show');
 }); </script>
                            
                           
                        </div>

                    </div>
                </div>
    <section class="menu-toggle">☰ Menú</section>

    <main class="app-container">
        
        <nav class="sidebar" id="sidebar">
            <header class="sidebar-header">
                
                <aside class="aside" id="aside">
        <div class="head">
            <div class="profile">
                <h2 class="profile-name">Sistema  Gestion</h2>
                <span class="menu">☰ </span>

            </div>
        </div>
        
    </aside>
            </header>
            <ul class="nav-menu">
                <li class="nav-item">
                    
                    <a href="dashboard.html" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>

                </li>
                
                <li class="nav-item">
                    <a href="gestion_usuarios.php" target="content-frame" class="menu-item" onclick="activar(this)">👥</span>
                        Gestionar Empleados</a>
                       
                </li>
                <li class="nav-item">
                    <a href="RegistrarProducto.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">➕</span>
                        Registrar nuevo producto
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Inventario.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">📦</span>
                         Inventario
                    </a>
            
                </li>
                <li class="nav-item">
                     <a href="Vender_producto.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">💲</span>
                         Vender producto
                    </a>
                </li>
                <li class="nav-item">
                     <a href="informes.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">📄</span>
                        Informes
                    </a>
                   
                </li>
                <li class="nav-item">
                    <a href="Ajustes.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                        <span class="nav-icon">⚙️</span>
                        Ajustes
                    </a>
                    
                </li>
        
            </ul>
        </nav>
<section class="main-content">
            
            <iframe id="content-frame" name="content-frame" src="dashboard.html" frameborder="0"></iframe>

        </section>
    </main>
    <script src="js/nav-item.js"></script>
</body>
</html>
       
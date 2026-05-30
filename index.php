<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    // Si ya hay sesión activa → redirigir al inicio normal
    header("Location: php/Inicio.php");
    exit();
}
include("php/bd.php");
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Vision</title>
    <link rel="stylesheet" href="css/diseño_indexx.css">
  </head>
  <body>
    <header>
      <div class="ArribaTxt">StartVision</div>
      <div>Usuario</div>
      <?php include("php/header.php"); ?>
    </header> 

    <nav id="MenuLateral" class="MenuLateral">
      <button id="menuBtn" class="menu-btn" onclick="desplazarmenu()">☰</button>

      <a href="index.php" class="activo"><span class="icon">🏠</span><span class="text">Inicio</span></a>
      <a href="php/metas.php"><span class="icon">🎯</span><span class="text">Metas</span></a>
      <a href="php/herramientas.php"><span class="icon">🛠️</span><span class="text">Herramientas</span></a>
      <a href="php/ranking.php"><span class="icon">📊</span><span class="text">Ranking</span></a>
      <a href="php/desafios.php"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
    </nav>
    
    <main class="contenido">
      <div class="inicio">
        <h1>AHORRAR HOY ES <br>ALCANZAR EL MAÑANA</h1>
        <p>Educación financiera con StartVision empieza ahorrar</p>
        <div class="botones">
          <a href="php/IniciarSesion.php" class="btn1">Iniciar Sesión</a>
          <a href="php/Registrarse.php" class="btn2">Registrarse</a>
        </div>
      </div>
    </main>
    <footer class="pie">
      <p>StartVision</p>
    </footer>
    <script src="js/funciones.js"></script>
  </body>
</html>

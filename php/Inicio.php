<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->


<?php include("bd.php"); ?>


<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Vision</title>
    <link rel="stylesheet" href="../css/diseño_inicio.css">
  </head>
  <body>
    <header>
      <div class="ArribaTxt">StartVision</div>
      <div>Usuario</div>
      <?php include("header.php"); ?>
    </header> 

    <nav id="MenuLateral" class="MenuLateral">
      <button id="menuBtn" class="menu-btn" onclick="desplazarmenu()">☰</button>

      <a href="index.php" class="activo"><span class="icon">🏠</span><span class="text">Inicio</span></a>
      <a href="metas.php"><span class="icon">🎯</span><span class="text">Metas</span></a>
      <a href="herramientas.php"><span class="icon">🛠️</span><span class="text">Herramientas</span></a>
      <a href="ranking.php"><span class="icon">📊</span><span class="text">Ranking</span></a>
      <a href="desafios.php"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
    </nav>
    
    <main class="contenido">
  <!-- Imagen principal -->
  <div class="imagen-principal">
    <img src="../img/inicioletras.png" alt="Imagen principal">
  </div>

  <!-- Cuadros con emoji y texto -->
  <div class="cuadros">

    <a href="metas.php" class="cuadro">
      <div class="emoji">🎯</div>
      <p class="texto-cuadro">Metas</p>
    </a>
    <a href="herramientas.php" class="cuadro">
      <div class="emoji">🛠️</div>
      <p class="texto-cuadro">Herramientas</p>
    </a>
    <a href="ranking.php" class="cuadro">
      <div class="emoji">📊</div>
      <p class="texto-cuadro">Ranking</p>
    </a>
    <a href="desafios.php" class="cuadro">
      <div class="emoji">🔥</div>
      <p class="texto-cuadro">Desafíos</p>
    </a>
  </div>
</main>






    <footer class="pie">
      <p>StartVision</p>
    </footer>
    <script src="../js/funciones.js"></script>
  </body>
</html>

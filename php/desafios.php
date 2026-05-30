<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->


<?php include("bd.php"); ?>
<?php include("seguridad.php"); ?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Vision</title>
    <link rel="stylesheet" href="../css/diseño_desafio.css">
  </head>
  <body>
    <header>
      <div class="ArribaTxt">StartVision</div>
      <div>Usuario</div>
      <?php include("header.php"); ?>
    </header> 

    <nav id="MenuLateral" class="MenuLateral">
      <button id="menuBtn" class="menu-btn" onclick="desplazarmenu()">☰</button>

      <a href="index.php"><span class="icon">🏠</span><span class="text">Inicio</span></a>
      <a href="metas.php"><span class="icon">🎯</span><span class="text">Metas</span></a>
      <a href="herramientas.php"><span class="icon">🛠️</span><span class="text">Herramientas</span></a>
      <a href="ranking.php"><span class="icon">📊</span><span class="text">Ranking</span></a>
      <a href="desafios.php" class="activo"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
    </nav>

    <main class="contenido">
      <div class="CajaGrande">
        <h2 class="titulo-desafios">Desafíos</h2>
        <div class="contenedor-desafios"> 
          <div class="cajita1" onclick="window.location.href='Iniciar_d1.php'">
            <p><strong>Situación:</strong> Gasto semanal inteligente</p>
            <p><strong>Dificultad:</strong> Fácil</p>
            <p><strong>Puntos:</strong> 20</p>
          </div>

          <div class="cajita2" onclick="window.location.href='Iniciar_d2.php'">
            <p><strong>Situación:</strong> Comida rápida vs cocinar</p>
            <p><strong>Dificultad:</strong> Fácil</p>
            <p><strong>Puntos:</strong> 20</p>
          </div>

          <div class="cajita3" onclick="window.location.href='Iniciar_d3.php'">
            <p><strong>Situación:</strong> Ahorro de cambio diario</p>
            <p><strong>Dificultad:</strong> Fácil</p>
            <p><strong>Puntos:</strong> 20</p>
          </div>

          <div class="cajita4" onclick="window.location.href='Iniciar_d4.php'">
            <p><strong>Situación:</strong> Comparar precios</p>
            <p><strong>Dificultad:</strong> Medio</p>
            <p><strong>Puntos:</strong> 40</p>
          </div>

          <div class="cajita5" onclick="window.location.href='Iniciar_d5.php'">
            <p><strong>Situación:</strong> Evitar compras impulsivas</p>
            <p><strong>Dificultad:</strong> Medio</p>
            <p><strong>Puntos:</strong> 40</p>
          </div>

          <div class="cajita6" onclick="window.location.href='Iniciar_d6.php'">
            <p><strong>Situación:</strong> Plan de gastos semanal</p>
            <p><strong>Dificultad:</strong> Medio</p>
            <p><strong>Puntos:</strong> 40</p>
          </div>

          <div class="cajita7" onclick="window.location.href='Iniciar_d7.php'">
            <p><strong>Situación:</strong> Reto de ahorro mensual</p>
            <p><strong>Dificultad:</strong> Difícil</p>
            <p><strong>Puntos:</strong> 60</p>
          </div>

          <div class="cajita8" onclick="window.location.href='Iniciar_d8.php'">
            <p><strong>Situación:</strong> Decisión financiera</p>
            <p><strong>Dificultad:</strong> Difícil</p>
            <p><strong>Puntos:</strong> 60</p>
          </div>
          
        </div>
      </div>
    </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

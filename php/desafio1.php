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
  <title>Start Vision - Desafío 1</title>
  <link rel="stylesheet" href="../css/diseño_desafioss.css">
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

      <div class="desafio-contenedor">
        <!-- Imagen -->
        <div class="imagen-pregunta">
            <img src="../img/d1.png" alt="Imagen del desafío 1">
        </div>

        <!-- Contadores -->
        <div class="marcadores">
            <div id="saldo">Saldo: $500</div>
            <div id="objetivo">Objetivo: Llegar con $100 al fin de semana</div>
        </div>

        <!-- Pregunta -->
        <div class="texto-pregunta">
            <h2 id="texto-pregunta"></h2>
        </div>

        <!-- Botones de respuesta -->
        <div id="respuestas" class="respuestas"></div>
      </div>

    </div>
  </main>

  <footer class="pie">
    <p>StartVision</p>
  </footer>

  <!-- Scripts -->
  <script src="../js/funciones.js"></script>
  <script src="../js/Desafio1.js"></script>
</body>
</html>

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
  <link rel="stylesheet" href="../css/diseño_iniciar_d1.css">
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
    <a href="ranking.php" ><span class="icon">📊</span><span class="text">Ranking</span></a>
    <a href="desafios.php" class="activo"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
  </nav>

  <main class="contenido">
    <div class="CajaGrande">

    <div class="imagen-inicio">
      <img src="../img/i_d5.png" alt="Bienvenida">
    </div>

    <div class="boton-regresar-continuar">
      <a href="desafios.php" class="btn-regresar">⬅ Regresar</a>
      <a href="desafio5.php" class="btn-continuar">Comenzar ➡</a>
    </div>

    </div>
  </main>

  <footer class="pie">
    <p>StartVision</p>
  </footer>

  <script src="../js/funciones.js"></script>
</body>
</html>
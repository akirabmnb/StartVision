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
  <link rel="stylesheet" href="../css/diseño_info_rangos.css">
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
    <a href="ranking.php" class="activo"><span class="icon">📊</span><span class="text">Ranking</span></a>
    <a href="desafios.php"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
  </nav>

  <main class="contenido">
  <div class="CajaGrande">
    <h2 class="titulo-ranking">Rangos</h2>
    <div class="rangos">
      <div class="rango">
        <img src="../img/Rango_bronce.png" alt="Bronce">
        <p>Bronce</p>
      </div>
      <div class="rango">
        <img src="../img/Rango_plata.png" alt="Plata">
        <p>Plata</p>
      </div>
      <div class="rango">
        <img src="../img/Rango_oro.png" alt="Oro">
        <p>Oro</p>
      </div>
      <div class="rango">
        <img src="../img/Rango_platino.png" alt="Platino">
        <p>Platino</p>
      </div>
      <div class="rango">
        <img src="../img/Rango_diamante.png" alt="Diamante">
        <p>Diamante</p>
      </div>
    </div>

    <!-- Imagen dentro de la caja -->
    <div class="imagen-interna">
      <img src="../img/info_ranguitos.png" alt="Bienvenida">
    </div>

    <!-- 🔹 Botón para regresar -->
    <div class="boton-regresar">
      <a href="ranking.php" class="btn-regresar">⬅ Regresar</a>
    </div>
  </div>
</main>


  <footer class="pie">
    <p>StartVision</p>
  </footer>

  <script src="../js/funciones.js"></script>
</body>
</html>
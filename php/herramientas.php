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
    <link rel="stylesheet" href="../css/diseño_herramientas.css">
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
      <a href="herramientas.php" class="activo"><span class="icon">🛠️</span><span class="text">Herramientas</span></a>
      <a href="ranking.php"><span class="icon">📊</span><span class="text">Ranking</span></a>
      <a href="desafios.php"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
    </nav>
    
    <main class="contenido">
      <h2 class="titulo-herramientas">¡Calculadora Tradicional y de ahorro!</h2>
      <div class="CajaContenedor">
        <div class="CajaBlanca">
          <form class="calculadora">
            <input type="text" id="captura" readonly class="pantalla">
            <br><br>
            <button type="button" class="btn" onclick="quitar()">DEL</button>
            <button type="button" class="btn" onclick="borrar()">AC</button>
            <button type="button" class="btn" onclick="escribir('%')">%</button>
            <button type="button" class="btn" onclick="escribir('/')">/</button>
            <br>
            <button type="button" class="btn" onclick="escribir(7)">7</button>
            <button type="button" class="btn" onclick="escribir(8)">8</button>
            <button type="button" class="btn" onclick="escribir(9)">9</button>
            <button type="button" class="btn signo" onclick="escribir('*')">X</button>
            <br>
            <button type="button" class="btn" onclick="escribir(4)">4</button>
            <button type="button" class="btn" onclick="escribir(5)">5</button>
            <button type="button" class="btn" onclick="escribir(6)">6</button>
            <button type="button" class="btn signo" onclick="escribir('-')">-</button>
            <br>
            <button type="button" class="btn" onclick="escribir(1)">1</button>
            <button type="button" class="btn" onclick="escribir(2)">2</button>
            <button type="button" class="btn" onclick="escribir(3)">3</button>
            <button type="button" class="btn signo" onclick="escribir('+')">+</button>
            <br>
            <button type="button" class="btn cero" onclick="escribir(0)">0</button>
            <button type="button" class="btn" onclick="escribir('.')">.</button>
            <button type="button" class="btn igual" onclick="calcular()">=</button>
          </form>
        </div>

        <div class="CajaBlanca">
          <form class="calculadora-ahorro">
            <label for="meta">Meta de ahorro ($):</label>
            <input type="number" id="meta" placeholder="Ej: 10000">

            <label for="cantidad">Cantidad que puedes ahorrar:</label>
            <input type="number" id="cantidad" placeholder="Ej: 50">

            <label for="frecuencia">Frecuencia del ahorro:</label>
            <select id="frecuencia">
              <option value="diario">Diario</option>
              <option value="semanal">Semanal</option>
              <option value="quincenal">Quincenal</option>
              <option value="mensual">Mensual</option>
            </select>

            <button type="button" onclick="calcularAhorro()">Calcular</button>

            <!-- Resultado dentro del cuadro -->
            <div id="resultado" class="resultado"></div>
          </form>
      </div>
  </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>
    <script src="../js/funciones.js"></script>
  </body>
</html>

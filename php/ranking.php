<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->

<?php 
include("bd.php"); 
include("seguridad.php"); 

$id_usuario = $_SESSION['id_usuario'];

// 1. Obtener puntos actuales del usuario desde usuario_desafio
$sql_puntos = "SELECT COALESCE(SUM(puntos_ganados),0) AS puntos 
               FROM usuario_desafio 
               WHERE id_usuario='$id_usuario'";
$res_puntos = mysqli_query($conn, $sql_puntos);
$row_puntos = mysqli_fetch_assoc($res_puntos);
$puntos = $row_puntos['puntos'];

// 2. Buscar el rango correspondiente según los puntos
$sql_rango = "SELECT id_rango, nombre_rango, puntos_minimos 
              FROM rango 
              WHERE puntos_minimos <= '$puntos' 
              ORDER BY puntos_minimos DESC 
              LIMIT 1";
$res_rango = mysqli_query($conn, $sql_rango);
$rango = mysqli_fetch_assoc($res_rango);

// 3. Actualizar el id_rango en la tabla usuario
$id_rango = $rango['id_rango'];
$nombre_rango = $rango['nombre_rango'];
$sql_update = "UPDATE usuario SET id_rango='$id_rango' WHERE id_usuario='$id_usuario'";
mysqli_query($conn, $sql_update);

// 4. Definir la ruta de la imagen según el nombre del rango
$img = "../img/Rango_" . strtolower($nombre_rango) . ".png";
?>


<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Vision</title>
    <link rel="stylesheet" href="../css/diseño_rankingg.css">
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
      <!-- Caja izquierda: rango actual -->
      <div class="CajaActual">
        <h2>¡Felicidades Eres!</h2>
        <img src="<?php echo $img; ?>" alt="<?php echo $nombre_rango; ?>" class="logo-actual">
        <p class="rango-actual"><?php echo "Rango " . $nombre_rango; ?></p>
        <p class="puntos-actuales"><?php echo "Puntos acumulados: " . $puntos; ?></p>
        <a href="info_rangos.php" class="btn-info">¡Info!</a>
      </div>

      <!-- Caja derecha: lista de rangos -->
      <div class="CajaRangos">
        <h2 class="titulo-ranking">Rangos</h2>

        <div class="rango">
          <img src="../img/Rango_diamante.png" alt="Diamante" class="logo-rango">
          <p>Diamante</p>
          <span>300 pts</span>
        </div>

        <div class="rango">
          <img src="../img/Rango_platino.png" alt="Platino" class="logo-rango">
          <p>Platino</p>
          <span>200 pts</span>
        </div>

        <div class="rango">
          <img src="../img/Rango_oro.png" alt="Oro" class="logo-rango">
          <p>Oro</p>
          <span>120 pts</span>
        </div>

        <div class="rango">
          <img src="../img/Rango_plata.png" alt="Plata" class="logo-rango">
          <p>Plata</p>
          <span>50 pts</span>
        </div>

        <div class="rango">
          <img src="../img/Rango_bronce.png" alt="Bronce" class="logo-rango">
          <p>Bronce</p>
          <span>0 pts</span>
        </div>
      </div>
    </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

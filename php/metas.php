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
    <link rel="stylesheet" href="../css/diseño_metass.css">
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
      <a href="metas.php" class="activo"><span class="icon">🎯</span><span class="text">Metas</span></a>
      <a href="herramientas.php"><span class="icon">🛠️</span><span class="text">Herramientas</span></a>
      <a href="ranking.php"><span class="icon">📊</span><span class="text">Ranking</span></a>
      <a href="desafios.php"><span class="icon">🔥</span><span class="text">Desafíos</span></a>
    </nav>

    <main class="contenido">
      <!-- Cuadro blanco fijo (formulario arriba) -->
      <h2 class="titulo-metas">¡Crea tus metas!</h2>
      <div class="CajaBlanca">
        <form action="guardar_metas.php" method="POST">
          <div class="campo">
            <label for="nombre">Nombre de la meta:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej. Carro nuevo" required>
          </div>

          <div class="campo">
            <label for="meta">Meta a ahorrar:</label>
            <input type="number" id="meta" name="meta" placeholder="$0.00" required>
          </div>

          <div class="campo">
            <label for="ahorrado">Dinero Ahorrado:</label>
            <input type="number" id="ahorrado" name="ahorrado" value="0">
          </div>

          <div class="botones">
            <button type="submit" class="btn1">Guardar</button>
            <button type="reset" class="btn2">Cancelar</button>
          </div>
        </form>
      </div>

      <!-- Segundo cuadro blanco (meta del usuario actual) -->
      <?php
        $id_usuario = $_SESSION['id_usuario']; // 🔹 usuario logueado
        $query = "SELECT * FROM meta WHERE id_usuario = $id_usuario ORDER BY id_meta DESC LIMIT 1";
        $result = mysqli_query($conn, $query);

        if($row = mysqli_fetch_assoc($result)) { ?>
          <div class="CajaBlanca">
            <div class="campo2">
              <label>Nombre de la meta:</label>
              <input type="text" value="<?php echo $row['nombre_meta']; ?>">
            </div>

            <div class="campo2">
              <label>Meta a ahorrar:</label>
              <input type="number" value="<?php echo $row['monto_objetivo']; ?>">
            </div>

            <div class="campo2">
              <label>Dinero Ahorrado:</label>
              <input type="number" value="<?php echo $row['monto_actual']; ?>">
            </div>

            <div class="botones">
              <a href="editar_meta.php?id=<?php echo $row['id_meta']; ?>" class="btn1">Editar</a>
              <a href="eliminar_metas.php?id=<?php echo $row['id_meta']; ?>" class="btn2">Eliminar</a>
            </div>
          </div>
      <?php } ?>
    </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

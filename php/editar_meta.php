<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->


<?php include("bd.php");

$nombre = '';
$monto_objetivo = '';
$monto_actual = '';

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "SELECT * FROM Meta WHERE id_meta=$id";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $nombre = $row['nombre_meta'];
    $monto_objetivo = $row['monto_objetivo'];
    $monto_actual = $row['monto_actual'];
  }
}

if (isset($_POST['update'])) {
  $id = $_GET['id'];
  $nombre = $_POST['nombre_meta'];
  $monto_objetivo = $_POST['monto_objetivo'];
  $monto_actual = $_POST['monto_actual'];

  $query = "UPDATE Meta 
            SET nombre_meta='$nombre', monto_objetivo='$monto_objetivo', monto_actual='$monto_actual' 
            WHERE id_meta=$id";
  mysqli_query($conn, $query);

  header("Location: metas.php");
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Vision</title>
    <link rel="stylesheet" href="../css/editar_meta_diseño.css">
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


    <h1 class="titulo-editar">Editar Meta</h1>
    <div class="form-contenedor">
      <form action="editar_meta.php?id=<?php echo $_GET['id']; ?>" method="POST" class="form-editar">
        <input type="text" name="nombre_meta" value="<?php echo $nombre; ?>" required class="input-editar">
        <input type="number" name="monto_objetivo" value="<?php echo $monto_objetivo; ?>" required class="input-editar">
        <input type="number" name="monto_actual" value="<?php echo $monto_actual; ?>" required class="input-editar">
        <button type="submit" name="update" class="btn-editar">Actualizar</button>
      </form>
    </div>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

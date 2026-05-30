<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->

<?php
session_start();
include("bd.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['usuario'];   // viene del input "usuario"
    $contrasena = $_POST['contrasena'];

    // Buscar usuario en la base
    $sql = $conn->prepare("SELECT id_usuario, contrasena FROM usuario WHERE nombre_usuario = ?");
    $sql->bind_param("s", $nombre);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verificar contraseña
        if (password_verify($contrasena, $row['contrasena'])) {
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nombre_usuario'] = $nombre; // guardar nombre en sesión
            echo "<script>alert('Login exitoso'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location='IniciarSesion.php';</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado'); window.location='IniciarSesion.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Start Vision</title>
    <link rel="stylesheet" href="../css/diseño_iniciarSesion.css">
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
      <div class="InicioSesion">
        <h1>Iniciar Sesión</h1>

        <form method="post">
          <div>
            <label for="usuario">Nombre de usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
          </div>
          
          <div>
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
          </div>
          <button type="submit" class="btn1">Entrar</button>
        </form>

        <p>¿No tienes cuenta? <a href="Registrarse.php">Registrarse</a></p>
      </div>
    </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

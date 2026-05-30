<!--
  Luis Alejandro Rascón López
  Mauricio Alejandro Higuera Flores
  Angel Gabriel Lopez Cota
  Ramón Abel Villegas Moreno
  Proyecto Tercer parcial
-->

<?php include("bd.php"); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $sexo = $_POST['sexo'];
    $contrasena = $_POST['contrasena'];
    $contrasena2 = $_POST['contrasena2'];

    // Validar contraseñas
    if ($contrasena !== $contrasena2) {
        echo "<script>alert('Las contraseñas no coinciden');</script>";
    } else {
        // Encriptar contraseña
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);

        // Insertar usuario con rango inicial = Bronce (id_rango = 1)
        $sql = $conn->prepare("INSERT INTO usuario (nombre_usuario, fecha_nacimiento, sexo, contrasena, id_rango) VALUES (?, ?, ?, ?, 1)");
        $sql->bind_param("ssss", $nombre, $fecha_nacimiento, $sexo, $hash);

        if ($sql->execute()) {
            echo "<script>alert('Registro exitoso. Ahora puedes iniciar sesión'); window.location='IniciarSesion.php';</script>";
        } else {
            echo "<script>alert('Error al registrar: " . $conn->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Start Vision</title>
    <link rel="stylesheet" href="../css/diseño_Registrarse.css">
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
      <div class="Registro">
        <h1>Registrarse</h1>

        <form id="formRegistro" method="post">
          <div>
            <label for="nombre">Nombre de usuario:</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>
          
          <div>
            <label for="fecha_nacimiento">Fecha de nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
          </div>

          <div>
            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo" required>
              <option value="">Seleccione...</option>
              <option value="Masculino">Masculino</option>
              <option value="Femenino">Femenino</option>
              <option value="Prefiero no decir">Prefiero no decir</option>
            </select>
          </div>

          <div>
            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>
          </div>

          <div>
            <label for="contrasena2">Confirmar contraseña:</label>
            <input type="password" id="contrasena2" name="contrasena2" required>
          </div>

          <div class="botones">
            <button type="submit" class="btn1">Registrarse</button>
            <button type="button" class="btn2" onclick="limpiarFormulario()">Cancelar</button>
          </div>
        </form>
      </div>
    </main>

    <footer class="pie">
      <p>StartVision</p>
    </footer>

    <script src="../js/funciones.js"></script>
  </body>
</html>

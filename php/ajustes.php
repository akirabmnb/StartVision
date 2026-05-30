<?php include("bd.php"); ?>
<?php include("seguridad.php"); ?>

<?php
$id = $_SESSION['id_usuario'];

// Obtener puntos y calcular rango actualizado
$sql_puntos = "SELECT COALESCE(SUM(puntos_ganados),0) AS puntos 
               FROM usuario_desafio 
               WHERE id_usuario = '$id'";
$res_puntos = mysqli_query($conn, $sql_puntos);
$row_puntos = mysqli_fetch_assoc($res_puntos);
$puntos = $row_puntos['puntos'];

$sql_rango = "SELECT id_rango, nombre_rango 
              FROM rango 
              WHERE puntos_minimos <= '$puntos' 
              ORDER BY puntos_minimos DESC 
              LIMIT 1";
$res_rango = mysqli_query($conn, $sql_rango);
$rango = mysqli_fetch_assoc($res_rango);
$nombre_rango = $rango['nombre_rango'];

// Actualizar rango en la tabla usuario
mysqli_query($conn, "UPDATE usuario SET id_rango='{$rango['id_rango']}' WHERE id_usuario='$id'");

// Ruta imagen del rango
$img_rango = "../img/Rango_" . strtolower($nombre_rango) . ".png";

// Datos del usuario (ya no traemos contraseña)
$query = "SELECT u.nombre_usuario, u.sexo, u.fecha_nacimiento, r.nombre_rango
          FROM usuario u
          JOIN rango r ON u.id_rango = r.id_rango
          WHERE u.id_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

$fecha = date("d/m/Y", strtotime($usuario['fecha_nacimiento']));
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Start Vision - Perfil</title>
  <link rel="stylesheet" href="../css/diseño_ajuste.css">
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

      <!-- TARJETA VISTA PERFIL -->
      <div class="tarjeta-perfil" id="vista-perfil">
        <!-- Izquierda: foto + nombre -->
        <div class="perfil-izquierda">
          <div class="foto-perfil">
            <img src="<?= $img_rango ?>" alt="<?= $nombre_rango ?>">
          </div>
          <p class="nombre-foto"><?= htmlspecialchars($usuario['nombre_usuario']) ?></p>
        </div>

        <!-- Divisor -->
        <div class="divisor"></div>

        <!-- Derecha: datos -->
        <div class="perfil-datos">
          <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre_usuario']) ?></p>
          <p><strong>Fecha de Nacimiento:</strong> <?= $fecha ?></p>
          <p><strong>Sexo:</strong> <?= $usuario['sexo'] ?></p>
          <p><strong>Rango:</strong> <?= $nombre_rango ?></p>
        </div>
      </div>

  </main>

  <footer class="pie">
    <p>StartVision</p>
  </footer>
  <script src="../js/funciones.js"></script>
</body>
</html>

<?php
include("bd.php");
include("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perdiste el Desafío</title>
  <link rel="stylesheet" href="../css/diseño_puntos_desafios.css">
</head>
<body>
  <div class="CajaGrande">
    <h1>😢 ¡Lo sentimos!</h1>
    <p>No alcanzaste la meta de ahorro en este desafío.</p>
    
    <a href="desafios.php" class="btn">Intentar de nuevo</a>
    <a href="ranking.php" class="btn-secundario">Ver Ranking</a>
  </div>
</body>
</html>

<?php
include("bd.php");
include("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>¡Ganaste el Desafío 8!</title>
  <link rel="stylesheet" href="../css/diseño_puntos_desafios.css">
</head>
<body>
  <div class="CajaGrande">
    <h1>🎉 ¡Felicidades!</h1>
    <p>Completaste el Desafío 8: Decisión financiera y lograste ahorrar más de $600.</p>
    
    <form action="sumar_puntos_desafio8.php" method="post">
      <button type="submit" class="btn">Recibir 60 puntos</button>
    </form>
    
    <a href="ranking.php" class="btn-secundario">Ver Ranking</a>
  </div>
</body>
</html>

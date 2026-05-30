<?php
include("bd.php");
include("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>¡Ganaste el Desafío 1!</title>
  <link rel="stylesheet" href="../css/diseño_puntos_desafios.css">
</head>
<body>
  <div class="CajaGrande">
    <h1>🎉 ¡Felicidades!</h1>
    <p>Completaste el Desafío 1: Gasto semanal inteligente y alcanzaste tu meta de ahorro.</p>
    
    <!-- Botón para sumar puntos -->
    <form action="sumar_puntos_desafio1.php" method="post">
      <button type="submit" class="btn">Recibir 20 puntos</button>
    </form>
    
    <a href="ranking.php" class="btn-secundario">Ver Ranking</a>
  </div>
</body>
</html>

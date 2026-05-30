<?php
include("bd.php");
include("seguridad.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>¡Ganaste el Desafío 7!</title>
  <link rel="stylesheet" href="../css/diseño_puntos_desafios.css">
</head>
<body>
  <div class="CajaGrande">
    <h1>🎉 ¡Felicidades!</h1>
    <p>Completaste el Desafío 7: Reto de ahorro mensual y lograste guardar más de $500.</p>
    
    <!-- Botón para sumar puntos -->
    <form action="sumar_puntos_desafio7.php" method="post">
      <button type="submit" class="btn">Recibir 60 puntos</button>
    </form>
    
    <a href="ranking.php" class="btn-secundario">Ver Ranking</a>
  </div>
</body>
</html>

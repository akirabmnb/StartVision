<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
  <div class="ArribaTxt">StartVision</div>
  <div class="usuario-menu">
    <?php if (isset($_SESSION['nombre_usuario'])): ?>
      <button class="usuario-btn" onclick="toggleMenu()">
        <?php echo $_SESSION['nombre_usuario']; ?> ▼
      </button>
      <div id="menuUsuario" class="menu-usuario">
        <a href="ajustes.php">Ajustes</a>
        <a href="logout.php">Cerrar sesión</a>
      </div>
    <?php else: ?>
      <a href="IniciarSesion.php">Usuario</a>
    <?php endif; ?>
  </div>
</header>

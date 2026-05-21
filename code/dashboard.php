<?php
require_once 'helpers.php'; // carga el archivo auxiliar.
ensure_logged_in();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
  <div class="container">
    <h1>Comunidad de vecinos</h1> 

    <nav class="menu-principal">
      <a href="add_vecino.php" class="boton">➕ Dar de alta</a> <!-- crea nuevo vecino/usuario y lo guarda en la hoja de add_vecino -->
      <a href="list_vecinos.php" class="boton">👥 Ver vecinos</a> <!-- muestra todos los usuarios de la list_vecinos -->
      <a href="change_password.php" class="boton">🔐 Cambiar contraseña</a> <!-- permite cambiar la contraseña ejecutando de change_password-->
      <a href="logout.php" class="boton salir">🚪 Cerrar sesión</a> <!-- cierra sesión con la hoja de logout -->
    </nav>

    <!-- Dependiendo del rol muestra el area que corresponde. -->
    <section>
      <?php if (has_role('administrador')): ?>
        <h2>Área del administrador</h2>
        <p>Puedes gestionar los vecinos, modificar cuotas y administrar la comunidad.</p>

      <?php elseif (has_role('presidente')): ?>
        <h2>Área de presidente/a</h2>
        <p>Puedes modificar cuotas y fechas de última cuota de cualquier vecino.</p>

      <?php else: ?>
        <h2>Área de vecino/a</h2>
        <p>Puedes ver tus datos. Para modificar información contacta con el administrador.</p>
      <?php endif; ?>
    </section>
  </div>
</body>
</html>

<?php
require_once 'helpers.php';
// Formulario de acceso
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Comunidad</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
  <div class="login-container">
    <h1>Comunidad de Vecinos</h1>
    <form action="process_login.php" method="post"> <!-- obliga al navegador de introducir  ambos datos y los datos se encargan de verificar las creedenciales -->
      <label>Usuario (DNI o username):<br><input type="text" name="username" required></label><br>
      <label>Contraseña:<br><input type="password" name="password" required></label><br>
      <button type="submit">Acceder</button> 
    </form>
  </div>
</body>
</html>
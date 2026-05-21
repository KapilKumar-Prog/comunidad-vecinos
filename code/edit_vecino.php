<?php
require_once 'helpers.php'; // carga el archivo auxiliar.
ensure_logged_in();

if (!has_role('administrador')) { echo 'No autorizado'; exit(); } // solo deja continuar al admin, si no, no autorizado
$id = intval($_GET['id'] ?? 0); // obtiene el parámetro del id de la URL y lo conviente en entero
$u = get_vecino_by_id($id);
if (!$u) { echo 'No encontrado'; exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // solo ejecuta cuando el formulario se envía
    
    $d = [
    'nombre' => trim($_POST['nombre']),
    'apellidos' => trim($_POST['apellidos']),
    'dni' => trim($_POST['dni']),
    'telefono' => trim($_POST['telefono']),
    'email' => trim($_POST['email']),
    'fecha_alta' => trim($_POST['fecha_alta']),
    'piso' => trim($_POST['piso']),
    'bloque' => trim($_POST['bloque']),
    'letra' => trim($_POST['letra']),
    'cuotas_pagadas' => intval($_POST['cuotas_pagadas']),
    'fecha_ultima_cuota' => trim($_POST['fecha_ultima_cuota']),
    'nombreUsuario' => trim($_POST['nombreUsuario']),
    'rol' => $u['rol'] ?? 'vecino'
];


    // Validaciones básicas
    if ($d['nombre'] === '' || $d['apellidos'] === '' || $d['dni'] === '') {
        $error = 'Nombre, apellidos y DNI son obligatorios.';
    } else {
        // contraseña si se cambia
    if (!empty($_POST['password'])) {
        $d['passUsuario'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
}   else {
    $d['passUsuario'] = $u['passUsuario'];
}

        update_vecino($id, $d);
        header('Location: list_vecinos.php');
        exit();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar vecino</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="container">
  <h1>Editar vecino</h1>

  <?php if (isset($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?> <!-- error -->

  <form method="post">
    <div class="fila">
      <label>Nombre:</label>
      <input name="nombre" value="<?= htmlspecialchars($u['nombre']) ?>" required>
    </div>

    <div class="fila">
      <label>Apellidos:</label>
      <input name="apellidos" value="<?= htmlspecialchars($u['apellidos']) ?>" required>
    </div>

    <div class="fila">
      <label>DNI:</label>
      <input name="dni" value="<?= htmlspecialchars($u['dni']) ?>" required>
    </div>

    <div class="fila">
      <label>Usuario:</label>
      <input name="nombreUsuario" value="<?= htmlspecialchars($u['nombreUsuario']) ?>" required>
    </div>

    <div class="fila">
      <label>Contraseña (vacío = sin cambiar):</label>
      <input name="password" type="password">
    </div>

    <div class="fila">
      <label>Teléfono:</label>
      <input name="telefono" value="<?= htmlspecialchars($u['telefono']) ?>">
    </div>

    <div class="fila">
      <label>Email:</label>
      <input name="email" value="<?= htmlspecialchars($u['email']) ?>">
    </div>

    <div class="fila">
      <label>Bloque:</label>
      <input name="bloque" value="<?= htmlspecialchars($u['bloque']) ?>" style="width:70px;">
      <label>Piso:</label>
      <input name="piso" value="<?= htmlspecialchars($u['piso']) ?>" style="width:70px;">
      <label>Letra:</label>
      <input name="letra" value="<?= htmlspecialchars($u['letra']) ?>" style="width:70px;">
    </div>

    <div class="fila">
      <label>Fecha alta:</label>
      <input type="date" name="fecha_alta" value="<?= htmlspecialchars($u['fecha_alta']) ?>">
    </div>

    <div class="fila">
      <label>Cuotas pagadas:</label>
      <input type="number" name="cuotas_pagadas" value="<?= htmlspecialchars($u['cuotas_pagadas']) ?>">
    </div>

    <div class="fila">
      <label>Fecha última cuota:</label>
      <input type="date" name="fecha_ultima_cuota" value="<?= htmlspecialchars($u['fecha_ultima_cuota']) ?>">
    </div>

    <input type="submit" value="Guardar">
  </form>

  <p><a href="list_vecinos.php" class="volver">Volver</a></p>
</div>
</body>
</html>

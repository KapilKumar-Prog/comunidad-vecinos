<?php
require_once 'helpers.php'; // carga el archivo auxiliar.
error_reporting(E_ALL); // muestra los errores
ini_set('display_errors', 1);

ensure_logged_in();
if (!has_role('administrador')) { // compueba el rol
    echo 'No autorizado'; // si no es admin muestra no autorizado
    exit(); 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // solicita los datos:
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $dni = trim($_POST['dni']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $fecha_alta = $_POST['fecha_alta'] ?: date('Y-m-d');
    $piso = trim($_POST['piso']);
    $bloque = trim($_POST['bloque']);
    $letra = trim($_POST['letra']);
    $cuotas_pagadas = intval($_POST['cuotas_pagadas'] ?: 0);
    $fecha_ultima_cuota = $_POST['fecha_ultima_cuota'] ?: date('Y-m-d');
    $nombreUsuario = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // contraseña hash
    $rol = 'vecino';

    // Validar duplicados
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vecinos WHERE dni=? OR nombreUsuario=?");
    $stmt->execute([$dni, $nombreUsuario]);

    if ($stmt->fetchColumn() > 0) {
        echo "<p style='color:red'>Ya existe un usuario con ese DNI o nombre de usuario.</p>";
    } else {
        // Crea registro en la BD
        $id = create_vecino([
            'nombre' => $nombre,
            'apellidos' => $apellidos,
            'dni' => $dni,
            'telefono' => $telefono,
            'email' => $email,
            'fecha_alta' => $fecha_alta,
            'piso' => $piso,
            'bloque' => $bloque,
            'letra' => $letra,
            'cuotas_pagadas' => $cuotas_pagadas,
            'fecha_ultima_cuota' => $fecha_ultima_cuota,
            'nombreUsuario' => $nombreUsuario,
            'passUsuario' => $password,
            'rol' => $rol
        ]);

        if ($id) { // devuele ID y mensaje de éxito, si no error
            echo "<p style='color:green'>✅ Vecino creado correctamente con ID $id</p>";
        } else {
            echo "<p style='color:red'>❌ Error: create_vecino() devolvió falso.</p>";
        }
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Alta de vecino</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="container">
  <h1>Alta de vecino</h1>

<form method="post">
  <div class="fila">
    <label>Nombre:</label>
    <input name="nombre" required>
  </div>

  <div class="fila">
    <label>Apellidos:</label>
    <input name="apellidos" required>
  </div>

  <div class="fila">
    <label>DNI:</label>
    <input name="dni" required>
  </div>

  <div class="fila">
    <label>Usuario:</label>
    <input name="username" required>
  </div>

  <div class="fila">
    <label>Contraseña:</label>
    <input type="password" name="password" required>
  </div>

  <div class="fila">
    <label>Teléfono:</label>
    <input name="telefono">
  </div>

  <div class="fila">
    <label>Email:</label>
    <input type="email" name="email">
  </div>

  <div class="fila">
    <label>Bloque:</label>
    <input name="bloque" style="width:70px;">
    <label>Piso:</label>
    <input name="piso" style="width:70px;">
    <label>Letra:</label>
    <input name="letra" style="width:70px;">
  </div>

  <div class="fila">
    <label>Fecha alta:</label>
    <input type="date" name="fecha_alta">
  </div>

  <div class="fila">
    <label>Cuotas pagadas:</label>
    <input type="number" name="cuotas_pagadas" min="0">
  </div>

  <div class="fila">
    <label>Fecha última cuota:</label>
    <input type="date" name="fecha_ultima_cuota">
  </div>

  <input type="submit" value="Crear">
</form>


  <p><a href="dashboard.php">Volver</a></p>
</div>
</body>
</html>

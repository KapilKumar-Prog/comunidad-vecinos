<?php
require_once 'helpers.php'; // importa las funciones
ensure_logged_in();

if (!has_role('presidente')) { echo 'No autorizado'; exit(); }

$id = intval($_GET['id'] ?? 0);
$vecino = get_vecino_by_id($id);
if (!$vecino) { echo 'Vecino no encontrado'; exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cuotas_pagadas = intval($_POST['cuotas_pagadas']);
    $fecha_ultima_cuota = $_POST['fecha_ultima_cuota'];

    update_vecino($id, [
        'nombre' => $vecino['nombre'],
        'apellidos' => $vecino['apellidos'],
        'dni' => $vecino['dni'],
        'telefono' => $vecino['telefono'],
        'email' => $vecino['email'],
        'fecha_alta' => $vecino['fecha_alta'],
        'piso' => $vecino['piso'],
        'bloque' => $vecino['bloque'],
        'letra' => $vecino['letra'],
        'cuotas_pagadas' => $cuotas_pagadas,
        'fecha_ultima_cuota' => $fecha_ultima_cuota,
        'nombreUsuario' => $vecino['nombreUsuario'],
        'passUsuario' => $vecino['passUsuario'],
        'rol' => $vecino['rol']
    ]);

    header('Location: list_vecinos.php');
    exit;
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Modificar cuotas</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="container">
  <h1>Modificar cuotas de <?php echo htmlspecialchars($vecino['nombre']); ?></h1>

  <form method="post">
    <div class="fila">
      <label>Cuotas pagadas:</label>
      <input type="number" name="cuotas_pagadas" min="0" value="<?php echo htmlspecialchars($vecino['cuotas_pagadas']); ?>">
    </div>

    <div class="fila">
      <label>Fecha última cuota:</label>
      <input type="date" name="fecha_ultima_cuota" value="<?php echo htmlspecialchars($vecino['fecha_ultima_cuota']); ?>">
    </div>

    <input type="submit" value="Guardar">
  </form>

  <p><a href="list_vecinos.php" class="volver">Volver</a></p>
</div>
</body>
</html>
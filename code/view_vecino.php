<?php
require_once 'helpers.php';
ensure_logged_in(); // comprueba el inicio de sesión

$id = intval($_GET['id'] ?? 0); // recoge id de get
$u = get_vecino_by_id($id);

if (!$u) {
    echo "Vecino no encontrado. <a href='list_vecinos.php'>Volver</a>"; // si no existe
    exit();
}

if (!has_role('administrador') && !has_role('presidente')) { // comprueba los permisos
    if ($u['nombreUsuario'] !== $_SESSION['user']['nombreUsuario']) {
        echo "No autorizado.";
        exit();
    }
}

$pending = calculate_pending_quotas($u['fecha_ultima_cuota']); // calculo de quota
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ver vecino</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="container">
  <h1>Ficha de <?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></h1>
  <ul>
    <li>DNI: <?= htmlspecialchars($u['dni']) ?></li>
    <li>Teléfono: <?= htmlspecialchars($u['telefono']) ?></li>
    <li>Email: <?= htmlspecialchars($u['email']) ?></li>
    <li>Vivienda: <?= htmlspecialchars($u['bloque'].' / '.$u['piso'].$u['letra']) ?></li>
    <li>Fecha alta: <?= htmlspecialchars($u['fecha_alta']) ?></li>
    <li>Cuotas pagadas: <?= htmlspecialchars($u['cuotas_pagadas']) ?></li>
    <li>Fecha última cuota pagada: <?= htmlspecialchars($u['fecha_ultima_cuota']) ?></li>
    <li>Cuotas pendientes (calculadas): <?= htmlspecialchars($pending) ?></li>
  </ul>
  <p><a href="list_vecinos.php">Volver</a></p>
</div>
</body>
</html>
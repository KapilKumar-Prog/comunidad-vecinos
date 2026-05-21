<?php
require_once 'helpers.php'; // carga las funciones comunes
ensure_logged_in(); // aegura el inicio de la sesión
$data = load_data(); // carga todos los usuarios desde BD
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8"> <!-- estructura del documento y u codificación-->
  <title>Vecinos</title>
  <link rel="stylesheet" href="css/estilo.css"> <!-- carga los estilo -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">   <!-- font Awesome, iconos profesionales -->
</head>
<body>
<div class="container">
  <h1>Vecinos</h1>
  <table class="tabla"> <!-- muestra una tabla -->
    <thead>
      <tr>
        <th>ID</th> <!-- th define la información que mostará -->
        <th>Nombre</th>
        <th>DNI</th>
        <th>Vivienda</th>
        <th>Cuotas pagadas</th>
        <th>Cuotas pendientes</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>

    <?php foreach ($data as $u): // comprueba todos los usuarios en $data
        // muestra según el rol
        if (!has_role('administrador') && !has_role('presidente')) {
            // vecino: muestra sólo su propio registro
            if ($u['nombreUsuario'] !== $_SESSION['user']['nombreUsuario']) continue;
        }
        $pending = calculate_pending_quotas($u['fecha_ultima_cuota']); // calcula la cuotas pdts. con la función
    ?>
      <!-- Muestra cada campo del vecino-->
      <tr>
        <td><?= htmlspecialchars($u['id']) ?></td>
        <td><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></td>
        <td><?= htmlspecialchars($u['dni']) ?></td>
        <td><?= htmlspecialchars($u['bloque'].'-'.$u['piso'].$u['letra']) ?></td>
        <td><?= htmlspecialchars($u['cuotas_pagadas']) ?></td>
        <td><?= htmlspecialchars($pending) ?></td>
        <td class="acciones">
           <a href="view_vecino.php?id=<?= $u['id'] ?>" title="Ver ficha"><i class="fa-solid fa-eye"></i></a>
          <?php if (has_role('administrador')): ?>
            <a href="edit_vecino.php?id=<?= $u['id'] ?>" title="Editar vecino"><i class="fa-solid fa-pen-to-square"></i></a>
            <a href="delete_vecino.php?id=<?= $u['id'] ?>" title="Borrar vecino" onclick="return confirm('¿Seguro que deseas borrar este vecino?');">
              <i class="fa-solid fa-trash"></i></a>
          <?php elseif (has_role('presidente')): ?>
            <a href="presidente_edit_quota.php?id=<?= $u['id'] ?>" title="Modificar cuotas"><i class="fa-solid fa-pen-to-square"></i></a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p><a href="dashboard.php">Volver</a></p> <!-- regresa al inicio -->
</div>
</body>
</html>

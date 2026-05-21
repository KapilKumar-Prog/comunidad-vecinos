<?php
require_once 'helpers.php'; // carga el archivo auxiliar.
ensure_logged_in();

$userId = $_SESSION['user']['id'];  // ahora sí existe
$user = get_vecino_by_id($userId);  // uso de  PDO

if (!$user) {
    echo "Usuario no encontrado.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // solicita contraseña vieja y luego nueva
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // validaciones par cambio de contraseña
    if (!password_verify($old, $user['passUsuario'])) {
        $error = "La contraseña actual no es correcta.";
    } elseif ($new !== $confirm) {
        $error = "Las contraseñas nuevas no coinciden.";
    } elseif (strlen($new) < 4) {
        $error = "La nueva contraseña debe tener al menos 4 caracteres.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        global $pdo;
        $stmt = $pdo->prepare("UPDATE vecinos SET passUsuario = ? WHERE id = ?");
        $stmt->execute([$hash, $userId]);
        $success = "Contraseña actualizada correctamente.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cambiar contraseña</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="container">
  <h1>Cambiar contraseña</h1>
  <?php if (isset($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
  <?php if (isset($success)) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>

  <form method="post">
    <div class="fila">
      <label>Contraseña actual:</label>
      <input type="password" name="old_password" required>
    </div>
    <div class="fila">
      <label>Nueva contraseña:</label>
      <input type="password" name="new_password" required>
    </div>
    <div class="fila">
      <label>Confirmar nueva:</label>
      <input type="password" name="confirm_password" required>
    </div>
    <input type="submit" value="Actualizar">
  </form>

  <p><a href="dashboard.php" class="volver">Volver</a></p>
</div>
</body>
</html>

<?php
require_once 'helpers.php';

$username = trim($_POST['username'] ?? ''); // recoge user y pass.
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') { // si falta o es diferente
    echo "Debes introducir usuario y contraseña. <a href='login.php'>Volver</a>";
    exit;
}

$u = authenticate($username, $password); // lo comprueba

if ($u) {
    $_SESSION['user'] = [
        'id' => $u['id'],
        'nombreUsuario' => $u['nombreUsuario'],
        'rol' => $u['rol']
    ];
    header('Location: dashboard.php'); // correcto redirige a panel
    exit;
} else { // si no muestra el mensaje
    echo "Credenciales incorrectas. <a href='login.php'>Volver</a>";
    exit;
}
?>

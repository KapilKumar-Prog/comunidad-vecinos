<?php
require_once 'helpers.php';
session_destroy(); // cierra la sesión y borra los datos
header('Location: login.php'); // redirige al login
exit(); // finaliza la ejecución
?>
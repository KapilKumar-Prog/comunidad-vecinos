<?php
require_once 'helpers.php'; // carga el archivo auxiliar.
ensure_logged_in();

if (!has_role('administrador')) { echo 'No autorizado'; exit(); } // solo muestra al role del admin
$id = intval($_GET['id'] ?? 0); // obtiene el id y lo convierte a entero.
if ($id <= 0) {
    echo 'ID no válido';
    exit();
}

delete_vecino($id);

header('Location: list_vecinos.php');
exit();
?>
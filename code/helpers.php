<?php
// helpers.php Funciones comunes de la aplicación Comunidad de Vecinos

require_once 'db.php'; // conexión PDO
session_start(); // habilita el uso de sesiones PHP

// FUNCIONES DE CONSULTA A LA BASE DE DATOS

// Devuelve lista completa de vecinos
function load_data() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM vecinos ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Busca un usuario por su nombre de usuario
function find_user($username) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM vecinos WHERE nombreUsuario = ?");
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Devuelve el registro completo de un vecino por ID
function get_vecino_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM vecinos WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC); // false si no existe
}

// FUNCIONES CRUD (Crear, Actualizar, Eliminar)

// Crear un nuevo vecino
function create_vecino($d) {
    global $pdo;
    $sql = "INSERT INTO vecinos 
        (nombre, apellidos, dni, telefono, email, fecha_alta, piso, bloque, letra, 
         cuotas_pagadas, fecha_ultima_cuota, nombreUsuario, passUsuario, rol)
        VALUES 
        (:nombre, :apellidos, :dni, :telefono, :email, :fecha_alta, :piso, :bloque, :letra,
         :cuotas_pagadas, :fecha_ultima_cuota, :nombreUsuario, :passUsuario, :rol)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $d['nombre'],
        ':apellidos' => $d['apellidos'],
        ':dni' => $d['dni'],
        ':telefono' => $d['telefono'],
        ':email' => $d['email'],
        ':fecha_alta' => $d['fecha_alta'],
        ':piso' => $d['piso'],
        ':bloque' => $d['bloque'],
        ':letra' => $d['letra'],
        ':cuotas_pagadas' => intval($d['cuotas_pagadas']),
        ':fecha_ultima_cuota' => $d['fecha_ultima_cuota'],
        ':nombreUsuario' => $d['nombreUsuario'],
        ':passUsuario' => $d['passUsuario'],
        ':rol' => $d['rol']
    ]);
    return $pdo->lastInsertId();
}

// Actualizar un vecino existente
function update_vecino($id, $d) {
    global $pdo;
    $sql = "UPDATE vecinos SET
        nombre = :nombre,
        apellidos = :apellidos,
        dni = :dni,
        telefono = :telefono,
        email = :email,
        fecha_alta = :fecha_alta,
        piso = :piso,
        bloque = :bloque,
        letra = :letra,
        cuotas_pagadas = :cuotas_pagadas,
        fecha_ultima_cuota = :fecha_ultima_cuota,
        nombreUsuario = :nombreUsuario,
        passUsuario = :passUsuario,
        rol = :rol
        WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
        ':nombre' => $d['nombre'],
        ':apellidos' => $d['apellidos'],
        ':dni' => $d['dni'],
        ':telefono' => $d['telefono'],
        ':email' => $d['email'],
        ':fecha_alta' => $d['fecha_alta'],
        ':piso' => $d['piso'],
        ':bloque' => $d['bloque'],
        ':letra' => $d['letra'],
        ':cuotas_pagadas' => intval($d['cuotas_pagadas']),
        ':fecha_ultima_cuota' => $d['fecha_ultima_cuota'],
        ':nombreUsuario' => $d['nombreUsuario'],
        ':passUsuario' => $d['passUsuario'],
        ':rol' => $d['rol']
    ]);
}

// Eliminar un vecino por ID
function delete_vecino($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM vecinos WHERE id = ?");
    $stmt->execute([$id]);
}

// FUNCIONES DE AUTENTICACIÓN Y SESIÓN

// Verifica usuario y contraseña
function authenticate($username, $password) {
    $u = find_user($username);
    if (!$u) return null;
    if (password_verify($password, $u['passUsuario'])) return $u;
    return null;
}

// Verifica si hay sesión activa
function ensure_logged_in() {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit();
    }
}

// Comprueba si el usuario tiene un rol concreto
function has_role($role) {
    return isset($_SESSION['user']['rol']) && $_SESSION['user']['rol'] === $role;
}

// FUNCIONES DE CÁLCULO DE CUOTAS

// Calcula meses pendientes de pago
function calculate_pending_quotas($fecha_ultima_cuota) { 
    if (!$fecha_ultima_cuota) return 0;
    $last = DateTime::createFromFormat('Y-m-d', $fecha_ultima_cuota);
    if (!$last) return 0;

    $now = new DateTime();
    $firstOfMonth = new DateTime($now->format('Y-m-01'));

    if ($last >= $firstOfMonth) return 0;

    $y1 = (int)$last->format('Y');
    $m1 = (int)$last->format('m');
    $y2 = (int)$firstOfMonth->format('Y');
    $m2 = (int)$firstOfMonth->format('m');
    $months = ($y2 - $y1) * 12 + ($m2 - $m1);
    return max(0, $months);
}
?>

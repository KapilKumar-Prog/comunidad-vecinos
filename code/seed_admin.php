<?php
require_once 'helpers.php';
global $pdo;

// Verifica si ya hay datos
$count = $pdo->query("SELECT COUNT(*) FROM vecinos")->fetchColumn();

if ($count > 0) {
    echo "⚠️ Ya existen usuarios en la base de datos. No se insertaron duplicados.";
    exit;
}

try {
    // ADMINISTRADOR
    $admin = [
        'nombre' => 'Admin',
        'apellidos' => 'Principal',
        'dni' => '00000000A',
        'telefono' => '600000000',
        'email' => 'admin@admin.com',
        'fecha_alta' => '2025-01-01',
        'piso' => '0',
        'bloque' => '0',
        'letra' => '0',
        'cuotas_pagadas' => 0,
        'fecha_ultima_cuota' => '2025-01-01',
        'nombreUsuario' => 'admin',
        'passUsuario' => password_hash('admin', PASSWORD_DEFAULT),
        'rol' => 'administrador'
    ];
    create_vecino($admin);

    // PRESIDENTE
    $presidente = [
        'nombre' => 'María',
        'apellidos' => 'Valeria',
        'dni' => '11111111A',
        'telefono' => '611111111',
        'email' => 'maria@valeria.com',
        'fecha_alta' => '2025-06-01',
        'piso' => '1',
        'bloque' => 'A',
        'letra' => 'A',
        'cuotas_pagadas' => 4,
        'fecha_ultima_cuota' => '2025-09-01',
        'nombreUsuario' => 'maria',
        'passUsuario' => password_hash('maria', PASSWORD_DEFAULT),
        'rol' => 'presidente'
    ];
    create_vecino($presidente);

    // VECINO 1
    $vecino1 = [
        'nombre' => 'prueba2',
        'apellidos' => 'prueba2',
        'dni' => '22222222A',
        'telefono' => '622222222',
        'email' => 'prueba2@prueba2.com',
        'fecha_alta' => '2025-07-01',
        'piso' => '2',
        'bloque' => 'A',
        'letra' => 'B',
        'cuotas_pagadas' => 2,
        'fecha_ultima_cuota' => '2025-09-01',
        'nombreUsuario' => 'prueba2',
        'passUsuario' => password_hash('prueba2', PASSWORD_DEFAULT),
        'rol' => 'vecino'
    ];
    create_vecino($vecino1);

    // VECINO 2
    $vecino2 = [
        'nombre' => 'prueba3',
        'apellidos' => 'prueba3',
        'dni' => '33333333A',
        'telefono' => '633333333',
        'email' => 'prueba3@prueba3.com',
        'fecha_alta' => '2025-08-01',
        'piso' => '3',
        'bloque' => 'A',
        'letra' => 'C',
        'cuotas_pagadas' => 1,
        'fecha_ultima_cuota' => '2025-09-01',
        'nombreUsuario' => 'prueba3',
        'passUsuario' => password_hash('prueba3', PASSWORD_DEFAULT),
        'rol' => 'vecino'
    ];
    create_vecino($vecino2);

    echo "✅ Usuarios de prueba creados correctamente.<br>";
    echo "Puedes iniciar sesión con:<br>";
    echo "<ul>
        <li><b>admin / admin</b> → Administrador</li>
        <li><b>maria / maria</b> → Presidente</li>
        <li><b>prueba2 / prueba2</b> → Vecino 1</li>
        <li><b>prueba3 / prueba3</b> → Vecino 2</li>
    </ul>";

} catch (Exception $e) {
    echo "❌ Error al insertar usuarios: " . $e->getMessage();
}
?>

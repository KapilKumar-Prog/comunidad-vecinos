# Comunidad de Vecinos

Aplicacion web en PHP y MySQL para gestionar una comunidad de vecinos. El proyecto permite iniciar sesion con distintos roles, administrar vecinos, consultar fichas y controlar el estado de cuotas de la comunidad.

## Funcionalidades

- Inicio de sesion con usuarios guardados en base de datos.
- Roles de `administrador`, `presidente` y `vecino`.
- Alta, edicion, listado, visualizacion y borrado de vecinos.
- Gestion de cuotas pagadas y fecha de ultima cuota.
- Calculo automatico de cuotas pendientes.
- Cambio de contrasena para usuarios autenticados.
- Interfaz sencilla con HTML, CSS y PHP.

## Tecnologias

- PHP
- MySQL / MariaDB
- PDO para la conexion a base de datos
- HTML5 y CSS3
- Font Awesome para iconos
- XAMPP como entorno local recomendado

## Estructura

```text
comunidad/
├── code/
│   ├── css/estilo.css
│   ├── db.php
│   ├── helpers.php
│   ├── login.php
│   ├── dashboard.php
│   ├── list_vecinos.php
│   └── ...
└── sql/
    └── comunidad.sql
```

## Instalacion local

1. Copia el proyecto dentro de la carpeta `htdocs` de XAMPP.
2. Inicia Apache y MySQL desde el panel de XAMPP.
3. Crea la base de datos importando el archivo `sql/comunidad.sql` desde phpMyAdmin.
4. Revisa la configuracion de conexion en `code/db.php`:

```php
$host = 'localhost';
$db   = 'comunidad';
$user = 'root';
$pass = '';
```

5. Abre la aplicacion en el navegador:

```text
http://localhost/comunidad/code/login.php
```

6. Para crear usuarios de prueba, abre una vez:

```text
http://localhost/comunidad/code/seed_admin.php
```

## Usuarios de prueba

El script `seed_admin.php` crea estos usuarios si la tabla esta vacia:

| Rol | Usuario | Contrasena |
| --- | --- | --- |
| Administrador | `admin` | `admin` |
| Presidente | `maria` | `maria` |
| Vecino | `prueba2` | `prueba2` |
| Vecino | `prueba3` | `prueba3` |

## Roles

- **Administrador:** puede crear, editar, borrar y consultar vecinos.
- **Presidente:** puede consultar vecinos y modificar cuotas.
- **Vecino:** puede consultar su propia ficha y cambiar su contrasena.

## Nota

Este proyecto esta pensado como practica o base de aprendizaje. Antes de usarlo en produccion conviene revisar seguridad, validaciones, gestion de errores y configuracion de credenciales.

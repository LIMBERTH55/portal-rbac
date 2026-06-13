# Portal RBAC - Laboratorio 9 INF560

Aplicacion web desarrollada con Laravel 13 para implementar control de acceso basado en roles (RBAC). Usa Laravel Breeze para autenticacion y `spatie/laravel-permission` para gestionar roles y permisos.

## Objetivo

El proyecto permite autenticar usuarios, administrar un CRUD de notas y controlar el acceso segun roles:

- `admin`
- `docente`
- `estudiante`

## Requisitos

- PHP 8.3 o superior
- Composer 2
- PostgreSQL
- Node.js 20 o superior
- npm

## Instalacion

Instalar dependencias de PHP:

```bash
composer install
```

Instalar dependencias de frontend:

```bash
npm install
```

Copiar el archivo de entorno si no existe:

```bash
copy .env.example .env
```

Generar la clave de la aplicacion:

```bash
php artisan key:generate
```

Configurar PostgreSQL en `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=xxxx
DB_USERNAME=xxxx
DB_PASSWORD=xxxx
```

Ejecutar migraciones y seeders:

```bash
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder
php artisan optimize:clear
```

Compilar assets:

```bash
npm run build
```

Levantar el servidor:

```bash
php artisan serve
```

Abrir:

```text
http://127.0.0.1:8000
```

## Usuarios de prueba

Todos los usuarios sembrados usan la contrasena:

```text
password
```

| Rol | Email | Acceso |
| --- | --- | --- |
| admin | admin@uatf.edu.bo | Gestion total de notas, usuarios y roles |
| docente | huascar@uatf.edu.bo | Puede ver usuarios y todas las notas |
| estudiante | juan@uatf.edu.bo | Puede gestionar solo sus propias notas |

## Rutas principales

| Ruta | Descripcion |
| --- | --- |
| `/login` | Iniciar sesion |
| `/register` | Registrar usuario nuevo |
| `/dashboard` | Panel principal |
| `/notas` | CRUD de notas |
| `/admin/usuarios` | Administracion de roles de usuarios |

## Roles y permisos

### admin

- Ver, crear, editar y eliminar notas.
- Ver todas las notas.
- Ver, crear, editar y eliminar usuarios.
- Gestionar roles.

### docente

- Ver usuarios.
- Ver, crear, editar y eliminar notas.
- Ver todas las notas.

### estudiante

- Ver, crear, editar y eliminar sus propias notas.

Los usuarios nuevos registrados desde `/register` reciben automaticamente el rol `estudiante`.

## Pruebas

El proyecto usa Pest:

```bash
php artisan test --compact
```

Si el entorno local no tiene `pdo_sqlite`, ejecutar las pruebas con PostgreSQL configurado para testing.




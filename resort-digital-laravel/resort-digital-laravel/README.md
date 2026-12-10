# Resort Digital - Control de Accesos con Rutas y Middlewares en Laravel

Proyecto Laravel que implementa la estructura de navegación y control de accesos de un **Resort Digital** mediante enrutamiento y middlewares personalizados.

## Estructura implementada

### Base de datos
- **Migración `users`** (`database/migrations/0001_01_01_000000_create_users_table.php`): incluye `is_admin` (`boolean`, por defecto `false`) y `age` (`integer`).
- **Seeder** (`database/seeders/UserSeeder.php`, invocado desde `DatabaseSeeder.php`): crea 3 usuarios de prueba (contraseña para todos: `password`):
  - **Administrador mayor de edad**: `admin@resort.test` (`is_admin = true`, `age = 35`)
  - **Usuario normal mayor de edad**: `adulto@resort.test` (`is_admin = false`, `age = 25`)
  - **Usuario normal menor de edad**: `menor@resort.test` (`is_admin = false`, `age = 16`)

### Vistas Blade (`resources/views/`)
- **Públicas**: `home.blade.php`, `login.blade.php`, `register.blade.php`
- **Privadas**: `panel-usuario.blade.php`, `casino.blade.php`, `panel-admin.blade.php`
- **Layout común**: `layouts/app.blade.php`

### Middlewares (`app/Http/Middleware/` y `bootstrap/app.php`)
- `CheckAuth` (`check.auth`): redirige a `/login` si el usuario no ha iniciado sesión.
- `CheckAge` (`check.age`): redirige a `/panel` con el mensaje `"Acceso denegado: Debes ser mayor de edad"` si `age < 18`.
- `CheckAdmin` (`check.admin`): devuelve error `403` si `is_admin` es `false`.

### Rutas (`routes/web.php`)
- `/`, `/login`, `/register`: acceso libre.
- `/panel`: protegido únicamente por `check.auth`.
- `/casino`: protegido por `check.auth` y `check.age`.
- `/admin`: protegido por `check.auth` y `check.admin`.

## Cómo ejecutar el proyecto

```bash
# 1. Instalar dependencias (si no está incluida la carpeta vendor)
composer install

# 2. Ejecutar migraciones y poblar usuarios de prueba
php artisan migrate:fresh --seed

# 3. Iniciar el servidor de desarrollo
php artisan serve
```

## Ejecutar pruebas

```bash
php artisan test
```

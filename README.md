# Librería Sempere — Parcial 2 (Portales y Comercio Electrónico)

Web de una librería con dos partes:

- **Sitio**: home, listado y detalle de libros con reseñas, blog de novedades, registro e inicio de sesión.
- **Admin** (`/admin`): ABM de las entradas del blog y listado de usuarios con el detalle de sus compras.

**Alumno:** Juan Ignacio Peralta Bello · **Docente:** Santiago Gallino · **Comisión:** DWN4AP · 2026.

## Requisitos

- PHP >= 8.3 (con `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip`)
- Composer
- MySQL o MariaDB
- Conexión a internet (Tailwind CSS se carga por CDN)

## Instalación

Crear una base de datos llamada `peraltabello_juan` (utf8mb4) y correr:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

El sitio queda en http://localhost:8000. La conexión del `.env.example` usa MySQL en el puerto 3306 con `root` sin contraseña.

## Usuarios de prueba

| Rol | Email | Contraseña | Compras |
|---|---|---|---|
| Administrador | `admin@libreriasempere.test` | `password` | — |
| Cliente | `lucia@correo.test` | `password` | 2 |
| Cliente | `martin@correo.test` | `password` | 1 |
| Cliente | `sofia@correo.test` | `password` | 0 |

## Base de datos

- `users`, con rol `admin` o `cliente`
- `publishers` y `books` (1:N)
- `posts`, `categories` y `category_post` (N:N)
- `reviews`: reseñas de los usuarios sobre los libros
- `orders` y `order_items`: compras de los usuarios, cargadas desde los seeders

## Tests

```bash
php artisan test
```

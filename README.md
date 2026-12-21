# Librería Sempere — Final (Portales y Comercio Electrónico)

Web de una librería con dos partes:

- **Sitio**: home, listado y detalle de libros con reseñas, blog de novedades, registro e inicio de sesión, perfil con historial de compras, carrito y pago con Mercado Pago (sandbox).
- **Admin** (`/admin`): dashboard con estadísticas de ventas, ABM de las entradas del blog y listado de usuarios con el detalle de sus compras.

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

| Rol | Email | Contraseña | Datos |
|---|---|---|---|
| Administrador | `admin@libreriasempere.test` | `password` | — |
| Cliente | `lucia@correo.test` | `password` | 3 compras (una pendiente) y carrito con 2 libros |
| Cliente | `martin@correo.test` | `password` | 3 compras y carrito con 1 libro |
| Cliente | `sofia@correo.test` | `password` | Sin compras |

## Pagos con Mercado Pago (sandbox)

1. Creá una aplicación de Checkout Pro en https://www.mercadopago.com.ar/developers/panel/app
2. Copiá el Access Token de las **credenciales de prueba** en `.env`, tal como aparece en el panel (empieza con `APP_USR-` o con `TEST-`):

       MERCADOPAGO_ACCESS_TOKEN=
       MERCADOPAGO_SANDBOX=false

3. Creá un usuario de prueba **comprador** y usalo para pagar (en una ventana de incógnito).
4. Tarjeta: Mastercard `5031 7557 3453 0604`, CVV `123`, vencimiento `11/30`, DNI `12345678`.
   Titular `APRO` → aprobado · `OTHE` → rechazado · `CONT` → pendiente.
5. Después de pagar, volvé al sitio y entrá a **Mis compras**: la compra se actualiza consultando el pago a Mercado Pago. El botón "Volver al sitio" solo aparece si `APP_URL` es `https`, así que en `localhost` hay que volver a mano.

## Base de datos

- `users`, con rol `admin` o `cliente`
- `publishers` y `books` (1:N)
- `posts`, `categories` y `category_post` (N:N)
- `reviews`: reseñas de los usuarios sobre los libros
- `orders` y `order_items`: compras de los usuarios, con el estado y los datos del pago
- `cart_items`: carrito de cada usuario (N:N entre `users` y `books`, con cantidad)

## Tests

```bash
php artisan test
```

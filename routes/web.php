<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])
    ->name('index');

Route::get('/libros', [\App\Http\Controllers\BooksController::class, 'index'])
    ->name('books.index');
Route::get('/libros/{id}', [\App\Http\Controllers\BooksController::class, 'show'])
    ->whereNumber('id')
    ->name('books.show');

Route::get('/blog', [\App\Http\Controllers\PostsController::class, 'index'])
    ->name('posts.index');
Route::get('/blog/{id}', [\App\Http\Controllers\PostsController::class, 'show'])
    ->whereNumber('id')
    ->name('posts.show');

Route::middleware('guest')->group(function () {
    Route::get('/iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'showForm'])
        ->name('auth.login.form');
    Route::post('/iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'processForm'])
        ->name('auth.login.process');

    Route::get('/registrarse', [\App\Http\Controllers\RegisterController::class, 'showForm'])
        ->name('auth.register.form');
    Route::post('/registrarse', [\App\Http\Controllers\RegisterController::class, 'processForm'])
        ->name('auth.register.process');
});
Route::post('/cerrar-sesion', [\App\Http\Controllers\AuthController::class, 'processLogout'])
    ->name('auth.logout.process');

Route::post('/libros/{id}/resenar', [\App\Http\Controllers\ReviewController::class, 'store'])
    ->whereNumber('id')
    ->middleware('auth')
    ->name('reviews.store');

Route::middleware('auth')->group(function () {
    Route::get('/perfil', [\App\Http\Controllers\ProfileController::class, 'show'])
        ->name('profile.show');
    Route::get('/perfil/editar', [\App\Http\Controllers\ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::post('/perfil/editar', [\App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');
    Route::post('/perfil/contrasena', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::get('/perfil/compras', [\App\Http\Controllers\OrdersController::class, 'index'])
        ->name('orders.index');
    Route::get('/perfil/compras/{id}', [\App\Http\Controllers\OrdersController::class, 'show'])
        ->whereNumber('id')
        ->name('orders.show');

    Route::get('/carrito', [\App\Http\Controllers\CartController::class, 'index'])
        ->name('cart.index');
    Route::post('/carrito/agregar/{id}', [\App\Http\Controllers\CartController::class, 'store'])
        ->whereNumber('id')
        ->name('cart.store');
    Route::post('/carrito/{id}/actualizar', [\App\Http\Controllers\CartController::class, 'update'])
        ->whereNumber('id')
        ->name('cart.update');
    Route::post('/carrito/{id}/quitar', [\App\Http\Controllers\CartController::class, 'destroy'])
        ->whereNumber('id')
        ->name('cart.destroy');
    Route::post('/carrito/vaciar', [\App\Http\Controllers\CartController::class, 'clear'])
        ->name('cart.clear');

    Route::post('/compra', [\App\Http\Controllers\CheckoutController::class, 'store'])
        ->name('checkout.store');
    Route::post('/compra/{id}/pagar', [\App\Http\Controllers\CheckoutController::class, 'pay'])
        ->whereNumber('id')
        ->name('checkout.pay');
    Route::get('/compra/{result}', [\App\Http\Controllers\CheckoutController::class, 'result'])
        ->whereIn('result', ['exito', 'pendiente', 'error'])
        ->name('checkout.result');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\HomeController::class, 'index'])
        ->name('home');

    Route::get('/posts', [\App\Http\Controllers\Admin\PostsController::class, 'index'])
        ->name('posts.index');

    Route::get('/posts/crear', [\App\Http\Controllers\Admin\PostsController::class, 'create'])
        ->name('posts.create');
    Route::post('/posts', [\App\Http\Controllers\Admin\PostsController::class, 'store'])
        ->name('posts.store');

    Route::get('/posts/{id}/editar', [\App\Http\Controllers\Admin\PostsController::class, 'edit'])
        ->whereNumber('id')
        ->name('posts.edit');
    Route::post('/posts/{id}', [\App\Http\Controllers\Admin\PostsController::class, 'update'])
        ->whereNumber('id')
        ->name('posts.update');

    Route::get('/posts/{id}/eliminar', [\App\Http\Controllers\Admin\PostsController::class, 'delete'])
        ->whereNumber('id')
        ->name('posts.delete');
    Route::post('/posts/{id}/eliminar', [\App\Http\Controllers\Admin\PostsController::class, 'destroy'])
        ->whereNumber('id')
        ->name('posts.destroy');

    Route::get('/usuarios', [\App\Http\Controllers\Admin\UsersController::class, 'index'])
        ->name('users.index');
    Route::get('/usuarios/{id}', [\App\Http\Controllers\Admin\UsersController::class, 'show'])
        ->whereNumber('id')
        ->name('users.show');
});

<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\PostulanteController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UsuarioController;


/*
|--------------------------------------------------------------------------
| RUTAS PUBLICAS (CLIENTE)
|--------------------------------------------------------------------------
| Estas rutas no requieren login
*/

Route::get('/', [PublicController::class, 'home'])->name('public.home');

Route::get('/catalogo', [PublicController::class, 'catalogo'])
    ->name('public.catalogo');

Route::get('/producto/{producto}', [PublicController::class, 'show'])
    ->name('public.producto.show');

Route::get('/sucursales-publico', [PublicController::class, 'sucursales'])
    ->name('public.sucursales');


/*
|--------------------------------------------------------------------------
| FORMULARIO PUBLICO POSTULANTES
|--------------------------------------------------------------------------
*/

Route::get('postulantes/create', [PostulanteController::class, 'create'])
    ->name('postulantes.create');

Route::post('postulantes', [PostulanteController::class, 'store'])
    ->name('postulantes.store');


/*
|--------------------------------------------------------------------------
| RUTAS ADMINISTRATIVAS (REQUIEREN LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categorias', CategoriaController::class);

    Route::resource('productos', ProductoController::class);

    Route::resource('sucursales', SucursalController::class);

    /*
    |--------------------------------------------------------------------------
    | POSTULANTES (ADMIN)
    |--------------------------------------------------------------------------
    */

    Route::get('/postulantes', [PostulanteController::class, 'index'])
        ->name('postulantes.index');

    /*
    |--------------------------------------------------------------------------
    | RUTAS DE USUARIOS
    |--------------------------------------------------------------------------
    */

    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');

    Route::get('/usuarios/{user}/password', [UsuarioController::class, 'editPassword'])
        ->name('usuarios.password.edit');

    Route::post('/usuarios/{user}/password', [UsuarioController::class, 'updatePassword'])
        ->name('usuarios.password.update');

});


/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACION (BREEZE)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
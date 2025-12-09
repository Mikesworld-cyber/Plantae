<?php

use App\Http\Controllers\ApiClienteController;
use App\Http\Controllers\ApiDataController;
use App\Http\Controllers\ApiDatapaquetes;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/dashboard/resumen', [ApiClienteController::class, 'index'])->name('dashboard');

Route::get('/', [ApiDataController::class, 'index'])->name('index');
Route::get('/productos', [ApiDatapaquetes::class, 'catalogo'])->name('catalogo');

// En routes/web.php

// 1. Ruta para mostrar el formulario de login
Route::get('/login', function () {
    return view('login'); // 'auth.login' es el nombre de tu archivo blade de login
})->name('login'); // Le damos un nombre para referenciarla fácilmente

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/dashboard/{request}', [ApiClienteController::class, 'getTablaData'])->name('contratos.index');






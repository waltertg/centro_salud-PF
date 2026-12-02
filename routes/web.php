<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\NacimientoController;
use App\Http\Controllers\DefuncionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\PobladorController;
use App\Http\Controllers\FamiliaController;
Route::redirect('/', '/inicio');

Route::get('/inicio', function () {
    return view('welcome');
})->name('inicio');

/* ------------ RUTA DE POBLADORES -------------*/

//pantalla principal
Route::get('/pobladores', function () {return view('pobladores.dashboard');
})->name('pobladores.dashboard');

// Formulario para registrar
Route::get('/pobladores/create', [PobladorController::class, 'create'])
    ->name('pobladores.create');

// Guardar poblador
Route::post('/pobladores', [PobladorController::class, 'store'])
    ->name('pobladores.store');

// Personas registradas
Route::get('/pobladores/index', [PobladorController::class, 'index'])
    ->name('pobladores.index');


//ver informacion de un poblador
Route::get('/pobladores/{id}', [PobladorController::class, 'show'])
    ->name('pobladores.show');

//editar poblador
Route::get('/pobladores/{id}/edit', [PobladorController::class, 'edit'])
    ->name('pobladores.edit');

//actualizar poblador
Route::put('/pobladores/{id}', [PobladorController::class, 'update'])
    ->name('pobladores.update');



/* ------------ RUTA DE FAMILIA ------------ */

// Administrar familias y mostrar el totoal de familias por comunidad
Route::get('/familias', [FamiliaController::class, 'index'])
    ->name('familias.index');

// Crear familia
Route::get('/familias/create', function () {return view('familias.create');
})->name('familias.create');

// Ver familia
Route::get('/familias/{id}', function ($id) {return view('familias.show');
})->name('familias.show');

// Editar familia
Route::get('/familias/{id}/edit', function ($id) {return view('familias.edit');
})->name('familias.edit');


/* ------------ RUTA DE NACIMIENTOS -------------*/
Route::get('/nacimientos/{id}/edit', [NacimientoController::class, 'edit'])->name('nacimientos.edit');
Route::put('/nacimientos/{id}', [NacimientoController::class, 'update'])->name('nacimientos.update');
Route::get('/nacimientos/create', [NacimientoController::class, 'create'])->name('nacimientos.create');
Route::get('/nacimientos', [NacimientoController::class, 'index'])->name('nacimientos.index');
Route::post('/nacimientos', [NacimientoController::class, 'store'])->name('nacimientos.store');
Route::delete('/nacimientos/{id}', [NacimientoController::class, 'destroy'])->name('nacimientos.destroy');

/* ------------ RUTA DE DEFUNCIONES -------------*/
Route::get('/defunciones', function () {
    return view('defunciones.index');
})->name('defunciones');

/* ------------ RUTA DE REPORTES -------------*/
Route::get('/reportes', function () {
    return view('reportes.index');
})->name('reportes');

/* ------------ RUTA DE USUARIOS -------------*/
Route::get('/usuarios', function () {
    return view('usuarios.index');
})->name('usuarios');

/* ------------ RUTA DE CONFIGURACION -------------*/
Route::get('/configuracion', function () {
    return view('configuracion.index');
})->name('configuracion');


<?php

use App\Http\Controllers\Admin\CarreraController;
use App\Http\Controllers\Admin\CursanteController;
use App\Http\Controllers\Admin\DepartamentoController;
use App\Http\Controllers\Admin\GradoController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PersonaController;
use App\Http\Controllers\Admin\OficinaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TarjetasEstadoController;
use App\Http\Controllers\Admin\TipoPersonaController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Cursante;
use App\Models\Persona;
use Illuminate\Support\Facades\Route;

 Route::middleware(['can:admin.home'])->group(function () {

    //Route::resource('departamentos', DepartamentoController::class);
    Route::resource('departamentos', DepartamentoController::class)->except(['edit']);
    //Route::get('departamentos/{departamento}/edit', DepartamentoController::class)->name('departamentos.edit');
    //Route::get('admin.departamentos.edit/{id}', [DepartamentoController::class, 'edit'])->name('departamentos.edit');
    Route::get('departamentos/edit/{id}',  [DepartamentoController::class, 'edit'])->name('departamentos.edit');
    Route::resource('tarjetasEstados', TarjetasEstadoController::class);
    Route::resource('grados', GradoController::class);
    Route::resource('tipoPersonas', TipoPersonaController::class);
    Route::resource('usuarios', UserController::class);
    Route::resource('personas', PersonaController::class);
    Route::resource('oficinas', OficinaController::class);
    Route::resource('carreras', CarreraController::class);
    Route::resource('cursantes', CursanteController::class);
    Route::get('ordenar', [PersonaController::class, 'ordenar'])->name('ordenar');
    Route::post('/personas/get-personas', [PersonaController::class, 'getPersonasByGrado'])->name('personas.getPersonasByGrado');
    Route::post('/personas/swap-antiguedad', [PersonaController::class, 'swapAntiguedad'])->name('personas.swapAntiguedad');

    Route::post('/cambiar-bedel/{id}/', [CursanteController::class, 'cambiarBedel'])->name('cambiar-bedel');


 });




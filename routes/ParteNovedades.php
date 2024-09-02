<?php

use App\Http\Controllers\Admin\DepartamentoController;
use App\Http\Controllers\Admin\GradoController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TarjetasEstadoController;
use App\Http\Controllers\Admin\TipoPersonaController;
use App\Http\Controllers\ParteNovedadesController;
use App\Http\Controllers\SolicitudTarjetaController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebcamController;
use App\Models\tarjetasIngreso\SolicitudTarjeta;



/* Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */
Route::middleware(['can:novedades.ver'])->group(function () {
Route::resource('parte-novedades', ParteNovedadesController::class);
//
Route::get('confeccionarPDF/{fecha}', [ParteNovedadesController::class, 'confeccionarPDF'])->name('parteNovedades.confeccionarPDF');
Route::get('confeccionarPDFCursantes', [ParteNovedadesController::class, 'confeccionarPDFCursantes'])->name('parteNovedades.confeccionarPDFCursantes');
Route::get('confeccionarPDFParcial/{fecha}', [ParteNovedadesController::class, 'confeccionarPDFParcial'])->name('parteNovedades.confeccionarPDFParcial');


//Route::prefix('parte-novedades')->group(function () {
    Route::get('confeccionarParte/', [ParteNovedadesController::class, 'confeccionarParte'])->name('parte-novedades.confeccionarParte');
    //Route::get('show/{id}', [SolicitudTarjetaController::class, 'show'])->name('parteNovedades.show');
    Route::get('confeccionarParteCursantes/', [ParteNovedadesController::class, 'confeccionarParteCursante'])->name('parte-novedades-cursantes.confeccionarParte');


    Route::get('show/{id}/{persona_id}', [ParteNovedadesController::class, 'show'])->name('parteNovedades.show');
    Route::get('showCursante/{id}/{persona_id}', [ParteNovedadesController::class, 'showCursante'])->name('parteNovedades.showCursante');

    // Route::get('parte.update/{id}', [ParteNovedadesController::class,'modificarCausa'])->name('parteNovedades.update');
    Route::put('parteNovedades/{id}', [ParteNovedadesController::class, 'modificarCausa'])->name('parteNovedades.update');
    Route::put('parteNovedadesCursante/{id}', [ParteNovedadesController::class, 'modificarCausaCursante'])->name('parteNovedadesCursante.update');

    Route::post('/parte-novedades/update-estado/{id}', [ParteNovedadesController::class, 'updateEstado'])->name('parte-novedades.update-estado');
    Route::post('/parte-novedades-cursantes/update-estado/{id}', [ParteNovedadesController::class, 'updateEstadoCursante'])->name('parte-novedades-cursantes.update-estado');

    // routes/web.php
    Route::post('/cambiar-presente/{id}', [ParteNovedadesController::class, 'cambiarPresente'])->name('cambiar-presente');
    Route::post('/cambiar-presente-cursante/{id}', [ParteNovedadesController::class, 'cambiarPresenteCursante'])->name('cambiar-presente-cursante');
    Route::get('parte-novedades-cursantes', [ParteNovedadesController::class, 'indexCursante'])->name('parte-novedades-cursantes.index');
    Route::get('descargar-certificado/{id}',[ParteNovedadesController::class, 'descargarCertificado'])->name('descargar.certificado');

});



<?php

use App\Http\Controllers\Admin\DepartamentoController;
use App\Http\Controllers\Admin\GradoController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TarjetasEstadoController;
use App\Http\Controllers\Admin\TipoPersonaController;
use App\Http\Controllers\SolicitudTarjetaController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebcamController;
use App\Models\tarjetasIngreso\SolicitudTarjeta;



/* Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('solicitudTarjeta', SolicitudTarjetaController::class);
    Route::get('buscar-persona-dni', [SolicitudTarjetaController::class, 'buscarPersonaPorDni'])->name('buscar.persona.dni');
    Route::get('tarjeta.impresion', [SolicitudTarjetaController::class, 'impresion'])->name('tarjeta.impresion');
    Route::post('tarjeta/imprimir', [SolicitudTarjetaController::class, 'imprimir'])->name('tarjeta.imprimir');
  /*   Route::get('tarjeta.elevar/{id}', [SolicitudTarjetaController::class,'elevar'])->name('tarjeta.elevar'); */
    Route::post('tarjeta.elevar/{id}', [SolicitudTarjetaController::class,'elevar'])->name('tarjeta.elevar');
    Route::get('tarjeta.elevar/{id}', [SolicitudTarjetaController::class,'elevar'])->name('tarjeta.elevar');
    Route::get('tarjeta.confirmar/{id}', [SolicitudTarjetaController::class,'confirmar'])->name('tarjeta.confirmar');

    /*   Route::get('tarjeta.confirmar/{id}', [SolicitudTarjetaController::class,'confirmar'])->name('tarjeta.confirmar');
    Route::get('tarjeta.rechazar/{id}', [SolicitudTarjetaController::class,'rechazar'])->name('tarjeta.rechazar');
   */
  Route::get('tarjeta.rechazar/{id}', [SolicitudTarjetaController::class,'rechazar'])->name('tarjeta.rechazar');

    Route::post('tarjeta/procesar/{id}', [SolicitudTarjetaController::class, 'procesar'])->name('tarjeta.procesar');


    Route::get('tarjeta.confirmar-impresion/{id}', [SolicitudTarjetaController::class,'confirmarImpresion'])->name('tarjeta.confirmar-impresion');
    Route::post('tarjeta.confirmar-impresion', [SolicitudTarjetaController::class,'confirmarImpresion'])->name('tarjeta.confirmar-impresion');
    Route::get('tarjeta.entregar/{id}', [SolicitudTarjetaController::class,'entregar'])->name('tarjeta.entregar');
    Route::get('tarjeta.recibir/{id}', [SolicitudTarjetaController::class,'recibir'])->name('tarjeta.recibir');
    Route::any('tarjeta.firmar/{id}', [SolicitudTarjetaController::class,'firmar'])->name('tarjeta.firmar');

    Route::any('tarjeta.finalizar/{id}', [SolicitudTarjetaController::class,'finalizar'])->name('tarjeta.finalizar');
    Route::get('/solicitud-tarjeta/show', [SolicitudTarjetaController::class, 'show'])->name('solicitud-tarjeta.show');
    Route::get('showHistorial/{id}', [SolicitudTarjetaController::class, 'showHistorial'])->name('solicitudTarjeta.showHistorial');
    Route::get('descargar-foto/{dni}',[SolicitudTarjetaController::class, 'descargarFoto'])->name('descargar.foto');
    Route::get('descargar-recibo/{dni}/{extension}',[SolicitudTarjetaController::class, 'descargarRecibo'])->name('descargar.recibo');


    Route::resource('tickets', TicketController::class);

});



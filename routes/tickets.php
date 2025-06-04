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
use App\Models\Ticket;



/* Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard'); */

Route::middleware(['auth', 'verified'])->group(function () {
//    Route::resource('solicitudTarjeta', SolicitudTarjetaController::class);
  //  Route::get('tarjeta.impresion', [SolicitudTarjetaController::class, 'impresion'])->name('tarjeta.impresion');
    //Route::post('tarjeta/imprimir', [SolicitudTarjetaController::class, 'imprimir'])->name('tarjeta.imprimir');
//    Route::get('tarjeta.elevar/{id}', [SolicitudTarjetaController::class,'elevar'])->name('tarjeta.elevar');
    //Route::get('tarjeta.confirmar/{id}', [SolicitudTarjetaController::class,'confirmar'])->name('tarjeta.confirmar');
    //Route::get('tarjeta.rechazar/{id}', [SolicitudTarjetaController::class,'rechazar'])->name('tarjeta.rechazar');
   // Route::get('tarjeta.confirmar-impresion/{id}', [SolicitudTarjetaController::class,'confirmarImpresion'])->name('tarjeta.confirmar-impresion');
    //Route::post('tarjeta.confirmar-impresion', [SolicitudTarjetaController::class,'confirmarImpresion'])->name('tarjeta.confirmar-impresion');
    //Route::get('tarjeta.entregar/{id}', [SolicitudTarjetaController::class,'entregar'])->name('tarjeta.entregar');
    //Route::get('tarjeta.recibir/{id}', [SolicitudTarjetaController::class,'recibir'])->name('tarjeta.recibir');
    //Route::any('tarjeta.firmar/{id}', [SolicitudTarjetaController::class,'firmar'])->name('tarjeta.firmar');

    //Route::any('tarjeta.finalizar/{id}', [SolicitudTarjetaController::class,'finalizar'])->name('tarjeta.finalizar');
    //Route::get('/solicitud-tarjeta/show', [SolicitudTarjetaController::class, 'show'])->name('solicitud-tarjeta.show');
    //Route::get('showHistorial/{id}', [SolicitudTarjetaController::class, 'showHistorial'])->name('solicitudTarjeta.showHistorial');
    //Route::get('descargar-foto/{dni}',[SolicitudTarjetaController::class, 'descargarFoto'])->name('descargar.foto');
    //Route::get('descargar-recibo/{dni}',[SolicitudTarjetaController::class, 'descargarRecibo'])->name('descargar.recibo');
   // Route::prefix('tickets')->middleware(['auth'])->group(function () {
        Route::get('/tickets/{id}/historial', [TicketController::class, 'showHistorial'])->name('tickets.showHistorial');

        Route::get('tickets/', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('tickets/store', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
        Route::post('tickets/{ticket}/comentario', [TicketController::class, 'agregarComentario'])->name('tickets.comentario');
        Route::post('tickets/{ticket}/cerrar', [TicketController::class, 'cerrar'])->name('tickets.cerrar');
        Route::post('/tickets/{id}/estado', [TicketController::class, 'cambiarEstado'])->name('tickets.cambiarEstado');
        Route::post('/tickets/{id}/cambiar-estado', [TicketController::class, 'cambiarEstadoAjax'])->name('tickets.cambiarEstadoAjax');
       // Route::get('/tickets/showHistorial/{id}', [TicketController::class, 'showHistorial'])->name('tickets.showHistorial');
        //  Route::post('/tickets/{ticket}/cambiar-estado', [TicketController::class, 'cambiarEstado'])->name('tickets.cambiar-estado');


   // });
});



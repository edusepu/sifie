<?php

use App\Http\Controllers\Admin\DepartamentoController;
use App\Http\Controllers\Admin\GradoController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TarjetasEstadoController;
use App\Http\Controllers\Admin\TipoPersonaController;
use App\Http\Controllers\SolicitudTarjetaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebcamController;

Route::get('', [HomeController::class, 'index'])->name('index');


Route::resource('solicitudTarjeta', SolicitudTarjetaController::class);





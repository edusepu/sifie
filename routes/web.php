<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PersonaController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuiaTelefonicaController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Session;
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

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/tickets.php';
Route::get('/get-email/{id}', [PersonaController::class, 'getEmail']);

Route::resource('guiatelefonica', GuiaTelefonicaController::class);
// routes/web.php
Route::get('/solicitar-email', [EmailController::class, 'showForm'])->name('solicitar.email');
Route::post('/guardar-email', [EmailController::class, 'store'])->name('guardar.email');
Route::get('/sifiex', function () {
    $sifiePath = base_path('public/efectos/efectos/index.php');
    $user = auth()->user();
//return ("dfdsf");
    // Guarda el usuario en la sesión?
    if($user){
        Session::put('usuario', 'admin');
        Session::put('usuario', $user->username);
    }else{
        return redirect('sifie/login');
    }

//dd(session('usuario'));
    // Verifica si el archivo index.php en la carpeta sifie existe
    if (file_exists($sifiePath)) {
        // Redirige al proyecto en PHP puro
//return("CHAU");
  return redirect('efectos/bd/loginLDAP.php?usuario='.session('usuario').'');
    } else {
        // Manejar la situación en la que el archivo no existe
        return response('El archivo index.php no existe en la carpeta sifie.', 404);
    }
})->name('sifie.index');

Route::get('/guardiax', function () {
    $sifiePath = base_path('public/guardia/index.php');
    $user = auth()->user();
//return ("dfdsf");
    // Guarda el usuario en la sesión?
    if($user){
    Session::put('usuario', $user->username);
    }else{
        return redirect('sifie/login');
    }

//dd(session('usuario'));
    // Verifica si el archivo index.php en la carpeta sifie existe
    if (file_exists($sifiePath)) {
        // Redirige al proyecto en PHP puro
//return("CHAU");
  return redirect('guardia/bd/loginLDAP.php?usuario='.session('usuario').'');
    } else {
        // Manejar la situación en la que el archivo no existe
        return response('El archivo index.php no existe en la carpeta sifie.', 404);
    }
})->name('sifie.guardia');

require __DIR__.'/ParteNovedades.php';

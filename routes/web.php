<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PersonaController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuiaTelefonicaController;
use App\Http\Controllers\SalidaGuarnicionController;
use App\Http\Controllers\TicketController;
use App\Models\Cursante;
use App\Models\Persona;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\TicketComentarioController;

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
// Redirigir a Google
Route::get('/sifie/login/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/sifie/login/callback', function () {
   // $googleUser = Socialite::driver('google')->user();
    $googleUser = Socialite::driver('google')->stateless()->user();

    $idPersona = Persona::where('email', $googleUser->getEmail())->first()->id ?? null;
    $user = User::firstOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'username' => $googleUser->getEmail(),
        'password' => bcrypt(str()->random(16)),
        'id_persona' => $idPersona,
    ]);

    // Verificar si el rol "usuario" existe, si no, crearlo
    if (!Role::where('name', 'usuario')->exists()) {
        Role::create(['name' => 'usuario']);
    }
    if(!Role::where('name', 'cursante')->exists()) {
        Role::create(['name' => 'cursante']);
    }

    // Asignar el rol si el usuario no lo tiene
    if (!$user->hasRole('usuario')) {
        $user->assignRole('usuario');
    }
    $cursante = Cursante::where('persona_id', $user->id_persona)->first();
    if($cursante){
        if (!$user->hasRole('cursante')) {
            $user->assignRole('cursante');
            $user->assignRole('Bedel');
        }
    }

    Auth::login($user);

    return redirect()->intended('/dashboard');
});
require __DIR__.'/ParteNovedades.php';

// Rutas para Salida de Guarnición
Route::group(['prefix' => 'salida-guarnicion', 'middleware' => ['auth']], function () {
    Route::get('/', [SalidaGuarnicionController::class, 'index'])->name('salida-guarnicion.index');
    Route::get('/create', [SalidaGuarnicionController::class, 'create'])->name('salida-guarnicion.create');
    Route::post('/', [SalidaGuarnicionController::class, 'store'])->name('salida-guarnicion.store');
    Route::get('/{salidaGuarnicion}', [SalidaGuarnicionController::class, 'show'])->name('salida-guarnicion.show');
    Route::get('/{salidaGuarnicion}/edit', [SalidaGuarnicionController::class, 'edit'])->name('salida-guarnicion.edit');
    Route::put('/{salidaGuarnicion}', [SalidaGuarnicionController::class, 'update'])->name('salida-guarnicion.update');
    Route::delete('/{salidaGuarnicion}', [SalidaGuarnicionController::class, 'destroy'])->name('salida-guarnicion.destroy');

    // Rutas adicionales para aprobar/rechazar
    Route::post('/{salidaGuarnicion}/aprobar', [SalidaGuarnicionController::class, 'aprobar'])->name('salida-guarnicion.aprobar');
    Route::post('/{salidaGuarnicion}/rechazar', [SalidaGuarnicionController::class, 'rechazar'])->name('salida-guarnicion.rechazar');

    Route::get('/tabla-ajax', [SalidaGuarnicionController::class, 'tablaAjax'])->name('salida-guarnicion.tablaAjax');
});

//Rutas para la guia telefonica
Route::prefix('guia-telefonica')->name('guia-telefonica.')->group(function () {
    Route::get('/', [GuiaTelefonicaController::class, 'index'])->name('index');
    Route::get('/exportar-pdf', [GuiaTelefonicaController::class, 'exportarPDF'])->name('exportar-pdf');
    Route::get('/descargar-pdf', [GuiaTelefonicaController::class, 'descargarPDF'])->name('descargar-pdf');
    //Route::get('/crear', [GuiaTelefonicaController::class, 'create'])->name('create');
    //Route::post('/', [GuiaTelefonicaController::class, 'store'])->name('store');
    Route::get('/{persona}', [GuiaTelefonicaController::class, 'show'])->name('show');
    //Route::get('/{persona}/editar', [GuiaTelefonicaController::class, 'edit'])->name('edit');
   // Route::put('/{persona}', [GuiaTelefonicaController::class, 'update'])->name('update');
    //Route::delete('/{persona}', [GuiaTelefonicaController::class, 'destroy'])->name('destroy');
    //Route::post('/importar', [GuiaTelefonicaController::class, 'importarExcel'])->name('importar');

    // API para búsqueda rápida
    Route::get('/api/busqueda-rapida', [GuiaTelefonicaController::class, 'busquedaRapida'])->name('api.busqueda-rapida');
});

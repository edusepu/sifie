<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmailController extends Controller
{
    public function showForm()
    {
      //  $persona = Persona::pluck('nombre', 'id');
      $personas = Persona::with('grado')->get()->mapWithKeys(function ($persona) {
        return [$persona->id => $persona->full_name];
    });
        $user = Auth::user();
        return view('ingresar-email', compact('personas', 'user'));
    }

    public function store(Request $request)
    {
        /*  $request->validate([
            'mail' => 'required|email|unique:users,mail',
        ]); */
        $user = User::where('id', auth()->id())->first();
        if (!$user->hasRole('usuario')) {
            $user->assignRole('usuario');
            $user->assignRole('Planta Permanente');
        }
        $user->mail = $request->input('email');
        $user->email = $request->input('email');
        $user->email_verified_at = now();
        $user->id_persona = $request->input('persona_id');
        $user->save();

        return redirect()->route('dashboard')->with('status', 'Correo electrónico guardado exitosamente');
    }
}

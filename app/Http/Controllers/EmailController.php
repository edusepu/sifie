<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    public function showForm()
    {
        return view('ingresar-email');
    }

    public function store(Request $request)
    {
       /*  $request->validate([
            'mail' => 'required|email|unique:users,mail',
        ]); */
//dd($request->input('email'));
        $user = User::where('id', auth()->id())->first();
        $user->mail = $request->input('email');
       // $user->email_verified_at = now();
        $user->save();

        // Resto de la lógica después de guardar el correo electrónico manualmente.

        // Por ejemplo, puedes redirigir al usuario a la página de inicio.
        return redirect()->route('dashboard')->with('status', 'Correo electrónico guardado exitosamente');
    }
}

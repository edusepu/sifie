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
        $user = User::where('id', auth()->id())->first();
        $user->mail = $request->input('email');
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('dashboard')->with('status', 'Correo electrónico guardado exitosamente');
    }
}

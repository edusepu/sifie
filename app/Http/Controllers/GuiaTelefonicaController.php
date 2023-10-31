<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guiatelefonica;

class GuiaTelefonicaController extends Controller
{
    public function index()
    {
        $datos = Guiatelefonica::all();
        return view('guia_telefonica_views.welcome', compact('datos'));
    }


public function exitoso()
    {
    return view('guardado_exitoso');
    }
   
public function update(Request $request, $id){

    $dato = Guiatelefonica::find($id);
    
    $dato->numero = $request->input('numero');
    $dato->grado_cat = $request->input('grado_cat');
    $dato->apellido_nombre = $request->input('apellido_nombre');
    $dato->cargo_puesto = $request->input('cargo_puesto');
   
    $dato->save();
    return redirect()->route('guia');

}
}

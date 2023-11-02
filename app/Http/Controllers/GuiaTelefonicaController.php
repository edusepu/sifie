<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GuiaTelefonica;


class GuiaTelefonicaController extends Controller
{
    public function index()
    {
        $datos = GuiaTelefonica::all();
        return view('guia_telefonica_views.welcome', compact('datos'));
    }

    public function guia_editar()
    {
        $datos = GuiaTelefonica::all();
        return view('guia_telefonica_views.editar', compact('datos'));
    }

public function exitoso()
    {
    return view('guardado_exitoso');
    }
   
public function update(Request $request, $id){

    $dato = GuiaTelefonica::find($id);
    
    $dato->numero = $request->input('numero');
    $dato->grado_cat = $request->input('grado_cat');
    $dato->apellido_nombre = $request->input('apellido_nombre');
    $dato->cargo_puesto = $request->input('cargo_puesto');
    $dato->id_departamento->descripcion= $request->input('id_departamento');
   
    $dato->save();
    return redirect()->route('guia');

}
   

}

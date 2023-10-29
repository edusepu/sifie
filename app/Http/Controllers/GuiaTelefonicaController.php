<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;
use App\Models\GuiaTelefonica;
use Illuminate\Support\Facades\DB;

class GuiaTelefonicaController extends Controller
{
    
    public function index()
    {
        $datos = GuiaTelefonica::all();
        $departamentos = Departamento::where('activo', 1)->get()->pluck("descripcion", "id");

        return view('guia_telefonica_views.welcome', compact('datos','departamentos'));
    }

   
public function update(Request $request, $id){

    try {
        $request->validate([
            'numero' => 'required |min:4',
            'grado_cat' => 'required|min:4',
            'apellido_nombre' => 'required|min:50',
            'cargo_puesto' => 'required|min:50',
            'id_departamento' => 'required|min: 4',
        ]);

        DB::beginTransaction();
        
        $dato = GuiaTelefonica::find($id);
        $dato->update($request->input());
    
        $dato->save();
        DB::commit();
        return redirect()->route('guiatelefonica.index');
   
    }
     catch (\Exception $e) {
         DB::rollback();
         dd($e->getMessage());
         return back()->withErrors($e->getMessage());
     }

}

public function store(Request $request){
    
    try {
        $request->validate([
            'numero' => 'required|min:4',
            'grado_cat' => 'required|min:10',
            'apellido_nombre' => 'required|min:50',
            'cargo_puesto' => 'required|min:50',
            'id_departamento' => 'required',
        ]);
        DB::beginTransaction();
        
    $registro = new GuiaTelefonica;
    $registro->numero = $request->input('numero');
    $registro->grado_cat = $request->input('grado_cat');
    $registro->apellido_nombre = $request->input('apellido_nombre');
    $registro->cargo_puesto = $request->input('cargo_puesto');
    $registro->id_departamento = $request->input('id_departamento');

    
    $registro->save();
    DB::commit();
 
    
   
    }
     catch (\Exception $e) {
         DB::rollback();
         dd($e->getMessage());
         return back()->withErrors($e->getMessage());
     }
     //return redirect()->route('nombre.de.la.ruta.de.exito')->with('success', 'Registro guardado correctamente.');
}

public function destroy($id){

 $registro = GuiaTelefonica::find($id);

 $registro->delete();

 return redirect()->route('guiatelefonica.index');

}

}

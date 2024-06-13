<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Armas;
use App\Models\Carrera;
use App\Models\Cursante;
use App\Models\Grado;
use App\Models\Persona;
use App\Models\TipoPersona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CursanteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datos = Cursante::all();
//        $personas = Persona::where('activo', 1)->get()->pluck("nombre", "id");

        $personas = Persona::with('grado')
            ->whereHas('grado', function($query) {
                $query->whereIn('escalafon', [1, 2]);
            })
            ->get()
            ->mapWithKeys(function ($persona) {
                return [$persona->id => $persona->full_name];
            });
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $carreras = Carrera::where('estado', 1)->get()->pluck("titulo", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
        $armas = Armas::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.cursantes.index', compact('datos','personas', 'grados', 'tipoPersonas', 'departamentos', 'armas', 'carreras'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
      //  dump($request->input());
        try {
            DB::beginTransaction();
            $data = Cursante::create($request->input());
          //  dd($data);
            DB::commit();
            return redirect()->route('cursantes.index')->with('success', 'Cursante se ha creado con éxito.');

        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $data = Cursante::find($id);
        $titulo = 'Editar Cursante';
        $vista = "admin.cursantes.edit";
        $personas = Persona::with('grado')
            ->whereHas('grado', function($query) {
                $query->whereIn('escalafon', [1, 2]);
            })
            ->get()
            ->mapWithKeys(function ($persona) {
                return [$persona->id => $persona->full_name];
            });
            $carreras = Carrera::where('estado', 1)->get()->pluck("titulo", "id");

        return view('layouts.modalEdit', compact('carreras','data', 'titulo', 'vista', 'id', 'personas'    ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            DB::beginTransaction();
            $cursante = Cursante::find($id);
            $cursante->update($request->input());
            DB::commit();
            return redirect()->route('cursantes.index')->with('success', 'Cursante se ha actualizado con éxito.');

        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $cursante = Cursante::find($id);
        if($cursante->activo==1){
            $cursante->activo=0;
            $mensaje = 'Cursante se ha desactivado con éxito.';
        }else{
            $cursante->activo=1;
            $mensaje = 'Cursante se ha activado con éxito.';
        }
        $cursante->update();
        return redirect()->route('cursantes.index')->with('success', $mensaje);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoPersona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TipoPersonaController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipo = TipoPersona::all();
        return view('admin.tipoPersonas.index', compact('tipo'));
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
        try {
            DB::beginTransaction();
            $request->validate([
                'descripcion' => 'required|max:60',
                'dependencia_id' => 'required',
            ]);

            $tipoPersona = new TipoPersona(); //forma correcta
            $tipoPersona->fill($request->all());
            $tipoPersona->save();

            DB::commit();
            return redirect()->route('tipoPersonas.index')->with('success', 'El Tipo de Persona se ha creado con éxito.');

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
        $data = TipoPersona::find($id);
        $titulo = 'Editar Tipo de Persona';
        $vista = "admin.tipoPersonas.edit";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        try {

            DB::beginTransaction();
            $request->validate([
                'descripcion' => 'required|max:60',
                'dependencia_id' => 'required',
            ]);

            $data=TipoPersona::find($id);
            $data->fill($request->all());
            $data->save();

            DB::commit();
            return redirect()->route('tipoPersonas.index')->with('success', 'El Tipo se ha MODIFICADO con éxito.');

         } catch (\Exception $e) {
             DB::rollback();
             return back()->withErrors($e->getMessage());
         }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = TipoPersona::find($id);
        if($data->activo==1){
            $data->activo=0;
            $mensaje = 'Tipo ELIMINADO con éxito.';
        }else{
            $data->activo=1;
            $mensaje = 'Tipo ACTIVADO con éxito.';
        }
        $data->update();
        return redirect()->route('tipoPersonas.index')->with('success', $mensaje);
    }
}

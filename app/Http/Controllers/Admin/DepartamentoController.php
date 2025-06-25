<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DepartamentoController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departamentos = Departamento::all();
        return view('admin.departamentos.index', compact('departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'abreviatura' => 'nullable|string|max:20',
        ]);
        try {
           DB::beginTransaction();
           $dpto = Departamento::create($request->input());
           DB::commit();
           return redirect()->route('departamentos.index')->with('success', 'El departamento se ha creado con éxito.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Departamento $departamento)
    {
        //
    }
    public function edit($id)
    {
      $data = Departamento::find($id);
      $titulo = 'Editar Departamento';
      $vista = "admin.departamentos.edit";
      return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
    }
    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Update the specified resource in storage.
     */

     public function update(Request $request, $id)
     {
         $request->validate([
            'descripcion' => 'required|string|max:255',
            'abreviatura' => 'nullable|string|max:20',
         ]);
         try {
             DB::beginTransaction();
             $dpto = Departamento::find($id);

             // Asegúrate de que los valores de los checkboxes se manejen correctamente
             $data = $request->all();
             $data['activo'] = $request->has('activo') ? 1 : 0;
             $data['guia'] = $request->has('guia') ? 1 : 0;
             $data['novedades'] = $request->has('novedades') ? 1 : 0;
             $dpto->update($data);

             DB::commit();
             return redirect()->route('departamentos.index')->with('success', 'El departamento se ha MODIFICADO con éxito.');

         } catch (\Exception $e) {
             DB::rollback();
             return back()->withErrors($e->getMessage());
         }
     }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dpto=Departamento::find($id);
        if($dpto->activo==1){
            $dpto->activo=0;
            $mensaje = 'Departamento ELIMINADO con éxito.';
        }else{
            $dpto->activo=1;
            $mensaje = 'Departamento ACTIVADO con éxito.';
        }

        $dpto->update();

        return redirect()->route('departamentos.index')->with('success', $mensaje);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradoController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }
    public function index()
    {
        $grados = Grado::all();
        return view('admin.grados.index', compact('grados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('grados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
           DB::beginTransaction();
           Grado::create($request->input());
           DB::commit();
           return redirect()->route('grados.index')->with('success', 'El Grado se ha creado con éxito.');

        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Grado $grados)
    {
        //
    }
    public function edit($id)
    {
      $data = Grado::find($id);
      $titulo = 'Editar Grado';
      $vista = "admin.grados.edit";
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
    try {
        DB::beginTransaction();
        $dpto=Grado::find($id);
        $dpto->update($request->input());

        DB::commit();
        return redirect()->route('grados.index')->with('success', 'El Grado se ha MODIFICADO con éxito.');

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
        $grado=Grado::find($id);
        if($grado->activo==1){
            $grado->activo=0;
            $mensaje = 'Grado ELIMINADO con éxito.';
        }else{
            $grado->activo=1;
            $mensaje = 'Grado ACTIVADO con éxito.';
        }

        $grado->update();

        return redirect()->route('grados.index')->with('success', $mensaje);
    }
}

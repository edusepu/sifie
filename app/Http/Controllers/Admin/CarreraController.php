<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarreraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct() {
        $this->middleware('can:admin.home')->except('getEmail');
    }
    public function index()
    {
        $data = Carrera::all();
        return view('admin.carreras.index', compact('data'));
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
            $data = Carrera::create($request->input());
            DB::commit();
            return redirect()->route('carreras.index')->with('success', 'Carrera se ha creado con éxito.');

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
        $data = Carrera::find($id);
        $titulo = 'Editar Carrera';
        $vista = "admin.carreras.edit";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        try {
            DB::beginTransaction();
            $data = Carrera::find($id);
            $data->update($request->input());
            DB::commit();
            return redirect()->route('carreras.index')->with('success', 'Carrera se ha actualizado con éxito.');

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
        $carrera=Carrera::find($id);
        if($carrera->estado==1){
            $carrera->estado=0;
            $mensaje = 'Carrera ELIMINADA con éxito.';
        }else{
            $carrera->estado=1;
            $mensaje = 'Carrera ACTIVADA con éxito.';
        }
        $carrera->update();
        return redirect()->route('carreras.index')->with('success', $mensaje);
    }
}

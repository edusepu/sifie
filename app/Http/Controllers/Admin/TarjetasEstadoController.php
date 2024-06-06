<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TarjetasEstado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarjetasEstadoController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $estados = TarjetasEstado::all();
        return view('admin.tarjetasEstados.index', compact('estados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tarjetasEstados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $dpto = TarjetasEstado::create($request->input());
            DB::commit();
            return redirect()->route('tarjetasEstados.index')->with('success', 'El Estado se ha creado con éxito.');

         } catch (\Exception $e) {
             DB::rollback();
             return back()->withErrors($e->getMessage());
         }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = TarjetasEstado::find($id);
        $titulo = 'Editar Estado';
        $vista = "admin.tarjetasEstados.edit";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $dpto=TarjetasEstado::find($id);
            $dpto->update($request->input());

            DB::commit();
            return redirect()->route('tarjetasEstados.index')->with('success', 'El Estado se ha MODIFICADO con éxito.');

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
        $dpto=TarjetasEstado::find($id);
        if($dpto->activo==1){
            $dpto->activo=0;
            $mensaje = 'Estado ELIMINADO con éxito.';
        }else{
            $dpto->activo=1;
            $mensaje = 'Estado ACTIVADO con éxito.';
        }
        $dpto->update();
        return redirect()->route('tarjetasEstados.index')->with('success', $mensaje);
    }
}


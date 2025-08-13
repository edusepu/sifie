<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Oficina;
use App\Models\Departamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OficinaController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $oficinas = Oficina::all();
        $departamentos = Departamento::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.oficinas.index', compact('oficinas', 'departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamentos = Departamento::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.oficinas.create', compact('departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion_corta' => 'nullable|string|max:500',
                'interno' => 'nullable|string|max:10',
                'email' => 'nullable|email|max:255',
                'ubicacion' => 'nullable|string|max:255',
                'departamento_id' => 'nullable|exists:departamentos,id',
                'orden' => 'nullable|integer|min:0',
            ]);

            $data = Oficina::create($request->input());
            DB::commit();

            return redirect()->route('oficinas.index')->with('success', 'Oficina se ha creado con éxito.');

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
        $data = Oficina::find($id);
        $departamentos = Departamento::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.oficinas.show', compact('data', 'departamentos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Oficina::find($id);
        $departamentos = Departamento::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.oficinas.edit', compact('data', 'departamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion_corta' => 'nullable|string|max:500',
                'interno' => 'nullable|string|max:10',
                'email' => 'nullable|email|max:255',
                'ubicacion' => 'nullable|string|max:255',
                'departamento_id' => 'nullable|exists:departamentos,id',
                'orden' => 'nullable|integer|min:0',
            ]);

            $oficina = Oficina::find($id);
            $oficina->update($request->input());
            DB::commit();

            return redirect()->route('oficinas.index')->with('success', 'Oficina se ha actualizado con éxito.');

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
        $oficina = Oficina::find($id);
        if ($oficina->activo == 1) {
            $oficina->activo = 0;
            $oficina->save();
            return redirect()->route('oficinas.index')->with('success', 'Oficina se ha eliminado con éxito.');
        } else {
            $oficina->activo = 1;
            $oficina->save();
            return redirect()->route('oficinas.index')->with('success', 'Oficina se ha activado con éxito.');
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Armas;
use App\Models\Carrera;
use App\Models\Cursante;
use App\Models\Grado;
use App\Models\Persona;
use App\Models\TipoPersona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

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
    public function cambiarBedel(Request $request, $id)
    {
        $registro = Cursante::find($id);
        $mail = $registro->persona->email;
        $idPersona = $registro->persona_id;
        $usuario = User::where('email', $mail)->first();
        //dump($usuario);
        if (!$usuario) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado. Para obtener permiso de BEDEL, debe primero loguearse al menos una vez y tener cargado correctamente su email.'], 404);
        }
      /*   if (!Role::where('name', 'Bedel')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'Bedel', 'guard_name' => 'web']);
        } */

        // Si el cursante se activa como bedel, asignar el rol; si no, removerlo
        if ($registro->bedel == 1) {
            $usuario->removeRole('Bedel');
        } else {
            if (!$usuario->hasRole('Bedel')) {
                $usuario->assignRole('Bedel');
            }
        }
        $registro->bedel = !$registro->bedel;
        $registro->save();

        return response()->json(['success' => true, 'message' => 'Bedel actualizado correctamente']);
    }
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

<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Armas;
use App\Models\Grado;
use App\Models\Persona;
use App\Models\TipoPersona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function __construct() {
        $this->middleware('can:admin.home')->except('getEmail');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personas = Persona::all();
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
        $armas = Armas::where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.personas.index', compact('personas', 'grados', 'tipoPersonas', 'departamentos', 'armas'));
    }

    public function ordenar()
    {     
        //   $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
     //   $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
      //  $armas = Armas::where('activo', 1)->get()->pluck("descripcion", "id");
        $personas = Persona::where('activo', 1)->get();
        $grados = Grado::where('activo', 1)->get();

        return view('admin.personas.ordenamiento', compact('personas', 'grados'));
    }

    public function getPersonasByGrado(Request $request)
    {
        $personas = Persona::where('grado_id', $request->grado_id)
        ->with('grado')  // Esto asegura que el grado esté disponible
        ->orderBy('antiguedad', 'asc')
        ->get();
        return response()->json($personas);
    }

    public function swapAntiguedad(Request $request)
    {
        $personaId = $request->persona_id;
        $direccion = $request->direccion;
    
        // Obtener la persona actual para conocer su antigüedad y grado_id
        $persona = Persona::findOrFail($personaId);
        $gradoId = $persona->grado_id;
    
        // Buscar la persona con el mismo grado_id y con el valor de antigüedad más cercano en la dirección indicada
        if ($direccion === 'up') {
            // Buscar el registro con antigüedad inmediatamente menor y el mismo grado_id
            $otraPersona = Persona::where('grado_id', $gradoId)
                                  ->where('antiguedad', '<', $persona->antiguedad)
                                  ->orderBy('antiguedad', 'desc')
                                  ->first();
        } else {
            // Buscar el registro con antigüedad inmediatamente mayor y el mismo grado_id
            $otraPersona = Persona::where('grado_id', $gradoId)
                                  ->where('antiguedad', '>', $persona->antiguedad)
                                  ->orderBy('antiguedad', 'asc')
                                  ->first();
        }
    
        // Verificar que se encontró otra persona para el intercambio
        if ($otraPersona) {
            // Intercambiar los valores de antigüedad
            $tempAntiguedad = $persona->antiguedad;
            $persona->antiguedad = $otraPersona->antiguedad;
            $otraPersona->antiguedad = $tempAntiguedad;
    
            // Guardar los cambios en la base de datos
            $persona->save();
            $otraPersona->save();
    
            return response()->json(['success' => true]);
        }
    
        return response()->json(['success' => false, 'message' => 'No se encontró una persona para intercambiar']);
    }
    



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
        return view('admin.personas.create', compact('grados', 'tipoPersonas', 'departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $data = Persona::create($request->input());
            //dump($data->id);
            $data->antiguedad = $data->id;
           // dd($data);
            $data->save();
            DB::commit();
            return redirect()->route('personas.index')->with('success', 'Persona se ha creado con éxito.');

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
        $data = Persona::find($id);
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
        $armas = Armas::where('activo', 1)->get()->pluck("descripcion", "id");
//        return view('admin.personas.edit', compact('persona', 'grados', 'tipoPersonas', 'departamentos', 'armas'));
        $titulo = 'Información Persona';
        $vista = "admin.personas.show";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id', 'grados', 'tipoPersonas', 'departamentos', 'armas'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Persona::find($id);
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $departamentos = DB::table('departamentos')->where('activo', 1)->get()->pluck("descripcion", "id");
        $armas = Armas::where('activo', 1)->get()->pluck("descripcion", "id");
//        return view('admin.personas.edit', compact('persona', 'grados', 'tipoPersonas', 'departamentos', 'armas'));
        $titulo = 'Editar Persona';
        $vista = "admin.personas.edit";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id', 'grados', 'tipoPersonas', 'departamentos', 'armas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();
            $persona = Persona::find($id);
            $persona->update($request->input());
            DB::commit();
            return redirect()->route('personas.index')->with('success', 'Persona se ha actualizado con éxito.');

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
        $persona = Persona::find($id);
        if ($persona->activo == 1) {
            $persona->activo = 0;
            $persona->save();
            return redirect()->route('personas.index')->with('success', 'Persona se ha eliminado con éxito.');
        } else {
            $persona->activo = 1;
            $persona->save();
            return redirect()->route('personas.index')->with('success', 'Persona se ha activado con éxito.');
        }
    }

    public function getEmail($id)
    {
        $persona = Persona::find($id);

        if ($persona) {
            return response()->json([
                'email' => $persona->email,
                'id' => $persona->id // Agregamos el ID de la persona a la respuesta JSON
            ]);
        }

        return response()->json(['email' => 'Email no encontrado'], 404);
    }
}


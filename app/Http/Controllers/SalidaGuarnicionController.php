<?php

namespace App\Http\Controllers;

use App\Mail\NotificacionSalidaGuarnicion;
use App\Models\Persona;
use App\Models\SalidaGuarnicion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SalidaGuarnicionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SalidaGuarnicion::with(['persona', 'personaAutoriza']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('curso')) {
            $query->where('curso', $request->curso);
        }
        if ($request->filled('persona')) {
            $query->whereHas('persona', function($q) use ($request) {
                $q->where('apellido', 'like', '%' . $request->persona . '%')
                  ->orWhere('nombre', 'like', '%' . $request->persona . '%');
            });
        }

        $salidas = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->except('page'));
        $persona = Auth::user()->persona;
        $roles = Auth::user()->roles;
        $esAprobador = $roles->contains('name', 'Aprobador Salida de Guarnicion');
        $esAprobadorCursantes = $roles->contains('name', 'Aprobador Salida de Guarnicion Cursantes');
        $esAdministrador = $roles->contains('name', 'Administrador Salida de Guarnicion');
        $esBedel = $roles->contains('name', 'Bedel');

        if($esAprobador||$esAdministrador){
            return view('salida_guarnicion.index', compact('salidas', 'persona', 'esAprobador', 'esAdministrador', 'esBedel'));
        }
        if($esAprobadorCursantes){
            return view('salida_guarnicion.index', compact('salidas', 'persona', 'esAprobadorCursantes', 'esBedel'));
        }
        if($esBedel){
            return view('salida_guarnicion.create');
        }
        if($persona->grado){
            return view('salida_guarnicion.create');
        }
        return redirect()->route('dashboard');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personas = Persona::orderBy('apellido')->get();
        $motivos = [
            1 => 'Visita Familiar',
            2 => 'Turismo',
            3 => 'Motivos Personales',
            4 => 'Otro'
        ];
        $cursos = [
            1 => '1er Año',
            2 => '2do Año',
            3 => '3er Año',
            4 => '4to Año',
            5 => '5to Año'
        ];
        $estados = [
            1 => 'Pendiente',
            2 => 'Aprobado',
            3 => 'Rechazado',
            4 => 'Finalizado'
        ];
        return view('salida_guarnicion.create', compact('personas', 'motivos', 'cursos', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
          //  'persona_id' => 'required|exists:personas,id',
           // 'curso' => 'required|integer|between:1,5',
            'lugar' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'motivo' => 'required|integer',
            'fecha_desde' => 'required|date|after_or_equal:today',
            'fecha_hasta' => 'required|date|after_or_equal:fecha_desde',
            'observaciones' => 'nullable|string|max:1000'
        ], [
         //   'persona_id.required' => 'Debe seleccionar una persona.',
         //   'persona_id.exists' => 'La persona seleccionada no existe.',
          //  'curso.required' => 'Debe seleccionar un curso.',
           // 'curso.between' => 'El curso debe estar entre 1 y 5.',
            'lugar.required' => 'El lugar de destino es obligatorio.',
            'lugar.max' => 'El lugar no puede exceder 100 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.max' => 'El teléfono no puede exceder 20 caracteres.',
            'motivo.required' => 'Debe seleccionar un motivo.',
            'motivo.exists' => 'El motivo seleccionado no existe.',
            'fecha_desde.required' => 'La fecha desde es obligatoria.',
            'fecha_desde.after_or_equal' => 'La fecha desde no puede ser anterior a hoy.',
            'fecha_hasta.required' => 'La fecha hasta es obligatoria.',
            'fecha_hasta.after_or_equal' => 'La fecha hasta debe ser igual o posterior a la fecha desde.',
            'observaciones.max' => 'Las observaciones no pueden exceder 1000 caracteres.'
        ]);

        try {
            DB::beginTransaction();

            $persona = Auth::user()->persona;
            $validatedData['persona_id'] = $persona->id;

            if($persona->cursante){
                $validatedData['curso'] = $persona->cursante->anio; // Asignar el curso de la persona
            }else{
                $validatedData['curso'] = 0;
            }

            $validatedData['estado'] = 1; // Estado inicial: Pendiente
           // dd($validatedData);
            $salidaGuarnicion = SalidaGuarnicion::create($validatedData);

            DB::commit();
            $usuariosOperadores = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'Aprobador Salida de Guarnicion')
            ->orWhere('roles.name', 'Administrador Salida de Guarnicion')
            ->select('users.*')
            ->get();

            $usuariosOperadoresCursantes = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'Aprobador Salida de Guarnicion Cursantes')
            ->select('users.*')
            ->get();

            foreach ($usuariosOperadores as $usuario) {
                if($usuario->mail!=null){
                    $mensaje = "Se ha creado una nueva solicitud de salida de guarnición";
                    Mail::to($usuario->mail)->queue(new NotificacionSalidaGuarnicion($mensaje, $salidaGuarnicion->id));
                }
            }

            foreach ($usuariosOperadoresCursantes as $usuario) {
                if($usuario->mail!=null){
                    if($salidaGuarnicion->curso>0){
                        $mensaje = "Se ha creado una nueva solicitud de salida de guarnición";
                        Mail::to($usuario->mail)->queue(new NotificacionSalidaGuarnicion($mensaje, $salidaGuarnicion->id));
                    }
                }
            }
            $mensaje = "Su solicitud de salida de guarnición ha sido creada exitosamente.\n\n";
            $mensaje.="Puede consultar el estado de su solicitud en el siguiente link: ";
            $salidaGuarnicionId = $salidaGuarnicion->id;

            Mail::to($persona->email)->queue(new NotificacionSalidaGuarnicion($mensaje, $salidaGuarnicionId));

            return redirect()->route('salida-guarnicion.show', $salidaGuarnicion)
                ->with('success', 'Solicitud de salida de guarnición creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la solicitud: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $salida = SalidaGuarnicion::find($id);
        return view('salida_guarnicion.show', compact('salida'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $salida = SalidaGuarnicion::findOrFail($id);
        $salida->delete();
        return redirect()->route('salida-guarnicion.index')
            ->with('success', 'Solicitud de salida de guarnición eliminada exitosamente.');
    }

    public function aprobar(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $salida = SalidaGuarnicion::findOrFail($id);
            $salida->estado = 2; // Aprobado
            $salida->persona_autoriza = Auth::user()->persona->id;
            $salida->observaciones_autoriza = $request->observaciones;
            $salida->fecha_autoriza = now();
            $salida->save();
           // dump($salida->persona->email);
           // dd($request->all());
            $mensaje = "Su solicitud de salida de guarnición ha sido aprobada por " . Auth::user()->name;
            $mensaje.=". \n\n";
            $mensaje.="Observación: ".$request->observaciones;
            $mensaje.="\n\n";
           // dd($mensaje);
            Mail::to($salida->persona->email)->queue(new NotificacionSalidaGuarnicion($mensaje, $salida->id));

            DB::commit();

            return redirect()->route('salida-guarnicion.index')
                ->with('success', 'Solicitud de salida de guarnición aprobada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al aprobar la solicitud: ' . $e->getMessage());
        }
    }

    public function rechazar(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $salida = SalidaGuarnicion::findOrFail($id);
            $salida->estado = 3; // Rechazado
            $salida->persona_autoriza = Auth::user()->persona->id;
            $salida->observaciones_autoriza = $request->observaciones;
            $salida->fecha_autoriza = now();
            $salida->save();

            DB::commit();
            $mensaje = "Su solicitud de salida de guarnición ha sido rechazada por " . Auth::user()->name;
            $mensaje.=". \n\n";
            $mensaje.="Observación: ".$request->observaciones;
            $mensaje.="\n\n";
            Mail::to($salida->persona->email)->queue(new NotificacionSalidaGuarnicion($mensaje, $salida->id));

            return redirect()->route('salida-guarnicion.index')
                ->with('success', 'Solicitud de salida de guarnición rechazada exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al rechazar la solicitud: ' . $e->getMessage());
        }
    }
}

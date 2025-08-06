<?php

namespace App\Http\Controllers;

use App\Models\Grado;
use App\Models\Ticket;
use App\Models\TipoPersona;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificacionTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $roles = $user->getRoleNames();

        $query = Ticket::query()->orderBy('id', 'DESC');

        // Si es administrador, puede ver todos los tickets
        if ($roles->contains('Administrador Tickets')) {
            $tickets = $query->get();
        }
        // Si tiene roles específicos de tickets
        else {
            $tiposPermitidos = [];

            if ($roles->contains('Soporte Tickets')) {
                $tiposPermitidos[] = 1;
            }
            if ($roles->contains('Mantenimiento Tickets')) {
                $tiposPermitidos[] = 2;
            }
            if ($roles->contains('SIU Tickets')) {
                $tiposPermitidos[] = 3;
            }
            if ($roles->contains('Planes y Programas Tickets')) {
                $tiposPermitidos[] = 4;
            }

            // Si tiene roles de soporte, muestra los tickets de esos tipos
            if (!empty($tiposPermitidos)) {
                $tickets = $query->where(function($q) use ($tiposPermitidos) {
                    $q->whereIn('tipo', $tiposPermitidos);
                })->get();
            }
            // Si no tiene roles especiales, solo ve sus propios tickets
            else {
                $tickets = $query->where('usuario_id', $user->id)->get();
            }
        }

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipo = array(1=>'Informática', 2=>'Mantenimiento', 3=>'SIU', 4=>'Planes y Programas');
        return view('tickets.create', compact('grados', 'tipoPersonas', 'tipo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo' => 'required|in:1,2,3,4', // 1 = Informática, 2 = Mantenimiento, 3 = SIU, 4 = Planes y Programas
            'prioridad' => 'required|integer|min:1|max:3',
            'imagenes.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        DB::beginTransaction();

        try {
            // Crear Ticket
            $ticket = new Ticket();
            $ticket->titulo = $request->titulo;
            $ticket->descripcion = $request->descripcion;
            $ticket->usuario_id = auth()->id();
            $ticket->departamento_id = auth()->user()->persona->departamento_id;
            $ticket->tipo = $request->tipo;
            $ticket->prioridad = $request->prioridad;
            $ticket->estado = 1; // Abierto
            $ticket->save();


            // Guardar Adjuntos (si hay)
            if ($request->hasFile('imagenes')) {
                $rutaCarpetaEnDiscoPublico = 'tickets/';
                foreach ($request->file('imagenes') as $archivo) {
                    $fileData = file_get_contents($archivo->getRealPath());
                    $extension = $archivo->getClientOriginalExtension();
                    if (!$extension) {
                        // Intenta adivinar la extensión si getClientOriginalExtension() falla
                        $extension = $archivo->guessExtension();
                    }
                    if (!$extension) {
                        $extension = 'bin'; // Fallback a una extensión genérica
                    }
                    $fileName = 'ticket_'. Str::uuid()->toString() . '.' . $extension;
                    $rutaCompletaDeAlmacenamiento = $rutaCarpetaEnDiscoPublico . $fileName;
                    Storage::disk('public')->put($rutaCompletaDeAlmacenamiento, $fileData);
                   // $ruta = $archivo->store('tickets', 'public');

                    $ticket->adjuntos()->create([
                        'archivo' => 'tickets/'.$fileName,
                    ]);
                }
            }

            DB::commit();

            // Enviar notificaciones (fuera de la transacción)
            $rol = match($ticket->tipo) {
                "1" => 'Soporte Tickets',
                "2" => 'Mantenimiento Tickets',
                "3" => 'SIU Tickets',
                "4" => 'Planes y Programas Tickets',
                default => 'Soporte Tickets'
            };


            $usuariosSoporte = User::role($rol)->get();

            foreach ($usuariosSoporte as $usuario) {
                if ($usuario->mail != null) {
                    $mensaje = "Se ha creado un nuevo ticket con ID: " . $ticket->id;
                    Mail::to($usuario->mail)->queue(new NotificacionTicket($ticket, $mensaje));
                }
            }

            return redirect()->route('tickets.index')->with('status', 'Ticket creado con éxito!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Ocurrió un error al crear el ticket. Intente nuevamente.');
        }
    }

    public function cambiarEstado(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->estado = $request->estado;
        if($ticket->estado == 3 || $ticket->estado == 4){
            $ticket->resuelto_por = auth()->id();
            $ticket->fecha_cierre = now();

        }
        $ticket->save();

        return back()->with('success', 'Estado actualizado correctamente.');
    }
    public function cambiarEstadoAjax(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->estado = $request->input('estado');
        if($ticket->estado == 3 || $ticket->estado == 4){
            $ticket->resuelto_por = auth()->id();
            $ticket->fecha_cierre = now();

        }
        $ticket->save();

        return response()->json([
            'id' => $ticket->id,
            'estado' => $ticket->estado
        ]);
    }


    public function showHistorial(string $id)
    {
        $ticket = Ticket::with('comentarios.usuario', 'comentarios.adjuntos')->findOrFail($id);
        $actividades = Activity::where('subject_id', $id)
            ->where('subject_type', Ticket::class)
            ->get();

        $colecciones = collect();

        foreach ($actividades as $actividad) {
            $colecciones->push([
                'usuario' => $actividad->causer->name ?? 'Sistema',
                'valor_actual_estado_id' => $actividad->properties['attributes']['estado'] ?? null,
                'valor_anterior_estado_id' => $actividad->properties['old']['estado'] ?? null,
                'accion' => $this->personalizarValor(
                    $actividad->properties['old']['estado'] ?? null,
                    $actividad->properties['attributes']['estado'] ?? null
                ),
                'fecha_creacion' => $actividad->created_at,
            ]);
        }

        if (request()->ajax()) {
            return response()->json([
                'ticket' => $ticket,
                'html' => view('tickets.historial-modal-content', compact('ticket', 'colecciones'))->render()
            ]);
        }

        return view('tickets.historial-modal-content', compact('ticket', 'colecciones'));
    }

    private function personalizarValor($estadoAnterior, $estadoNuevo) {
        if ($estadoNuevo == 1) {
            return "Abierto";
        } elseif ($estadoNuevo == 2) {
            return "En Proceso";
        } elseif ($estadoNuevo == 3) {
            return "Resuelto";
        } elseif ($estadoNuevo == 4) {
            return "Cerrado";
        }
        return "No definido";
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
    }

    public function showComentarios(string $id)
    {
        $ticket = Ticket::with('comentarios.usuario', 'comentarios.adjuntos')->findOrFail($id);

        if (request()->ajax()) {
            return response()->json([
                'ticket' => $ticket,
                'html' => view('tickets.comentarios-modal', compact('ticket'))->render()
            ]);
        }

        return view('tickets.comentarios-modal', compact('ticket'));
    }
}

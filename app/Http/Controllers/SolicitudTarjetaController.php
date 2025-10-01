<?php
namespace App\Http\Controllers;

use App\Mail\NotificacionTarjetas;
use App\Mail\SolicitanteTarjeta;
use App\Models\Grado;
use App\Models\Persona;
use App\Models\TipoPersona;
use App\Models\tarjetasIngreso\SolicitudTarjeta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
class SolicitudTarjetaController extends Controller
{
    public function __construct() {
        $this->middleware('can:tarjetas.ver')->only('index');
        $this->middleware('can:tarjetas.abm')->only('create', 'store', 'edit', 'update');


    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $roleIds = $user->roles->pluck('id')->toArray();
        if (in_array(2, $roleIds)) {
            // Si tiene el rol con ID 2, obtén todas las solicitudes sin aplicar el filtro
            $datos = SolicitudTarjeta::where('activo', 1)
                ->orderBy('id', 'asc')
                ->get();
        } else {
            // Si no tiene el rol con ID 2, aplica el filtro por dependencia_id
            $datos = SolicitudTarjeta::whereHas('tipoPersona', function ($query) use ($roleIds) {
                    $query->whereIn('dependencia_id', $roleIds);
                })
                ->with('grado')
                ->where('activo', 1)
                ->orderBy('id', 'asc')
                ->get();
        }



        return view('solicitudTarjetas.index', compact('datos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");


        return view('solicitudTarjetas.create', compact('grados', 'tipoPersonas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // dd($request->all());
        try {
            DB::beginTransaction();
            $request->validate([
                'nombre' => 'required|max:60',
                'apellido' => 'required|max:60',
                'dni' => 'required|max:8|min:8',
                'ticket' => 'file|mimes:pdf,jpg,jpeg,png,pdf|max:2048',
                'image' => 'required',
            ],
            [
                'nombre.required' => 'El campo nombre es obligatorio',
                'nombre.max' => 'El campo nombre debe tener como máximo 60 caracteres',
                'apellido.required' => 'El campo apellido es obligatorio',
                'apellido.max' => 'El campo apellido debe tener como máximo 60 caracteres',
                /* 'ticket.file' => 'El campo ticket debe ser un archivo',
                'ticket.mimes' => 'El campo ticket debe ser un archivo de tipo: pdf, jpg, jpeg, png, pdf',
                'ticket.max' => 'El campo ticket debe ser un archivo de máximo 2048 KB',*/
                'image.required' => 'Error: Debe subir una imagen para la credencial',
                'dni.required' => 'El campo DNI es obligatorio',
                'dni.max' => 'El campo DNI debe tener como máximo 8 caracteres',
                'dni.min' => 'El campo DNI debe tener como mínimo 8 caracteres',
            ]);

            $request->offsetSet('create_by', auth()->user()->getAuthIdentifier());
            $dni = $request->input('dni');
            $reposicion = $request->input('primera_vez');
           // dd($request->all());
            $existe = SolicitudTarjeta::where('dni', $dni)->where('activo',1)->first();
            if ($existe && $reposicion == "Primera Vez") {
                return redirect()->route('solicitudTarjeta.index')->with('error', 'Ya existe una solicitud con el DNI ingresado. Debe cargarlo como Reposición y adjuntar el Ticket de pago.');
            }

            $solicitud = new SolicitudTarjeta(); //forma correcta
            $solicitud->fill($request->except('ticket'));
            $solicitud->save();
            if ($request->hasFile('ticket')) {
                $ticket = $request->file('ticket');
                $nombreticket = $solicitud->dni . '.' . $ticket->getClientOriginalExtension();
                $ticket->move(storage_path('app/public/recibos'), $nombreticket);

            }
              $base64Image = $request->input('image');
              $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
              $imageName = $solicitud->dni . '.jpg'; // Puedes ajustar la extensión según el tipo de imagen que estés recibiendo
              $rutaCarpeta = 'public/fotos/';
              Storage::put($rutaCarpeta . $imageName, $imageData);
            DB::commit();
            $mensaje = "Se ha registrado correctamente su solicitud de Tarjeta de Ingreso.
            Le avisaremos por este medio cuando se encuentre lista para retirar";
            $datos = $request->input();
            Mail::to($request->input('email'))->send(new SolicitanteTarjeta($datos, $mensaje));

            return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud creada con éxito.');
         } catch (\Exception $e) {
             DB::rollback();
            return  redirect()->route('solicitudTarjeta.index')->with('error', $e->getMessage());

         }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = SolicitudTarjeta::with('grado')->find($id);
        $actividades = Activity::where('subject_id', $id)->get();

        $titulo = 'Datos de la Solicitud';
        $vista = "solicitudTarjetas.show";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
    }
    public function showHistorial(string $id)
    {
        $data = SolicitudTarjeta::find($id);
        $actividades = Activity::where('subject_id', $id)->where('subject_type', SolicitudTarjeta::class)->get();
        $colecciones = collect();
        $solicitante = $data->nombre . ' ' . $data->apellido;


        foreach ($actividades as $actividad) {
            $colecciones->push([
                'usuario' => $actividad->causer->name ??  $solicitante, // Ajusta según la estructura real del modelo de usuario
                'valor_actual_estado_id' => $actividad->properties['attributes']['estado_id'] ?? null,
                'valor_anterior_estado_id' => $actividad->properties['old']['estado_id'] ?? null,
                'accion' => $this->personalizarValor($actividad->properties['old']['estado_id']  ?? null, $actividad->properties['attributes']['estado_id']  ?? null),
                'fecha_creacion' => $actividad->created_at,
            ]);
        }


        $titulo = 'Historial de la Solicitud';
        $vista = "solicitudTarjetas.showHistorial";
        return view('solicitudTarjetas.showHistorial', compact('data', 'titulo', 'vista', 'id', 'colecciones'));
    }

    // Función para personalizar los valores
    private function personalizarValor($estadoAnterior, $estadoNuevo) {
        if ($estadoAnterior == null && $estadoNuevo == 1) {
            return "Creada";
        } elseif ($estadoAnterior == 1 && $estadoNuevo == 2) {
            return "Elevada";
        } elseif ($estadoAnterior == 2 && $estadoNuevo == 3) {
            return "Aprobada";
        } elseif ($estadoNuevo == 5) {
            return "Impresa";
        } elseif($estadoNuevo == 4){
            return "Rechazada";
        } elseif($estadoNuevo == 7){
            return "Entregada";
        } elseif($estadoNuevo == 6){
            return "Firmada";
        }
        return "No definido";
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = SolicitudTarjeta::find($id);
        $grados = Grado::where('activo', 1)->get()->pluck("descripcion", "id");
        $tipoPersonas = TipoPersona::where('activo', 1)->get()->pluck("descripcion", "id");

        return view('solicitudTarjetas.edit', compact('data', 'id', 'grados', 'tipoPersonas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'nombre' => 'required|max:60',
                'apellido' => 'required|max:60',
                'ticket' => 'file|mimes:pdf,jpg,png,pdf|max:2048',
            ],
            [
                'nombre.required' => 'El campo nombre es obligatorio',
                'nombre.max' => 'El campo nombre debe tener como máximo 60 caracteres',
                'apellido.required' => 'El campo apellido es obligatorio',
                'apellido.max' => 'El campo apellido debe tener como máximo 60 caracteres',
            ]);

            DB::beginTransaction();
            $solicitud=SolicitudTarjeta::find($id);
            $solicitud->update($request->input());
            if ($request->hasFile('ticket')) {
                $ticket = $request->file('ticket');
                $nombreticket = $solicitud->dni . '.' . $ticket->getClientOriginalExtension();
                $ticket->move(storage_path('app/public/recibos'), $nombreticket);
            }

            if($request->input('image')!=null){
                $base64Image = $request->input('image');
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
                $imageName = $solicitud->dni . '.jpg';
                $rutaCarpeta = 'public/fotos/';
                Storage::put($rutaCarpeta . $imageName, $imageData);
            }

            DB::commit();
            return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud MODIFICADA con éxito.');

         } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            return back()->withErrors($e->getMessage());
         }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $solicitud = SolicitudTarjeta::find($id);
        $solicitud->update(['activo' => 0]);
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud ELIMINADA con éxito.');

    }

    public function elevar(string $id, Request $request)

    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 2;
        $tarjeta->save();
       /*  switch ($tarjeta->tipoPersona->dependencia_id) {
            case 8:
                $usuariosOperadores = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.id', '8')
                ->select('users.*')
                ->get();
                break;
            case 4:
                $usuariosOperadores = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.id', '4')
                ->select('users.*')
                ->get();
                break;
            case 3:
                $usuariosOperadores = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.id', '3')
                ->select('users.*')
                ->get();
                break;
        } */
        $usuariosOperadores = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
        ->where('roles.id', $tarjeta->tipoPersona->dependencia_id)
        ->select('users.*')
        ->get();


        foreach ($usuariosOperadores as $usuario) {
            if($usuario->mail!=null){
                $mensaje = "Se ha creado una nueva solicitud de tarjeta de ingreso";
                Mail::to($usuario->mail)->send(new NotificacionTarjetas($mensaje));
            }
        }

        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Elevada con éxito.');
    }
    public function procesar(Request $request, string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
    //    dd($request->all());
        if (!$tarjeta) {
            return back()->withErrors('Error: No se encontró la solicitud de tarjeta.');
        }

        // Actualizar las observaciones
        $tarjeta->observaciones = $request->input('observaciones');

        // Determinar la acción según el botón presionado
        if ($request->input('accion') === 'Aprobar') {
            $tarjeta->estado_id = 3; // Estado de aprobado
            $tarjeta->save();

            // Notificar a los usuarios de impresión
            $usuariosImpresion = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.id', '5')
                ->select('users.*')
                ->get();

            foreach ($usuariosImpresion as $usuario) {
                if ($usuario->mail != null) {
                    $mensaje = "Solicitud de tarjeta de ingreso lista para imprimir";
                    Mail::to($usuario->mail)->send(new NotificacionTarjetas($mensaje));
                }
            }

            return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Confirmada con éxito.');
        }

        if ($request->input('accion') === 'Rechazar') {
            $tarjeta->estado_id = 4; // Estado de rechazado
            $tarjeta->save();

            return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Rechazada.');
        }

        return back()->withErrors('Error: Acción no válida.');
    }


    public function confirmar(Request $request, string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 3;
        $tarjeta->observaciones = $request->input('observaciones'); // Guardar las observaciones
        $tarjeta->save();
        $usuariosImpresion = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
        ->where('roles.id', '5')
        ->select('users.*')
        ->get();
        foreach ($usuariosImpresion as $usuario) {
            if($usuario->mail!=null){
                $mensaje = "Solicitud de tarjeta de ingreso lista para imprimir";
                Mail::to($usuario->mail)->send(new NotificacionTarjetas($mensaje));
            }
        }

        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Confirmada con éxito.');
    }

    public function rechazar(Request $request, string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 4;
        $tarjeta->observaciones = $request->input('observaciones'); // Guardar las observaciones
        $tarjeta->save();
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Rechazada.');
    }

    public function confirmarImpresion(Request $request)
    {
        $tarjeta = SolicitudTarjeta::find($request->input('id'));
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
      //  dd($request->input('id'));
        $email = $tarjeta->email;
        $tarjeta->nro_tarjeta = $request->input('nro_tarjeta');
        $tarjeta->estado_id = 5;
        $tarjeta->save();
        $usuariosImpresion = User::join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
        ->where('roles.id', '2')
        ->select('users.*')
        ->get();
        foreach ($usuariosImpresion as $usuario) {
            if($usuario->mail!=null){
                $mensaje = "Nueva tarjeta de ingreso IMPRESA y lista para retirar";
                Mail::to($usuario->mail)->send(new NotificacionTarjetas($mensaje));
            }
        }

        $mensaje = "Su Tarjeta de Ingreso a la Facultad de Ingeniería del Ejército ya está lista para retirar.
        Puede pasar por la misma oficina donde la gestionó, los días martes y miércoles de 08:00 a 20:00 hs.";

        Mail::to($email)->send(new SolicitanteTarjeta($tarjeta, $mensaje));
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Tarjeta Lista para retirar.');
    }

    public function entregar(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        return view('solicitudTarjetas.entregar', compact('id', 'tarjeta'));

       // return redirect()->route('tarjeta.recibir')->with('success', 'Tarjeta Lista para retirar.');
    }

    public function recibir(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        return view('solicitudTarjetas.firma', compact('id', 'tarjeta'));

       // return redirect()->route('tarjeta.recibir')->with('success', 'Tarjeta Lista para retirar.');
    }

    public function firmar(Request $request, string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 6;
        $tarjeta->save();

        $imagenBase64 = $request->input('firmaDigital');
        if ($imagenBase64) {
            $encoded_image = explode(",", $imagenBase64)[1];
            $decoded_image = base64_decode($encoded_image);
            $rutaCarpeta = 'public/firmas/';
            $nombreArchivo = 'firma_' . $tarjeta->dni . '.png';
            Storage::put($rutaCarpeta.'/' . $nombreArchivo, $decoded_image);
        }
    }

    public function finalizar(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        if ($tarjeta->estado_id == 6) {
            $tarjeta->estado_id = 7;
            $tarjeta->save();
            return redirect()->route('solicitudTarjeta.index')->with('success', 'Tarjeta Entregada.');
        }else{
            return redirect()->back()->with('error', 'Error: La tarjeta no fue firmada.');
        }

    }
    public function descargarFoto($dni)
    {
        $fotoPath = storage_path('app/public/fotos/' . $dni . '.jpg');
        return response()->download($fotoPath);
    }

    public function descargarRecibo($dni, $extension)
    {
        $reciboPath = storage_path('app/public/recibos/' . $dni . '.'.$extension);
        return response()->download($reciboPath);
    }
    public function impresion()
    {
        $datos = SolicitudTarjeta::where('activo', 1)
        ->orderBy('id', 'asc')
        ->get();

        return view('solicitudTarjetas.impresion', compact('datos'));
    }
    public function imprimir(Request $request)
    {
        // Obtener los IDs de las tarjetas seleccionadas
      //  $tarjetasSeleccionadas = $request->input('seleccionados');
        $tarjetas = SolicitudTarjeta::find($request->input('seleccionados'));

       // $dompdf = new Dompdf();
        $html = '<html><body>';

        /* foreach ($tarjetasSeleccionadas as $id) {
            $tarjetas = SolicitudTarjeta::find($id);
            $fotoPath = storage_path('app/public/fotos/' . $tarjetas->dni . '.jpg');
            if (file_exists($fotoPath)) {
                $html .= "<img src='{{ asset('storage/fotos/".$tarjetas->dni.".jpg') }}' alt='Foto de tarjeta'>";
              // <img src="{{ asset('storage/fotos/'.$data->dni.'.jpg') }}" alt="Usuario" style="width: 100%;">
                $html .= '<br>'; // Agregar un salto de línea después de cada imagen
            }
        } */

        // Finalizar el contenido HTML
       // $html = view('solicitudTarjetas.imprimir', compact('tarjetas'))->render();
        return view('solicitudTarjetas.imprimir', compact('tarjetas'));        // Cargar el contenido HTML en Dompdf
   //     $dompdf->loadHtml($html);

        // Renderizar el PDF
     //   $dompdf->render();

        // Generar el PDF
       // $dompdf->stream("tarjetas_seleccionadas.pdf");
    }

    /**
     * Buscar persona por DNI via AJAX
     */
    public function buscarPersonaPorDni(Request $request)
    {
        $dni = $request->input('dni');

        if (strlen($dni) < 8) {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'El DNI debe tener 8 dígitos'
            ]);
        }

        $persona = Persona::where('dni', $dni)
            ->where('activo', 1)
            ->with(['grado', 'departamento'])
            ->first();

        if ($persona) {
            return response()->json([
                'encontrado' => true,
                'persona' => [
                    'id' => $persona->id,
                    'nombre' => $persona->nombre,
                    'apellido' => $persona->apellido,
                    'dni' => $persona->dni,
                    'email' => $persona->email,
                    'grado_id' => $persona->grado_id,
                    'grado_nombre' => $persona->grado ? $persona->grado->descripcion : null,
                    'departamento_id' => $persona->departamento_id,
                    'departamento_nombre' => $persona->departamento ? $persona->departamento->nombre : null,
                    'cargo' => $persona->cargo,
                    'interno' => $persona->interno
                ]
            ]);
        } else {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'No se encontró una persona con ese DNI'
            ]);
        }
    }

}

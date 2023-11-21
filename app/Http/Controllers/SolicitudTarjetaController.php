<?php
namespace App\Http\Controllers;

use App\Mail\NotificacionTarjetas;
use App\Mail\SolicitanteTarjeta;
use App\Models\Grado;
use App\Models\TipoPersona;
use App\Models\tarjetasIngreso\SolicitudTarjeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SolicitudTarjetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Dump de los permisos del usuario
       // dump($user->permissions);
       $datos = SolicitudTarjeta::where('activo', 1)->get();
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

            $solicitud = new SolicitudTarjeta(); //forma correcta
            $solicitud->fill($request->except('ticket'));
           // dd($request->hasFile('ticket'));

            //if ($request->file('ticket')) {
          //      $path = $request->file('ticket')->store('tickets', 'public'); // Almacenar el archivo en el disco 'public'

                // Asignar la ruta del archivo al modelo de SolicitudTarjeta
              //  $solicitud->ticket_path = $path;
             //   $solicitud->save();
          //  }
        //  dump($request->input());
            $solicitud->save();
            if ($request->hasFile('ticket')) {
                $ticket = $request->file('ticket');
           //     dd($ticket);

                $nombreticket = $solicitud->id . '.' . $ticket->getClientOriginalExtension();
                $ticket->move(storage_path('app/public/recibos'), $nombreticket);

            }
          //  dump($ticket);
            //if ($request->hasFile('image')) {
              //  dump($request->input());
              $base64Image = $request->input('image');
              $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
              $imageName = $solicitud->id . '.jpg'; // Puedes ajustar la extensión según el tipo de imagen que estés recibiendo
              $rutaCarpeta = 'public/fotos/';
              Storage::put($rutaCarpeta . $imageName, $imageData);
             // Storage::disk('public')->put($imageName, $imageData);

              //  dd($imagen);
            //    $nombreImagen = $solicitud->id . '.png';
             //   $imagen->move(storage_path('app/public/fotos'), $nombreImagen);
           // }

            DB::commit();
            //$correo = new NotificacionTarjetas();
            $mensaje = "Se ha creado una nueva solicitud de tarjeta de ingreso";
            Mail::to('sepulveda@fie.undef.edu.ar')->send(new NotificacionTarjetas($mensaje));

            $datos = $request->input();
            Mail::to($request->input('email'))->send(new SolicitanteTarjeta($datos));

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
        $data = SolicitudTarjeta::find($id);
        $titulo = 'Datos de la Solicitud';
        $vista = "solicitudTarjetas.show";
        return view('layouts.modalEdit', compact('data', 'titulo', 'vista', 'id'));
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
                $nombreticket = $solicitud->id . '.' . $ticket->getClientOriginalExtension();
                $ticket->move(storage_path('app/public/recibos'), $nombreticket);
            }

            if($request->input('image')!=null){
                $base64Image = $request->input('image');
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
                $imageName = $solicitud->id . '.jpg';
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

    public function elevar(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 2;
        $tarjeta->save();
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Elevada con éxito.');
    }

    public function confirmar(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 3;
        $tarjeta->save();
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Confirmada con éxito.');
    }

    public function rechazar(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 4;
        $tarjeta->save();
        return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud Rechazada.');
    }

    public function confirmarImpresion(string $id)
    {
        $tarjeta = SolicitudTarjeta::find($id);
        if (!$tarjeta) {
            return back()->withErrors('Error');
        }
        $tarjeta->estado_id = 5;
        $tarjeta->save();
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
            $nombreArchivo = 'firma_' . $tarjeta->id . '.png';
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
}

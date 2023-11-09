<?php

namespace App\Http\Controllers;

use App\Models\Admin\Grado;
use App\Models\admin\TipoPersona;
use App\Models\tarjetasIngreso\SolicitudTarjeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SolicitudTarjetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datos = SolicitudTarjeta::all();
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
            ]);

            $request->offsetSet('create_by', auth()->user()->getAuthIdentifier());

            $solicitud = new SolicitudTarjeta(); //forma correcta
            $solicitud->fill($request->except('ticket'));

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
            return redirect()->route('solicitudTarjeta.index')->with('success', 'Solicitud creada con éxito.');

         } catch (\Exception $e) {
dd($e->getMessage());
             DB::rollback();
            return  redirect()->route('solicitudTarjeta.index')->with('error', $e->getMessage());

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
}

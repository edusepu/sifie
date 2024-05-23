<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\ParteNovedad;
use App\Models\ParteNovedadDetalle;
use App\Models\Persona;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ParteNovedadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener la fecha de hoy
        $today = Carbon::today();

        // Verificar si existe un registro para la fecha de hoy
        $parteNovedad = ParteNovedad::whereDate('fecha', $today)->first();
        $departamentos = Departamento::where('novedades', 1)
            ->where('activo', 1)->get(); //trae solo los departamentos que tienen el campo novedades en 1

        // Si no existe, crear un nuevo registro
        if (!$parteNovedad) {
            foreach ($departamentos as $departamento) {
                $cantidadOf = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 1);
                })->where('departamento_id', $departamento->id)->where('activo', 1)->count();

                $cantidadSubof = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 2);
                })->where('departamento_id', $departamento->id)->where('activo', 1)->count();

                $cantidadSV = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 3);
                })->where('departamento_id', $departamento->id)->where('activo', 1)->count();

                $parteNovedad = new ParteNovedad();
                $parteNovedad->fecha = $today;
                // Establecer valores específicos para cada departamento
                $parteNovedad->departamento_id = $departamento->id;
                $parteNovedad->of_FE = $cantidadOf; // Guardar la cantidad de oficiales en of_FE
                $parteNovedad->subof_FE = $cantidadSubof; // Guardar la cantidad de suboficiales en subof_FE
                $parteNovedad->SV_FE = $cantidadSV; // Guardar la cantidad de suboficiales en SV_FE
                $parteNovedad->save();
            }
        }
        $datos = ParteNovedad::whereDate('fecha', $today)->get();
        $totalesPorTipo = ParteNovedad::whereDate('fecha', $today)
            ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE')
            ->first();
        return view('parteNovedades.index', compact('datos', 'totalesPorTipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function confeccionarParte(Request $request)
    {
        // Obtener la fecha de hoy
        //        $today = Carbon::today();

        $dpto = $request->input('departamento_id');
        $parteId = $request->input('id');
        $fecha = $request->input('fecha');

        $parteNovedad = ParteNovedadDetalle::where('departamento_id', $dpto)->where('parte_novedades_id', $parteId)->whereDate('fecha', $fecha)->first();

        $oficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 1);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();
        $suboficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 2);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();
        $soldados = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 3);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();

        // Obtener civiles con grado null
        $civiles = Persona::where('departamento_id', $dpto)
            ->where('activo', 1)
            ->whereDoesntHave('grado')
            ->get();
        /*  dump($oficiales);
        dump($suboficiales);
        dump($soldados);
        dump($civiles); */
        //dd(auth()->user());
        //dd($parteNovedad);
        //dd($parteNovedad->count()
        // dd($parteNovedad);
        if (!$parteNovedad) {
            foreach ($oficiales as $persona) {
                $parteNovedad = new ParteNovedadDetalle();
                $parteNovedad->fecha = $fecha;
                $parteNovedad->parte_novedades_id = $parteId;
                $parteNovedad->departamento_id = $dpto;
                $parteNovedad->persona_id = $persona->id;
                $parteNovedad->escalafon = 1;
                $parteNovedad->novedad = "";
                $parteNovedad->create_by = auth()->user()->id;
                $parteNovedad->save();
            }

            foreach ($suboficiales as $persona) {
                $parteNovedad = new ParteNovedadDetalle();
                $parteNovedad->fecha = $fecha;
                $parteNovedad->parte_novedades_id = $parteId;
                $parteNovedad->departamento_id = $dpto;
                $parteNovedad->persona_id = $persona->id;
                $parteNovedad->escalafon = 2;
                $parteNovedad->novedad = "";
                $parteNovedad->create_by = auth()->user()->id;
                $parteNovedad->save();
            }
            foreach ($soldados as $persona) {
                $parteNovedad = new ParteNovedadDetalle();
                $parteNovedad->fecha = $fecha;
                $parteNovedad->parte_novedades_id = $parteId;
                $parteNovedad->departamento_id = $dpto;
                $parteNovedad->persona_id = $persona->id;
                $parteNovedad->escalafon = 3;
                $parteNovedad->novedad = "";
                $parteNovedad->create_by = auth()->user()->id;
                $parteNovedad->save();
            }
            foreach ($civiles as $persona) {
                $parteNovedad = new ParteNovedadDetalle();
                $parteNovedad->fecha = $fecha;
                $parteNovedad->parte_novedades_id = $parteId;
                $parteNovedad->departamento_id = $dpto;
                $parteNovedad->persona_id = $persona->id;
                $parteNovedad->escalafon = 0;
                $parteNovedad->novedad = "";
                $parteNovedad->create_by = auth()->user()->id;
                $parteNovedad->save();
            }
        }
        //   dd($parteNovedad);
        $data = ParteNovedadDetalle::where('parte_novedades_id', $request->input('id'))->get();
        $departamento = Departamento::where('id', $dpto)->first();

        return view('parteNovedades.confeccionarParte', compact('oficiales', 'suboficiales', 'soldados', 'civiles', 'data', 'departamento', 'parteId'));
    }

    public function show($id, $persona_id)
    {
        $persona = Persona::find($persona_id);
        $grado = $persona->grado ? $persona->grado->abreviatura : '';
        $titulo = $grado . ' ' . $persona->nombre . ' ' . $persona->apellido;
        $vista = "parteNovedades.show";

        $data = ParteNovedadDetalle::where('parte_novedades_id', $id)->where('persona_id', $persona_id)->get();

        return view('layouts.modalEdit', compact('data', 'persona', 'titulo', 'vista', 'id'));
    }

    public function modificarCausa(Request $request, $id)
    {
        $registro = ParteNovedadDetalle::where('id', $id)->first();
        /*  dump($registro);
        dd($request->input()); */
        if (!$registro) {
            return back()->withErrors('Error');
        }
        $registro->presente = $request->input('presente');
        $registro->novedad = $request->input('novedad');
        /*   dump($request->input());
        dd($request->file('certificado')); */
        if ($request->hasFile('certificado')) {
            // Lógica para subir el certificado
            $file = $request->file('certificado');
            $nombre = $registro->id . '.' . $file->getClientOriginalExtension();
            //  $nombre = $file->getClientOriginalName();
            // $file->move(public_path('certificados'), $nombre);
            $file->move(storage_path('app/public/certificados'), $nombre);

            //  $registro->certificado = $nombre;

        }
        $registro->save();
        return redirect()->route('parte-novedades.confeccionarParte', ['id' => $registro->parte_novedades_id, 'departamento_id' => $registro->departamento_id, 'fecha' => $registro->fecha])->with('success', 'Causa modificada con éxito.');
    }


    public function confeccionarParte2(Request $request)
    {
        // dd($request->input());
        $dpto = $request->input('departamento_id');
        //$listado = Persona::where('departamento_id',$dpto)->where('activo', 1)->orderby('grado_id')->get();
        // Obtener militares con escalafon distinto de 0
        $oficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 1);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();
        $suboficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 2);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();
        $soldados = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 3);
        })->where('departamento_id', $dpto)->where('activo', 1)->orderbyDesc('grado_id')->get();

        // Obtener civiles con grado null
        $civiles = Persona::where('departamento_id', $dpto)
            ->where('activo', 1)
            ->whereDoesntHave('grado')
            ->get();


        $data = ParteNovedadDetalle::where('parte_novedades_id', $request->input('parte_novedad_id'))->get();
        $departamento = Departamento::where('id', $dpto)->first();

        //dd($departamento);
        //dd($data);
        return view('parteNovedades.confeccionarParte', compact('oficiales', 'suboficiales', 'soldados', 'civiles', 'data', 'departamento'));
    }

    public function confeccionarPDF()
    {
        $fecha_actual = date("Y-m-d");

        setlocale(LC_TIME, 'es_ES.UTF-8');
        Carbon::setLocale('es');
        $fecha_actual_parte = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $fecha_actual_parte = strtoupper($fecha_actual_parte);

        $totalesPorTipo = ParteNovedad::whereDate('fecha', $fecha_actual)
            ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE')
            ->first();


            $oficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 1)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderBy('personas.id', 'asc')->get();

        $suboficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 2)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderBy('personas.id', 'asc')->get();

        $soldados_voluntarios = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 3)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderBy('personas.id', 'asc')->get();

        $pdf = Pdf::loadView('parteNovedades.generarPDF', compact('oficiales', 'suboficiales', 'soldados_voluntarios', 'fecha_actual_parte', 'totalesPorTipo'));
        return $pdf->stream();
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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

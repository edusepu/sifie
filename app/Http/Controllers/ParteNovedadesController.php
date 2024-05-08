<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\ParteNovedad;
use App\Models\ParteNovedadDetalle;
use App\Models\Persona;
use Carbon\Carbon;
use Faker\Provider\ar_EG\Person;
use Illuminate\Http\Request;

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
        ->where('activo', 1)
        ->get();
    //    dd($departamentos);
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
                $parteNovedad->of_FE = $cantidadOf; // Guardar la cantidad de personas en of_FE
                $parteNovedad->subof_FE = $cantidadSubof; // Guardar la cantidad de suboficiales en subof_FE
                $parteNovedad->SV_FE = $cantidadSV; // Guardar la cantidad de suboficiales en SV_FE
                // Ajusta las demás columnas según tus requisitos
                $parteNovedad->save();
            }
        }
        $datos = ParteNovedad::whereDate('fecha', $today)->get();
        $totalesPorTipo = ParteNovedad::whereDate('fecha', $today)
        ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE')
        ->first();

      //  dd($datos);

        return view('parteNovedades.index', compact('datos', 'totalesPorTipo'));

      //  return response()->json($parteNovedad);
    }
    public function createOrUpdateForToday()
    {
        // Obtener la fecha de hoy
        $today = Carbon::today();

        // Verificar si existe un registro para la fecha de hoy
        $parteNovedad = ParteNovedad::whereDate('fecha', $today)->first();

        // Si no existe, crear un nuevo registro
        if (!$parteNovedad) {
            $parteNovedad = new ParteNovedad();
            $parteNovedad->fecha = $today;
            // Ajusta las demás columnas según tus requisitos
            $parteNovedad->save();
        }

        return response()->json($parteNovedad);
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
       // dd($request->input());
        $dpto = $request->input('departamento_id');
        $listado = Persona::where('departamento_id',$dpto)->where('activo', 1)->get();
        $data = ParteNovedadDetalle::where('parte_novedades_id', $request->input('parte_novedad_id'))->get();
        $departamento = Departamento::where('id', $dpto)->first();
        //dd($departamento);
        //dd($data);
        return view('parteNovedades.confeccionarParte', compact('listado','data','departamento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

<?php

namespace App\Http\Controllers;

use App\Models\Cursante;
use App\Models\Departamento;
use App\Models\ParteDetallesCursantes;
use App\Models\ParteNovedad;
use App\Models\ParteNovedadDetalle;
use App\Models\ParteNovedadesCursantes;
use App\Models\ParteNovedadesTarde;
use App\Models\ParteNovedadesTardeDetalle;
use App\Models\Persona;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class ParteNovedadesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $roles = $user->getRoleNames(); // Obtener nombres de roles
        $permissions = $user->getAllPermissions(); // Obtener todos los permisos
        // Obtener la fecha de hoy
        $today = Carbon::today();
        if($request->input('fecha')){
            $today = $request->input('fecha');
        }
        // Verificar si existe un registro para la fecha de hoy
        $parteNovedad = ParteNovedad::whereDate('fecha', $today)->first();
        $departamentos = Departamento::where('novedades', 1)
            ->where('activo', 1)->get(); //trae solo los departamentos que tienen el campo novedades en 1
                // Si no existe, crear un nuevo registro
        if (!$parteNovedad) {
            foreach ($departamentos as $departamento) {
                // Obtener IDs del departamento principal y sus subdepartamentos
                $departamentosIds = [$departamento->id];

                // Agregar IDs solo de subdepartamentos que NO tienen novedades=1
                $subdepartamentos = $departamento->allChildren()->get();
                foreach ($subdepartamentos as $subdepartamento) {
                    if ($subdepartamento->novedades != 1) {
                        $departamentosIds[] = $subdepartamento->id;
                    }
                }

                $cantidadOf = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 1);
                })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->count();

                $cantidadSubof = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 2);
                })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->count();

                $cantidadSV = Persona::whereHas('grado', function ($query) {
                    $query->where('escalafon', 3);
                })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->count();

                $cantidadCiviles = Persona::whereIn('departamento_id', $departamentosIds)
                    ->where('activo', 1)
                    ->where(function($query) {
                        $query->whereDoesntHave('grado')
                            ->orWhereHas('grado', function($subQuery) {
                                $subQuery->where('escalafon', 0);
                            });
                    })
                    ->count();

                $parteNovedad = new ParteNovedad();
                $parteNovedad->fecha = $today;
                // Establecer valores específicos para cada departamento
                $parteNovedad->departamento_id = $departamento->id;
                $parteNovedad->of_FE = $cantidadOf; // Guardar la cantidad de oficiales en of_FE
                $parteNovedad->subof_FE = $cantidadSubof; // Guardar la cantidad de suboficiales en subof_FE
                $parteNovedad->SV_FE = $cantidadSV; // Guardar la cantidad de suboficiales en SV_FE
                $parteNovedad->Civiles_FE = $cantidadCiviles; // Guardar la cantidad de civiles en Civiles_FE

                $parteNovedad->save();

                // Crear los detalles del parte para este departamento
                $this->crearDetallesParte($departamento->id, $departamentosIds, $today, $parteNovedad->id, $user->id);
            }

             // parte novedades tarde
             $parteNovedadTarde = new ParteNovedadesTarde();
             $parteNovedadTarde->fecha = $today;
             $parteNovedadTarde->save();
        }

        $parteCursantes = ParteNovedadesCursantes::whereDate('fecha', $today)->first();
        $cursantes = Cursante::where('activo', 1)->get();
        if (!$parteCursantes) {
           // foreach ($cursantes as $persona) {
            for($i = 1; $i <= 5; $i++){
                $parteCursantes = new ParteNovedadesCursantes();
                $parteCursantes->fecha = $today;
                $parteCursantes->anio = $i;
                $parteCursantes->save();
            }
        }

        $datos = ParteNovedad::whereDate('fecha', $today)->get();
        $totalesPorTipo = ParteNovedad::whereDate('fecha', $today)
        ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE, SUM(Civiles_FE) as total_civiles_FE,SUM(of_Ausente) as total_of_Ausente, SUM(subof_Ausente) as total_subof_Ausente, SUM(SV_Ausente) as total_SV_Ausente, SUM(Civiles_Ausente) as total_civiles_Ausente , SUM(of_Presente) as total_of_Presente, SUM(subof_Presente) as total_subof_Presente, SUM(SV_Presente) as total_SV_Presente, SUM(Civiles_Presente) as total_Civiles_Presente')
        ->first();
        $listo = ParteNovedad::whereDate('fecha', $today)->where('estado', 1)->count();
        $dpto = $user->persona->departamento_id;
        $listoTarde = ParteNovedadesTarde::whereDate('fecha', $today)->where('estado', 1)->count();

        if ($user->hasAnyRole(['Subdirector', 'Encargado de Personal', 'Administrador Novedades'])){

            return view('parteNovedades.index', compact('datos', 'listo', 'totalesPorTipo', 'today', 'listoTarde'));
        }elseif($user->hasAnyRole(['Jefe de Departamento', 'Encargado de Departamento'])) {
            // Obtener el departamento del usuario
            $departamentoUsuario = Departamento::find($dpto);

            // Encontrar el departamento que maneja novedades
            $departamentoNovedades = $this->encontrarDepartamentoConNovedades($departamentoUsuario);

            if (!$departamentoNovedades) {
                return redirect()->back()->with('error', 'No se encontró un departamento superior con novedades habilitadas.');
            }

            $dptoNovedades = $departamentoNovedades->id;

            $parteId = ParteNovedad::whereDate('fecha', $today)->where('departamento_id', $dptoNovedades)->value('id');
            $request = Request::create('/dummy-route', 'POST', [
                'id' => $parteId,
                'departamento_id' => $dpto, // Mantener el departamento original del usuario
                'fecha' => Carbon::today()->toDateString(),
            ]);

            // Llamar a la función confeccionarParte con el objeto Request creado
            return $this->confeccionarParte($request);
        }elseif($user->hasAnyRole(['Bedel'])) {
            $usuario = User::where('id', $user->id)->first();
            $anio = $usuario->persona->cursante->anio;
            $parteId = ParteNovedadesCursantes::whereDate('fecha', $today)->where('anio', $anio)->value('id');
            $request = Request::create('/dummy-route', 'POST', [
                'id' => $parteId,
                'fecha' => Carbon::today()->toDateString(),
                'anio' => $anio,
            ]);

            // Llamar a la función confeccionarParte con el objeto Request creado
            return $this->confeccionarParteCursante($request);
        }elseif($user->hasAnyRole(['Jefe de Cursantes'])) {
            $usuario = User::where('id', $user->id)->first();

            $listo = ParteNovedadesCursantes::whereDate('fecha', $today)->where('estado', 1)->count();

            $datos = ParteNovedadesCursantes::whereDate('fecha', $today)->get();
            // Llamar a la función confeccionarParte con el objeto Request creado
            return view('parteNovedades.indexCursantes', compact('datos', 'listo'));
        }
    }
    public function indexCursante()
    {
        $user = Auth::user();
        $roles = $user->getRoleNames(); // Obtener nombres de roles
        $permissions = $user->getAllPermissions(); // Obtener todos los permisos
        // Obtener la fecha de hoy
        $today = Carbon::today();

        $departamentos = Departamento::where('novedades', 1)
            ->where('activo', 1)->get(); //trae solo los departamentos que tienen el campo novedades en 1



        $parteCursantes = ParteNovedadesCursantes::whereDate('fecha', $today)->first();
        $cursantes = Cursante::where('activo', 1)->get();
        $datos = ParteNovedad::whereDate('fecha', $today)->get();
        /*$ totalesPorTipo = ParteNovedad::whereDate('fecha', $today)
        ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE, SUM(of_Ausente) as total_of_Ausente, SUM(subof_Ausente) as total_subof_Ausente, SUM(SV_Ausente) as total_SV_Ausente, SUM(of_Presente) as total_of_Presente, SUM(subof_Presente) as total_subof_Presente, SUM(SV_Presente) as total_SV_Presente')
        ->first(); */
        $listo = ParteNovedad::whereDate('fecha', $today)->where('estado', 1)->count();
        $dpto = $user->persona->departamento_id;


            $usuario = User::where('id', $user->id)->first();
            $listo = ParteNovedadesCursantes::whereDate('fecha', $today)->where('estado', 1)->count();

            $datos = ParteNovedadesCursantes::whereDate('fecha', $today)->get();
            // Llamar a la función confeccionarParte con el objeto Request creado
            return view('parteNovedades.indexCursantes', compact('datos', 'listo'));



    }

    public function indexTarde(Request $request)

    {
        $user = Auth::user();
        $roles = $user->getRoleNames(); // Obtener nombres de roles
        $permissions = $user->getAllPermissions(); // Obtener todos los permisos
        // Obtener la fecha de hoy
        $today = Carbon::today();
        if($request->input('fecha')){
            $today = $request->input('fecha');
        }
        $listo = ParteNovedadesTarde::whereDate('fecha', $today)->where('estado', 1)->count();

        // Verificar si existe un registro para la fecha de hoy
        $parteNovedad = ParteNovedadesTarde::whereDate('fecha', $today)->first();

       // dump($parteNovedad->detalle);
       /* foreach ($parteNovedad->detalle as $detalle) {
            dump($detalle->persona);
        }*/
        $data =  $parteNovedad;
        $fecha = $request->input('fecha');
        $soloFecha = Carbon::parse($fecha)->toDateString();
        $parte = ParteNovedadesTarde::whereDate('fecha', $today)->first();
        //dd($parte);
        $parteId = $listo;
        return view('parteNovedades.indexTarde', compact('parteNovedad', 'today', 'listo', 'data', 'soloFecha', 'parte', 'parteId'));



    }


    public function create()
    {
        //
    }
    public function descargarCertificado($id)
    {
        $extensions = ['jpg', 'png', 'pdf', 'jpeg'];
        $filePath = null;

        foreach ($extensions as $extension) {
            $path = storage_path('app/public/certificados/' . $id . '.' . $extension);
            if (file_exists($path)) {
                $filePath = $path;
                break;
            }
        }

        if ($filePath) {
            return response()->download($filePath);
        } else {
            abort(404, 'Archivo no encontrado.');
        }
    }

    public function descargarCertificadoTarde($id)
    {
        $extensions = ['jpg', 'png', 'pdf', 'jpeg'];
        $filePath = null;

        foreach ($extensions as $extension) {
            $path = storage_path('app/public/certificadosTarde/' . $id . '.' . $extension);
            if (file_exists($path)) {
                $filePath = $path;
                break;
            }
        }

        if ($filePath) {
            return response()->download($filePath);
        } else {
            abort(404, 'Archivo no encontrado.');
        }
    }

    public function confeccionarParte(Request $request)
    {
      //  dd($request->input());
        $dpto = $request->input('departamento_id');
        $parteId = $request->input('id');
        $fecha = $request->input('fecha');

        // Validar que la fecha no sea null
        if (!$fecha) {
            $fecha = Carbon::today()->toDateString();
        }

        // Validar que el departamento_id no sea null
        if (!$dpto) {
            return redirect()->back()->with('error', 'Departamento no válido.');
        }

        // Encontrar el departamento que debe manejar las novedades
        $departamentoOriginal = Departamento::find($dpto);
        $departamentoNovedades = $this->encontrarDepartamentoConNovedades($departamentoOriginal);

        if (!$departamentoNovedades) {
            return redirect()->back()->with('error', 'No se encontró un departamento superior con novedades habilitadas.');
        }

        // Usar el departamento que maneja novedades para el parte
        $dptoNovedades = $departamentoNovedades->id;

        $soloFecha = Carbon::parse($fecha)->toDateString();
        $fecha_seleccionada = $fecha." 00:00:00";//Carbon::createFromFormat('Y-m-d H:i:s', $fecha);

        $parte = ParteNovedad::where('departamento_id',$dptoNovedades)->whereDate('fecha', $fecha)->first();
     /*    dump($fecha);
        dump($dpto);
        dd($parte); */
        if(!$parte){
            $parte = new ParteNovedad();
            $parte->fecha = $fecha;
            $parte->departamento_id = $dptoNovedades;
            $parte->of_FE = 0;
            $parte->subof_FE = 0;
            $parte->SV_FE = 0;
            $parte->Civiles_FE = 0;
            $parte->of_Ausente = 0;
            $parte->subof_Ausente = 0;
            $parte->SV_Ausente = 0;
            $parte->Civiles_Ausente = 0;
            $parte->of_Presente = 0;
            $parte->subof_Presente = 0;
            $parte->SV_Presente = 0;
            $parte->Civiles_Presente = 0;
            $parte->save();
        }

        // Si el departamento original no tiene novedades habilitadas,
        // necesitamos incluir todas las personas de departamentos sin novedades
        // bajo el departamento que sí maneja novedades
        if ($departamentoOriginal->novedades != 1) {
            // El departamento original no maneja novedades,
            // así que verificamos si ya existen detalles para este departamento
            $existenDetalles = ParteNovedadDetalle::where('departamento_id', $dptoNovedades)
                ->whereDate('fecha', $fecha)
                ->exists();

            if (!$existenDetalles) {
                // Crear detalles para el departamento que maneja novedades
                $this->crearDetallesParaDepartamentoConNovedades($dptoNovedades, $fecha, $parte->id);
            }
        }

        // Log para debugging (opcional)
       // \Log::info("Departamento novedades usado: " . $dptoNovedades);

                // Los detalles ya se crean automáticamente en el index, solo consultamos
        $parteNovedad = ParteNovedadDetalle::where('departamento_id',$dptoNovedades)->whereDate('fecha', $fecha)->first();

        // NOTA: Los detalles del parte se crean automáticamente en el método index()
        // cuando se accede por primera vez al día, independientemente de qué departamento ingrese.
        // Esto garantiza que todos los departamentos tengan sus detalles creados desde el inicio.

        //   dd($parteNovedad);

        // Si el departamento original no tiene novedades, filtrar solo las personas relevantes
        if ($departamentoOriginal->novedades != 1) {
            // Obtener IDs del departamento original y sus subdepartamentos
            $departamentosRelevantes = [$dpto];
            $subdepartamentos = $departamentoOriginal->allChildren()->get();
            foreach ($subdepartamentos as $subdepartamento) {
                $departamentosRelevantes[] = $subdepartamento->id;
            }

            $data = ParteNovedadDetalle::where('departamento_id', $dptoNovedades)
                ->where('fecha', $request->input('fecha'))
                ->whereHas('persona', function($query) use ($departamentosRelevantes) {
                    $query->whereIn('departamento_id', $departamentosRelevantes);
                })
                ->with('persona.grado')
                ->get();
        } else {
            // Si el departamento sí maneja novedades, mostrar todas las personas del parte
            $data = ParteNovedadDetalle::where('departamento_id', $dptoNovedades)
                ->where('fecha', $request->input('fecha'))
                ->with('persona.grado')
                ->get();
        }

        $data = $data->sortBy(function ($detalle) {
            // Ordenamiento consistente: escalafón → grado → antigüedad
            $escalafon = $detalle->escalafon;
            $ordenEscalafon = match($escalafon) {
                1 => 1, // Oficiales
                2 => 2, // Suboficiales
                3 => 3, // Soldados/Voluntarios
                default => 4 // Civiles (escalafon 0 o null)
            };
////
            $gradoId = $detalle->persona->grado ? $detalle->persona->grado->id : 0;
            $antiguedad = $detalle->persona->antiguedad ?: 0;

            // Ordenamiento consistente para todos: escalafón asc, grado desc, antigüedad asc
            return sprintf('%d_%04d_%04d', $ordenEscalafon, 9999-$gradoId, $antiguedad);
        });

        $departamento = Departamento::where('id', $dptoNovedades)->first();

        // Crear las variables separadas por escalafón para la vista
        $oficiales = $data->where('escalafon', 1);
        $suboficiales = $data->where('escalafon', 2);
        $soldados = $data->where('escalafon', 3);
        $civiles = $data->whereIn('escalafon', [0, null]);

        // Información adicional para debugging y transparencia
        $totalPersonas = $data->count();
        $departamentosIncluidos = 1; // Solo el departamento que maneja novedades
        $subdepartamentosIncluidos = 0; // Para este flujo no hay subdepartamentos

        return view('parteNovedades.confeccionarParte', compact(
            'parte',
            'oficiales',
            'suboficiales',
            'soldados',
            'civiles',
            'data',
            'departamento',
            'parteId',
            'soloFecha',
            'fecha_seleccionada',
            'totalPersonas',
            'departamentosIncluidos',
            'subdepartamentosIncluidos'
        ));


    }

    public function confeccionarParteCursante(Request $request)
    {
       // dd($request->input());
        //$dpto = $request->input('departamento_id');
        $user = Auth::user();
        $parteId = $request->input('id');
        $fecha = $request->input('fecha');
        $anio = $request->input('anio');
        $parte = ParteNovedadesCursantes::where('fecha', $fecha)->where('id', $parteId)->first();
        $anio = $parte->anio;
       // dd($parte);
        $cursantes = Cursante::where('activo', 1)->where('anio', $anio)->get();
        $cursantes = Cursante::where('cursantes.activo', 1)
        ->where('anio', $anio)
        ->join('personas', 'cursantes.persona_id', '=', 'personas.id')
        ->join('grados', 'personas.grado_id', '=', 'grados.id')
        ->orderBy('grados.id', 'desc')
        ->orderBy('personas.antiguedad')
        ->select('cursantes.*') // Asegura que solo se seleccionen las columnas del modelo Cursante
        ->get();

    //    $parte = ParteNovedad::where('id', $parteId)->first();
        $parteNovedad = ParteDetallesCursantes::where('anio',$anio)->where('parte_id', $parteId)->whereDate('fecha', $fecha)->first();
        //$curso = ($parteNovedad);
       // dump($parteNovedad);
        $tipoCarrera = ($user->persona->cursante ? $user->persona->cursante->carrera->tipo_carrera : 0);
        if (!$parteNovedad) {
            foreach ($cursantes as $persona) {
              //  dd($datos->cursante->carrera->tipo_carrera)
              if($tipoCarrera == $persona->carrera->tipo_carrera){
             //   dump($persona);
                $parteNovedad = new ParteDetallesCursantes();
                $parteNovedad->parte_id = $parteId;
                $parteNovedad->fecha = $fecha;
                $parteNovedad->anio = $persona->anio;
                $parteNovedad->cursante_id = $persona->id;
               // $parteNovedad->escalafon = 1;
                $parteNovedad->novedad = "";
             //   $parteNovedad->create_by = auth()->user()->id;
                $parteNovedad->save();
              }
            }
        }

        $data = ParteDetallesCursantes::where('anio',$anio)->where('parte_id', $parteId)->where('fecha', $request->input('fecha'))->get();
     //   dd($data);
      //  $departamento = Departamento::where('id', $dpto)->first();
      $request = Request::create('/dummy-route', 'POST', [
        'id' => $parteId,
        'fecha' => Carbon::today()->toDateString(),
        'anio' => $anio,
    ]);
        return view('parteNovedades.confeccionarParteCursantes', compact('parteId','parte','cursantes','data','anio'));


    }
    public function updateEstado(Request $request, $id)
    {
        // Encuentra el registro por su ID
        $parteNovedad = ParteNovedad::find($id);
        $detalles = ParteNovedadDetalle::where('parte_novedades_id', $id)/* ->whereIn('escalafon', [1,2,3]) */->get();
        $ofAusentes = $detalles->where('presente', 2)->where('escalafon', 1)->count();
        $subofAusentes = $detalles->where('presente', 2)->where('escalafon', 2)->count();
        $svAusentes = $detalles->where('presente', 2)->where('escalafon', 3)->count();
        $ofPresentes = $detalles->where('presente', 1)->where('escalafon', 1)->count();
        $subofPresentes = $detalles->where('presente', 1)->where('escalafon', 2)->count();
        $svPresentes = $detalles->where('presente', 1)->where('escalafon', 3)->count();
        $civilesAusentes = $detalles->where('presente', 2)->where('escalafon', null)->Where('escalafon', 0)->count();
       // dump($civilesAusentes);
      /*   $civilesAusentes = $detalles->where('presente', 2)
                            ->where(function($query) {$query->whereNull('escalafon')->orWhere('escalafon', 0);})->count();


                            dump($civilesAusentes); */
        $civilesPresentes = $detalles->where('presente', 1)
        ->where('escalafon', null)->Where('escalafon', 0)
                            ->count();
//dd($civilesPresentes);
        try {

            DB::beginTransaction();
            $responsable = User::where('id_persona', auth()->user()->id_persona)->first();
            //dd($responsable);
            $parteNovedad->of_Ausente = $ofAusentes;
            $parteNovedad->subof_Ausente = $subofAusentes;
            $parteNovedad->SV_Ausente = $svAusentes;
            $parteNovedad->of_Presente = $ofPresentes;
            $parteNovedad->subof_Presente = $subofPresentes;
            $parteNovedad->SV_Presente = $svPresentes;
            $parteNovedad->Civiles_Ausente = $civilesAusentes;
            $parteNovedad->Civiles_Presente = $civilesPresentes;
            $parteNovedad->estado = 2;
            $parteNovedad->confirmado_por = auth()->user()->id;
            $parteNovedad->save();
            DB::commit();
            return redirect()->route('parte-novedades.index')->with('success', 'Parte de Departamento elevado correctamente.');

           // return redirect()->back()->with('success', 'Estado actualizado correctamente.');
        }
         catch (\Exception $e) {
             DB::rollback();
             dd($e->getMessage());
             return redirect()->back()->with('error', 'Registro no encontrado.');
           //  return back()->withErrors($e->getMessage());
         }
    }

    public function updateEstadoTarde(Request $request, $id)
    {
        // Encuentra el registro por su ID
        $parteNovedad = ParteNovedadesTarde::find($id);
        $detalles = ParteNovedadesTardeDetalle::where('parte_id', $id)->get();
        $ofAusentes = $detalles->where('presente', 2)->where('escalafon', 1)->count();
        $subofAusentes = $detalles->where('presente', 2)->where('escalafon', 2)->count();
        $svAusentes = $detalles->where('presente', 2)->where('escalafon', 3)->count();
        $ofPresentes = $detalles->where('presente', 1)->where('escalafon', 1)->count();
        $subofPresentes = $detalles->where('presente', 1)->where('escalafon', 2)->count();
        $svPresentes = $detalles->where('presente', 1)->where('escalafon', 3)->count();
        $civilesAusentes = $detalles->where('presente', 2)->where('escalafon', null)->count();
        $civilesAusentes = $detalles->where('presente', 2)
                            ->where(function($query) {$query->whereNull('escalafon')->orWhere('escalafon', 0);})->count();
        $civilesPresentes = $detalles->where('presente', 1)
                            ->where(function($query) {
                                $query->whereNull('escalafon')
                                    ->orWhere('escalafon', 0);
                            })
                            ->count();

        try {

            DB::beginTransaction();
            $responsable = User::where('id_persona', auth()->user()->id_persona)->first();
            //dd($responsable);
            $parteNovedad->of_Ausente = $ofAusentes;
            $parteNovedad->subof_Ausente = $subofAusentes;
            $parteNovedad->SV_Ausente = $svAusentes;
            $parteNovedad->of_Presente = $ofPresentes;
            $parteNovedad->subof_Presente = $subofPresentes;
            $parteNovedad->SV_Presente = $svPresentes;
            $parteNovedad->Civiles_Ausente = $civilesAusentes;
            $parteNovedad->Civiles_Presente = $civilesPresentes;
            $parteNovedad->estado = 2;
            $parteNovedad->confirmado_por = auth()->user()->id;
            $parteNovedad->save();
            DB::commit();
            return redirect()->route('parte-novedades-tarde')->with('success', 'Parte de Departamento elevado correctamente.');

           // return redirect()->back()->with('success', 'Estado actualizado correctamente.');
        }
         catch (\Exception $e) {
             DB::rollback();
             dd($e->getMessage());
             return redirect()->back()->with('error', 'Registro no encontrado.');
           //  return back()->withErrors($e->getMessage());
         }
    }


    public function updateEstadoCursante(Request $request, $id)
    {
        $parteNovedad = ParteNovedadesCursantes::find($id);
        try {
            DB::beginTransaction();
            $parteNovedad->estado = 2;
            $parteNovedad->confirmado_por = auth()->user()->id;
            $parteNovedad->save();
            DB::commit();
            return redirect()->route('parte-novedades.index')->with('success', 'Parte de novedades elevado correctamente.');
        }
         catch (\Exception $e) {
             DB::rollback();
             dd($e->getMessage());
             return redirect()->back()->with('error', 'Registro no encontrado.');
         }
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
    public function showCursante($id, $persona_id)
    {
        $cursante = Cursante::find($persona_id);
       // dd($persona);
        $grado = $cursante->persona->grado ? $cursante->persona->grado->abreviatura : '';
        $titulo = $grado . ' ' . $cursante->persona->nombre . ' ' . $cursante->persona->apellido;
        $vista = "parteNovedades.showCursante";

        $data = ParteDetallesCursantes::where('parte_id', $id)->where('cursante_id', $persona_id)->get();

        return view('layouts.modalEdit', compact('data', 'cursante', 'titulo', 'vista', 'id'));
    }

    public function showTarde($id, $persona_id)
    {
        $persona = Persona::find($persona_id);
        $grado = $persona->grado ? $persona->grado->abreviatura : '';
        $titulo = $grado . ' ' . $persona->nombre . ' ' . $persona->apellido;
        $vista = "parteNovedades.showTarde";

        $data = ParteNovedadesTardeDetalle::where('parte_id', $id)->where('persona_id', $persona_id)->get();

        return view('layouts.modalEdit', compact('data', 'persona', 'titulo', 'vista', 'id'));
    }

    public function modificarCausa(Request $request, $id)
    {
        $registro = ParteNovedadDetalle::where('id', $id)->first();

        if (!$registro) {
            return back()->withErrors('Error');
        }
        $registro->presente = $request->input('presente');
        $registro->novedad = $request->input('novedad');
       // dump($request->input());
      //  dump($request->hasFile('certificado'));
        if ($request->hasFile('certificado')) {
            // Lógica para subir el certificado
            $file = $request->file('certificado');
            $nombre = $registro->id . '.' . $file->getClientOriginalExtension();
            $file->move(storage_path('app/public/certificados'), $nombre);
            //dump($nombre);
            //dump(storage_path('app/public/certificados'));
        }
       // dd($registro);
        $registro->update_by = auth()->user()->id;
        $registro->save();

        // Asegurar que la fecha esté en el formato correcto
        $fecha = $registro->fecha ? Carbon::parse($registro->fecha)->toDateString() : Carbon::today()->toDateString();

        return redirect()->route('parte-novedades.confeccionarParte', [
            'id' => $registro->parte_novedades_id,
            'departamento_id' => $registro->departamento_id,
            'fecha' => $fecha
        ])->with('success', 'Causa modificada con éxito.');
    }

    public function modificarCausaTarde(Request $request, $id)
    {
       // dd($request->input());
        $registro = ParteNovedadesTardeDetalle::where('id', $id)->first();
     //   dd($registro);
        if (!$registro) {
            return back()->withErrors('Error');
        }

        $registro->presente = $request->input('presente');
        $registro->novedad = $request->input('novedad');
        if ($request->hasFile('certificado')) {
            $file = $request->file('certificado');
            $nombre = $registro->id . '.' . $file->getClientOriginalExtension();
            $file->move(storage_path('app/public/certificadosTarde'), $nombre);
        }
        $registro->update_by = auth()->user()->id;
        $registro->save();
        return redirect()->route('parte-novedades-tarde')->with('success', 'Causa modificada con éxito.');
    }
    public function modificarCausaCursante(Request $request, $id)
    {
        $registro = ParteDetallesCursantes::where('id', $id)->first();
    //dump($request->input());
        if (!$registro) {
            return back()->withErrors('Error');
        }
        $registro->presente = $request->input('presente');
        $registro->novedad = $request->input('novedad');
        /*if ($request->hasFile('certificado')) {
            // Lógica para subir el certificado
            $file = $request->file('certificado');
            $nombre = $registro->id . '.' . $file->getClientOriginalExtension();
            $file->move(storage_path('app/public/certificados'), $nombre);

        }*/
        //$registro->update_by = auth()->user()->id;
        $user = Auth::user();

        $usuario = User::where('id', $user->id)->first();
       // dump($usuario);
         $anio = $usuario->persona->cursante->anio;
       //  dump($usuario->persona->cursante->anio);
       //  $parteId = $request->input('id');
         $fecha =  Carbon::today()->toDateString();
       //  dump($anio);
        // dump($fecha);
         $parteId = ParteNovedadesCursantes::whereDate('fecha', $fecha)->where('anio', $anio)->value('id');
       //  dd($parteId);

         $request = Request::create('/dummy-route', 'POST', [
             'id' => $parteId,
             'fecha' => Carbon::today()->toDateString(),
             'anio' => $anio,
         ]);
        $registro->save();
        return redirect()->route('parte-novedades.index')->with('success', 'Causa modificada con éxito.');
    }

    public function cambiarPresente(Request $request, $id)
    {
        $registro = ParteNovedadDetalle::find($id);
        if ($registro) {
            $registro->presente = 1;
            $registro->novedad = "";
            $registro->save();
        }
        return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
    }

    public function cambiarPresenteTarde(Request $request, $id)
    {
      //  dump($id);
       // dump($request->input());
        $registro = ParteNovedadesTardeDetalle::find($id);
      //  dd($registro);
        if ($registro) {
            $registro->presente = 1;
            $registro->novedad = "";
            $registro->save();
        }
        return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
    }

    public function cambiarTarde(Request $request, $parteId, $id, $tarde)
    {

        $registro = ParteNovedadDetalle::find($id);
        $fecha = $registro->fecha;
      // dump($registro);
        $idtarde = ParteNovedadesTarde::where('fecha', $fecha)->first();
//dump($idtarde);
        if ($registro) {
            if ($tarde == 'true') {
                $registro->turno_tarde = 1;
                $registro->presente = 0;
                $registro->novedad = "Turno Tarde";
                $registro->save();

                // Crear el registro en parte_novedades_tarde


                ParteNovedadesTardeDetalle::create([
                    'fecha' => $registro->fecha,
                    'persona_id' => $registro->persona_id,
                    'departamento_id' => $registro->departamento_id,
                    'create_by' => auth()->user()->id, // ID del usuario logueado
                    "parte_id" => $idtarde->id,

                ]);

                return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
            } else {
                $registro->turno_tarde = 0;
                $registro->novedad = "";
                $registro->save();

                // Buscar y eliminar el registro en parte_novedades_tarde
                ParteNovedadesTardeDetalle::where('fecha', $registro->fecha)
                    ->where('persona_id', $registro->persona_id)
                    ->delete();

                return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
            }
        }

        return response()->json(['success' => false, 'message' => 'Registro no encontrado'], 404);
    }




    public function cambiarPresenteCursante(Request $request, $id)
    {
        $parteId = $request->input('parteId');
        $registro = ParteDetallesCursantes::where('cursante_id', $id)->where('parte_id',$parteId )->first();
        if ($registro) {
            $registro->presente = 1;
            $registro->novedad = "";
            $registro->save();
        }

        return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente']);
    }

    public function confeccionarPDF(Request $request, $fecha)
    {
     //   dump($request->input());
     //   dump($fecha);
       // $fecha_actual =$fecha;

        $fecha_actual = Carbon::parse($fecha)->format('Y-m-d');


        setlocale(LC_TIME, 'es_ES.UTF-8');
        Carbon::setLocale('es');
        $fecha_actual_parte = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $fecha = Carbon::createFromFormat('Y-m-d', $fecha_actual);
        $fecha_actual_parte = strtoupper($fecha_actual_parte);
        $fecha_actual_parte2 = $fecha->translatedFormat('d \d\e F \d\e Y');
        $fecha_actual_parte2 = strtoupper($fecha_actual_parte2);

      //  dump($fecha_actual_parte2);
     //   dump($fecha_actual);
       // dump($fecha_actual_parte);
      /*  $totalesPorTipo = ParteNovedad::whereDate('fecha', $fecha_actual)
            ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE')
            ->first();*/
            $totalesPorTipo = ParteNovedad::whereDate('fecha', $fecha_actual)
            ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE, SUM(Civiles_FE) as total_Civiles_FE, SUM(of_Ausente) as total_of_Ausente, SUM(subof_Ausente) as total_subof_Ausente, SUM(SV_Ausente) as total_SV_Ausente, SUM(Civiles_ausente) as total_Civiles_Ausente,SUM(of_Presente) as total_of_Presente, SUM(subof_Presente) as total_subof_Presente, SUM(SV_Presente) as total_SV_Presente, SUM(Civiles_Presente) as total_Civiles_Presente')
            ->first();

            $oficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 1)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderby('antiguedad', 'asc')
            ->orderBy('personas.id', 'asc')->get();

        $suboficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 2)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderby('antiguedad', 'asc')
            ->orderBy('personas.id', 'asc')->get();

        $soldados_voluntarios = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 3)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderby('antiguedad', 'asc')
            ->orderBy('personas.id', 'asc')->get();



        $civiles = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 0)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.id', 'asc')->get();


        $pdf = Pdf::loadView('parteNovedades.generarPDF', compact('oficiales', 'suboficiales', 'soldados_voluntarios', 'fecha_actual_parte2', 'totalesPorTipo', 'civiles'));
        return $pdf->stream();
    }

    public function confeccionarPDFParcial(Request $request, $fecha)
    {
        $dpto = $request->input('departamento');
        $fecha_actual = Carbon::parse($fecha)->format('Y-m-d');
        setlocale(LC_TIME, 'es_ES.UTF-8');
        Carbon::setLocale('es');
        $fecha_actual_parte = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $fecha = Carbon::createFromFormat('Y-m-d', $fecha_actual);
        $fecha_actual_parte = strtoupper($fecha_actual_parte);
        $fecha_actual_parte2 = $fecha->translatedFormat('d \d\e F \d\e Y');
        $fecha_actual_parte2 = strtoupper($fecha_actual_parte2);

        $totalesPorTipo = ParteNovedad::whereDate('fecha', $fecha_actual)->where('departamento_id',  $dpto)
        ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE, SUM(Civiles_FE) as total_Civiles_FE, SUM(of_Ausente) as total_of_Ausente, SUM(subof_Ausente) as total_subof_Ausente, SUM(SV_Ausente) as total_SV_Ausente, SUM(Civiles_ausente) as total_Civiles_Ausente,SUM(of_Presente) as total_of_Presente, SUM(subof_Presente) as total_subof_Presente, SUM(SV_Presente) as total_SV_Presente, SUM(Civiles_Presente) as total_Civiles_Presente')
        ->first();

        $oficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 1)
        ->where('parte_novedades_detalle.departamento_id',  $dpto)
        ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
        ->orderBy('personas.grado_id', 'desc')
        ->orderBy('personas.id', 'asc')->get();

        $suboficiales = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 2)
        ->where('parte_novedades_detalle.departamento_id',  $dpto)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderBy('personas.id', 'asc')->get();

        $soldados_voluntarios = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 3)
        ->where('parte_novedades_detalle.departamento_id',  $dpto)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.grado_id', 'desc')
            ->orderBy('personas.id', 'asc')->get();

        $civiles = ParteNovedadDetalle::where('fecha', $fecha_actual)->where('escalafon', 0)
        ->where('parte_novedades_detalle.departamento_id',  $dpto)
            ->join('personas', 'parte_novedades_detalle.persona_id', '=', 'personas.id')
            ->orderBy('personas.id', 'asc')->get();


        $pdf = Pdf::loadView('parteNovedades.generarPDF', compact('oficiales', 'suboficiales', 'soldados_voluntarios', 'fecha_actual_parte2', 'totalesPorTipo', 'civiles'));
        return $pdf->stream();
    }
    public function confeccionarPDFTarde(Request $request, $fecha)
    {
       // $dpto = $request->input('departamento');
        $fecha_actual = Carbon::parse($fecha)->format('Y-m-d');
        setlocale(LC_TIME, 'es_ES.UTF-8');
        Carbon::setLocale('es');
        $fecha_actual_parte = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $fecha = Carbon::createFromFormat('Y-m-d', $fecha_actual);
        $fecha_actual_parte = strtoupper($fecha_actual_parte);
        $fecha_actual_parte2 = $fecha->translatedFormat('d \d\e F \d\e Y');
        $fecha_actual_parte2 = strtoupper($fecha_actual_parte2);

        $totalesPorTipo = ParteNovedadesTarde::whereDate('fecha', $fecha_actual)
        ->selectRaw('SUM(of_FE) as total_of_FE, SUM(subof_FE) as total_subof_FE, SUM(SV_FE) as total_SV_FE, SUM(Civiles_FE) as total_Civiles_FE, SUM(of_Ausente) as total_of_Ausente, SUM(subof_Ausente) as total_subof_Ausente, SUM(SV_Ausente) as total_SV_Ausente, SUM(Civiles_ausente) as total_Civiles_Ausente,SUM(of_Presente) as total_of_Presente, SUM(subof_Presente) as total_subof_Presente, SUM(SV_Presente) as total_SV_Presente, SUM(Civiles_Presente) as total_Civiles_Presente')
        ->first();

        $data = ParteNovedadesTardeDetalle::where('fecha', $fecha_actual)
        ->join('personas', 'parte_novedades_tarde_detalle.persona_id', '=', 'personas.id')
        ->orderBy('personas.grado_id', 'desc')
        ->orderBy('personas.id', 'asc')->get();

        $pdf = Pdf::loadView('parteNovedades.generarPDFTarde', compact('data', 'fecha_actual_parte2'));
        return $pdf->stream();
    }



    public function confeccionarPDFCursantes()
    {
        $fecha_actual = date("Y-m-d");

        setlocale(LC_TIME, 'es_ES.UTF-8');
        Carbon::setLocale('es');
        $fecha_actual_parte = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $fecha_actual_parte = strtoupper($fecha_actual_parte);

        $data = ParteDetallesCursantes::where('fecha', $fecha_actual)
            ->orderBy('anio', 'asc')
            ->orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('parteNovedades.generarPDFCursantes', compact('data', 'fecha_actual_parte'));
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

    /**
     * Crear detalles del parte para un departamento específico
     */
    private function crearDetallesParte($departamentoId, $departamentosIds, $fecha, $parteId, $userId = null)
    {
        // Obtener personal por escalafón
        $oficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 1);
        })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->orderbyDesc('grado_id')->orderBy('antiguedad', 'asc')->get();

        $suboficiales = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 2);
        })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->orderbyDesc('grado_id')->orderBy('antiguedad', 'asc')->get();

        $soldados = Persona::whereHas('grado', function ($query) {
            $query->where('escalafon', 3);
        })->whereIn('departamento_id', $departamentosIds)->where('activo', 1)->orderbyDesc('grado_id')->orderBy('antiguedad', 'asc')->get();

        $civiles = Persona::whereIn('departamento_id', $departamentosIds)
            ->where('activo', 1)
            ->where(function($query) {
                $query->whereDoesntHave('grado')
                    ->orWhereHas('grado', function($subQuery) {
                        $subQuery->where('escalafon', 0)
                        ->orWhere('escalafon', 4);
                    });
            })
            ->get();

        // Crear detalles para oficiales
        foreach ($oficiales as $persona) {
            ParteNovedadDetalle::create([
                'fecha' => $fecha,
                'parte_novedades_id' => $parteId,
                'departamento_id' => $departamentoId, // Usar el departamento padre, no el original de la persona
                'persona_id' => $persona->id,
                'escalafon' => 1,
                'novedad' => "",
                'create_by' => $userId ?? auth()->id(),
            ]);
        }

        // Crear detalles para suboficiales
        foreach ($suboficiales as $persona) {
            ParteNovedadDetalle::create([
                'fecha' => $fecha,
                'parte_novedades_id' => $parteId,
                'departamento_id' => $departamentoId, // Usar el departamento padre, no el original de la persona
                'persona_id' => $persona->id,
                'escalafon' => 2,
                'novedad' => "",
                'create_by' => $userId ?? auth()->id(),
            ]);
        }

        // Crear detalles para soldados
        foreach ($soldados as $persona) {
            ParteNovedadDetalle::create([
                'fecha' => $fecha,
                'parte_novedades_id' => $parteId,
                'departamento_id' => $departamentoId, // Usar el departamento padre, no el original de la persona
                'persona_id' => $persona->id,
                'escalafon' => 3,
                'novedad' => "",
                'create_by' => $userId ?? auth()->id(),
            ]);
        }

        // Crear detalles para civiles
        foreach ($civiles as $persona) {
            ParteNovedadDetalle::create([
                'fecha' => $fecha,
                'parte_novedades_id' => $parteId,
                'departamento_id' => $departamentoId, // Usar el departamento padre, no el original de la persona
                'persona_id' => $persona->id,
                'escalafon' => 0,
                'novedad' => "",
                'create_by' => $userId ?? auth()->id(),
            ]);
        }
    }

    private function encontrarDepartamentoConNovedades($departamento)
    {
        if ($departamento->novedades == 1) {
            return $departamento;
        }

        if ($departamento->parent_id) {
            return $this->encontrarDepartamentoConNovedades(Departamento::find($departamento->parent_id));
        }

        return null; // No se encontró un departamento con novedades habilitadas
    }

    /**
     * Crear detalles para un departamento que maneja novedades incluyendo
     * todas las personas de departamentos subordinados sin novedades
     */
    private function crearDetallesParaDepartamentoConNovedades($departamentoNovedadesId, $fecha, $parteId)
    {
        $departamentoNovedades = Departamento::find($departamentoNovedadesId);

        // Obtener todos los departamentos que deben incluirse:
        // 1. El departamento que maneja novedades
        // 2. Todos sus subdepartamentos que NO tienen novedades habilitadas
        $departamentosIncluidos = [$departamentoNovedadesId];

        $this->agregarDepartamentosSinNovedades($departamentoNovedades, $departamentosIncluidos);

        // Crear detalles para todas las personas de estos departamentos
        $this->crearDetallesParte($departamentoNovedadesId, $departamentosIncluidos, $fecha, $parteId);
    }

    /**
     * Agregar recursivamente departamentos sin novedades habilitadas
     */
    private function agregarDepartamentosSinNovedades($departamento, &$departamentosIncluidos)
    {
        $subdepartamentos = $departamento->children()->where('activo', 1)->get();

        foreach ($subdepartamentos as $subdepartamento) {
            if ($subdepartamento->novedades != 1) {
                $departamentosIncluidos[] = $subdepartamento->id;
                // Recursivamente agregar subdepartamentos
                $this->agregarDepartamentosSinNovedades($subdepartamento, $departamentosIncluidos);
            }
        }
    }
}

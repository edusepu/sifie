<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Persona;
use App\Models\Oficina;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Permission\Models\Permission;

class GuiaTelefonicaController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:guia-telefonica.ver');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Verificar permiso específico
        $this->authorize('guia-telefonica.ver');

        $search = $request->get('search');
        $departamento_id = $request->get('departamento');

        // Obtener personas con sus relaciones
        $personas = Persona::with(['grado', 'departamento', 'tipoArma'])
            ->leftJoin('grados', 'personas.grado_id', '=', 'grados.id')
            ->select(
                'personas.id',
                'personas.nombre',
                'personas.apellido',
                'personas.dni',
                'personas.email',
                'personas.interno',
                'personas.cargo',
                'personas.departamento_id',
                'personas.grado_id',
                'personas.antiguedad',
                'personas.activo',
                'personas.guia_telefonica',
                DB::raw("'persona' as tipo_entidad"),
                DB::raw("CONCAT(personas.nombre, ' ', personas.apellido) as nombre_completo"),
                DB::raw("COALESCE(grados.escalafon, 999) as escalafon"),
                DB::raw("personas.updated_at as updated_at")
            )
            ->activas()
            ->enGuiaTelefonica()
            ->deDepartamentosEnGuia() // Solo departamentos que aparecen en la guía
            ->search($search)
            ->byDepartamento($departamento_id);

        // Obtener oficinas
        $oficinas = Oficina::with('departamento')
            ->select(
                'id',
                'nombre',
                DB::raw("NULL as apellido"),
                DB::raw("NULL as dni"),
                'email',
                'interno',
                'descripcion_corta as cargo',
                'departamento_id',
                DB::raw("NULL as grado_id"),
                DB::raw("NULL as antiguedad"),
                'activo',
                DB::raw("1 as guia_telefonica"),
                DB::raw("'oficina' as tipo_entidad"),
                'nombre as nombre_completo',
                DB::raw("999 as escalafon"), // Para que aparezcan al final
                'updated_at'
            )
            ->activas()
            ->search($search)
            ->byDepartamento($departamento_id);

        // Combinar y ordenar
        $resultados = $personas->union($oficinas)
            ->orderBy('escalafon', 'asc')
            ->orderByRaw('COALESCE(grado_id, 0) DESC')
            ->orderByRaw('COALESCE(antiguedad, 999) ASC')
            ->orderBy('nombre_completo', 'asc')
            ->paginate(20);

        // Recargar las relaciones para las personas después del union
        $personasIds = $resultados->where('tipo_entidad', 'persona')->pluck('id');
        if ($personasIds->count() > 0) {
            $personasConRelaciones = Persona::with(['grado', 'departamento', 'tipoArma'])
                ->whereIn('id', $personasIds)
                ->get()
                ->keyBy('id');

            // Agregar las relaciones a los resultados
            $resultados->getCollection()->transform(function ($item) use ($personasConRelaciones) {
                if ($item->tipo_entidad === 'persona' && isset($personasConRelaciones[$item->id])) {
                    $persona = $personasConRelaciones[$item->id];
                    $item->grado = $persona->grado;
                    $item->departamento = $persona->departamento;
                    $item->tipoArma = $persona->tipoArma;
                }
                return $item;
            });
        }

        // Obtener todos los departamentos para el filtro
        $departamentos = Departamento::where('activo', 1)
            ->where('guia', true) // Solo departamentos que aparecen en la guía
            ->get();

        return view('guia_telefonica.index', compact('resultados', 'departamentos', 'search', 'departamento_id'));
    }

    /**
     * Exportar guía telefónica a PDF
     */
    public function exportarPDF()
    {
        // Verificar permiso específico
        $this->authorize('guia-telefonica.ver');

        // Obtener solo departamentos padre principales (sin parent_id) que aparecen en la guía
        $departamentosPrincipales = Departamento::where('activo', 1)
            ->where('guia', true)
            ->whereNull('parent_id') // Solo departamentos padre principales
            ->with(['children' => function($query) {
                $query->where('activo', 1)
                    ->where('guia', true);
            }])
            ->orderBy('descripcion', 'asc')
            ->get();

        // Para cada departamento principal, consolidar todas las personas y oficinas
        // El ordenamiento final respeta la jerarquía: escalafón → grado → antigüedad → nombre
        foreach ($departamentosPrincipales as $departamentoPrincipal) {
            // Obtener personas del departamento principal
            $personasPrincipales = Persona::with(['grado', 'tipoArma'])
                ->leftJoin('grados', 'personas.grado_id', '=', 'grados.id')
                ->select('personas.*', 'grados.escalafon')
                ->where('departamento_id', $departamentoPrincipal->id)
                ->activas()
                ->enGuiaTelefonica()
                ->deDepartamentosEnGuia()
                ->orderByRaw('COALESCE(grados.escalafon, 999) ASC')
                ->orderByRaw('COALESCE(personas.grado_id, 0) DESC')
                ->orderByRaw('COALESCE(personas.antiguedad, 999) ASC')
                ->orderBy('personas.nombre', 'asc')
                ->get();

            // Obtener oficinas del departamento principal
            $oficinasPrincipales = Oficina::where('departamento_id', $departamentoPrincipal->id)
                ->activas()
                ->orderBy('orden', 'asc')
                ->orderBy('nombre', 'asc')
                ->get();

            // Obtener personas de todos los subdepartamentos
            $personasSubdepartamentos = collect();
            $oficinasSubdepartamentos = collect();

            foreach ($departamentoPrincipal->children as $subdepartamento) {
                $personasSub = Persona::with(['grado', 'tipoArma'])
                    ->leftJoin('grados', 'personas.grado_id', '=', 'grados.id')
                    ->select('personas.*', 'grados.escalafon')
                    ->where('departamento_id', $subdepartamento->id)
                    ->activas()
                    ->enGuiaTelefonica()
                    ->deDepartamentosEnGuia()
                    ->orderByRaw('COALESCE(grados.escalafon, 999) ASC')
                    ->orderByRaw('COALESCE(personas.grado_id, 0) DESC')
                    ->orderByRaw('COALESCE(personas.antiguedad, 999) ASC')
                    ->orderBy('personas.nombre', 'asc')
                    ->get();

                $oficinasSub = Oficina::where('departamento_id', $subdepartamento->id)
                    ->activas()
                    ->orderBy('orden', 'asc')
                    ->orderBy('nombre', 'asc')
                    ->get();

                $personasSubdepartamentos = $personasSubdepartamentos->merge($personasSub);
                $oficinasSubdepartamentos = $oficinasSubdepartamentos->merge($oficinasSub);
    }

            // Combinar y ordenar todas las personas y oficinas del departamento principal
            // Ordenamiento: escalafón (asc) → grado_id (desc) → antigüedad (asc) → nombre (asc)
            // Las personas sin grado van al final (escalafón = 999)
            $departamentoPrincipal->todasPersonas = $personasPrincipales->merge($personasSubdepartamentos)
                ->sortBy(function($persona) {
                    // Primero por escalafón (ascendente) - usar el campo directo de la consulta
                    $escalafon = $persona->escalafon ?? 999;

                    // Luego por grado_id (descendente - mayor grado primero)
                    $gradoId = $persona->grado_id ?? 0;

                    // Luego por antigüedad (ascendente - menor antigüedad primero)
                    $antiguedad = $persona->antiguedad ?? 999;

                    // Finalmente por nombre (ascendente)
                    $nombre = strtolower($persona->nombre ?? '');

                    return [$escalafon, -$gradoId, $antiguedad, $nombre];
                });

            $departamentoPrincipal->todasOficinas = $oficinasPrincipales->merge($oficinasSubdepartamentos)
                ->sortBy(function($oficina) {
                    // Primero por orden (ascendente)
                    $orden = $oficina->orden ?? 999;

                    // Luego por nombre (ascendente)
                    $nombre = strtolower($oficina->nombre ?? '');

                    return [$orden, $nombre];
                });
        }

                // Generar PDF
        $pdf = Pdf::loadView('guia_telefonica.pdf', compact('departamentosPrincipales'));

        // Configurar el PDF con opciones robustas
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'defaultFont' => 'Arial',
            'dpi' => 120,
            'chroot' => public_path(),
            'enable_php' => false,
            'enable_javascript' => false,
            'enable_remote' => false
        ]);

        // Mostrar PDF en el navegador (funciona sin extensión GD)
        return $pdf->stream('guia_telefonica_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Descargar guía telefónica a PDF (requiere extensión GD)
     */
    public function descargarPDF()
    {
        // Verificar permiso específico
        $this->authorize('guia-telefonica.ver');

        // Obtener solo departamentos padre principales (sin parent_id) que aparecen en la guía
        $departamentosPrincipales = Departamento::where('activo', 1)
            ->where('guia', true)
            ->whereNull('parent_id') // Solo departamentos padre principales
            ->with(['children' => function($query) {
                $query->where('activo', 1)
                    ->where('guia', true);
            }])
            ->orderBy('descripcion', 'asc')
            ->get();

        // Para cada departamento principal, consolidar todas las personas y oficinas
        // El ordenamiento final respeta la jerarquía: escalafón → grado → antigüedad → nombre
        foreach ($departamentosPrincipales as $departamentoPrincipal) {
            // Obtener personas del departamento principal
            $personasPrincipales = Persona::with(['grado', 'tipoArma'])
                ->leftJoin('grados', 'personas.grado_id', '=', 'grados.id')
                ->select('personas.*', 'grados.escalafon')
                ->where('departamento_id', $departamentoPrincipal->id)
                ->activas()
                ->enGuiaTelefonica()
                ->deDepartamentosEnGuia()
                ->orderByRaw('COALESCE(grados.escalafon, 999) ASC')
                ->orderByRaw('COALESCE(personas.grado_id, 0) DESC')
                ->orderByRaw('COALESCE(personas.antiguedad, 999) ASC')
                ->orderBy('personas.nombre', 'asc')
                ->get();

            // Obtener oficinas del departamento principal
            $oficinasPrincipales = Oficina::where('departamento_id', $departamentoPrincipal->id)
                ->activas()
                ->orderBy('orden', 'asc')
                ->orderBy('nombre', 'asc')
                ->get();

            // Obtener personas de todos los subdepartamentos
            $personasSubdepartamentos = collect();
            $oficinasSubdepartamentos = collect();

            foreach ($departamentoPrincipal->children as $subdepartamento) {
                $personasSub = Persona::with(['grado', 'tipoArma'])
                    ->leftJoin('grados', 'personas.grado_id', '=', 'grados.id')
                    ->select('personas.*', 'grados.escalafon')
                    ->where('departamento_id', $subdepartamento->id)
                    ->activas()
                    ->enGuiaTelefonica()
                    ->deDepartamentosEnGuia()
                    ->orderByRaw('COALESCE(grados.escalafon, 999) ASC')
                    ->orderByRaw('COALESCE(personas.grado_id, 0) DESC')
                    ->orderByRaw('COALESCE(personas.antiguedad, 999) ASC')
                    ->orderBy('personas.nombre', 'asc')
                    ->get();

                $oficinasSub = Oficina::where('departamento_id', $subdepartamento->id)
                    ->activas()
                    ->orderBy('orden', 'asc')
                    ->orderBy('nombre', 'asc')
                    ->get();

                $personasSubdepartamentos = $personasSubdepartamentos->merge($personasSub);
                $oficinasSubdepartamentos = $oficinasSubdepartamentos->merge($oficinasSub);
            }

            // Combinar y ordenar todas las personas y oficinas del departamento principal
            // Ordenamiento: escalafón (asc) → grado_id (desc) → antigüedad (asc) → nombre (asc)
            // Las personas sin grado van al final (escalafón = 999)
            $departamentoPrincipal->todasPersonas = $personasPrincipales->merge($personasSubdepartamentos)
                ->sortBy(function($persona) {
                    // Primero por escalafón (ascendente) - usar el campo directo de la consulta
                    $escalafon = $persona->escalafon ?? 999;

                    // Luego por grado_id (descendente - mayor grado primero)
                    $gradoId = $persona->grado_id ?? 0;

                    // Luego por antigüedad (ascendente - menor antigüedad primero)
                    $antiguedad = $persona->antiguedad ?? 999;

                    // Finalmente por nombre (ascendente)
                    $nombre = strtolower($persona->nombre ?? '');

                    return [$escalafon, -$gradoId, $antiguedad, $nombre];
                });

            $departamentoPrincipal->todasOficinas = $oficinasPrincipales->merge($oficinasSubdepartamentos)
                ->sortBy(function($oficina) {
                    // Primero por orden (ascendente)
                    $orden = $oficina->orden ?? 999;

                    // Luego por nombre (ascendente)
                    $nombre = strtolower($oficina->nombre ?? '');

                    return [$orden, $nombre];
                });
        }

        // Generar PDF
        $pdf = Pdf::loadView('guia_telefonica.pdf', compact('departamentosPrincipales'));

        // Configurar el PDF con opciones robustas
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'defaultFont' => 'Arial',
            'dpi' => 120,
            'chroot' => public_path(),
            'enable_php' => false,
            'enable_javascript' => false,
            'enable_remote' => false
        ]);

        // Intentar descargar el PDF (puede fallar si no hay extensión GD)
        try {
            return $pdf->download('guia_telefonica_' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            // Si falla la descarga, mostrar en el navegador
            return $pdf->stream('guia_telefonica_' . date('Y-m-d') . '.pdf');
        }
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
    }

    /**
     * Display the specified resource.
     */
    public function show(Persona $persona)
    {
        // Verificar permiso específico
        $this->authorize('guia-telefonica.ver');

        $persona->load(['grado', 'departamento', 'tipoArma']);
        return view('guia_telefonica.show', compact('persona'));
    }

     // API para búsqueda rápida (opcional)
    public function busquedaRapida(Request $request)
    {
        // Verificar permiso específico
        $this->authorize('guia-telefonica.ver');

        $search = $request->get('q');

         // Obtener personas
        $personas = Persona::with(['grado', 'departamento'])
            ->activas()
             ->enGuiaTelefonica()
            ->search($search)
             ->limit(5)
            ->get()
            ->map(function ($persona) {
                return [
                    'id' => $persona->id,
                    'nombre' => $persona->nombre_con_grado,
                    'cargo' => $persona->cargo,
                    'departamento' => $persona->departamento->nombre ?? '',
                    'interno' => $persona->interno,
                     'email' => $persona->email,
                     'tipo' => 'persona'
                 ];
             });

         // Obtener oficinas
         $oficinas = Oficina::with('departamento')
             ->activas()
             ->search($search)
             ->whereHas('departamento', function($query) {
                 $query->where('guia', true);
             })
             ->limit(5)
             ->get()
             ->map(function ($oficina) {
                 return [
                     'id' => $oficina->id,
                     'nombre' => $oficina->nombre,
                     'cargo' => $oficina->descripcion_corta,
                     'departamento' => $oficina->departamento->nombre ?? '',
                     'interno' => $oficina->interno,
                     'email' => $oficina->email,
                     'tipo' => 'oficina'
                ];
            });

         // Combinar resultados
         $resultados = $personas->concat($oficinas)->take(10);

         return response()->json($resultados);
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

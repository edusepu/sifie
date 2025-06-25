@extends('adminlte::page')

@section('title', 'Solicitudes de Salida de Guarnicion')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
 <style>
    /* .container-fluid {
        background: linear-gradient(135deg, #EAE9E5 0%, #A59F97 100%);
        min-height: 100vh;
        padding: 40px 0;
    } */

    .card-header {
        background: white;
        border-radius: 15px 15px 0 0;
        border-bottom: none;
    }

    .rounded-circle {
        background: #081E4B !important;
        border: 3px solid #EAE9E5 !important;
    }

    .btn-primary, .btn-lg {
        background: linear-gradient(135deg, #081E4B 0%, #3E3A42 100%) !important;
        border: none;
        color: white;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(8, 30, 75, 0.4);
    }

    .badge.bg-info {
        background-color: #081E4B !important;
        color: white;
    }

    .badge.bg-warning {
        background-color: #A59F97 !important;
        color: #081E4B !important;
    }

    .badge.bg-success {
        background-color: #3E3A42 !important;
    }

    .btn-outline-primary {
        color: #081E4B;
        border-color: #081E4B;
    }

    .btn-outline-primary:hover {
        background-color: #081E4B;
        border-color: #081E4B;
    }

    .btn-outline-secondary {
        color: #3E3A42;
        border-color: #3E3A42;
    }

    .btn-outline-secondary:hover {
        background-color: #3E3A42;
        border-color: #3E3A42;
    }

    /* Estilos para la paginación */
    .page-item.active .page-link {
        background: linear-gradient(135deg, #081E4B 0%, #3E3A42 100%);
        border-color: #081E4B;
    }

    .page-link {
        color: #081E4B;
    }

    .page-link:hover {
        color: #3E3A42;
    }

    /* Estilos para los modales */
    .modal-header {
        background: #081E4B;
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .modal-header .btn-close {
        color: white;
        text-shadow: none;
        opacity: 1;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-footer {
        border-top: 1px solid #EAE9E5;
    }

    .btn-success {
        background: linear-gradient(135deg, #081E4B 0%, #3E3A42 100%);
        border: none;
    }

    .btn-danger {
        background: #3E3A42;
        border: none;
    }

    .text-muted {
        color: #A59F97 !important;
    }

    .form-control:focus {
        border-color: #081E4B;
        box-shadow: 0 0 0 0.2rem rgba(8, 30, 75, 0.25);
    }

    .list-group-item {
        padding: .25rem 0.25rem;
    }

    /* Colores para alertas */
    .alert-success {
        background-color: #6CBA20;
        border-color: #6CBA20;
        color: white;
    }

    .alert-danger {
        background-color: #C70F0B;
        border-color: #C70F0B;
        color: white;
    }

    .alert-warning {
        background-color: #C78411;
        border-color: #C78411;
        color: white;
    }

    .alert-info {
        background-color: #199CAE;
        border-color: #199CAE;
        color: white;
    }

    /* Badges con colores secundarios */
    .badge.bg-info {
        background-color: #199CAE !important;
        color: white;
    }

    .badge.bg-success {
        background-color: #6CBA20 !important;
        color: white;
    }

    .badge.bg-warning {
        background-color: #C78411 !important;
        color: white;
    }

    .badge.bg-danger {
        background-color: #C70F0B !important;
        color: white;
    }

    /* Botones con colores secundarios */
    .btn-success {
        background: #6CBA20 !important;
        border-color: #6CBA20;
        color: white;
    }

    .btn-success:hover {
        background: #5da41c !important;
        border-color: #5da41c;
    }

    .btn-danger {
        background: #C70F0B !important;
        border-color: #C70F0B;
        color: white;
    }

    .btn-danger:hover {
        background: #b00d0a !important;
        border-color: #b00d0a;
    }

    .btn-warning {
        background: #C78411 !important;
        border-color: #C78411;
        color: white;
    }

    .btn-warning:hover {
        background: #b0740f !important;
        border-color: #b0740f;
    }

    .btn-info {
        background: #199CAE !important;
        border-color: #199CAE;
        color: white;
    }

    .btn-info:hover {
        background: #158799 !important;
        border-color: #158799;
    }

    /* Botones outline */
    .btn-outline-success {
        color: #6CBA20;
        border-color: #6CBA20;
    }

    .btn-outline-success:hover {
        background-color: #6CBA20;
        border-color: #6CBA20;
        color: white;
    }

    .btn-outline-danger {
        color: #C70F0B;
        border-color: #C70F0B;
    }

    .btn-outline-danger:hover {
        background-color: #C70F0B;
        border-color: #C70F0B;
        color: white;
    }

    .btn-outline-warning {
        color: #C78411;
        border-color: #C78411;
    }

    .btn-outline-warning:hover {
        background-color: #C78411;
        border-color: #C78411;
        color: white;
    }

    .btn-outline-info {
        color: #199CAE;
        border-color: #199CAE;
    }

    .btn-outline-info:hover {
        background-color: #199CAE;
        border-color: #199CAE;
        color: white;
    }

    /* Estados de focus para los botones */
    .btn:focus {
        box-shadow: 0 0 0 0.25rem rgba(25, 156, 174, 0.25);
    }

    .btn-success:focus {
        box-shadow: 0 0 0 0.25rem rgba(108, 186, 32, 0.25);
    }

    .btn-danger:focus {
        box-shadow: 0 0 0 0.25rem rgba(199, 15, 11, 0.25);
    }

    .btn-warning:focus {
        box-shadow: 0 0 0 0.25rem rgba(199, 132, 17, 0.25);
    }

</style>

@endpush

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
    @endif

    <div class="container-fluid" style="background: linear-gradient(135deg, #e8e2f4 0%, #f4e8f4 100%); min-height: 100vh; padding: 40px 0;">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <!-- Header -->
                    <div class="card-header text-center py-4" style="background: white; border-radius: 15px 15px 0 0; border-bottom: none;">
                        <h3 class="mb-2" style="color: #1f2937; font-weight: 700;">Gestión de Salidas de Guarnición</h3>
                        <p class="text-muted mb-0">Administre las solicitudes de salida de guarnición</p>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Botones de acción -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0" style="color: #374151; font-weight: 600;">Lista de Solicitudes</h4>
                            @can('salida-guarnicion.crear')
                            <a href="{{ route('salida-guarnicion.create') }}" class="btn btn-lg px-4 py-2"
                            style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border: none; color: white; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);">
                                <i class="fas fa-plus me-2"></i>Nueva Solicitud
                            </a>
                            @endcan
                        </div>

                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <select class="form-control" id="filtroEstado" onchange="aplicarFiltros()">
                                    <option value="">Todos los estados</option>
                                    <option value="1" {{ request('estado') == '1' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="2" {{ request('estado') == '2' ? 'selected' : '' }}>Aprobado</option>
                                    <option value="3" {{ request('estado') == '3' ? 'selected' : '' }}>Rechazado</option>
                                 {{--    <option value="4" {{ request('estado') == '4' ? 'selected' : '' }}>Finalizado</option> --}}
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-control" id="filtroCurso" onchange="aplicarFiltros()">
                                    <option value="">Todos los cursos</option>
                                    <option value="1" {{ request('curso') == '1' ? 'selected' : '' }}>Primer Año</option>
                                    <option value="2" {{ request('curso') == '2' ? 'selected' : '' }}>Segundo Año</option>
                                    <option value="3" {{ request('curso') == '3' ? 'selected' : '' }}>Tercer Año</option>
                                    <option value="4" {{ request('curso') == '4' ? 'selected' : '' }}>Cuarto Año</option>
                                    <option value="5" {{ request('curso') == '5' ? 'selected' : '' }}>Quinto Año</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="filtroPersona" placeholder="Buscar por apellido o nombre..." value="{{ request('persona') }}">

                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-primary ms-2" onclick="aplicarFiltros()">
                                    <i class="fas fa-search me-1"></i>Buscar
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="limpiarFiltros()">
                                    <i class="fas fa-times me-1"></i>Limpiar
                                </button>
                            </div>
                        </div>

                        <!-- Tabla -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="tablaSolicitudes">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Solicitante</th>
                                        <th>Curso / Departamento</th>
                                        <th>Lugar</th>
                                        <th>Período</th>
                                        <th>Estado</th>
                                        <th>Fecha Solicitud</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($salidas as $salida)
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">#{{ $salida->id }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $salida->persona->full_name }}</strong>
                                                    <br>

                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $salida->curso_texto!="Desconocido" ? $salida->curso_texto : $salida->persona->departamento->abreviatura }}</span>
                                            </td>
                                            <td>
                                                <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $salida->lugar }}">
                                                    {{ $salida->lugar }}
                                                </span>
                                            </td>
                                            <td>
                                                <small>
                                                    <strong>Desde:</strong> {{ $salida->fecha_desde->format('d/m/Y') }}<br>
                                                    <strong>Hasta:</strong> {{ $salida->fecha_hasta->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                @switch($salida->estado)
                                                    @case(1)
                                                        <span class="badge bg-warning text-dark">
                                                            <i class="fas fa-clock me-1"></i>Pendiente
                                                        </span>
                                                        @break
                                                    @case(2)
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check me-1"></i>Aprobado
                                                        </span>
                                                        @break
                                                    @case(3)
                                                        <span class="badge bg-danger">
                                                            <i class="fas fa-times me-1"></i>Rechazado
                                                        </span>
                                                        @break
                                                    @case(4)
                                                        <span class="badge bg-secondary">
                                                            <i class="fas fa-check-double me-1"></i>Finalizado
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <small>{{ $salida->created_at->format('d/m/Y H:i') }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @can('salida-guarnicion.ver')
                                                    <a href="{{ route('salida-guarnicion.show', $salida) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @if($salida->esPendiente())
                                                        @can('salida-guarnicion.editar')
                                                           {{--  <a href="{{ route('salida-guarnicion.edit', $salida) }}"
                                                            class="btn btn-sm btn-outline-secondary" title="Editar">
                                                                <i class="fas fa-edit"></i>
                                                            </a> --}}
                                                        @endcan
                                                        @can('salida-guarnicion.aprobar')
                                                            <button type="button" class="btn btn-sm btn-outline-success"
                                                                    onclick="aprobarSolicitud({{ $salida->id }})" title="Aprobar">
                                                                <i class="fas fa-check"></i>
                                                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                                            </button>
                                                        @endcan
                                                        @can('salida-guarnicion.rechazar')
                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                    onclick="rechazarSolicitud({{ $salida->id }})" title="Rechazar">
                                                                <i class="fas fa-times"></i>
                                                                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                                            </button>
                                                        @endcan
                                                    @endif
                                                    @can('salida-guarnicion.eliminar')
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                                onclick="eliminarSolicitud({{ $salida->id }})" title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                                    <h5>No hay solicitudes registradas</h5>
                                                    <p>Comience creando una nueva solicitud de salida de guarnición.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        @if($salidas->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="pagination-info">
                                    Mostrando {{ $salidas->firstItem() }} a {{ $salidas->lastItem() }} de {{ $salidas->total() }} registros
                                </div>
                                <nav>
                                    <ul class="pagination">
                                        {{-- Previous Page Link --}}
                                        @if ($salidas->onFirstPage())
                                            <li class="page-item disabled" aria-disabled="true">
                                                <span class="page-link">&laquo;</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $salidas->previousPageUrl() }}" rel="prev">&laquo;</a>
                                            </li>
                                        @endif

                                        {{-- Pagination Elements --}}
                                        @foreach ($salidas->getUrlRange(1, $salidas->lastPage()) as $page => $url)
                                            @if ($page == $salidas->currentPage())
                                                <li class="page-item active" aria-current="page">
                                                    <span class="page-link">{{ $page }}</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                </li>
                                            @endif
                                        @endforeach

                                        {{-- Next Page Link --}}
                                        @if ($salidas->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $salidas->nextPageUrl() }}" rel="next">&raquo;</a>
                                            </li>
                                        @else
                                            <li class="page-item disabled" aria-disabled="true">
                                                <span class="page-link">&raquo;</span>
                                            </li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para aprobar solicitud -->
    <div class="modal fade" id="modalAprobar2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aprobar Solicitud</h5>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>
                <form id="formAprobar2" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="persona_autoriza_aprobar" class="form-label">Persona que autoriza</label>
                           {{--  <select name="persona_autoriza" id="persona_autoriza_aprobar" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <!-- Se llenarán dinámicamente -->
                            </select> --}}
                            <span class="text-muted">
                                {{ Auth::user()->name }}
                            </span>
                            <input type="hidden" name="persona_autoriza" value="{{ Auth::user()->id }}">
                        </div>
                        <div class="mb-3">
                            <label for="observaciones_aprobar" class="form-label">Observaciones</label>
                            <textarea name="observaciones" id="observaciones_aprobar" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <span class="button-text">Aprobar Solicitud</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para rechazar solicitud -->
    <div class="modal fade" id="modalRechazar2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rechazar Solicitud</h5>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>
                <form id="formRechazar2" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="persona_autoriza_rechazar" class="form-label">Persona que rechaza</label>
                            <span class="text-muted">
                                {{ Auth::user()->name }}
                            </span>
                            <input type="hidden" name="persona_autoriza" value="{{ Auth::user()->id }}">
                        </div>
                        <div class="mb-3">
                            <label for="observaciones_rechazar" class="form-label">Motivo del rechazo *</label>
                            <textarea name="observaciones" id="observaciones_rechazar" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">
                            <span class="button-text">Rechazar Solicitud</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection



@push('styles')
<style>
    /* Helpers de visibilidad */
    .hidden {
        display: none !important;
    }

    @media (min-width: 640px) {
        .sm\:hidden {
            display: none !important;
        }
        .sm\:flex {
            display: flex !important;
        }
    }

    @media (max-width: 639px) {
        .sm\:block {
            display: block !important;
        }
        .sm\:inline-flex {
            display: inline-flex !important;
        }
    }

    /* Resto de estilos existentes */
    .btn:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.05);
    }

    .badge {
        font-size: 0.75em;
    }

    .btn-group .btn {
        margin-right: 2px;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    /* Estilos mejorados para la paginación */
    .pagination {
        margin-bottom: 0;
        gap: 5px;
    }

    .page-item .page-link {
        border-radius: 8px;
        padding: 8px 16px;
        margin: 0;
        border: 1px solid #e5e7eb;
        color: #4f46e5;
        background-color: #ffffff;
        transition: all 0.3s ease;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-link svg {
        width: 14px;
        height: 14px;
        vertical-align: middle;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-color: #4f46e5;
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1), 0 2px 4px -1px rgba(79, 70, 229, 0.06);
    }

    .page-item.disabled .page-link {
        background-color: #f9fafb;
        border-color: #e5e7eb;
        color: #9ca3af;
    }

    .page-link:hover:not(.active) {
        background-color: #f3f4f6;
        border-color: #e5e7eb;
        color: #312e81;
        transform: translateY(-1px);
    }

    .page-link:focus {
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        outline: none;
    }

    .pagination-info {
        color: #6b7280;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 8px 0;
    }
</style>
@endpush


@push('js')

<script>
let personas = @json(\App\Models\Persona::orderBy('apellido')->get(['id', 'apellido', 'nombre']));
let persona_autoriza = @json(Auth::user()->id);
const baseUrl = '{{ url("") }}';

// Función para mostrar/ocultar spinner en un botón
function toggleSpinner(button, show) {
    if (!button) return;

    const icon = button.querySelector('i');
    const spinner = button.querySelector('.spinner-border');
    const text = button.querySelector('.button-text');

    button.disabled = show;

    if (icon) {
        icon.classList.toggle('d-none', show);
    }

    if (spinner) {
        spinner.classList.toggle('d-none', !show);
    }

    if (text) {
        text.classList.toggle('d-none', show);
    }
}

// Función para aprobar solicitud
function aprobarSolicitud(id) {
    const button = event.currentTarget;
    toggleSpinner(button, true);

    $('#modalAprobar2').modal('show');
    const form = document.getElementById('formAprobar2');
    form.action = `${baseUrl}/salida-guarnicion/${id}/aprobar`;

    form.onsubmit = function(e) {
        e.preventDefault();
        const submitButton = form.querySelector('button[type="submit"]');
        toggleSpinner(submitButton, true);

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (response.ok) {
                window.location.reload();
            } else {
                throw new Error(`Error HTTP: ${response.status}`);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
            toggleSpinner(submitButton, false);
            toggleSpinner(button, false);
            $('#modalAprobar2').modal('hide');
        });
    };
}

// Función para rechazar solicitud
function rechazarSolicitud(id) {
    const button = event.currentTarget;
    toggleSpinner(button, true);

    $('#modalRechazar2').modal('show');
    const form = document.getElementById('formRechazar2');
    form.action = `${baseUrl}/salida-guarnicion/${id}/rechazar`;

    form.onsubmit = function(e) {
        e.preventDefault();
        const submitButton = form.querySelector('button[type="submit"]');
        toggleSpinner(submitButton, true);

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (response.ok) {
                window.location.reload();
            } else {
                throw new Error(`Error HTTP: ${response.status}`);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
            toggleSpinner(submitButton, false);
            toggleSpinner(button, false);
            $('#modalRechazar2').modal('hide');
        });
    };
}

function limpiarFiltros() {
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroCurso').value = '';
    document.getElementById('filtroPersona').value = '';
    aplicarFiltros();
}

function eliminarSolicitud(id) {
    if (confirm('¿Esta seguro de que desea eliminar esta solicitud? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/salida-guarnicion/${id}`;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
function aplicarFiltros() {
    const estado = document.getElementById('filtroEstado').value;
    const curso = document.getElementById('filtroCurso').value;
    const persona = document.getElementById('filtroPersona').value;
    const params = new URLSearchParams();
    if (estado) params.append('estado', estado);
    if (curso) params.append('curso', curso);
    if (persona) params.append('persona', persona);
    window.location.href = `${baseUrl}/salida-guarnicion${params.toString() ? '?' + params.toString() : ''}`;
}
</script>
@endpush

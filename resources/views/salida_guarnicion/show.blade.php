@extends('adminlte::page')

@section('title', 'Detalles de Solicitud')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Colores principales */
    :root {
        --color-primary: #081E4B;
        --color-secondary: #3E3A42;
        --color-light: #EAE9E5;
        --color-info: #199CAE;
        --color-success: #6CBA20;
        --color-warning: #ffc107;
        --color-danger: #C70F0B;
    }

    .container-fluid {
        background: linear-gradient(135deg, var(--color-light) 0%, #A59F97 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .card-header {
        background: var(--color-primary) !important;
        color: white;
        border-radius: 15px 15px 0 0;
        border-bottom: none;
    }

    .card-header h3 {
        color: white;
        font-weight: 700;
    }

    .card-header h5 {
        color: white;
        margin-bottom: 0;
    }

    .card-header p.text-muted {
        color: var(--color-light) !important;
    }

    /* Badges */
    .badge {
        font-size: 0.9em;
        padding: 0.5em 1em;
        border-radius: 8px;
    }

    .badge.bg-warning {
        background-color: var(--color-warning) !important;
        color: #000 !important;
    }

    .badge.bg-success {
        background-color: var(--color-success) !important;
    }

    .badge.bg-danger {
        background-color: var(--color-danger) !important;
    }

    .badge.bg-info {
        background-color: var(--color-info) !important;
    }

    /* Botones */
    .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-success {
        background: var(--color-success);
        border: none;
    }

    .btn-danger {
        background: var(--color-danger);
        border: none;
    }

    .btn-warning {
        background: var(--color-warning);
        border: none;
        color: #000;
    }

    .btn-info {
        background: var(--color-info);
        border: none;
        color: white;
    }

    .btn-outline-secondary {
        color: var(--color-secondary);
        border-color: var(--color-secondary);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn-warning:hover {
        background: #e0a800;
        color: #000;
    }

    /* Textos */
    .text-muted {
        color: #A59F97 !important;
    }

    strong {
        color: var(--color-primary);
    }

    /* Formulario */
    .form-control:focus,
    .form-select:focus {
        border-color: var(--color-info);
        box-shadow: 0 0 0 0.2rem rgba(25, 156, 174, 0.25);
    }

    /* Alertas */
    .alert {
        border-radius: 10px;
        border: none;
    }

    .alert-success {
        background-color: var(--color-success);
        color: white;
    }

    .alert-danger {
        background-color: var(--color-danger);
        color: white;
    }

    .alert-warning {
        background-color: var(--color-warning);
        color: #000;
    }

    .alert-info {
        background-color: var(--color-info);
        color: white;
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let baseUrl = '{{ url("") }}';

function aprobarSolicitud(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalAprobar2'));
    document.getElementById('formAprobar2').action = `${baseUrl}/salida-guarnicion/${id}/aprobar`;
    modal.show();
}

function rechazarSolicitud(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalRechazar2'));
    document.getElementById('formRechazar2').action = `${baseUrl}/salida-guarnicion/${id}/rechazar`;
    modal.show();
}
</script>
@endpush

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #e8e2f4 0%, #f4e8f4 100%); min-height: 100vh; padding: 20px 0;">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <!-- Header -->
                <div class="card-header text-center" style="background: var(--color-primary); border-radius: 15px 15px 0 0; border-bottom: none;">
                    <h3 class="mb-2" style="color: white; font-weight: 700;">Detalles de Solicitud #{{ $salida->id }}</h3>
                    <p class="text-muted mb-0">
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
                    </p>
                </div>

                <!-- Datos del Solicitante -->
                <div class="card m-4 shadow bg-white rounded">
                    <div class="card-header" style="background: #c5b5f3;">
                        <h5 class="card-title mb-0">👤 Datos del Solicitante</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <p><strong>Nombre completo:</strong> {{ $salida->persona->full_name }}</p>
                                <p><strong>Email:</strong> {{ $salida->persona->email }}</p>

                            </div>
                            <div class="col-md-4 mb-3">
                                @if($salida->persona->cursante)
                                    <p><strong>Curso:</strong> {{ $salida->curso_texto }}</p>
                                @else
                                    <p><strong>Departamento:</strong> {{ $salida->persona->departamento->descripcion }}</p>
                                @endif

                                <p><strong>Teléfono:</strong> {{ $salida->telefono }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detalles de la Solicitud -->
                <div class="card m-4 shadow bg-white rounded">
                    <div class="card-header" style="background: #c5b5f3;">
                        <h5 class="card-title mb-0">📋 Detalles de la Solicitud</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <p><strong>Lugar:</strong> {{ $salida->lugar }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p><strong>Fecha Desde:</strong> {{ $salida->fecha_desde->format('d/m/Y H:i') }}hs.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p><strong>Fecha Hasta:</strong> {{ $salida->fecha_hasta->isoFormat('DD/MM/YYYY HH:mm') }}hs.</p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <p><strong>Motivo:</strong>
                                    @switch($salida->motivo)
                                        @case(1)
                                            Visita Familiar
                                            @break
                                        @case(2)
                                            Turismo
                                            @break
                                        @case(3)
                                            Motivos Personales
                                            @break
                                        @case(4)
                                            Otro
                                            @break
                                    @endswitch
                                </p>
                            </div>
                            @if($salida->observaciones)
                            <div class="col-md-12">
                                <p><strong>Observaciones:</strong></p>
                                <p class="text-muted">{{ $salida->observaciones }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Información de Seguimiento -->
                <div class="card m-4 shadow bg-white rounded">
                    <div class="card-header" style="background: #c5b5f3;">
                        <h5 class="card-title mb-0">🕒 Información de Seguimiento</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p><strong>Fecha de Creación:</strong> {{ $salida->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p><strong>Última Actualización:</strong> {{ $salida->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @if($salida->estado == 3)
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <p><strong>Persona que rechazó:</strong> {{ $salida->personaAutoriza->Full_Name }}</p>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <p><strong>Observaciones de Rechazo:</strong> {{ $salida->observaciones_autoriza }}</p>
                                </div>
                            </div>
                        @endif
                        @if($salida->estado == 2)
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <p><strong>Persona que aprobó:</strong> {{ $salida->personaAutoriza->Full_Name }}</p>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <p><strong>Fecha de Autorización:</strong> {{ \Carbon\Carbon::parse($salida->fecha_autoriza)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="card-footer bg-transparent border-0 text-center pb-4">
                    <div class="btn-group" role="group">
                        @if($salida->esPendiente())
                            @can('salida-guarnicion.aprobar')
                                <button type="button" class="btn btn-success me-2" onclick="aprobarSolicitud({{ $salida->id }})">
                                    <i class="fas fa-check me-1"></i>Aprobar
                                </button>
                            @endcan
                            @can('salida-guarnicion.rechazar')
                                <button type="button" class="btn btn-danger me-2" onclick="rechazarSolicitud({{ $salida->id }})">
                                    <i class="fas fa-times me-1"></i>Rechazar
                                </button>
                            @endcan
                        @endif

                       {{--  @if($salida->estado == 2)
                            <a href="{{ route('salida-guarnicion.pdf', $salida->id) }}" class="btn btn-info me-2" target="_blank">
                                <i class="fas fa-file-pdf me-1"></i>Generar PDF
                            </a>
                        @endif --}}

                        <a href="{{ route('salida-guarnicion.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Volver
                        </a>
                    </div>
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
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAprobar2" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="persona_autoriza_aprobar" class="form-label">Persona que autoriza</label>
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
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-1"></i>Aprobar Solicitud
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
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i>Rechazar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

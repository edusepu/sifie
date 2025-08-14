@extends('adminlte::page')

@section('title', 'Guía Telefónica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">
                <i class="fas fa-address-book mr-2"></i>
                Guía Telefónica
            </h1>
            <small class="text-muted">{{ $resultados->total() }} entidades en el directorio</small>
        </div>
        <div>
            <div class="btn-group" role="group">
                <a href="{{ route('guia-telefonica.exportar-pdf') }}" class="btn btn-success" title="Ver PDF en el navegador" target="_blank">
                    <i class="fas fa-eye mr-1"></i>
                    Descargar Guía
                </a>
                {{-- <a href="{{ route('guia-telefonica.descargar-pdf') }}" class="btn btn-primary" title="Descargar PDF (requiere extensión GD)">
                    <i class="fas fa-download mr-1"></i>
                    Descargar PDF
                </a> --}}
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <!-- Panel de filtros -->
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter"></i> Filtros de búsqueda
            </h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('guia-telefonica.index') }}">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="form-label font-weight-bold">Búsqueda</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>
                                <input type="text"
                                       name="search"
                                       value="{{ $search }}"
                                       class="form-control form-control-lg"
                                       placeholder="Buscar por nombre, cargo, email..."
                                       autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label font-weight-bold">Departamento</label>
                            <select name="departamento" class="form-control form-control-lg">
                                <option value="">Todos</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}"
                                            {{ $departamento_id == $departamento->id ? 'selected' : '' }}>
                                        {{ $departamento->descripcion }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label font-weight-bold">&nbsp;</label>
                            <div class="btn-group d-flex">
                                <button type="submit" class="btn btn-primary btn-lg flex-fill">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                                <a href="{{ route('guia-telefonica.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Limpiar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de entidades -->
                    @if($resultados->count() > 0)
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i> Resultados de la búsqueda
                </h3>
                <div class="card-tools">
                                            <span class="badge badge-info badge-lg">{{ $resultados->total() }} entidades encontradas</span>
                    <div class="btn-group btn-group-sm ml-2">
                       {{--  <button class="btn btn-outline-secondary active" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                        <button class="btn btn-outline-secondary" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button> --}}
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="persons-container">
                    @foreach($resultados as $entidad)
                        <div class="person-item{{--  {{ $entidad->tipo_entidad === 'oficina' ? 'office-item' : '' }} --}}">
                            <div class="person-details">
                                <div class="person-main-info">
                                    <!-- Foto de la persona -->
                                    @if($entidad->tipo_entidad === 'persona' && $entidad->dni)
                                        <div class="person-photo">
                                            @if(file_exists(public_path('storage/fotos/' . $entidad->dni . '.jpg')))
                                                <img src="{{ asset('storage/fotos/'.$entidad->dni.'.jpg') }}"
                                                     alt="Foto de {{ $entidad->nombre_completo }}"
                                                     class="person-avatar">
                                            @else
                                                <img src="{{ asset('imagenes/usuario.png') }}"
                                                     alt="Usuario"
                                                     class="person-avatar">
                                            @endif
                                        </div>
                                    @else
                                        <div class="person-photo">
                                            <img src="{{ asset('imagenes/usuario.png') }}"
                                                 alt="Usuario"
                                                 class="person-avatar">
                                        </div>
                                    @endif

                                    <div class="person-text-info">
                                        <h4 class="person-name">
                                            @if($entidad->tipo_entidad === 'oficina')
                                               {{--  <i class="fas fa-building mr-2 text-primary"></i> --}}
                                                {{ $entidad->nombre_completo }}
                                            @else
                                                {{ $entidad->fullName }}
                                            @endif
                                        </h4>
                                    </div>
                                </div>
                            </div>

                            <div class="person-cargo">
                                <div class="cargo-info">
                                    <span class="cargo-label">{{ $entidad->tipo_entidad === 'oficina' ? 'Descripción' : 'Cargo' }}</span>
                                    <span class="cargo-value">{{ $entidad->cargo ?? 'Sin cargo' }}</span>
                                </div>
                            </div>

                            <div class="person-department">
                                <div class="department-info">
                                    <span class="department-label">Departamento</span>
                                    <span class="department-value">
                                        @if($entidad->tipo_entidad === 'oficina')
                                            {{ $entidad->departamento ? $entidad->departamento->descripcion : 'Sin departamento' }}
                                        @else
                                            {{ $entidad->departamento ? $entidad->departamento->descripcion : 'Sin departamento' }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="person-contact">
                                <div class="contact-methods">
                                                                            @if($entidad->interno)
                                        <div class="contact-item">
                                            <div class="contact-icon">
                                                <i class="fas fa-phone"></i>
                                            </div>
                                            <div class="contact-info">
                                                <span class="contact-label">Interno</span>
                                                <span class="contact-value">{{ $entidad->interno }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    @if($entidad->email)
                                    <div class="contact-item">
                                        <div class="contact-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div class="contact-info">
                                            <span class="contact-label">Email</span>
                                            <a href="mailto:{{ $entidad->email }}" class="contact-value email-link">
                                                {{ $entidad->email }}
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="person-actions">
                                <div class="action-buttons">
                                    <button class="action-btn view-btn"
                                            data-toggle="modal"
                                            data-target="#personModal"
                                            data-persona-id="{{ $entidad->id }}"
                                            data-persona-nombre="{{ $entidad->nombre }}"
                                            data-persona-apellido="{{ $entidad->apellido ?? '' }}"
                                            data-persona-nombre-completo="{{ $entidad->tipo_entidad === 'oficina' ? $entidad->nombre_completo : $entidad->fullName }}"
                                            data-persona-grado="{{ $entidad->tipo_entidad === 'oficina' ? 'Oficina' : ($entidad->grado ? $entidad->grado->descripcion : '') }}"
                                            data-persona-cargo="{{ $entidad->cargo ?? '' }}"
                                            data-persona-departamento="{{ $entidad->departamento ? $entidad->departamento->descripcion : 'Sin departamento' }}"
                                            data-persona-interno="{{ $entidad->interno ?? '1' }}"
                                            data-persona-email="{{ $entidad->email ?? '' }}"
                                            data-persona-dni="{{ $entidad->tipo_entidad === 'oficina' ? 'N/A' : ($entidad->dni ?? '') }}"
                                            data-persona-arma="{{ $entidad->tipo_entidad === 'oficina' ? 'N/A' : ($entidad->tipoArma ? $entidad->tipoArma->descripcion : '') }}"
                                            data-persona-updated="{{ $entidad->updated_at ? $entidad->updated_at->format('d/m/Y H:i') : 'N/A' }}"
                                            title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="pagination-info">
                        <span class="text-muted">
                            <i class="fas fa-info-circle mr-2"></i>
                            Mostrando {{ $resultados->firstItem() }} a {{ $resultados->lastItem() }}
                            de {{ $resultados->total() }} entidades
                        </span>
                    </div>
                    <div class="pagination-controls">
                        {{ $resultados->appends(request()->query())->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card card-outline card-warning">
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-users-slash fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">No se encontraron entidades</h3>
                    <p class="text-muted">No hay personas u oficinas que coincidan con los criterios de búsqueda.</p>
                    <a href="{{ route('guia-telefonica.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-refresh mr-2"></i>Mostrar todos
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal de detalle de persona -->
<div class="modal fade" id="personModal" tabindex="-1" role="dialog" aria-labelledby="personModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header person-modal-header">
                <div class="modal-title-container">
                    <h4 class="modal-title" id="personModalLabel">
                        <i class="fas fa-user mr-2"></i>
                        <span id="modalPersonName"></span>
                    </h4>
                    {{-- <span id="modalPersonGrade" class="modal-grade"></span> --}}
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="person-modal-container">
                    <!-- Sección principal con foto -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <!-- Información personal en grid -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="modal-detail-item">
                                        <div class="modal-detail-label">
                                            <i class="fas fa-medal mr-2"></i>
                                            Grado
                                        </div>
                                        <div class="modal-detail-value" id="modalPersonGradoFull"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="modal-detail-item">
                                        <div class="modal-detail-label">
                                            <i class="fas fa-shield-alt mr-2"></i>
                                            Arma/Especialidad
                                        </div>
                                        <div class="modal-detail-value" id="modalPersonArmaFull"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="modal-detail-item">
                                        <div class="modal-detail-label">
                                            <i class="fas fa-user mr-2"></i>
                                            Nombres
                                        </div>
                                        <div class="modal-detail-value" id="modalPersonNombres"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="modal-detail-item">
                                        <div class="modal-detail-label">
                                            <i class="fas fa-user mr-2"></i>
                                            Apellidos
                                        </div>
                                        <div class="modal-detail-value" id="modalPersonApellidos"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Foto del usuario -->
                        <div class="col-md-4">
                            <div class="photo-container">
                                <div class="photo-frame">
                                    <img id="modalPersonPhoto" src="" alt="Foto del usuario" class="person-photo">
                                </div>
                                <div class="photo-info">
                                    <small class="text-muted">
                                        <i class="fas fa-camera mr-1"></i>
                                        Foto institucional
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de contacto y trabajo -->
                    <div class="row">
                        {{-- <div class="col-md-3">
                            <div class="modal-detail-item">
                                <div class="modal-detail-label">
                                    <i class="fas fa-id-card mr-2"></i>
                                    DNI
                                </div>
                                <div class="modal-detail-value" id="modalPersonDniDetailed"></div>
                            </div>
                        </div> --}}
                        <div class="col-md-6">
                            <div class="modal-detail-item">
                                <div class="modal-detail-label">
                                    <i class="fas fa-envelope mr-2"></i>
                                    Email Institucional
                                </div>
                                <div class="modal-detail-value">
                                    <a href="#" id="modalPersonEmailDetailed" class="email-modal-link"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="modal-detail-item">
                                <div class="modal-detail-label">
                                    <i class="fas fa-phone mr-2"></i>
                                    Nro de Interno
                                </div>
                                <div class="modal-detail-value">
                                    <a href="#" id="modalPersonInternoDetailed" class="phone-modal-link"></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="modal-detail-item">
                                <div class="modal-detail-label">
                                    <i class="fas fa-building mr-2"></i>
                                    Departamento
                                </div>
                                <div class="modal-detail-value" id="modalPersonDepartamentoDetailed"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="modal-detail-item">
                                <div class="modal-detail-label">
                                    <i class="fas fa-briefcase mr-2"></i>
                                    Cargo
                                </div>
                                <div class="modal-detail-value" id="modalPersonCargoDetailed"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de acciones rápidas -->
                    {{-- <div class="modal-actions-section">
                        <h5 class="modal-actions-title">
                            <i class="fas fa-bolt mr-2"></i>
                            Acciones rápidas
                        </h5>
                        <div class="modal-actions-grid">
                            <a href="#" id="modalActionCallDetailed" class="modal-action-card">
                                <div class="modal-action-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="modal-action-text">
                                    <div class="modal-action-title">Llamar</div>
                                    <div class="modal-action-subtitle" id="modalActionCallSubtitleDetailed"></div>
                                </div>
                            </a>

                            <a href="#" id="modalActionEmailDetailed" class="modal-action-card">
                                <div class="modal-action-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="modal-action-text">
                                    <div class="modal-action-title">Enviar Email</div>
                                    <div class="modal-action-subtitle" id="modalActionEmailSubtitleDetailed"></div>
                                </div>
                            </a>

                            <a href="#" id="modalActionPhotoDetailed" class="modal-action-card">
                                <div class="modal-action-icon">
                                    <i class="fas fa-download"></i>
                                </div>
                                <div class="modal-action-text">
                                    <div class="modal-action-title">Descargar Foto</div>
                                    <div class="modal-action-subtitle">Imagen institucional</div>
                                </div>
                            </a>

                            <button class="modal-action-card" onclick="printPersonDetailsDetailed()">
                                <div class="modal-action-icon">
                                    <i class="fas fa-print"></i>
                                </div>
                                <div class="modal-action-text">
                                    <div class="modal-action-title">Imprimir</div>
                                    <div class="modal-action-subtitle">Generar reporte</div>
                                </div>
                            </button>
                        </div>
                    </div> --}}
                </div>
            </div>
            <div class="modal-footer">
                <div class="modal-footer-info">
                    <small class="text-muted">
                        <i class="fas fa-clock mr-1"></i>
                        Última actualización: <span id="modalPersonUpdatedDetailed"></span>
                    </small>
                </div>
                <div class="modal-footer-actions">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-2"></i>Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
/* Estilos base para AdminLTE */
.content-wrapper {
    background: #f4f6f9 !important;
}

/* Contenedor de personas - Lista elegante */
.persons-container {
    border-top: 1px solid #dee2e6;
}

.person-item {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    border-bottom: 1px solid #dee2e6;
    background: white;
    transition: all 0.3s ease;
}

.person-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.person-item:last-child {
    border-bottom: none;
}

/* Detalles de persona */
.person-details {
    flex: 2;
    margin-right: 20px;
}

.person-main-info {
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.person-photo {
    flex-shrink: 0;
}

.person-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #dee2e6;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.person-text-info {
    flex: 1;
}

.person-name {
    font-size: 1.125rem;
    font-weight: 600;
    color: #343a40;
    margin: 0 0 4px 0;
}

.person-grade {
    display: inline-block;
    background: #007bff;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    margin-left: 8px;
}

/* Cargo */
.person-cargo {
    flex: 1.5;
    margin-right: 20px;
}

.cargo-info {
    display: flex;
    flex-direction: column;
}

.cargo-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.cargo-value {
    font-size: 15px;
    color: #343a40;
    font-weight: 500;
    line-height: 1.3;
}

/* Departamento */
.person-department {
    flex: 1.5;
    margin-right: 20px;
}

.department-info {
    display: flex;
    flex-direction: column;
}

.department-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.department-value {
    font-size: 15px;
    color: #343a40;
    font-weight: 500;
    line-height: 1.3;
}

.person-secondary-info {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #6c757d;
    font-size: 13px;
}

.info-icon {
    color: #adb5bd;
    width: 16px;
    text-align: center;
}

/* Contacto */
.person-contact {
    flex: 2;
    margin-right: 20px;
}

.contact-methods {
    display: flex;
    gap: 15px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.contact-icon {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    border: 1px solid #dee2e6;
    margin-top: 10px;
}

.contact-info {
    display: flex;
    flex-direction: column;
}

.contact-label {
    font-size: 12px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.contact-value {
    font-size: 15px;
    color: #343a40;
    font-weight: 500;
    font-weight: bold;
}

.email-link {
    color: #007bff;
    text-decoration: none;
}

.email-link:hover {
    text-decoration: underline;
    color: #0056b3;
}

/* Acciones */
.person-actions {
    display: flex;
    gap: 6px;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border: 1px solid #dee2e6;
    background: white;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    color: #6c757d;
}

.action-btn:hover {
    background: #f8f9fa;
    border-color: #adb5bd;
    color: #495057;
    text-decoration: none;
}

.view-btn:hover {
    background: #007bff;
    border-color: #007bff;
    color: white;
}

/* Formulario de búsqueda */
.form-control-lg {
    border-radius: 0.5rem;
    font-size: 1rem;
}

.input-group-text {
    border-radius: 0.5rem 0 0 0.5rem;
    background: #f8f9fa;
    border-color: #ced4da;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Cards */
.card {
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border: none;
}

.card-outline.card-primary {
    border-top: 3px solid #007bff;
}

.card-outline.card-info {
    border-top: 3px solid #17a2b8;
}

.card-outline.card-warning {
    border-top: 3px solid #ffc107;
}

/* Upload area */
.upload-area {
    margin-bottom: 1rem;
}

.upload-area .border-dashed {
    border-style: dashed !important;
    border-width: 2px !important;
    border-color: #dee2e6 !important;
    transition: all 0.3s ease;
}

.upload-area .border-dashed:hover {
    border-color: #007bff !important;
    background-color: #f8f9fa;
}

/* Estado vacío */
.empty-state {
    padding: 2rem;
}

/* Estilos para diferenciar oficinas de personas */
.office-item {
    border-left: 4px solid #007bff !important;
    background-color: #f8f9fa !important;
}

.office-item .person-name {
    color: #007bff !important;
}

.office-item .person-name i {
    color: #007bff !important;
}

.empty-state i {
    opacity: 0.5;
}

/* Paginación */
.pagination-info {
    font-size: 0.9rem;
}

.pagination-controls .pagination {
    margin-bottom: 0;
}

.pagination-controls .page-link {
    color: #007bff;
    border-color: #dee2e6;
    padding: 0.5rem 0.75rem;
}

.pagination-controls .page-link:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
}

.pagination-controls .page-item.active .page-link {
    background-color: #007bff;
    border-color: #007bff;
}


}

.email-value a:hover {
    color: #0056b3;
    text-decoration: underline !important;
}

/* Responsive */
@media (max-width: 768px) {
    .content-header .btn-group {
        flex-direction: column;
        width: 100%;
    }

    .content-header .btn-group .btn {
        margin-bottom: 0.5rem;
    }

    .person-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
        padding: 16px;
    }

    .person-details,
    .person-cargo,
    .person-department,
    .person-contact {
        margin-right: 0;
        width: 100%;
        flex: none;
    }

    .person-actions {
        width: 100%;
        justify-content: flex-end;
    }

    .contact-methods {
        flex-direction: column;
        gap: 12px;
    }


}

@media (max-width: 480px) {
    .person-item {
        padding: 12px;
    }

    .contact-methods {
        flex-direction: column;
        gap: 8px;
    }

    .empty-state {
        padding: 1.5rem;
    }

    .empty-state i {
        font-size: 3rem;
    }
}

/* Animaciones */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.person-item {
    animation: fadeInUp 0.3s ease-out;
}

/* Mejoras de accesibilidad */
.btn:focus,
.form-control:focus,
.form-control-file:focus {
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Dropdown menus */
.dropdown-menu {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 0.5rem;
}

.dropdown-item {
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #007bff;
}

.dropdown-item i {
    width: 16px;
    text-align: center;
}

/* Estilos del modal */
.person-modal-header {
    background: linear-gradient(135deg, #007bff, #6610f2);
    color: white;
    border-radius: 0.5rem 0.5rem 0 0;
    padding: 1.5rem;
}

.modal-title-container {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.modal-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: white;
}

.modal-grade {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
    margin-top: 8px;
    backdrop-filter: blur(10px);
}

.person-modal-container {
    padding: 1rem 0;
}

.modal-detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.modal-detail-item {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.modal-detail-item:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.modal-detail-label {
    font-size: 11px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
}

.modal-detail-label i {
    color: #007bff;
    width: 16px;
}

.modal-detail-value {
    font-size: 14px;
    color: #343a40;
    font-weight: 500;
    line-height: 1.4;
    word-break: break-word;
}

.phone-modal-link {
    color: #28a745;
    text-decoration: none;
    font-weight: 600;
}

.phone-modal-link:hover {
    color: #1e7e34;
    text-decoration: underline;
}

.email-modal-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
}

.email-modal-link:hover {
    color: #0056b3;
    text-decoration: underline;
}

.modal-actions-section {
    padding-top: 1.5rem;
    border-top: 2px solid #dee2e6;
}

.modal-actions-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #343a40;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
}

.modal-actions-title i {
    color: #ffc107;
}

.modal-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.75rem;
}

.modal-action-card {
    display: flex;
    align-items: center;
    padding: 0.75rem;
    background: white;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.modal-action-card:hover {
    border-color: #007bff;
    background: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
}

.modal-action-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
    color: white;
    font-size: 14px;
    flex-shrink: 0;
}

.modal-action-card:hover .modal-action-icon {
    background: #0056b3;
}

.modal-action-text {
    flex: 1;
}

.modal-action-title {
    font-size: 13px;
    font-weight: 600;
    color: #343a40;
    margin-bottom: 2px;
}

.modal-action-subtitle {
    font-size: 11px;
    color: #6c757d;
    line-height: 1.3;
}

.modal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
}

.modal-footer-info {
    flex: 1;
}

.modal-footer-actions {
    display: flex;
    gap: 0.5rem;
}

/* Contenedor de foto */
.photo-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
}

.photo-frame {
    background: white;
    border-radius: 12px;
    padding: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border: 2px solid #dee2e6;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.photo-frame:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.person-photo {
    width: 100%;
    height: auto;
    border-radius: 8px;
    display: block;
    max-width: 200px;
    cursor: pointer;
}

.photo-info {
    text-align: center;
}

/* Ajustes para el modal más grande */
.modal-xl {
    max-width: 1200px;
}

.modal-detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

/* Responsive para modal XL */
@media (max-width: 1200px) {
    .modal-xl {
        max-width: 95%;
    }
}

@media (max-width: 992px) {
    .photo-container {
        margin-top: 1rem;
    }

    .person-photo {
        max-width: 150px;
    }
}

@media (max-width: 768px) {
    .modal-detail-grid {
        grid-template-columns: 1fr;
    }

    .modal-actions-grid {
        grid-template-columns: 1fr;
    }

    .modal-footer {
        flex-direction: column;
        gap: 0.75rem;
        text-align: center;
    }

    .modal-footer-actions {
        width: 100%;
        justify-content: center;
    }

    .person-photo {
        max-width: 120px;
    }
}
.w-5 {
    width: 20px;
}
.h-5 {
    height: 20px;
}
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    // Auto-submit form on select change
    $('select[name="departamento"]').on('change', function() {
        $(this).closest('form').submit();
    });

    // Search with debounce
    let searchTimeout;
    $('input[name="search"]').on('input', function() {
        clearTimeout(searchTimeout);
        const $this = $(this);
        searchTimeout = setTimeout(function() {
            if ($this.val().length > 2 || $this.val().length === 0) {
                $this.closest('form').submit();
            }
        }, 500);
    });

    // Smooth scroll for pagination
    $('.pagination a').on('click', function(e) {
        setTimeout(function() {
            $('html, body').animate({
                scrollTop: $('.card-outline.card-info').offset().top - 100
            }, 300);
        }, 100);
    });

    // View toggle buttons
    $('[data-view]').on('click', function() {
        const view = $(this).data('view');
        $('[data-view]').removeClass('active');
        $(this).addClass('active');

        // Here you can add logic to switch between list and grid views
        if (view === 'grid') {
            // Transform to grid view
            $('.persons-container').addClass('grid-view');
        } else {
            // Transform to list view
            $('.persons-container').removeClass('grid-view');
        }
    });

    // Add loading state to form submissions
    $('form').on('submit', function() {
        const $submitBtn = $(this).find('button[type="submit"]');
        const originalText = $submitBtn.html();
        $submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...');
        $submitBtn.prop('disabled', true);

        // Re-enable after 3 seconds (fallback)
        setTimeout(function() {
            $submitBtn.html(originalText);
            $submitBtn.prop('disabled', false);
        }, 3000);
    });

    // Initialize tooltips
    $('[title]').tooltip();

    // Modal functionality
    $('#personModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var modal = $(this);

        // Get data from button
        var personId = button.data('persona-id');
        var personNombre = button.data('persona-nombre');
        var personApellido = button.data('persona-apellido');
        var personNombreCompleto = button.data('persona-nombre-completo');
        var personGrado = button.data('persona-grado');
        var personCargo = button.data('persona-cargo');
        var personDepartamento = button.data('persona-departamento');
        var personInterno = button.data('persona-interno');
        var personEmail = button.data('persona-email');
        var personDni = button.data('persona-dni');
        var personArma = button.data('persona-arma');
        var personUpdated = button.data('persona-updated');

        // Debug - log all data
        console.log('Modal data:', {
            id: personId,
            nombre: personNombre,
            apellido: personApellido,
            nombreCompleto: personNombreCompleto,
            grado: personGrado,
            cargo: personCargo,
            departamento: personDepartamento,
            interno: personInterno,
            email: personEmail,
            dni: personDni,
            arma: personArma,
            updated: personUpdated
        });

        // Update modal content
        modal.find('#modalPersonName').text(personNombreCompleto || 'No disponible');
        modal.find('#modalPersonNombres').text(personNombre || 'No disponible');
        modal.find('#modalPersonApellidos').text(personApellido || 'No disponible');
        modal.find('#modalPersonCargoDetailed').text(personCargo || 'No disponible');
        modal.find('#modalPersonDepartamentoDetailed').text(personDepartamento || 'Sin departamento');
        modal.find('#modalPersonEmailDetailed').text(personEmail || 'No disponible');
        modal.find('#modalPersonDniDetailed').text(personDni || 'No disponible');
        modal.find('#modalPersonUpdatedDetailed').text(personUpdated || 'No disponible');

        // Handle email link
        if (personEmail) {
            modal.find('#modalPersonEmailDetailed').attr('href', 'mailto:' + personEmail);
        } else {
            modal.find('#modalPersonEmailDetailed').removeAttr('href');
        }

        // Handle grade
        if (personGrado && typeof personGrado === 'string' && personGrado.trim() !== '') {
            modal.find('#modalPersonGrade').text(personGrado).show();
            modal.find('#modalPersonGradoFull').text(personGrado);
        } else {
            modal.find('#modalPersonGrade').hide();
            modal.find('#modalPersonGradoFull').text('No especificado');
        }

        // Handle interno
        if (personInterno) {
            modal.find('#modalPersonInternoDetailed').text(personInterno);
            modal.find('#modalActionCallSubtitleDetailed').text('Interno ' + personInterno);

        }

        // Handle arma
        if (personArma && typeof personArma === 'string' && personArma.trim() !== '') {
            modal.find('#modalPersonArmaFull').text(personArma);
        } else {
            modal.find('#modalPersonArmaFull').text('No especificado');
        }

        // Handle photo
        if (personDni) {
            // Check if photo exists by trying to load it
            var photoUrl = '/storage/fotos/' + personDni + '.jpg';
            var defaultPhoto = '/imagenes/usuario.png';

            var img = new Image();
            img.onload = function() {
                modal.find('#modalPersonPhoto').attr('src', photoUrl);
                modal.find('#modalActionPhotoDetailed').attr('href', '/descargar-foto/' + personDni).removeClass('disabled');
            };
            img.onerror = function() {
                modal.find('#modalPersonPhoto').attr('src', defaultPhoto);
                modal.find('#modalActionPhotoDetailed').attr('href', '#').addClass('disabled');
            };
            img.src = photoUrl;
        } else {
            modal.find('#modalPersonPhoto').attr('src', '/imagenes/usuario.png');
            modal.find('#modalActionPhotoDetailed').attr('href', '#').addClass('disabled');
        }

        // Update action buttons
        if (personEmail) {
            modal.find('#modalActionEmailDetailed').attr('href', 'mailto:' + personEmail).removeClass('disabled');
            modal.find('#modalActionEmailSubtitleDetailed').text(personEmail);
        } else {
            modal.find('#modalActionEmailDetailed').attr('href', '#').addClass('disabled');
            modal.find('#modalActionEmailSubtitleDetailed').text('No disponible');
        }
    });
});

// Function to check if photo exists
function checkIfPhotoExists(dni) {
    // This is a simple check - you might want to make an AJAX request to verify
    // For now, we'll assume photos exist for demonstration
    return true; // Replace with actual logic
}

// Print function
function printPersonDetailsDetailed() {
    var printWindow = window.open('', '', 'height=600,width=800');
    var personName = $('#modalPersonName').text();
    var personGrade = $('#modalPersonGrade').text();
    var personNombres = $('#modalPersonNombres').text();
    var personApellidos = $('#modalPersonApellidos').text();
    var personCargo = $('#modalPersonCargoDetailed').text();
    var personDepartamento = $('#modalPersonDepartamentoDetailed').text();
    var personInterno = $('#modalPersonInternoDetailed').text();
    var personEmail = $('#modalPersonEmailDetailed').text();
    var personDni = $('#modalPersonDniDetailed').text();
    var personArma = $('#modalPersonArmaFull').text();
    var photoSrc = $('#modalPersonPhoto').attr('src');

    var printContent = `
        <html>
        <head>
            <title>Detalle de Persona - ${personName}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .person-name { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
                .person-grade { background: #007bff; color: white; padding: 5px 10px; border-radius: 15px; font-size: 14px; }
                .content { display: flex; gap: 30px; }
                .info-section { flex: 1; }
                .photo-section { width: 200px; text-align: center; }
                .photo-section img { width: 100%; border-radius: 8px; border: 2px solid #ddd; }
                .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px; }
                .info-item { padding: 15px; background: #f8f9fa; border-radius: 8px; }
                .info-label { font-size: 12px; color: #666; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; }
                .info-value { font-size: 16px; color: #333; font-weight: 500; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="person-name">${personName}</div>

            </div>
            <div class="content">
                <div class="info-section">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Nombres</div>
                            <div class="info-value">${personNombres}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Apellidos</div>
                            <div class="info-value">${personApellidos}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Cargo</div>
                            <div class="info-value">${personCargo}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Departamento</div>
                            <div class="info-value">${personDepartamento}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">DNI</div>
                            <div class="info-value">${personDni}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Interno</div>
                            <div class="info-value">${personInterno}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">${personEmail}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Arma/Especialidad</div>
                            <div class="info-value">${personArma}</div>
                        </div>
                    </div>
                </div>
                <div class="photo-section">
                    <img src="${photoSrc}" alt="Foto institucional">
                    <p style="margin-top: 10px; font-size: 12px; color: #666;">Foto institucional</p>
                </div>
            </div>
        </body>
        </html>
    `;

    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.print();
}
</script>
@endpush

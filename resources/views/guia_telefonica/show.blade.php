@extends('adminlte::page')

@section('title', 'Guía Telefónica')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark">
                <i class="fas fa-address-book mr-2"></i>
                Guía Telefónica
            </h1>
            <small class="text-muted">{{ $personas->total() }} personas en el directorio</small>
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
                                        {{ $departamento->nombre }}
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

    <!-- Lista de personas -->
    @if($personas->count() > 0)
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i> Resultados de la búsqueda
                </h3>
                <div class="card-tools">
                    <span class="badge badge-info badge-lg">{{ $personas->total() }} personas encontradas</span>
                    <div class="btn-group btn-group-sm ml-2">
                        <button class="btn btn-outline-secondary active" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                        <button class="btn btn-outline-secondary" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="persons-container">
                    @foreach($personas as $persona)
                        <div class="person-item">
                            <div class="person-details">
                                <div class="person-main-info">
                                    <h4 class="person-name">{{ $persona->nombre_completo }}</h4>
                                    @if($persona->grado)
                                        <span class="person-grade">{{ $persona->grado->nombre }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="person-cargo">
                                <div class="cargo-info">
                                    <span class="cargo-label">Cargo</span>
                                    <span class="cargo-value">{{ $persona->cargo }}</span>
                                </div>
                            </div>

                            <div class="person-department">
                                <div class="department-info">
                                    <span class="department-label">Departamento</span>
                                    <span class="department-value">
                                        {{ $persona->departamento ? $persona->departamento->nombre : 'Sin departamento' }}
                                    </span>
                                </div>
                            </div>

                            <div class="person-contact">
                                <div class="contact-methods">
                                    @if($persona->interno)
                                        <div class="contact-item">
                                            <div class="contact-icon">
                                                <i class="fas fa-phone"></i>
                                            </div>
                                            <div class="contact-info">
                                                <span class="contact-label">Interno</span>
                                                <span class="contact-value">{{ $persona->interno }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="contact-item">
                                        <div class="contact-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                        <div class="contact-info">
                                            <span class="contact-label">Email</span>
                                            <a href="mailto:{{ $persona->email }}" class="contact-value email-link">
                                                {{ $persona->email }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="person-actions">
                                <div class="action-buttons">
                                    <a href="{{ route('guia-telefonica.show', $persona) }}"
                                       class="action-btn view-btn"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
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
                            Mostrando {{ $personas->firstItem() }} a {{ $personas->lastItem() }}
                            de {{ $personas->total() }} resultados
                        </span>
                    </div>
                    <div class="pagination-controls">
                        {{ $personas->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card card-outline card-warning">
            <div class="card-body text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-users-slash fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">No se encontraron personas</h3>
                    <p class="text-muted">No hay personas que coincidan con los criterios de búsqueda.</p>
                    <a href="{{ route('guia-telefonica.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-refresh mr-2"></i>Mostrar todos
                    </a>
                </div>
            </div>
        </div>
    @endif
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
    font-size: 11px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.cargo-value {
    font-size: 14px;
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
    font-size: 11px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.department-value {
    font-size: 14px;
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
}

.contact-info {
    display: flex;
    flex-direction: column;
}

.contact-label {
    font-size: 11px;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.contact-value {
    font-size: 14px;
    color: #343a40;
    font-weight: 500;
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
});
</script>
@endpush
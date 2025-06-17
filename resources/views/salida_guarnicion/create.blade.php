@extends('adminlte::page')

@section('title', 'Solicitud de Salida de Guarnición')
@section('plugins.Moment', true)
@push('css')
<link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<style>
    /* Colores principales */
    :root {
        --color-primary: #081E4B;
        --color-secondary: #3E3A42;
        --color-light: #EAE9E5;
        --color-info: #199CAE;
        --color-success: #6CBA20;
        --color-warning: #C78411;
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
    }

    .card-header {
        background: white;
        border-radius: 15px 15px 0 0;
        border-bottom: none;
    }

    .card-header h3 {
        color: var(--color-primary);
        font-weight: 700;
    }

    /* Datos del usuario */
    .card.shadow {
        margin: 1rem;
    }

    .card.shadow .card-header {
        background: var(--color-primary) !important;
        color: white;
    }

    /* Formulario */
    .form-label {
        color: var(--color-secondary);
        font-weight: 600;
    }

    .form-control, .form-select {
        border: 1px solid #A59F97;
        border-radius: 8px;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--color-info);
        box-shadow: 0 0 0 0.25rem rgba(25, 156, 174, 0.25);
    }

    /* Alertas */
    .alert-danger {
        background-color: var(--color-danger);
        border-color: var(--color-danger);
        color: white;
    }

    .alert-success {
        background-color: var(--color-success);
        border-color: var(--color-success);
        color: white;
    }

    .alert-warning {
        background-color: var(--color-warning);
        border-color: var(--color-warning);
        color: white;
    }

    .alert-info {
        background-color: var(--color-info);
        border-color: var(--color-info);
        color: white;
    }

    /* Botones */
    .btn-primary {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(8, 30, 75, 0.3);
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
        color: white;
    }

    .btn-info {
        background: var(--color-info);
        border: none;
        color: white;
    }

    /* Campos requeridos */
    .text-danger {
        color: var(--color-danger) !important;
    }

    /* Texto muted */
    .text-muted {
        color: #A59F97 !important;
    }

    /* Efectos hover */
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        transition: all 0.3s ease;
    }

    /* ===== SPINNER STYLES ===== */
    /* Loading Overlay - FIXED VERSION */
    .loading-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(8, 30, 75, 0.85) !important;
        backdrop-filter: blur(8px) !important;
        display: none !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 99999 !important;
        transition: opacity 0.3s ease !important;
    }

    .loading-overlay.show {
        display: flex !important;
        opacity: 1 !important;
    }

    .spinner-container {
        background: white !important;
        padding: 3rem 2.5rem !important;
        border-radius: 20px !important;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4) !important;
        text-align: center !important;
        min-width: 320px !important;
        max-width: 400px !important;
        animation: fadeInScale 0.4s ease-out !important;
        border: 3px solid var(--color-primary) !important;
    }

    @keyframes fadeInScale {
        0% {
            opacity: 0;
            transform: scale(0.7) translateY(20px);
        }
        100% {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .custom-spinner {
        width: 70px !important;
        height: 70px !important;
        border: 5px solid #e3f2fd !important;
        border-top: 5px solid var(--color-primary) !important;
        border-radius: 50% !important;
        animation: spin 1.2s linear infinite !important;
        margin: 0 auto 1.5rem !important;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-text {
        color: var(--color-primary) !important;
        font-weight: 700 !important;
        font-size: 1.3rem !important;
        margin-bottom: 0.5rem !important;
    }

    .loading-subtitle {
        color: #666 !important;
        font-size: 1rem !important;
        margin-bottom: 0 !important;
    }

    .loading-dots::after {
        content: '';
        animation: dots 1.8s infinite;
    }

    @keyframes dots {
        0%, 20% { content: ''; }
        25%, 45% { content: '.'; }
        50%, 70% { content: '..'; }
        75%, 100% { content: '...'; }
    }

    /* Button loading state */
    .btn-submit-loading {
        pointer-events: none !important;
        opacity: 0.8 !important;
        position: relative !important;
    }

    .btn-loading-spinner {
        display: inline-block;
        width: 18px;
        height: 18px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }

</style>
@endpush

@section('content_header')
@stop

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #e8e2f4 0%, #f4e8f4 100%); min-height: 100vh; padding: 20px 0;">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <!-- Header -->
                <div class="card-header text-center" style="background: white; border-radius: 15px 15px 0 0; border-bottom: none;">
                    <h3 class="mb-2" style="color: #1f2937; font-weight: 700;">Registro de Salida de Guarnición</h3>
                    <p class="text-muted mb-0">Complete todos los campos para enviar su solicitud.</p>
                </div>

                {{-- Datos del Usuario --}}
                <div class="card m-4 shadow bg-white rounde">
                    <div class="card-header text-center" style="background: #c5b5f3;">
                        <div class="row mb-1">
                            <div class="col-md-6">
                                <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                            </div>
                            <div class="col-md-6">
                            @if(Auth::user()->persona->cursante)
                                <p><strong>Curso:</strong>
                                @php
                                    $anio = Auth::user()->persona->cursante->anio;
                                @endphp
                                @switch($anio)
                                    @case(1) Primer Año @break
                                    @case(2) Segundo Año @break
                                    @case(3) Tercer Año @break
                                    @case(4) Cuarto Año @break
                                    @case(5) Quinto Año @break
                                    @default
                                @endswitch
                                </p>
                                @else
                                    <p><strong>Departamento:</strong> {{ Auth::user()->persona->departamento->descripcion }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-md-8">
                                <p><strong>Correo Electrónico:</strong> {{ Auth::user()->mail }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body px-5">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>¡Atención!</strong> Por favor corrija los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <form action="{{ route('salida-guarnicion.store') }}" method="POST" id="salidaForm">
                        @csrf

                        <!-- Lugar donde viaja -->
                        <div class="mb-4">
                            <label for="lugar" class="form-label fw-bold">
                                Lugar donde viaja <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="lugar" id="lugar" class="form-control"
                                   placeholder="Ej: Domicilio - Ciudad - Provincia"
                                   value="{{ old('lugar') }}" required maxlength="100">
                        </div>

                        <div class="row">
                            <!-- Teléfono y Motivo -->
                            <div class="col-md-6 mb-4">
                                <label for="telefono" class="form-label fw-bold">
                                    Teléfono <span class="text-danger">*</span>
                                </label>
                                <input type="tel" name="telefono" id="telefono" class="form-control"
                                       placeholder="Ej: 1165253300" value="{{ old('telefono') }}" required maxlength="20">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="motivo_id" class="form-label fw-bold">
                                    Motivo <span class="text-danger">*</span>
                                </label>
                                <select name="motivo" id="motivo" class="form-control" required>
                                    <option value="">Seleccione</option>
                                    @php
                                    $motivos = [
                                        1 => 'Visita Familiar',
                                        2 => 'Turismo',
                                        3 => 'Motivos Personales',
                                        4 => 'Otro'
                                    ];
                                    @endphp
                                    @foreach($motivos as $id => $nombre)
                                        <option value="{{ $id }}" {{ old('motivo') == $id ? 'selected' : '' }}>
                                            {{ $nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Fechas con Horarios -->
                            <div class="col-md-6 mb-4">
                                <label for="fecha_desde" class="form-label fw-bold">
                                    Fecha y Hora Desde <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="fecha_desde"
                                       id="fecha_desde"
                                       class="form-control flatpickr"
                                       value="{{ old('fecha_desde') }}"
                                       required
                                       placeholder="Seleccione fecha y hora">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="fecha_hasta" class="form-label fw-bold">
                                    Fecha y Hora Hasta <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="fecha_hasta"
                                       id="fecha_hasta"
                                       class="form-control flatpickr"
                                       value="{{ old('fecha_hasta') }}"
                                       required
                                       placeholder="Seleccione fecha y hora">
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="mb-4">
                            <label for="observaciones" class="form-label fw-bold">Observaciones</label>
                            <textarea name="observaciones" id="observaciones" class="form-control" rows="4"
                                      placeholder="Observaciones adicionales (opcional)" maxlength="1000">{{ old('observaciones') }}</textarea>
                            <div class="form-text">Máximo 1000 caracteres</div>
                        </div>

                        <!-- Botones -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <button type="submit" class="btn btn-md" id="submitBtn"
                                            style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%); border: none; color: white; border-radius: 10px; font-weight: 600; padding: 0.75rem 2rem; box-shadow: 0 4px 15px rgba(8, 30, 75, 0.4);">
                                        <i class="fas fa-paper-plane me-2"></i>Enviar Solicitud
                                    </button>
                                    <a href="{{ route('salida-guarnicion.index') }}" class="btn btn-outline-secondary btn-md px-4"
                                       style="border-radius: 10px; font-weight: 600; border-color: var(--color-secondary); color: var(--color-secondary);">
                                        <i class="fas fa-arrow-left me-2"></i>Volver
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SPINNER OVERLAY - FIXED VERSION -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-container">
        <div class="custom-spinner"></div>
        <h5 class="loading-text">Enviando solicitud</h5>
        <p class="loading-subtitle loading-dots">Por favor espere</p>
    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script>
$(document).ready(function() {
    //console.log('Document ready - iniciando spinner setup');

    // Elementos del DOM
    const form = document.getElementById('salidaForm');
    const submitBtn = document.getElementById('submitBtn');
    const loadingOverlay = document.getElementById('loadingOverlay');

    // Verificar que los elementos existen
    if (!form || !submitBtn || !loadingOverlay) {
        console.error('Elementos no encontrados:', {
            form: !!form,
            submitBtn: !!submitBtn,
            loadingOverlay: !!loadingOverlay
        });
        return;
    }

    //console.log('Elementos encontrados correctamente');

    // Función para mostrar el spinner
    function showLoading() {
        //console.log('Mostrando spinner...');

        // Cambiar el botón
        submitBtn.disabled = true;
        submitBtn.classList.add('btn-submit-loading');
        submitBtn.innerHTML = '<span class="btn-loading-spinner"></span>Enviando...';

        // Mostrar overlay
        loadingOverlay.classList.add('show');
        loadingOverlay.style.display = 'flex';

        // Bloquear scroll
        document.body.style.overflow = 'hidden';

        //console.log('Spinner mostrado');
    }

    // Función para ocultar el spinner (por si hay errores de validación)
    function hideLoading() {
        //console.log('Ocultando spinner...');

        submitBtn.disabled = false;
        submitBtn.classList.remove('btn-submit-loading');
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Enviar Solicitud';

        loadingOverlay.classList.remove('show');
        loadingOverlay.style.display = 'none';

        document.body.style.overflow = '';
    }

    // Manejador del formulario
    form.addEventListener('submit', function(e) {
        //console.log('Formulario enviado');

        // Verificar validación HTML5
        if (!form.checkValidity()) {
            //console.log('Formulario no válido');
            e.preventDefault();
            form.reportValidity();
            return false;
        }

        // Prevenir envío múltiple
        if (submitBtn.disabled) {
            //console.log('Envío ya en progreso');
            e.preventDefault();
            return false;
        }

        //console.log('Validación pasada, mostrando spinner');

        // Mostrar spinner inmediatamente
        showLoading();

        // Permitir que el formulario se envíe normalmente
        // No hacer e.preventDefault() aquí
        return true;
    });

    // Test del spinner (eliminar en producción)
    window.testSpinner = function() {
        //console.log('Testing spinner...');
        showLoading();
        setTimeout(hideLoading, 3000);
    };

    // Configuración de Flatpickr
    flatpickr.localize(flatpickr.l10ns.es);

    const fpDesde = flatpickr("#fecha_desde", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        minDate: "today",
        time_24hr: true,
        minuteIncrement: 1,
        defaultHour: 0,
        defaultMinute: 0,
        onChange: function(selectedDates, dateStr) {
            if(window.fpHasta) {
                window.fpHasta.set('minDate', dateStr);
                if (window.fpHasta.selectedDates[0] && window.fpHasta.selectedDates[0] < selectedDates[0]) {
                    window.fpHasta.setDate(dateStr);
                }
            }
        }
    });

    const fpHasta = flatpickr("#fecha_hasta", {
        enableTime: true,
        dateFormat: "Y-m-d H:i",
        time_24hr: true,
        minuteIncrement: 1,
        defaultHour: 0,
        defaultMinute: 0,
        onChange: function(selectedDates, dateStr) {
            if (fpDesde && fpDesde.selectedDates[0] && selectedDates[0] < fpDesde.selectedDates[0]) {
                alert('La fecha hasta debe ser igual o posterior a la fecha desde');
                this.clear();
            }
        }
    });

    // Guardar referencias globales
    window.fpHasta = fpHasta;

    // Contador de caracteres
    const observaciones = document.getElementById('observaciones');
    if (observaciones) {
        const maxLength = 1000;
        observaciones.addEventListener('input', function() {
            const remaining = maxLength - this.value.length;
            const helpText = this.nextElementSibling;
            if (helpText) {
                helpText.textContent = `${remaining} caracteres restantes`;
                helpText.style.color = remaining < 50 ? '#dc3545' : '#6c757d';
            }
        });
    }

    //console.log('Setup completo');
});
</script>
@endsection
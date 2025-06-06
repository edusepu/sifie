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
        /* padding: 0.75rem; */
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
</style>
@endpush
@section('content_header')
   {{--  <h1>Nuevo Ticket</h1> --}}
@stop

@section('content')
<div class="container-fluid" style="background: linear-gradient(135deg, #e8e2f4 0%, #f4e8f4 100%); min-height: 100vh; padding: 20px 0;">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <!-- Header -->
                <div class="card-header text-center{{--  py-4 --}}" style="background: white; border-radius: 15px 15px 0 0; border-bottom: none;">
                   {{--  <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 80px; height: 80px; background: #4f46e5; color: white; border: 3px solid #e0e7ff;">
                            <span style="font-size: 24px; font-weight: bold;">FIE</span>
                        </div>
                        <div class="text-start">
                            <h5 class="mb-0" style="color: #1f2937; font-weight: 600;">FACULTAD DE INGENIERIA DEL EJERCITO</h5>
                            <p class="mb-0 text-muted">Universidad de la Defensa Nacional</p>
                        </div>
                    </div> --}}
                    <h3 class="mb-2" style="color: #1f2937; font-weight: 700;">Registro de Salida de Guarnición</h3>
                    <p class="text-muted mb-0">Complete todos los campos para enviar su solicitud.</p>
                </div>
                {{-- Datos del Usuario --}}
                <div class="card m-4 shadow bg-white rounde">
                    <div class="card-header text-center" style="background: #c5b5f3; ">
                        {{-- <div class="row mb-1">
                        <h5 class="card-title mb-2">👤 Datos del Usuario</h5>
                        </div> --}}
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
                                    @case(1)
                                        Primer Año
                                        @break
                                    @case(2)
                                        Segundo Año
                                        @break
                                    @case(3)
                                        Tercer Año
                                        @break
                                    @case(4)
                                        Cuarto Año
                                        @break
                                    @case(5)
                                        Quinto Año
                                        @break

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

                            {{-- <div class="col-md-12">
                                <p><strong>Departamento:</strong> {{ Auth::user()->persona->departamento->descripcion }}</p>

                            </div> --}}
                        </div>

                {{--             <p class="mb-3 p3"><strong>   </strong> {{ Auth::user()->name }}</p>
                        <p class="mb-3"><strong>Departamento:</strong> Sistemas</p> --}}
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('salida-guarnicion.store') }}" method="POST">
                        @csrf

                       {{--  <div class="row">
                            <!-- Grado y Apellido -->
                            <div class="col-md-6 mb-4">
                                <label for="persona_id" class="form-label fw-bold">
                                    Grado <span class="text-danger">*</span>
                                </label>
                                <select name="persona_id" id="persona_id" class="form-select form-select-lg" required>
                                    <option value="">Seleccione</option>
                                    @foreach($personas as $persona)
                                        <option value="{{ $persona->id }}" {{ old('persona_id') == $persona->id ? 'selected' : '' }}>
                                            {{ $persona->grado }} {{ $persona->apellido }}, {{ $persona->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="apellido_display" class="form-label fw-bold">
                                    Apellido (Todo en Mayúscula) <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg" id="apellido_display"
                                       placeholder="Ej: PÉREZ" readonly style="background-color: #f8f9fa;">
                            </div>
                        </div> --}}

                        {{-- <div class="row">
                            <!-- Nombre y Curso -->
                            <div class="col-md-6 mb-4">
                                <label for="nombre_display" class="form-label fw-bold">
                                    Nombre <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg" id="nombre_display"
                                       placeholder="Ej: Juan" readonly style="background-color: #f8f9fa;">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="curso_id" class="form-label fw-bold">
                                    Curso <span class="text-danger">*</span>
                                </label>
                                <select name="curso_id" id="curso_id" class="form-select form-select-lg" required>
                                    <option value="">Seleccione</option>
                                    <option value="1" {{ old('curso_id') == '1' ? 'selected' : '' }}>Primer Año</option>
                                    <option value="2" {{ old('curso_id') == '2' ? 'selected' : '' }}>Segundo Año</option>
                                    <option value="3" {{ old('curso_id') == '3' ? 'selected' : '' }}>Tercer Año</option>
                                    <option value="4" {{ old('curso_id') == '4' ? 'selected' : '' }}>Cuarto Año</option>
                                    <option value="5" {{ old('curso_id') == '5' ? 'selected' : '' }}>Quinto Año</option>
                                </select>
                            </div>
                        </div> --}}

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
                                <select name="motivo" id="motivo" class="form-control"required>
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
                                   {{--  @foreach($motivos as $motivo)
                                        <option value="{{ $motivo->id }}" {{ old('motivo_id') == $motivo->id ? 'selected' : '' }}>
                                            {{ $motivo->nombre }}
                                        </option>
                                    @endforeach --}}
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

                        <!-- Email Solicitante -->
                        {{-- <div class="mb-5">
                            <label for="email_solicitante" class="form-label fw-bold">
                                Email Solicitante <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email_solicitante" id="email_solicitante" class="form-control form-control-lg"
                                   placeholder="Ej: usuario@example.com" value="{{ old('email_solicitante') }}" required>
                        </div> --}}

                        <!-- Botones -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                    <button type="submit" class="btn btn-md"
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
</div>
@stop
@section('js')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configuración base de Flatpickr
        flatpickr.localize(flatpickr.l10ns.es);

        // Inicializar Flatpickr para fecha desde
        const fpDesde = flatpickr("#fecha_desde", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
            time_24hr: true,
            minuteIncrement: 1,
            defaultHour: 0,
            defaultMinute: 0,
            onChange: function(selectedDates, dateStr) {
                if(fpHasta) {
                    fpHasta.set('minDate', dateStr);
                    if (fpHasta.selectedDates[0] && fpHasta.selectedDates[0] < selectedDates[0]) {
                        fpHasta.setDate(dateStr);
                    }
                }
            }
        });

        // Inicializar Flatpickr para fecha hasta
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

        // Resto del código JavaScript existente
        const personaSelect = document.getElementById('persona_id');
        const apellidoInput = document.getElementById('apellido_display');
        const nombreInput = document.getElementById('nombre_display');

        // Actualizar campos cuando se selecciona una persona
        personaSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const fullText = selectedOption.text;
                // Extraer apellido y nombre del texto seleccionado
                const parts = fullText.split(' ');
                if (parts.length >= 3) {
                    // Formato: "Grado APELLIDO, Nombre"
                    const apellidoParts = [];
                    const nombreParts = [];
                    let foundComma = false;

                    for (let i = 1; i < parts.length; i++) {
                        if (parts[i].includes(',')) {
                            apellidoParts.push(parts[i].replace(',', ''));
                            foundComma = true;
                        } else if (!foundComma) {
                            apellidoParts.push(parts[i]);
                        } else {
                            nombreParts.push(parts[i]);
                        }
                    }

                    apellidoInput.value = apellidoParts.join(' ').toUpperCase();
                    nombreInput.value = nombreParts.join(' ');
                }
            } else {
                apellidoInput.value = '';
                nombreInput.value = '';
            }
        });

        // Contador de caracteres para observaciones
        const observaciones = document.getElementById('observaciones');
        const maxLength = 1000;

        observaciones.addEventListener('input', function() {
            const remaining = maxLength - this.value.length;
            const helpText = this.nextElementSibling;
            helpText.textContent = `${remaining} caracteres restantes`;

            if (remaining < 50) {
                helpText.style.color = '#dc3545';
            } else {
                helpText.style.color = '#6c757d';
            }
        });
    });
</script>
@endsection

@push('scripts')
<script>
    // Cualquier script adicional que necesites
</script>
@endpush

@push('styles')
<style>
    .form-control:focus,
    .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
    }

    .btn:hover {
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .card {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .form-label {
        color: #374151;
    }

    .text-danger {
        color: #dc2626 !important;
    }

    .alert {
        border-radius: 10px;
        border: none;
    }
</style>
@endpush


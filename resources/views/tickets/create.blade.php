@extends('adminlte::page')

@section('title', 'Solicitud de Tarjeras de Ingreso a la FIE')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
   {{--  <h1>Nuevo Ticket</h1> --}}
@stop

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f8;
    }

    h1 {
        font-weight: 600;
        color: #333;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
    }

    .card-title {
        color: #6c63ff;
        font-weight: 600;
    }

    .form-control, .form-select {
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .btn-primary {
        background-color: #6c63ff;
        border: none;
        border-radius: 12px;
    }

    .btn-primary:hover {
        background-color: #574fd6;
    }

    .btn-secondary {
        border-radius: 12px;
    }

    .input-group-text {
        background-color: #f0f0f0;
        border: none;
        border-radius: 12px 0 0 12px;
    }


    /* Estilo del spinner */
    .spinner {
        border: 10px solid #f3f3f3;        /* Gris claro */
        border-top: 10px solid #3498db;    /* Azul */
        border-radius: 50%;
        width: 100px;
        height: 100px;
        animation: spin 1s linear infinite;
    }

    /* Animación */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    </style>
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<div id="loaderOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center;">
    <div class="spinner"></div>
    <div style="color: white; margin-top: 15px; font-size: 1.2rem;">Cargando ticket...</div>
</div>
<div class="container mt-4">


    <h1 class="mb-4">Crear Nuevo Ticket</h1>

    {{-- Datos del Usuario --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-1">
            <h5 class="card-title mb-2">👤 Datos del Usuario</h5>
            </div>
            <div class="row mb-1">
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Correo Electrónico:</strong> {{ Auth::user()->mail }}</p>
                </div>
            </div>
            <div class="row mb-1">
                <div class="col-md-12">
                    <p><strong>Departamento:</strong> {{ Auth::user()->persona->departamento->descripcion }}</p>

                </div>
            </div>

{{--             <p class="mb-3 p3"><strong>   </strong> {{ Auth::user()->name }}</p>
            <p class="mb-3"><strong>Departamento:</strong> Sistemas</p> --}}
        </div>
    </div>

    {{-- Errores --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" id="formTicket">
                {{-- CSRF Token --}}
                @csrf

                {{-- Título --}}
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                        <input type="text" name="titulo" class="form-control" id="titulo" value="{{ old('titulo') }}" required>
                    </div>
                </div>

                {{-- Descripción --}}
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <textarea name="descripcion" class="form-control" id="descripcion" rows="5" required>{{ old('descripcion') }}</textarea>
                    </div>
                </div>

                {{-- Prioridad --}}
                <div class="mb-3">
                    <label for="prioridad" class="form-label">Prioridad</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-exclamation-circle"></i></span>
                        <select name="prioridad" id="prioridad" class="form-select">
                            <option value="1" {{ old('prioridad') == 1 ? 'selected' : '' }}>Baja</option>
                            <option value="2" {{ old('prioridad') == 2 ? 'selected' : '' }} selected>Normal</option>
                            <option value="3" {{ old('prioridad') == 3 ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>
                </div>

                {{-- Categoría --}}
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tags"></i></span>
                        <select name="tipo" class="form-control" required>
                            <option value="1">Informática</option>
                            <option value="2">Mantenimiento</option>
                        </select>
                    </div>
                </div>

                {{-- Adjuntar Imagen --}}
                <div class="mb-3">
                    <label for="imagen" class="form-label">Adjuntar Imagen (5 MB Máximo)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-image"></i></span>
                        <input type="file" name="imagenes[]" class="form-control" multiple accept="image/*">

                    </div>
                </div>

                {{-- Botones --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send-fill me-1"></i> Crear Ticket
                </button>
                <a href="{{ route('tickets.index') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left me-1"></i> Cancelar
                </a>
            </form>
        </div>
    </div>
</div>
@stop

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#tipo_persona_id').on('change', function() {
            var selectedValue = $(this).val();
            if (selectedValue === '1' || selectedValue === '5') {
                $('#divGrado').show();
            } else {
                $('#divGrado').hide();
                $('#grado_id').val('');
            }
        });
        var reposicionRadioButton = document.getElementById('reposicion');
        var primeraRadioButton = document.getElementById('primera_vez');
        var ticketDiv = document.querySelector('.ticket');

        if (reposicionRadioButton) {
            reposicionRadioButton.addEventListener('change', function() {
                if (this.checked) {
                    ticketDiv.style.display = 'block';
                }
            });
        }
        if (primeraRadioButton) {
            primeraRadioButton.addEventListener('change', function() {
                if (this.checked) {
                    ticketDiv.style.display = 'none';
                }
            });
        }
        var form = document.getElementById('formTicket');
        form.addEventListener('submit', function() {
            var overlay = document.getElementById('loaderOverlay');
            if (overlay) overlay.style.display = 'flex';

            var submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) submitButton.disabled = true;
        });


            // Ocultar el loader al cargar la página (por si queda activo por error)
            window.addEventListener('load', function() {
                // Asegurarse que siempre esté oculto al iniciar
                var overlay = document.getElementById('loaderOverlay');
                if (overlay) overlay.style.display = 'none';
            });



    });



</script>





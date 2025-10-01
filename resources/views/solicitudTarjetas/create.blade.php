@extends('adminlte::page')

@section('title', 'Solicitud de Tarjeras de Ingreso a la FIE')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
    <h1>Nueva Solicitud de Tarjeta de Ingreso a la FIE</h1>
@stop

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="container">
    <div class="card">
        <div class="card-body">
            {!! Form::open(['route' => 'solicitudTarjeta.store', 'files' => true]) !!}
            <div class="row">
                <div class="col-9">
                    <div class="row">
                        <div class="col-3">
                            {!! Form::label('tipo_persona_id', 'Tipo Persona:') !!}
                            {!! Form::select('tipo_persona_id', $tipoPersonas , null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}

                        </div>
                        <div class="col-3" id="divGrado"  style="display: none;">
                                {!! Form::label('grado_id', 'Grado:') !!}
                                {!! Form::select('grado_id', $grados, null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}

                        </div>
                        <div class="col">
                            {!! Form::label('nombre', 'Nombre:') !!}
                            {!! Form::text('nombre', null, ['class' => 'form-control', 'required' => true, 'id' => 'nombre']) !!}
                        </div>
                        <div class="col">
                                {!! Form::label('apellido', 'Apellido:') !!}
                                {!! Form::text('apellido', null, ['class' => 'form-control', 'required' => true, 'id' => 'apellido']) !!}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            {!! Form::label('dni', 'DNI:') !!}
                            {!! Form::text('dni', null, ['class' => 'form-control', 'required' => true, 'maxlength'=>'8', 'id' => 'dni']) !!}
                        </div>
                        <div class="col-lg-4">
                            {!! Form::label('email', 'Email') !!}
                            {!! Form::email('email', null, ['placeholder' => '', 'class' => 'form-control', 'required', 'id' => 'email']) !!}
                        </div>
                        <div class="col-lg-4">
                            {!! Form::label('celular', 'Telefono') !!}
                            {!! Form::tel('celular', null, [ 'class' => 'form-control']) !!}
                        </div>

                        <input type="hidden" name="image" id="image" class="image-tag">
                    </div>
                </div>
                <div class="col-3">
                    <div class="card">
                    <div class="row">
                        <div class="col-12">
                            <div class="" style="text-align: center">
                                <br/>
                                <div id="results">
                                    <img src="{{ asset('imagenes/usuario.png') }}" alt="Usuario" style="width: 50%;">
                                </div>
                                <button type="button" class="btn btn-primary m-2" data-toggle="modal" data-target="#camaraModal">
                                    Capturar Foto
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <div id="results"></div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>

            <hr />
            <div class="row">
                <div class="col-lg-2 m-2">
                    {!! Form::radio('primera_vez', 'Primera Vez', true, ['id' => 'primera_vez']) !!}
                    {!! Form::label('primera_vez', 'Primera Vez') !!}
                </div>
                <div class="col-lg-2 m-2">
                    {!! Form::radio('primera_vez', 'Reposición', false, ['id' => 'reposicion']) !!}
                    {!! Form::label('reposicion', 'Reposición') !!}
                </div>
            </div>
            <div class="row ticket" style="display: none">

                <div class="col-lg-7">

                    <div class="card" style="padding: 20px">
                        {!! Form::label('ticket', 'Adjuntar Ticket de Pago (PDF, JPG, PNG)', ['class' => 'form-label', 'style' => 'padding: 5px']) !!}
                        {!! Form::file('ticket', ['class' => '', 'id' => 'ticket', 'aria-label' => 'Upload']) !!}
                    </div>

                </div>
            </div>


                <div class="text-right">
                    <a class="btn btn-secondary me-2 ms-2" href="{{ route('solicitudTarjeta.index') }}">{{ __('Cancelar') }}</a>
                    {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
                </div>
                @include('solicitudTarjetas/camara')

            {!! Form::close() !!}
        </div>
    </div>
</div>

@stop

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        // Búsqueda de persona por DNI
        $('#dni').on('blur', function() {
            var dni = $(this).val();

            if (dni.length === 8) {
                $.ajax({
                    url: '{{ route("buscar.persona.dni") }}',
                    method: 'GET',
                    data: { dni: dni },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.encontrado) {
                            // Cargar los datos de la persona encontrada
                            $('#nombre').val(response.persona.nombre);
                            $('#apellido').val(response.persona.apellido);
                            $('#email').val(response.persona.email);

                            // Si tiene grado, seleccionarlo
                            if (response.persona.grado_id) {
                                $('#grado_id').val(response.persona.grado_id);
                                $('#divGrado').show();
                            }

                            // Cargar la foto si existe
                            if (response.persona.foto_existe) {
                                $('#results').html('<img style="width: 70%;" src="' + response.persona.foto_url + '" alt="Foto de la persona"/>');
                                $('#image').val(''); // Limpiar la imagen de la cámara
                            } else {
                                // Si no tiene foto, mantener la imagen por defecto
                                $('#results').html('<img src="{{ asset("imagenes/usuario.png") }}" alt="Usuario" style="width: 50%;">');
                            }

                            // Mostrar mensaje de éxito
                            mostrarMensaje('Persona encontrada: ' + response.persona.nombre + ' ' + response.persona.apellido, 'success');
                        } else {
                            // Limpiar campos si no se encuentra
                            $('#nombre').val('');
                            $('#apellido').val('');
                            $('#email').val('');
                            $('#grado_id').val('');
                            $('#divGrado').hide();

                            // Restaurar imagen por defecto
                            $('#results').html('<img src="{{ asset("imagenes/usuario.png") }}" alt="Usuario" style="width: 50%;">');
                            $('#image').val(''); // Limpiar la imagen de la cámara

                            // Mostrar mensaje de no encontrado
                            mostrarMensaje(response.mensaje, 'warning');
                        }
                    },
                    error: function(xhr, status, error) {
                        mostrarMensaje('Error al buscar la persona: ' + error, 'error');
                    }
                });
            }
        });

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

        // Configuración de la cámara
        Webcam.set({
            width: 490,
            height: 390,
            image_format: 'jpeg',
            jpeg_quality: 90
        });

        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            // Intentar acceder a la cámara
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function (stream) {
                    // La cámara está disponible, puedes adjuntarla
                    Webcam.attach('#my_camera');
                })
                .catch(function (error) {
                    // La cámara no está disponible o el usuario no dio permisos
                    // No detener la ejecución del script
                });
       } else {
            // El navegador no es compatible con la API de getUserMedia
            // No detener la ejecución del script
       }
    });

    // Función para mostrar mensajes
    function mostrarMensaje(mensaje, tipo) {
        // Crear o actualizar el mensaje
        var alertClass = tipo === 'success' ? 'alert-success' :
                        tipo === 'warning' ? 'alert-warning' : 'alert-danger';

        var mensajeHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                         mensaje +
                         '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                         '</div>';

        // Remover mensajes anteriores
        $('.alert').remove();

        // Agregar el nuevo mensaje después del título
        $('h1').after(mensajeHtml);

        // Auto-ocultar después de 5 segundos
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }

    function take_snapshot() {
         // Verificar si Webcam está adjunta antes de tomar una instantánea
        if (Webcam && Webcam.loaded) {
            Webcam.snap(function (data_uri) {
                $(".image-tag").val(data_uri);
                document.getElementById('results').innerHTML = '<img style="width: 70%;" src="' + data_uri + '"/>';
            });
        } else {
            // La cámara no está disponible o no se ha adjuntado
        }
    }
</script>





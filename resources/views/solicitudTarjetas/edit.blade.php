@extends('adminlte::page')

@section('title', 'Solicitud de Tarjeras de Ingreso a la FIE')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
    <h1>Editar Solicitud de Tarjeta de Ingreso a la FIE</h1>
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
            {!! Form::model($data, ['route' => ['solicitudTarjeta.update', $data->id], 'files' => true, 'method' => 'PUT']) !!}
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
                            {!! Form::text('nombre', null, ['class' => 'form-control', 'required' => true]) !!}
                        </div>
                        <div class="col">
                                {!! Form::label('apellido', 'Apellido:') !!}
                                {!! Form::text('apellido', null, ['class' => 'form-control', 'required' => true]) !!}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            {!! Form::label('dni', 'DNI:') !!}
                            {!! Form::text('dni', null, ['class' => 'form-control', 'required' => true, 'maxlength'=>'8']) !!}
                        </div>
                        <div class="col-lg-4">
                            {!! Form::label('email', 'Email') !!}
                            {!! Form::email('email', null, ['placeholder' => '', 'class' => 'form-control', 'required']) !!}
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
                                    <img src="{{ asset('storage/fotos/'.$data->dni.'.jpg') }}" alt="Usuario" style="width: 50%;">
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
           {{--  @dump(Storage::allFiles()); --}}
            @php
                $id = $data->id;
                $tic = false;
                $archivosPosibles = ["public/recibos/{$id}.pdf", "public/recibos/{$id}.jpg", "public/recibos/{$id}.png"];

                foreach ($archivosPosibles as $archivo) {
                    if (Storage::exists($archivo)) {
                        $mensaje = "El archivo $archivo existe.";
                        $tic = true;
                        break; // Si encontramos uno, salimos del bucle
                    } else {
                        $mensaje = "Ninguno de los archivos existe.";
                    }
                }
            @endphp

            <div class="row">
                <div class="col-lg-2 m-2">
                    {!! Form::radio('primera_vez', 'Primera Vez',  true, ['id' => 'primera_vez']) !!}
                    {!! Form::label('primera_vez', 'Primera Vez') !!}
                </div>
                <div class="col-lg-2 m-2">
                    {!! Form::radio('primera_vez', 'Reposición', $tic, ['id' => 'reposicion']) !!}
                    {!! Form::label('reposicion', 'Reposición') !!}
                </div>
            </div>
            <div class="row ticket" style="display: {{ $tic ? "block" : "none" }}">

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

    Webcam.set({
        width: 490,
        height: 390,
        image_format: 'jpeg',
        jpeg_quality: 90
    });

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
                console.log('Error al acceder a la cámara:', error);
                // Puedes manejar el error de manera adecuada, por ejemplo, mostrando un mensaje al usuario
            });
    } else {
        // El navegador no es compatible con la API de getUserMedia
        console.error('El navegador no es compatible con la API de getUserMedia');
        // Puedes manejar esta situación de manera adecuada, por ejemplo, mostrando un mensaje al usuario
    }


    });
    function take_snapshot() {
    // Verificar si Webcam está adjunta antes de tomar una instantánea
        if (Webcam && Webcam.loaded) {
            Webcam.snap(function (data_uri) {
                $(".image-tag").val(data_uri);
                document.getElementById('results').innerHTML = '<img style="width: 70%;" src="' + data_uri + '"/>';
            });
        } else {
            console.error('La cámara no está disponible o no se ha adjuntado.');
            // Puedes manejar esta situación de manera adecuada, por ejemplo, mostrando un mensaje al usuario
        }
    }


</script>





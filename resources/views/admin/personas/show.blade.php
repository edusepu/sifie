<div class="modal-body">
    {!! Form::model($data, ['route' => ['personas.update', $data->id], 'method' => 'PUT']) !!}
    <div class="row">
        <div class="col-8">
                <div class="row">

                    <div class="col-6" id="divGrado"  {{-- style="display: none;" --}}>
                            {!! Form::label('grado_id', 'Grado:') !!}
                            {!! Form::select('grado_id', $grados, null, ['placeholder' => 'Seleccione', 'class' => 'form-control', 'disabled' => true]) !!}
                    </div>
                    <div class="col-6" id="divArma"  {{-- style="display: none;" --}}>
                        {!! Form::label('arma', 'Arma/Especialidad:') !!}
                        {!! Form::select('arma', $armas, null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}
                    </div>
                    {{--  <div class="col-6">
                        {!! Form::label('tipo_persona_id', 'Tipo Persona:') !!}
                        {!! Form::select('tipo_persona_id', $tipoPersonas , null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}

                    </div> --}}
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            {!! Form::label('nombre', 'Nombres:') !!}
                            {!! Form::text('nombre', null, ['class' => 'form-control', 'required' => true]) !!}
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            {!! Form::label('apellido', 'Apellidos:') !!}
                            {!! Form::text('apellido', null, ['class' => 'form-control', 'required' => true]) !!}
                        </div>
                    </div>
                </div>
        </div>
        <div class="col-4">
            <div class=" card row text-center">
                @if(file_exists(public_path('storage/fotos/' . $data->dni . '.jpg')))
                <div>
                    <a href="{{ route('descargar.foto', ['dni' => $data->dni]) }}">
                    <img src="{{ asset('storage/fotos/'.$data->dni.'.jpg') }}" alt="Usuario" style="width: 50%;">
                    </a>
                </div>
                @else
                <div>
                    <img src="{{ asset('imagenes/usuario.png') }}" alt="Usuario" style="width: 50%;">
                </div>
                @endif

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-3">
            {!! Form::label('dni', 'DNI:') !!}
            {!! Form::text('dni', null, ['class' => 'form-control', 'maxlength'=>'8']) !!}
        </div>
        <div class="col-6">
            {!! Form::label('email', 'Email Institucional:') !!}
            {!! Form::text('email', null, ['class' => 'form-control']) !!}
        </div>
        <div class="col-3">
            {!! Form::label('interno', 'Nro de Interno:') !!}
            {!! Form::text('interno', null, ['class' => 'form-control', 'maxlength'=>'4']) !!}
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            {!! Form::label('departamento_id', 'Departamento:') !!}
            {!! Form::select('departamento_id', $departamentos, null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}
        </div>
        <div class="col-6">
            {!! Form::label('cargo', 'Cargo:') !!}
            {!! Form::text('cargo', null, ['class' => 'form-control']) !!}
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            {!! Form::label('guia_telefonica', 'Aparece en Guía Telefónica:') !!}
            {!! Form::select('guia_telefonica', [1 => 'Sí', 0 => 'No'], null, ['class' => 'form-control', 'disabled' => true]) !!}
        </div>
    </div>

        <div class="text-right">
            <button type="button" class="btn btn-secondary p-2" data-dismiss="modal">Cerrar</button>
        </div>
    {!! Form::close() !!}
</div>


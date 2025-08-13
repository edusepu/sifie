<div class="modal-body">
    <div class="row justify-content-center align-items-center" style="text-align: center">
        <div class="col-12">
            <div class="office-icon mb-3">
                <i class="fas fa-building fa-4x text-primary"></i>
            </div>
        </div>
    </div>

    {!! Form::model($data, ['route' => ['oficinas.update', $data->id], 'method' => 'PUT']) !!}

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {!! Form::label('nombre', 'Nombre de la Oficina:') !!}
                {!! Form::text('nombre', null, ['class' => 'form-control', 'required' => true, 'placeholder' => 'Ej: Secretaría General']) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {!! Form::label('descripcion_corta', 'Descripción Corta:') !!}
                {!! Form::textarea('descripcion_corta', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Breve descripción de la función de la oficina']) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('interno', 'Número de Interno:') !!}
                {!! Form::text('interno', null, ['class' => 'form-control', 'maxlength' => '10', 'placeholder' => 'Ej: 1234']) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('email', 'Email de la Oficina:') !!}
                {!! Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'oficina@institucion.com']) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('departamento_id', 'Departamento:') !!}
                {!! Form::select('departamento_id', $departamentos, null, ['placeholder' => 'Seleccione departamento', 'class' => 'form-control']) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('orden', 'Orden de Aparición:') !!}
                {!! Form::number('orden', null, ['class' => 'form-control', 'min' => '0', 'placeholder' => '0']) !!}
                <small class="form-text text-muted">Número menor = aparece primero en la lista</small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {!! Form::label('ubicacion', 'Ubicación Física:') !!}
                {!! Form::text('ubicacion', null, ['class' => 'form-control', 'placeholder' => 'Ej: Edificio A, Piso 2, Oficina 201']) !!}
            </div>
        </div>
    </div>

    <div class="text-right">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
    </div>
    {!! Form::close() !!}
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/datatables.min.js') }}"></script>

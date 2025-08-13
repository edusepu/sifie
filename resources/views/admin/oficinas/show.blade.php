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
                {!! Form::text('nombre', null, ['class' => 'form-control', 'required' => true, 'disabled' => true]) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {!! Form::label('descripcion_corta', 'Descripción Corta:') !!}
                {!! Form::textarea('descripcion_corta', null, ['class' => 'form-control', 'rows' => 3, 'disabled' => true]) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('interno', 'Número de Interno:') !!}
                {!! Form::text('interno', null, ['class' => 'form-control', 'disabled' => true]) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('email', 'Email de la Oficina:') !!}
                {!! Form::email('email', null, ['class' => 'form-control', 'disabled' => true]) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('departamento_id', 'Departamento:') !!}
                {!! Form::select('departamento_id', $departamentos, null, ['class' => 'form-control', 'disabled' => true]) !!}
            </div>
        </div>
        <div class="col-6">
            <div class="form-group">
                {!! Form::label('orden', 'Orden de Aparición:') !!}
                {!! Form::number('orden', null, ['class' => 'form-control', 'disabled' => true]) !!}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="form-group">
                {!! Form::label('ubicacion', 'Ubicación Física:') !!}
                {!! Form::text('ubicacion', null, ['class' => 'form-control', 'disabled' => true]) !!}
            </div>
        </div>
    </div>

    <div class="text-right">
        <button type="button" class="btn btn-secondary p-2" data-dismiss="modal">Cerrar</button>
    </div>
    {!! Form::close() !!}
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/datatables.min.js') }}"></script>

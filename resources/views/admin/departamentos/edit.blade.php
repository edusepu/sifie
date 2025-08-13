{!! Form::model($data, ['route' => ['departamentos.update', $data->id], 'method' => 'PUT']) !!}
    <div class="form-group">
        {!! Form::label('descripcion', 'Descripción:') !!}
        {!! Form::text('descripcion', null, ['class' => 'form-control', 'required']) !!}
    </div>
    <div class="form-group">
        {!! Form::label('abreviatura', 'Abreviatura:') !!}
        {!! Form::text('abreviatura', null, ['class' => 'form-control', 'maxlength' => 20]) !!}
    </div>
    <div class="form-group">
        {!! Form::label('parent_id', 'Departamento Padre:') !!}
        {!! Form::select('parent_id',
            ['' => 'Seleccionar departamento padre (opcional)'] +
            $departamentosFormatted,
            $data->parent_id,
            ['class' => 'form-control']
        ) !!}
        <small class="form-text text-muted">Deja vacío si es un departamento principal</small>
    </div>
    <div class="form-group">
        <div class="form-check">
            {!! Form::checkbox('activo', 1, $data->activo, ['id' => 'activo', 'class' => 'form-check-input']) !!}
            {!! Form::label('activo', 'Activo', ['class' => 'form-check-label']) !!}
        </div>
        <div class="form-check">
            {!! Form::checkbox('guia', 1, $data->guia, ['id' => 'guia', 'class' => 'form-check-input']) !!}
            {!! Form::label('guia', 'Guía', ['class' => 'form-check-label']) !!}
        </div>
        <div class="form-check">
            {!! Form::checkbox('novedades', 1, $data->novedades, ['id' => 'novedades', 'class' => 'form-check-input']) !!}
            {!! Form::label('novedades', 'Novedades', ['class' => 'form-check-label']) !!}
        </div>
    </div>
    <div class="text-right">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
    </div>
{!! Form::close() !!}

<div class="modal-body">
    {!! Form::model($data, ['route' => ['tipoPersonas.update', $data->id], 'method' => 'PUT']) !!}
        <div class="form-group">
            {!! Form::label('descripcion', 'Descripción:') !!}
            {!! Form::text('descripcion', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="form-group">
            {!! Form::label('dependencia_id', 'Dependencia:') !!}
            {!! Form::select('dependencia_id', [
                '1' => 'SECRETARÍA ACADÉMICA',
                '2' => 'PERSONAL DOCENTE',
                '3' => 'PERSONAL MILITAR',
            ], null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
        </div>
    {!! Form::close() !!}
</div>


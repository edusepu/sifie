<div class="modal-body">
    {!! Form::model($data, ['route' => ['grados.update', $data->id], 'method' => 'PUT']) !!}
        <div class="form-group">
            {!! Form::label('descripcion', 'Descripción:') !!}
            {!! Form::text('descripcion', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="form-group">
            {!! Form::label('abreviatura', 'Abreviatura:') !!}
            {!! Form::text('abreviatura', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>

        <div class="form-group">
            {!! Form::label('escalafon', 'Escalafón:') !!}
            {!! Form::select('escalafon', [
                '1' => 'OFICIAL',
                '2' => 'SUBOFICIAL',
                '3' => 'SOLDADO',
            ], null, ['class' => 'form-control', 'required' => true]) !!}
        </div>



        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            {!! Form::submit('Actualizar', ['class' => 'btn btn-primary']) !!}
        </div>
    {!! Form::close() !!}
</div>

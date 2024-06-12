<div class="modal-body">
    {!! Form::open(['route' => 'carreras.store']) !!}
        <div class="form-group">
            {!! Form::label('titulo', 'Descripción:') !!}
            {!! Form::text('titulo', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="form-group">
            {!! Form::label('codigo', 'Código:') !!}
            {!! Form::text('codigo', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="form-group">
            {!! Form::label('tipo_carrera', 'Tipo de Carrera:') !!}
            {!! Form::select('tipo_carrera', [
                '1' => 'Pregrado',
                '2' => 'Grado',
                '3' => 'Posgrado',
            ], null, ['class' => 'form-control', 'required' => true]) !!}
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
        </div>
    {!! Form::close() !!}
</div>






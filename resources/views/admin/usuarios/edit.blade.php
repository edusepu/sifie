<div class="modal-body">
    <p class="h5">Usuario: <b>{{ $data->username }}({{$data->name }})</b></p>




    {!! Form::model($data, ['route' => ['usuarios.update', $data->id], 'method' => 'PUT']) !!}
        @foreach ($roles as $item)
        <div>
            <label>
                {!! Form::checkbox('roles[]', $item->id, null, ['class' => 'mr-1']) !!}
                {{ $item->name }}
            </label>
        </div>
        @endforeach

        <div class="form-group">
            {!! Form::label('descripcion', 'Descripción:') !!}
            {!! Form::text('descripcion', null, ['class' => 'form-control', 'required' => true]) !!}
        </div>

        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            {!! Form::submit('Actualizar', ['class' => 'btn btn-primary']) !!}
        </div>
    {!! Form::close() !!}
</div>

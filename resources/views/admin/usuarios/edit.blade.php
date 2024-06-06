<div class="modal-body">
    <p class="h5">Usuario: <b>{{ $data->username }}({{$data->name }})</b></p>
    <div class="card">
        {!! Form::model($data, ['route' => ['usuarios.update', $data->id], 'method' => 'PUT']) !!}
        <div class="card-body">
                @foreach ($roles as $item)
                <div class="">
                <label>
                        {!! Form::checkbox('roles[]', $item->id, null, ['class' => 'mr-1']) !!}
                        {{ $item->name }}
                    </label>
                </div>
                @endforeach

            {{--  <div class="form-group">
                    {!! Form::label('descripcion', 'Descripción:') !!}
                    {!! Form::text('descripcion', null, ['class' => 'form-control', 'required' => true]) !!}
                </div> --}}


        </div>
        <div class="card-footer">
            <p class="h5">Roles asignados</p>
            <ul>
                @foreach ($data->roles as $item)
                    <li>{{ $item->name }}</li>
                @endforeach
            </ul>
            <div class="text-right">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                {!! Form::submit('Actualizar', ['class' => 'btn btn-primary']) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

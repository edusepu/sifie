<div class="modal-body">
    {!! Form::open(['route' => 'cursantes.store']) !!}
    <div class="row">
        <div class="col-5">
            {!! Form::label('persona_id', 'Persona:') !!}
            {!! Form::select('persona_id', $personas , null, ["class" =>'personas-select', 'placeholder' => 'Seleccione', /* "id"=>"personas-select", */ 'required' => true]) !!}

        </div>
        <div class="col-5">
            {!! Form::label('carrera_id', 'Carrera:') !!}
            {!! Form::select('carrera_id', $carreras , null, ["class" =>'carreras-select','placeholder' => 'Seleccione', "id"=>"carreras-select", 'required' => true]) !!}

        </div>
        <div class="col-2">
            {!! Form::label('anio', 'Año:') !!}
            {!! Form::select('anio', [
                1 => 1,
                2 => 2,
                3 => 3,
                4 => 4,
                5 => 5,] , null, ["class" =>'anio','placeholder' => 'Seleccione', "id"=>"anio", 'required' => true]) !!}
        </div>
    </div>

    <div class="row p-4">
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
        </div>
    {!! Form::close() !!}
    </div>
</div>


<div class="modal-body">

    {!! Form::model($data, ['route' => ['cursantes.update', $data->id], 'method' => 'PUT']) !!}

    <div class="row">
        <div class="col-5">
            {!! Form::label('persona_id', 'Persona:') !!}
            {!! Form::select('persona_id', $personas , null, ["class" =>'personas-select', 'placeholder' => 'Seleccione', /* "id"=>"personas-select", */ 'required' => true]) !!}

        </div>
        <div class="col-5">
            {!! Form::label('carrera_id', 'Carrera:') !!}
            {!! Form::select('carrera_id', $carreras , null, ['placeholder' => 'Seleccione', "class"=>"carreras-select", 'required' => true]) !!}

        </div>
        <div class="col-2">
            {!! Form::label('anio', 'Año:') !!}
            {!! Form::select('anio', [
                1 => 1,
                2 => 2,
                3 => 3,
                4 => 4,
                5 => 5,]
             , null, ['placeholder' => 'Seleccione', "class"=>"anio", 'required' => true]) !!}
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
<script>
     var $j = jQuery.noConflict();
        $j(document).ready(function() {
            console.log('Número de elementos selectize:', $j('.personas-select').length);

            $j('.tablaIndex').DataTable();
            $j('.personas-select').selectize({
                create: false,
                sortField: 'text',

            });
            $j('.carreras-select').selectize({
                create: false,
                sortField: 'text',

            });
            $j('.anio').selectize({
                create: false,
                sortField: 'text',

            });

        });
</script>


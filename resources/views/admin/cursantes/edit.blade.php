<div class="modal-body">

    {!! Form::model($data, ['route' => ['cursantes.update', $data->id], 'method' => 'PUT']) !!}

    <div class="row">
        <div class="col-5">
            {!! Form::label('persona_id', 'Persona:') !!}
            {!! Form::select('persona_id', $personas , null, ["class" =>'personas-select', 'placeholder' => 'Seleccione', /* "id"=>"personas-select", */ 'required' => true]) !!}

        </div>
        <div class="col-5">
            {!! Form::label('carrera_id', 'Carrera:') !!}
            {!! Form::select('carrera_id', $carreras , null, ['placeholder' => 'Seleccione', "id"=>"carreras-select", 'required' => true]) !!}

        </div>
        <div class="col-2">
            {!! Form::label('anio', 'Año:') !!}
            {!! Form::select('anio', [
                1 => 1,
                2 => 2,
                3 => 3,
                4 => 4,
                5 => 5,]
             , null, ['placeholder' => 'Seleccione', "id"=>"anio", 'required' => true]) !!}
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
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/datatables.min.js') }}"></script> --}}


@push('js')

<script type="text/javascript">
    $(document).ready(function() {
        $('#tipo_persona_id').on('change', function() {
            var selectedValue = $(this).val();
            if (selectedValue === '1' || selectedValue === '5') {
                $('#divGrado').show();
                $('#divArma').show();
            } else {
                $('#divGrado').hide();
                $('#grado_id').val('');
                $('#divArma').hide();
            }
        });


       // $('#tipo_persona_id').trigger('change');
    });

</script>
@endpush


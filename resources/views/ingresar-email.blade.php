<!-- resources/views/ingresar-email.blade.php -->

 @extends('layouts.appGeneral') <!-- Asegúrate de que esta vista herede la estructura de tu diseño actual -->

 @section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Confirmar Información de Usuario</div>
                    <div class="card-body">
                        @if(session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('guardar.email') }}">
                            @csrf

                            <div class="form-group">
                               <div style="display: none">
                                <input type="email" id="email" name="email" class="form-control">
                               </div>
                                {!! Form::label('persona_id', 'Buscar persona:') !!}
                                {!! Form::select('persona_id', $personas, null, ['class' => 'form-control', 'placeholder' => 'Seleccione su nombre', 'id' => 'persona-select']) !!}
                                <input type="hidden" id="persona_id" name="persona_id">

                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">
                                    Confirmar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('js')
    <script>
        $(document).ready(function() {
            $('#persona-select').selectize({
                create: false,
                sortField: 'text',
                onChange: function(value) {
                    if (value) {
                        $.ajax({
                            url: '{{ url('/get-email') }}/' + value,
                            type: 'GET',
                            success: function(response) {
                                $('#email').val(response.email); // Actualizamos el campo de correo electrónico
                                $('#persona_id').val(response.id); // Actualizamos el campo oculto con el ID de la persona
                            },
                            error: function(xhr) {
                                $('#email').val('Email no encontrado');
                                $('#persona_id').val(''); // Limpiamos el campo oculto en caso de error
                            }
                        });
                    } else {
                        $('#email').val('');
                        $('#persona_id').val('');
                    }
                }
            });

            // Obtener el nombre de la persona logueada
            var nombreUsuario = '{{ $user->name }}';


// Buscar el ID de la persona en el select
var selectize = $('#persona-select').get(0).selectize;
var options = selectize.search(nombreUsuario, true); // Ignorar mayúsculas y minúsculas

console.log("Opciones encontradas:", options);

// Buscar una coincidencia exacta
var option;
if (options && options.items && options.items.length > 0) {
    option = options.items[0].id;
}

console.log("Opción seleccionada:", option);

if (option) {
    // Seleccionar la opción por su ID
    selectize.setValue(option);
}

console.log(option);
            console.log(nombreUsuario);
            console.log(selectize.getValue());
        });
    </script>

    @endpush
 @endsection

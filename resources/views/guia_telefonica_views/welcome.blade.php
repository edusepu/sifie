
@extends('adminlte::page')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="css/guia_telefonica_style/style.css">

@endpush
@section('content')

    <body >

           
        <table  class="table table-striped tablaIndex table-bordered table-hover nowrap" 
                style="width:100%" 
                id="guia-telefonica">
        
            <div class="input-search ">

                <div class="d-flex b-1">
                <label class="label-text" for="numero">Numero: </label><br>
                <input class="input-text" type="text" id="numero">
                </div>

                <div class="d-flex b-2">
                <label class="label-text" for="grado-cat">Grado/Categoria: </label><br>
                <input class="input-text" type="text" id="grado-cat">
                </div>

                <div class="d-flex b-3">
                <label class="label-text" for="apellido-nombre">Apellido/Nombre: </label><br>
                <input class="input-text" type="text" id="apellido-nombre">
                </div>

                
                <div class="d-flex b-4">
                <label class="label-text" for="cargo-puesto">Cargo/Puesto: </label><br>
                <input class="input-text" type="text" id="cargo-puesto">
                </div>

                
                
            </div>
            <div class="d-flex button-group">
                <div >
                    <button type="button" id="buscar" class="btn btn-primary">Buscar</button>
                </div>

                <div >
                    <button type="button" id="limpiar" class="btn btn-primary">Limpiar</button>
                </div>
            </div>
            
            <thead>
                <tr>
                    <th >Id</th>
                    <th >Numero</th>
                    <th >Grado/Categoria</th>
                    <th >Apellido/Nombre</th>
                    <th >Cargo/Puesto</th>
                    <th>Accion</th>
                </tr>
            </thead>
            
            @foreach($datos as $dato)
                <tr>
                    <td> {{ $dato->id }} </td>
                    <td> {{ $dato->numero }} </td>
                    <td> {{ $dato->grado_cat }} </td>
                    <td> {{ $dato->apellido_nombre }} </td>
                    <td> {{ $dato->cargo_puesto }} </td>
                    <td class="center-object">
                        <button type="button" class="btn btn-primary m-0 btn-editar" data-id="{{ $dato->id }}" >Editar</button>
                    </td>
                </tr>
                
        
             @endforeach 
            

       
        </table>
       
               
        
    </body>
    @include('guia_telefonica_views/modal_editar')

@endsection
@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>

    <script src="js/guia_telefonica_js/table-filter.js"></script>


    <script> console.log('Hi!'); </script>

    
@endpush
 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
     <head>
         <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1">
 
         <title>Guia Telefónica</title>
 
         <!-- Fonts -->
         <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
         <link rel="stylesheet" href="{{ asset('css/guia_telefonica_style/style.css')}}">
         <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
         <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css">

         </head>
    <body >
        <header class="encabezado-imagen">
            
            <img src="{{ asset('images_guiatelefonica/banner.jpg') }}" alt="imagen de encabezado" >
                 
        </header>
           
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

                <div class="d-flex b-4">
                    <label class="label-text" for="departamento">Departamento: </label><br>
                    <input class="input-text" type="text" id="departamento">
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
                    <th>Departamento</th>
                    <th>Accion</th>
                </tr>
            </thead>
            
            @foreach($datos as $dato)
                <tr id="guia-telefonica">
                    <td> {{ $dato->id }} </td>
                    <td> {{ $dato->numero }} </td>
                    <td> {{ $dato->grado_cat }} </td>
                    <td> {{ $dato->apellido_nombre }} </td>
                    <td> {{ $dato->cargo_puesto }} </td>
                    <td>{{$dato->descripcionDepartamento->descripcion}}</td>
                    <td class="center-object">
                        <button type="button" class="btn btn-primary m-0 btn-editar" data-id="{{ $dato->id }}" >Editar</button>
                    </td>
                </tr>
                
        
             @endforeach 
            

       
        </table>
       
               
        
    </body>
    @include('guia_telefonica_views/modal_editar')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
    <script src="js/guia_telefonica_js/table-filter.js"></script>
   
 <script> console.log('Hi!'); </script>
    

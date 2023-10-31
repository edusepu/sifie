
 <!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
     <head>
         <meta charset="utf-8">
         <meta name="viewport" content="width=device-width, initial-scale=1">
 
         <title>Guia Telefónica</title>
 
         <!-- Fonts -->
          
         <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


        
         <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
         <link rel="stylesheet" href="css/guia_telefonica_style/style.css">


         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
         <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
 
 
 
         <link rel="stylesheet" href="css/style.css">
         <link rel="stylesheet" href="//cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.css">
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



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="js/guia_telefonica_js/table-filter.js"></script>
    <script> console.log('Hi!'); </script>

    

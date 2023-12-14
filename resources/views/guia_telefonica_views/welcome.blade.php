<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Guia Telefónica</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

        <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">

        
        <link rel="stylesheet" href="//cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.css">
        <link rel="stylesheet" href="css/style.css">
    </head>

    <body>
        <header class="encabezado-imagen">
            <img src="{{ asset('images_guiatelefonica/banner.jpg') }}" alt="imagen de encabezado" >
        </header>

        <table  class="table table-striped tablaIndex table-bordered table-hover  display nowrap"
                style="width:100%"
                id="guia-telefonica">

            

            <div class=" input-search container-fluid ">

                <div class="m-1">
                    <label class="label-text" for="numero">Numero: </label>
                    <input class="input-text form-control" type="text" id="numero">
                </div>

                <div class="m-1">
                    <label class="label-text" for="grado-cat">Grado/Categoria: </label>
                    <input class="input-text form-control" type="text" id="grado-cat">
                </div>

                <div class="m-1">
                    <label class="label-text" for="apellido-nombre">Apellido/Nombre: </label>
                    <input class="input-text form-control" type="text" id="apellido-nombre">
                </div>


                <div class="m-2">
                    <label class="label-text" for="cargo-puesto">Cargo/Puesto: </label>
                    <input class="input-text form-control" type="text" id="cargo-puesto">
                </div>

                <div class="m-2">
                    <label class="label-text" for="departamento">Departamento: </label>
                    {!! Form::select('id_departamento', $departamentos, null, ['placeholder' => 'Seleccione Departamento', 'class' => 'form-control', 'id' => 'selectDepartamento']) !!} 
                </div>

            </div>

            <div class="d-flex button-group m-3">
                <div >
                    <button type="button" id="buscar" class="btn btn-primary m-2">Buscar</button>
                </div>

                <div >
                    <button type="button" id="limpiar" class="btn btn-primary m-2">Limpiar</button>
                </div>
                @can('guia.abm')
                    <div >
                        <button type="button" id="btn-nuevo" class="btn btn-primary btn-nuevo m-2">Nuevo</button>
                    </div>
                @endcan

            </div>

            <thead >
                <tr>
                    <th >Id</th>
                    <th >Numero</th>
                    <th >Grado/Categoria</th>
                    <th >Apellido/Nombre</th>
                    <th >Cargo/Puesto</th>
                    <th>Departamento</th>
                    @can('guia.abm')
                    <th>Accion</th>
                    @endcan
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
                    @can('guia.abm')
                    <td class="center-object">
                         <button type="button" class="btn btn-primary m-0 btn-editar" data-id="{{ $dato->id }}" >Editar</button>
                         {{-- <button type="button" class="btn btn-danger m-0 btn-eliminar"  >Eliminar</button> --}}
                         <form action="{{ route('guiatelefonica.destroy', $dato->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger m-0 btn-eliminar">Eliminar</button>
                        </form>
                        </td>
                    @endcan
                </tr>


             @endforeach



        </table>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="{{ asset('js/datatables.min.js') }}"></script>
        <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

        <script src="js/table-filter.js"></script>

    </body>
     @include('guia_telefonica_views/modal_editar')
     @include('guia_telefonica_views/modal_nuevo')

 <script> console.log('Hi!'); </script>


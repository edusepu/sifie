@extends('adminlte::page')

@section('title', 'Parte de Novedades')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
 <style>
    .list-group-item {
        padding: .25rem 0.25rem;
    }
    .table-caption {
    font-size: 1.25rem;
    font-weight: bold;
    color: #333; /* Color del texto */
    background-color: #f8f9fa; /* Color de fondo */
    padding: 10px; /* Espaciado interno */
  /*  margin-bottom: 12px; /* Espacio entre la etiqueta y la tabla */
}
    .small-row td {
        padding: 2px; /* Reduce el padding de las celdas */
        margin: 0; /* Asegura que no haya margen */
        font-size: 16px; /* Opcional: reduce el tamaño de la fuente si es necesario */
    }

.card-body {
        text-align: center; /* Centra el contenido del div */
    }

</style>

@endpush
@section('content_header')
    @php
        $titulo = "";
        switch ($anio) {
            case '1':
                $titulo = "1er Año";
                break;
            case '2':
                $titulo = "2do Año";
                break;
            case '3':
                $titulo = "3er Año";
                break;
            case '4':
                $titulo = "4to Año";
                break;
            case '5':
                $titulo = "5to Año";
                break;
            default:
                # code...
                break;
        }
    @endphp
    <h1>Confeccionar Parte de Novedades <strong>{{ $titulo }}</strong></h1>
@stop

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
@endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <div class="row">

            </div>
        </div>

        <div class="card-body">
            <div class="row">
                {{-- <div class="col-1 col-lg-2">

                </div> --}}
                <div class="col-12 col-lg-12">
                    <table class="table table-striped ">
                        <thead class="text-sm">
                            <div class="text-left">
                                @can('novedades.imprimir')
                                <a class="btn btn-dark" href="{{ route('parte-novedades-cursantes.index') }}" > <i class="fa fa-arrow-left"> </i> Volver</a>
                                @endcan
                            </div>
                            <label class="table-caption">Estado: @if($parte->estado == 1) Sin Confeccionar @else Elevado @endif </label>
                            <div class="text-right">
                                @can('novedadescursantes.cargar')
                                    @if($parte->estado == 1)
                                    <form id="updateEstadoForm" action="{{ route('parte-novedades-cursantes.update-estado', $parteId) }}" method="POST">
                                        @csrf
                                        <button type="button" id="elevar" class="btn btn-primary me-2 ms-2">Elevar Parte</button>
                                    </form>
                                    @endif
                                @endcan
                            </div>
                            <tr class="text-right">
                                <th class="">{{ __('Nro') }}</th>
                              {{--   <th class="">{{ __('Grado') }}</th> --}}
                                <th style="display: none">{{ __('Escalafon') }}</th>
                                <th class="text-left">{{ __('Cursante') }}</th>
                                <th class="text-center">{{ __('Estado') }}</th>
                                @can('novedadescursantes.gestionar')
                                    <th class="text-center">{{ __('Novedad') }}</th>
                                @endcan
                                <th class="text-left">Acción</th>

                            </tr>
                        </thead>
                            <tbody class="text-sm">
                                @foreach ($data as $datos)
                                <tr class="small-row">
                                    <td class="">{{ $loop->iteration }}</td>
                                   {{--  <td>{{$datos->cursante->persona->grado->abreviatura }} </td> --}}
                                    <td style="display:none">{{$datos->anio}}
                                    <td class="text-left">{{$datos->cursante->persona->grado->abreviatura }} {{$datos->cursante->persona->nombre}} {{$datos->cursante->persona->apellido}}</td>
                                    @if ($datos->presente == 1)
                                        <td><span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-success p-2">Presente</span></td>
                                    @else
                                        <td>
                                            @if($parte->estado == 1)
                                            <button type="button" style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-danger btn btn-link p-2 m-0 align-baseline cambiar-presente" data-id="{{ $datos->cursante->id }}" data-parte="{{$datos->parte_id}}">Ausente</button>
                                            @else
                                            <span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-danger p-2">Ausente</span>
                                            @endif
                                        </td>
                                    @endif

                                    @can('novedadescursantes.gestionar')
                                    <td class="text-center">
                                        {{$datos->novedad}}
                                    </td>
                                    @endcan


                                        <td class="text-left">
                                           {{--  @dump($datos->cursante->carrera->tipo_carrera) --}}
                                            @can('novedadescursantes.ver')
                                                {{-- <a class="btn btn-info btn-sm">Editar</a> --}}
        {{--                                         <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('solicitudTarjeta.show',$datos->id) }}">Ver</a> --}}
                                                 @if($parte->estado == 1)
                                                    <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('parteNovedades.showCursante',['id' => $parteId, 'persona_id' => $datos->cursante->id]) }}">Editar</a>
                                                @endif
                                            @endcan
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
                {{-- <div class="col-1 col-lg-2">
                </div> --}}
        </div>
    </div>

    <div id="modal-edit-content"></div>

@endsection


@push('js')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            $('.cambiar-presente').click(function() {
                var id = $(this).data('id');
                var parteId = $(this).data('parte');
                var button = $(this);

                $.ajax({
                    url: '{{ route("cambiar-presente-cursante", "") }}/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        parteId: parteId
                    },
                    success: function(response) {
                        if (response.success) {
                            button.removeClass('badge-danger')
                                  .addClass('badge-success')
                                  .text('Presente')
                                  .css('cursor', 'default')
                                  .off('click');
                        } else {
                            alert('Error al actualizar el estado.');
                        }
                    },
                    error: function() {
                        alert('Error al realizar la solicitud.');
                    }
                });
            });
            $('#elevar').click(function(){
                event.preventDefault();
                const form = document.getElementById('updateEstadoForm');
                $('button[type="submit"]').html('Elevando...');
                $('button[type="submit"]').attr('disabled', true);
                Swal.fire({
                    title: '¿Elevar Parte de Novedades?',
                    text: 'Esta acción no se puede deshacer. ¿Desea continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, elevar',
                    cancelButtonText: 'No, cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }else{
                        $('button[type="submit"]').html('Elevar Parte');
                        $('button[type="submit"]').attr('disabled', false);}
                });
            });

        });


    </script>
    <script>
        var $j = jQuery.noConflict();
        $j(document).ready(function() {
        $j('.tablaIndex').DataTable({
            "paging": false, // Deshabilitar el paginado
            "searching": false, // Deshabilitar la búsqueda
            "ordering": false, // Deshabilitar el ordenamiento
            "info": false, // Deshabilitar la información
            "order": [[0, 'asc']],


        });
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('updateEstadoForm');
            const button = document.getElementById('elevar');
            console.log("hola");
console.log(button);
            button.addEventListener('click', function(event) {
                event.preventDefault();
                $('button[type="submit"]').html('Elevando...');
                $('button[type="submit"]').attr('disabled', true);
                Swal.fire({
                    title: '¿Elevar Parte de Novedades?',
                    text: 'Esta acción no se puede deshacer. ¿Desea continuar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, elevar',
                    cancelButtonText: 'No, cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }else{
                        $('button[type="submit"]').html('Elevar Parte');
                        $('button[type="submit"]').attr('disabled', false);}
                });
            });
        });
    });
        $j(document).on('click', '.showModalNew', function () {
            var url = $(this).data('attr');
            $.get(url, function (data) {
                $('#modal-edit-content').html(data);
                $('#showModalNew').modal('show');//este
            });
        });
 </script>
@endpush




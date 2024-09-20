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

  /* CSS */
.custom-checkbox {
    -webkit-appearance: none; /* Remove default checkbox styling */
    appearance: none;
    width: 24px; /* Custom width */
    height: 24px; /* Custom height */
    border: 2px solid #007bff; /* Custom border color */
    border-radius: 4px; /* Rounded corners */
    background-color: #fff; /* White background */
    position: relative;
    cursor: pointer;
    outline: none;
}

.custom-checkbox:checked {
    background-color: #007bff; /* Custom background color when checked */
    border-color: #007bff; /* Custom border color when checked */
}

.custom-checkbox:checked::after {
    content: ''; /* Add checkmark */
    position: absolute;
    left: 4px; /* Adjust to position the checkmark horizontally */
    top: 50%; /* Vertically center the checkmark */
    transform: translateY(-50%) rotate(-45deg); /* Center vertically and rotate */
    width: 12px; /* Width of the checkmark */
    height: 12px; /* Height of the checkmark */
    border: solid white;
    border-width: 0 0 2px 2px; /* Checkmark border thickness */
}


</style>

@endpush
@section('content_header')
    <h1>Confeccionar Parte de Novedades Turno Tarde<strong>{{-- {{ $departamento->descripcion }} --}}</strong></h1>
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
                <div class="col-1 col-lg-2">
                </div>
                <div class="col-8 col-lg-8">
                    {{-- <div class="card-group">
                        <div class="card">
                            <div class="card-header">
                                Oficiales
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $data->filter(function ($item) {
                                    return $item->escalafon == 1 ;
                                })->count();}}</li>
                                <li class="list-group-item">Presentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 1 && $item->presente == 1;
                                })->count();}} </li>
                                <li class="list-group-item">Ausentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 1 && $item->presente == 2;
                                })->count();}}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Suboficiales
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $data->filter(function ($item) {
                                    return $item->escalafon == 2 ;
                                })->count();}}</li>
                                <li class="list-group-item">Presentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 2 && $item->presente == 1;
                                })->count();}} </li>
                                <li class="list-group-item">Ausentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 2 && $item->presente == 2;
                                })->count();}}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Soldados Voluntarios
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $data->filter(function ($item) {
                                    return $item->escalafon == 3 ;
                                })->count();}}</li>
                                <li class="list-group-item">Presentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 3 && $item->presente == 1;
                                })->count();}} </li>
                                <li class="list-group-item">Ausentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == 3 && $item->presente == 2;
                                })->count();}}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Civiles
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $data->filter(function ($item) {
                                    return $item->escalafon == null ;
                                })->count();}}</li>
                                <li class="list-group-item">Presentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == null && $item->presente == 1;
                                })->count();}} </li>
                                <li class="list-group-item">Ausentes: {{$data->filter(function ($item) {
                                    return $item->escalafon == null && $item->presente == 2;
                                })->count();}}</li>
                              </ul>
                        </div>
                      </div> --}}
                </div>
                <div class="col-1 col-lg-2">
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-1 col-lg-1">

                </div>
                <div class="col-6 col-lg-10">
                    <table class="table table-striped tablaIndex">
                        <thead class="text-sm">
                            <div class="row">
                                {{-- <div class="col-12 text-right">
                                    <a class="btn btn-info btn-sm" href="{{ route('parteNovedades.confeccionarPDFParcial', ['fecha' => $soloFecha, 'departamento' => $departamento]) }}" target="_blank"><i class="fa fa-file"></i> DESCARGAR PARTE DE NOVEDADES</a>
                                </div> --}}
                            </div>
{{--  //cambio --}}
                            <div class="text-left">
                               {{--  @can('novedades.imprimir')
                                <a class="btn btn-dark" href="{{ route('parte-novedades.index', ['fecha'=>$soloFecha]) }}" > <i class="fa fa-arrow-left"> </i> Volver</a>
                                @endcan --}}
                            </div>
                            <label class="table-caption">Estado: @if($parte->estado == 1) Sin Confeccionar @else Elevado @endif </label>
                            <div class="text-right">
                                <h5>Parte del día: {{ \Carbon\Carbon::parse($soloFecha)->format('d-m-Y') }}</h5>
                                @can('novedades.cargar')
                                    @if($parte->estado == 1)
                                    <form id="updateEstadoForm" action="{{ route('parte-novedades.update-estado-tarde', $parte->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" id="elevar" class="btn btn-primary me-2 ms-2">Elevar Parte</button>
                                    </form>
                                    @endif
                                @endcan
                            </div>
                            <tr class="text-right">
                                <th class="">{{ __('Nro') }}</th>
                                <th class="">{{ __('Grado') }}</th>
                                <th style="display: none">{{ __('Escalafon') }}</th>
                                <th class="">{{ __('Nombre y Apellido') }}</th>
                                <th class="text-center">{{ __('Departamento') }}</th>
                                <th class="text-center">{{ __('Estado') }}</th>
                                <th class="text-center">{{ __('Novedad') }}</th>
                                <th class="">Certificado</th>
                                <th class=""></th>
                               
                            </tr>
                        </thead>
                            <tbody class="text-sm">
                                @foreach ($data->detalle as $datos)
                               
                                <tr id="fila-{{ $datos->id }}" class="small-row">                                   
                                    <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>{{ $loop->iteration }}</td>
                                    <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>{{$datos->persona->grado ? $datos->persona->grado->abreviatura : '' }} </td>
                                    <td style="display:none">{{$datos->escalafon}}</td>
                                    <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif class="text-left">{{$datos->persona->nombre}} {{$datos->persona->apellido}}</td>
                                    <td> {{$datos->departamento->descripcion}}</td>

                                    @if ($datos->presente == 1)
                                        <td class="text-center" @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif><span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-success p-2">Presente</span></td>
                                    @else
                                        <td class="text-center" @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>
                                            @if($parte->estado == 1)
                                                <button type="button" style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-danger btn btn-link p-2 m-0 align-baseline cambiar-presente" data-id="{{ $datos->id }}">Ausente</button>
                                            @else
                                                <span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-danger p-2">Ausente</span>
                                            @endif
                                        </td>
                                    @endif                                 
                                   
                                    <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif class="text-center">
                                        {{$datos->novedad}}
                                    </td>
                                    <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>
                                        @php
                                        $extensions = ['jpg', 'png', 'pdf', 'jpeg'];
                                        $fileExists = false;
                                        foreach ($extensions as $extension) {
                                            if (file_exists(public_path('storage/certificadosTarde/' . $datos->id . '.' . $extension))) {
                                                $fileExists = true;
                                                $filePath = 'storage/certificadosTarde/' . $datos->id . '.' . $extension;                                               
                                                break;
                                            }
                                        }
                                    @endphp

                                    @if($fileExists)
                                        <div>
                                            <a href="{{ route('descargar.certificado.tarde', ['id' => $datos->id]) }}" title="Descargar Certificado">
                                                <img height="30px" src="{{ asset('imagenes/boton_descarga.png') }}" alt="Descargar Certificado"/>
                                            </a>
                                        </div>
                                    @endif
                                    </td>
                                    <td class="text-left"  @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>
                                        @can('novedades.ver')
                                              @if($parte->estado == 1)
                                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('parteNovedades.showTarde',['id' => $datos->parte_id, 'persona_id' => $datos->persona_id]) }}">Editar</a>
                                            @endif
                                           
                                        @endcan
                                    </td>
                                    
                                </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
                <div class="col-1 col-lg-1">
                </div>
        </div>
        <input type="hidden" id="parteId" value="{{ $parteId }}">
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
                var button = $(this);
                $.ajax({
                    url: '{{ route("cambiar-presente-tarde", "") }}/' + id,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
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
        });       
        
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('updateEstadoForm');
            const button = document.getElementById('elevar');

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




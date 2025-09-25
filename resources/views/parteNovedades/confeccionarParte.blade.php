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
    <h1>Confeccionar Parte de Novedades <strong>{{ $departamento->descripcion }}</strong></h1>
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
            <div class="row mx-2">
                <div class="col-12 col-md-2 mb-2">
                    <div class="text-left">
                        @can('novedades.imprimir')
                        <a class="btn btn-dark" href="{{ route('parte-novedades.index', ['fecha'=>$soloFecha]) }}" > <i class="fa fa-arrow-left"> </i> Volver</a>
                        @endcan
                    </div>
                </div>
                <div class="col-12 col-md-8 d-none d-md-block">
                    <div class="card-group">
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
                      </div>
                </div>
            </div>
        </div>

        <div class="card-body px-0">
            <div class="row mx-2">
                <div class="col-12">
                    <div class="row mb-3">
                        <div class="col-12 col-md-4">
                            {!! Form::open(['route' => 'parte-novedades.confeccionarParte', 'method' => 'GET', 'id' => 'fecha-form']) !!}
                            <div class="d-flex align-items-center">
                                {!! Form::hidden('id', $parte->id) !!}
                                {!! Form::hidden('departamento_id', $departamento->id) !!}
                                <div class="me-2">
                                    {!! Form::label('fecha', 'Cambiar fecha:', ['class' => 'mb-0']) !!}
                                    {!! Form::date('fecha', $soloFecha ?? \Carbon\Carbon::now(), [
                                        'class' => 'form-control form-control-sm',
                                        'required' => 'required',
                                        'max' => \Carbon\Carbon::now()->format('Y-m-d'),
                                        'onchange' => 'this.form.submit()'
                                    ]) !!}
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                        <div class="col-12 col-md-4 d-flex align-items-center">
{{--                             <h5 class="mb-0">Parte del día: {{ \Carbon\Carbon::parse($soloFecha)->format('d-m-Y') }}</h5>
 --}}                        </div>
                        <div class="col-12 col-md-4">
                            <div class="d-flex flex-column flex-md-row gap-2">
                                <a class="btn btn-info btn-sm m-2" href="{{ route('parteNovedades.confeccionarPDFParcial', ['fecha' => $soloFecha, 'departamento' => $departamento]) }}" target="_blank">
                                    <i class="fa fa-file"></i> DESCARGAR PARTE
                                </a>
                                <a class="btn btn-info btn-sm m-2" href="{{ route('parteNovedades.confeccionarPDF.tarde', ['fecha' => $soloFecha, 'departamento' => $departamento]) }}" target="_blank">
                                    <i class="fa fa-file"></i> PARTE TURNO TARDE
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">

                            <div class="d-flex align-items-center justify-content-between">
                                @if($parte->estado == 1)
                                    <h5 class="mb-0"><span class="badge bg-warning">Estado: Sin Confeccionar</span></h5>
                                @else
                                    <h5 class="mb-0"><span class="badge bg-success">Estado: Confeccionado</span></h5>
                                @endif

                                @if($parte->estado == 1)
                                    @can('novedades.cargar')
                                    <form id="updateEstadoForm" action="{{ route('parte-novedades.update-estado', $parte->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" id="elevar" class="btn btn-primary btn-sm">Elevar Parte</button>
                                    </form>

                                    @endcan
                                @endif
                            </div>
                        </div>
                        <div class="col-12 m-1" >
                            <h5 class="mb-0">Parte del día: {{ \Carbon\Carbon::parse($soloFecha)->format('d-m-Y') }}</h5>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead class="text-sm">
                                <tr class="text-right">
                                    <th class="text-center">{{ __('Nro') }}</th>
                                    <th class="text-center">{{ __('Grado') }}</th>
                                    <th style="display: none">{{ __('Escalafon') }}</th>
                                    <th class="text-left">{{ __('Nombre y Apellido') }}</th>
                                    <th class="text-center">{{ __('Estado') }}</th>
                                    <th class="text-center">{{ __('Novedad') }}</th>
                                    <th class="text-center">Certificado</th>
                                    <th class="text-center"></th>
                                    <th class="text-center">Turno Tarde</th>
                                </tr>
                            </thead>
                                <tbody class="text-sm">
                                    @foreach ($data as $datos)
                                    <tr id="fila-{{ $datos->id }}" class="small-row">
                                        <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>{{ $loop->iteration }}</td>
                                        <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>{{$datos->persona->grado ? $datos->persona->grado->abreviatura : '' }} </td>
                                        <td style="display:none">{{$datos->escalafon}}
                                        <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif class="text-left">{{$datos->persona->nombre}} {{$datos->persona->apellido}}</td>

                                        @if ($datos->presente == 1)
                                            <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif><span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-success p-2">Presente</span></td>
                                        @else
                                            <td @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>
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
                                        <td>
                                            @php
                                            $extensions = ['jpg', 'png', 'pdf', 'jpeg'];
                                            $fileExists = false;
                                            $filePath = '';
                                            $isTardeFile = false;
                                            $tardeDetalle = null;

                                            // Buscar primero en certificados/ con el ID actual
                                            foreach ($extensions as $extension) {
                                                $path = 'certificados/' .  $datos->id . '.' . $extension;
                                                if (Storage::disk('public')->exists($path)) {
                                                    $fileExists = true;
                                                    $filePath = $path;
                                                    $isTardeFile = false;
                                                    break;
                                                }
                                            }

                                            // Si no se encuentra en certificados/, buscar en certificadosTarde/
                                            // usando el ID del registro correspondiente en ParteNovedadesTardeDetalle
                                            if (!$fileExists) {
                                                $tardeDetalle = \App\Models\ParteNovedadesTardeDetalle::where('persona_id', $datos->persona_id)
                                                    ->whereDate('fecha', $datos->fecha)
                                                    ->first();

                                                if ($tardeDetalle) {
                                                    foreach ($extensions as $extension) {
                                                        $path = 'certificadosTarde/' .  $tardeDetalle->id . '.' . $extension;
                                                        if (Storage::disk('public')->exists($path)) {
                                                            $fileExists = true;
                                                            $filePath = $path;
                                                            $isTardeFile = true;
                                                            break;
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp

                                        @if($fileExists)
                                            <div>
                                                @if($isTardeFile && $tardeDetalle)
                                                    <a href="{{ route('descargar.certificado.tarde', ['id' => $tardeDetalle->id]) }}" title="Descargar Certificado">
                                                        <img height="30px" src="{{ asset('imagenes/boton_descarga.png') }}" alt="Descargar Certificado"/>
                                                    </a>
                                                @else
                                                    <a href="{{ route('descargar.certificado', ['id' => $datos->id]) }}" title="Descargar Certificado">
                                                        <img height="30px" src="{{ asset('imagenes/boton_descarga.png') }}" alt="Descargar Certificado"/>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                        </td>
                                        <td class="text-left"  @if ($datos->turno_tarde == 1) style="opacity: 0.5; pointer-events: none;" @endif>
                                            @can('novedades.ver')
                                                  @if($parte->estado == 1)
                                                    <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('parteNovedades.show',['id' => $parteId, 'persona_id' => $datos->persona_id]) }}">Editar</a>
                                                @endif
                                               {{--  @if($parte->estado == 1)
                                                    <button type="button" style="font-size: 8em; color: #eeeeee;" class="badge badge-secondary btn btn-link p-2 m-0 align-baseline cambiar-tarde" data-id="{{ $datos->id }}">Turno Tarde</button>
                                                @endif --}}

                                            @endcan
                                        </td>
                                        <td class="text-center">
                                            @if($parte->estado == 1)
                                                <input type="checkbox" id="checkbox-{{ $datos->id }}" class="cambiar-tarde custom-checkbox" data-id="{{ $datos->id }}"
                                                    @if ($datos->turno_tarde == 1) checked @endif>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <input type="hidden" id="parteId" value="{{ $parteId }}">
        </div>
        @include('layouts.modalCreate', ['titulo' => 'Nuevo Grado', 'vista' => 'parteNovedades.show'])
        <div id="modal-edit-content"></div>
    </div>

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
                    url: '{{ route("cambiar-presente", "") }}/' + id,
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

        $(document).ready(function() {
            $('.cambiar-tarde').click(function() {
                var id = $(this).data('id');
                var checkbox = $(this);
                var row = $('#fila-' + id);
                var tarde = checkbox.is(':checked');
                var parteId = $('#parteId').val();

                console.log(parteId);
                console.log(checkbox.is(':checked'));
                var url = '{{ route("cambiar-tarde", ["parteId" => ":parteId", "id" => ":id", "tarde" => ":tarde"]) }}';
                url = url.replace(':id', id).replace(':tarde', tarde).replace(':parteId', parteId);
console.log(url);
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            if (checkbox.is(':checked')) {
                                // Desactivar celdas excepto el checkbox
                                row.find('td').not(':last').css('opacity', '0.5').css('pointer-events', 'none');
                                checkbox.closest('td').css('opacity', '1').css('pointer-events', 'auto');
                                checkbox.removeClass('badge-secondary').addClass('badge-success');

                                // Actualizar la celda con la novedad
                                row.find('td').eq(5).text('Turno Tarde'); // Asumiendo que la celda de novedad es la sexta (índice 5)
                            } else {
                                // Reactivar todas las celdas
                                row.find('td').css('opacity', '1').css('pointer-events', 'auto');

                                // Limpiar la celda de novedad
                                row.find('td').eq(5).text(''); // Asumiendo que la celda de novedad es la sexta (índice 5)
                            }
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




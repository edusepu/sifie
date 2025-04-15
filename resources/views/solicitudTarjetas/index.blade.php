@extends('adminlte::page')

@section('title', 'Solicitudes de Tarjeta de Ingreso a la FIE')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
    <h1>Solicitudes de Tarjeta de Ingreso a la FIE</h1>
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
                <div class="col-8 col-lg-8">
                    <h4>{{ __('Listado de Solicitudes') }}</h4>
                </div>
                @can('tarjetas.abm')
                <div class="col-4 col-lg-4 text-right">
                    <a class="btn btn-primary me-2 ms-2" href="{{ route('solicitudTarjeta.create') }}">{{ __('Nueva Solicitud') }}</a>
                </div>
                @endcan
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped tablaIndex">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Nro') }}</th>
                        <th class="p-3">{{ __('Tipo') }}</th>
                        <th class="p-3">{{ __('Escalafón') }}</th>
                        <th class="p-3">{{ __('Nombre y Apellido') }}</th>
                        <th class="p-3">{{ __('DNI') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th class="p-3">{{ __('Nro Tarjeta') }}</th>
                        <th class="p-3">{{ __('Observaciones') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($datos as $data)
                    <tr>
                            <td class="">{{ $data->id }}</td>
                            <td>{{ $data->tipoPersona->descripcion }}</td>
                            <td>
                                @if($data->grado)
                                    {{$data->grado->escalafon}}
                                @endif
                                {{-- @if($data->grado->escalafon)
                                    @if($data->grado->escalafon==1)
                                        Oficial
                                    @elseif($data->grado->escalafon==2)
                                        Suboficial
                                    @elseif($data->grado->escalafon==3)
                                        Soldado Voluntario
                                    @endif

                                @endif --}}
                            </td>
                            {{-- <td>{{ $data->grado ? $data->grado->descripcion : '' }}</td> --}}
                            <td>{{ $data->grado ? $data->grado->abreviatura : '' }} {{ $data->nombre }}  {{ $data->apellido }}</td>
                            <td>{{ $data->dni }}</td>
                            <td>
                                <span style="font-size: 0.8rem; color: #eeeeee;   background-color: {{$data->estado->color}};" class="badge">{{$data->estado->descripcion}}</span>
                                @php
                                    $extensions = ['pdf', 'jpg', 'jpeg', 'png'];
                                    $fileExists = false;
                                    $filePath = '';
                                    foreach ($extensions as $ext) {
                                        $path = 'recibos/' . $data->dni . '.' . $ext;
                                        if (Storage::disk('public')->exists($path)) {
                                            $fileExists = true;
                                            $filePath = $path;
                                            break;
                                        }
                                    }
                                @endphp

                                @if($fileExists)
                                    <span style="font-size: 0.8rem; color: #eeeeee;   background-color: #17A2B8;" class="badge">REPOSICIÓN</span>
                                @endif
                            </td>
                            <td>{{ $data->nro_tarjeta }}</td>
                            <td>{{ $data->observaciones }}</td>
                            <td class="text-right">
                                @can('tarjetas.ver')
                                    <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('solicitudTarjeta.show',$data->id) }}">Ver</a>
                                    <a class="btn btn-warning btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('solicitudTarjeta.showHistorial',$data->id) }}">Historial</a>

                                    @endcan
                                @can('tarjetas.abm')
                                    @if ($data->estado_id==1)
                                    <a class="btn btn-success btn-sm" href="{{ route('solicitudTarjeta.edit',$data->id) }}">{{ __('Editar') }}</a>
                                    <form method="POST" action="{{ route('solicitudTarjeta.destroy', $data->id) }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-white">Eliminar</button>
                                    </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @include('layouts.modalCreate', ['titulo' => 'Nuevo Grado', 'vista' => 'solicitudTarjetas.show'])
    <div id="modal-edit-content"></div>

@endsection


@push('js')
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>

    <script>
        var $j = jQuery.noConflict();
        $j(document).ready(function() {
        $j('.tablaIndex').DataTable({
            "order": [[0, 'desc']]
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




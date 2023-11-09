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
                <div class="col-4 col-lg-4 text-right">
                    <a class="btn btn-primary me-2 ms-2" href="{{ route('solicitudTarjeta.create') }}">{{ __('Nueva Solicitud') }}</a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped tablaIndex">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Nro') }}</th>
                        <th class="p-3">{{ __('Nombre y Apellido') }}</th>
                        <th class="p-3">{{ __('DNI') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @dump($datos)
                    @foreach ($datos as $data)
                    <tr>
                            <td class="px-3">{{ $data->id }}</td>
                            <td>{{ $data->grado ? $data->grado->abreviatura : '' }} {{ $data->nombre }}  {{ $data->apellido }}</td>
                                <td before={{ __('DNI') . ':' }}>
                                    {{ $data->dni }}</td>
                                <td>
                                @if($data->activo==0)
                                    <span class="badge-success">{{$data->estado->descripcion}}</span>
                                @else
                                    <span class="badge badge-success">Activo</span>
                                @endif
                                </td>
                            <td class="text-right">
                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('grados.edit',$data->id) }}">Editar</a>
                                <form method="POST" action="{{ route('grados.destroy', $data->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    @if (!$data->activo)
                                        <button type="submit" class="btn btn-success btn-sm">Activar</button>
                                    @else
                                        <button type="submit" class="btn btn-danger btn-sm text-white">Eliminar</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @include('layouts.modalCreate', ['titulo' => 'Nuevo Grado', 'vista' => 'admin.grados.create'])
    <div id="modal-edit-content"></div>


@endsection


@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>

    <script>
        var $j = jQuery.noConflict();
        $j(document).ready(function() {
            $j('.tablaIndex').DataTable();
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




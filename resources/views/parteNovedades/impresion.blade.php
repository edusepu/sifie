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
                    <h4>{{ __('Impresión de Tarjetas') }}</h4>                </div>

            </div>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('tarjeta.imprimir') }}" target="_blank" >
                @csrf
                <button type="submit" class="btn btn-primary">Imprimir Seleccionados</button>
                <table class="table table-striped tablaIndex">
                    <thead class="text-sm">
                        <tr>
                            <th class="p-3">{{ __('Nro') }}</th>
                            <th class="p-3">{{ __('Tipo') }}</th>
                            <th class="p-3">{{ __('Nombre y Apellido') }}</th>
                            <th class="p-3">{{ __('DNI') }}</th>
                            <th class="p-3">{{ __('Estado') }}</th>
                            <th>Seleccionar</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($datos as $data)
                        <tr>
                                <td class="">{{ $data->id }}</td>
                                <td>{{ $data->tipoPersona->descripcion }}</td>
                                <td>{{ $data->grado ? $data->grado->abreviatura : '' }} {{ $data->nombre }}  {{ $data->apellido }}</td>
                                    <td>{{ $data->dni }}</td>
                                    <td>
                                        <span style="font-size: 0.8rem; color: #eeeeee;   background-color: {{$data->estado->color}};" class="badge">{{$data->estado->descripcion}}</span>
                                    </td>
                                <td class="text-center">
                                    @can('tarjetas.abm')
                                    <input type="checkbox" name="seleccionados[]" value="{{ $data->id }}">
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </form>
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




@extends('adminlte::page')

@section('title', 'Parte de Novedades')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
 <style>
    .list-group-item {
        padding: .25rem 0.25rem;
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
            <div class="row">
                <div class="col-8 col-lg-8">
                    <div class="card-group">
                        <div class="card">
                            <div class="card-header">
                                Oficiales
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $totalesPorTipo->total_of_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes: </li>
                                <li class="list-group-item">Ausentes: </li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Suboficiales
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $totalesPorTipo->total_subof_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes: </li>
                                <li class="list-group-item">Ausentes: </li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Soldados Voluntarios
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva: {{ $totalesPorTipo->total_SV_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes: </li>
                                <li class="list-group-item">Ausentes: </li>
                              </ul>
                        </div>
                      </div>
                </div>
               {{--  @can('tarjetas.abm')
                <div class="col-4 col-lg-4 text-right">
                    <a class="btn btn-primary me-2 ms-2" href="{{ route('solicitudTarjeta.create') }}">{{ __('Nueva Solicitud') }}</a>
                </div>
                @endcan --}}
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped tablaIndex">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Nro') }}</th>
                        <th class="p-3">{{ __('Grado') }}</th>
                        <th class="p-3">{{ __('Nombre y Apellido') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th class="p-3"></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($listado as $data)
                    <tr>
                            <td class="">{{ $loop->iteration }}</td>
                            <td>{{$data->grado ? $data->grado->abreviatura : '' }}</td>
                            <td>{{$data->nombre}} {{$data->apellido}}</td>
                            <td>Presente</td>
                            <td>{{ $data->estado}}</td>
                            <td class="text-right">
                                @can('tarjetas.ver')
                                    <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('solicitudTarjeta.show',$data->id) }}">Confeccionar</a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

   {{--  @include('layouts.modalCreate', ['titulo' => 'Nuevo Grado', 'vista' => 'solicitudTarjetas.show'])
    <div id="modal-edit-content"></div> --}}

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




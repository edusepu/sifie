@extends('adminlte::page')

@section('title', 'Administración Estados de Tarjeta')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endpush
@section('content_header')
    <h1>Administración de Estados</h1>
@stop

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <div class="row">
                <div class="col-8 col-lg-8">
                    <h4>{{ __('Estados de Tarjeta') }}</h4>
                </div>
                <div class="col-4 col-lg-4 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createModal">
                        Nuevo
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped tablaIndex">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Id') }}</th>
                        <th class="p-3">{{ __('Nombre') }}</th>
                        <th class="p-3">{{ __('Color') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($estados as $data)
                    <tr class="{{ $data->activo == 0 ? 'table-danger' : '' }}">
                            <td class="px-3">{{ $data->id }}</td>
                            <td before={{ __('Nombre') . ':' }}>
                                {{ $data->descripcion }}</td>
                                <td>
                                    <div class="d-flex justify-content-center">
                                        <div class="rounded" style="background-color: {{ $data->color }}; width: 100%; height: 20px;"></div>
                                    </div>
                                </td>
                                <td>
                                    @if($data->activo==0)
                                        <span class="badge badge-danger">Eliminado</span>
                                    @else
                                        <span class="badge badge-success">Activo</span>
                                    @endif
                                </td>
                            <td class="text-right">
                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('tarjetasEstados.edit',$data->id) }}">Editar</a>
                                <form method="POST" action="{{ route('tarjetasEstados.destroy', $data->id) }}" style="display:inline">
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
    @include('layouts.modalCreate', ['titulo' => 'Nuevo Estado', 'vista' => 'admin.tarjetasEstados.create'])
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




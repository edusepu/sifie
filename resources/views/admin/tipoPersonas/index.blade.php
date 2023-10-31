@extends('adminlte::page')

@section('title', 'Administración Tipos de Personas')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endpush
@section('content_header')
    <h1>Administración de Tipos de Personas</h1>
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
                    <h4>{{ __('Tipos de Personas') }}</h4>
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
                        <th class="p-3">{{ __('Dependencia') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($tipo as $data)
                    <tr class="{{ $data->activo == 0 ? 'table-danger' : '' }}">
                            <td class="px-3">{{ $data->id }}</td>
                            <td before={{ __('Nombre') . ':' }}>
                                {{ $data->descripcion }}</td>
                                <td before={{ __('Dependencia') . ':' }}>
                                    {{ $data->dependencia_id == 1 ? 'SECRETARÍA ACADÉMICA' : ($data->dependencia_id == 2 ? 'PERSONAL DOCENTE' : ($data->dependencia_id == 3 ? 'PERSONAL MILITAR' : 'Dependencia Desconocida')) }}
                                <td>
                                @if($data->activo==0)
                                    <span class="badge badge-danger">Eliminado</span>
                                @else
                                    <span class="badge badge-success">Activo</span>
                                @endif
                                </td>
                            <td class="text-right">
                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('tipoPersonas.edit',$data->id) }}">Editar</a>
                                <form method="POST" action="{{ route('tipoPersonas.destroy', $data->id) }}" style="display:inline">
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
    @include('layouts.modalCreate', ['titulo' => 'Nuevo Tipo', 'vista' => 'admin.tipoPersonas.create'])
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




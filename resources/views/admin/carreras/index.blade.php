@extends('adminlte::page')

@section('title', 'Administración Grados')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css">
@endpush
@section('content_header')
    <h1>Administración de Carreras</h1>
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
                    <h4>{{ __('Estados de Carreras') }}</h4>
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
                        <th class="p-3">{{ __('Titulo') }}</th>
                        <th class="p-3">{{ __('Codigo') }}</th>
                        <th class="p-3">{{ __('Tipo') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($data as $item)
                    <tr class="{{ $item->activo == 1 ? 'table-danger' : '' }}">
                            <td class="px-3">{{ $item->id }}</td>
                            <td>{{ $item->titulo }}</td>
                            <td>{{ $item->codigo }}</td>
                            <td>{{ $item->tipo_carrera == 1 ? 'Pregrado' : ($item->tipo_carrera == 2 ? 'Grado' : 'Posgrado') }}</td>
                            <td>@if($item->estado==1)
                                    <span class="badge badge-danger">Inactivo</span>
                                @else
                                    <span class="badge badge-success">Activo</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('carreras.edit',$item->id) }}">Editar</a>
                                <form method="POST" action="{{ route('carreras.destroy', $item->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    @if (!$item->estado)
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
    @include('layouts.modalCreate', ['titulo' => 'Nueva Carrera', 'vista' => 'admin.carreras.create'])
    <div id="modal-edit-content"></div>


@endsection


@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
    <script>
        var $j = jQuery.noConflict();
                $j('.tablaIndex').DataTable({
                "rowGroup": {
                dataSrc: 3 // Índice de la columna por la que se agruparán las filas
            }
        });
     /*    $j(document).ready(function() {
            $j('.tablaIndex').DataTable();
        }); */
        $j(document).on('click', '.showModalNew', function () {
            var url = $(this).data('attr');
            $.get(url, function (data) {
                $('#modal-edit-content').html(data);
                $('#showModalNew').modal('show');//este
            });
        });
 </script>
@endpush




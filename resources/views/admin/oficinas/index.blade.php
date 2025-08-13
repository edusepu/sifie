@extends('adminlte::page')

@section('title', 'Administración Oficinas')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endpush
@section('content_header')
    <h1>Administración de Oficinas</h1>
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
                    <h4>{{ __('Estados de Oficinas') }}</h4>
                </div>
                <div class="col-4 col-lg-4 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createModal">
                        Nueva Oficina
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
                        <th class="p-3">{{ __('Descripción') }}</th>
                        <th class="p-3">{{ __('Interno') }}</th>
                        <th class="p-3">{{ __('Email') }}</th>
                        <th class="p-3">{{ __('Departamento') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($oficinas as $data)
                    <tr class="{{ $data->activo == 0 ? 'table-danger' : '' }}">
                        <td class="px-3">{{ $data->id }}</td>
                        <td>{{ $data->nombre }}</td>
                        <td>{{ $data->descripcion_corta ?? 'Sin descripción' }}</td>
                        <td>{{ $data->interno ?? 'Sin interno' }}</td>
                        <td>{{ $data->email ?? 'Sin email' }}</td>
                        <td>{{ $data->departamento ? $data->departamento->descripcion : 'Sin departamento' }}</td>
                        <td>
                            @if($data->activo==0)
                                <span class="badge badge-danger">Eliminado</span>
                            @else
                                <span class="badge badge-success">Activo</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a class="btn btn-info btn-sm showModalNew mx-2" data-toggle="modal" data-target="#showModalNew" data-attr="{{ route('oficinas.show',$data->id) }}">
                                <i class="fas fa-info-circle"></i>
                            </a>
                            <a class="btn btn-info btn-sm showModalNew" data-toggle="modal" data-target="#showModalNew" data-attr="{{ route('oficinas.edit',$data->id) }}">Editar</a>
                            <form method="POST" action="{{ route('oficinas.destroy', $data->id) }}" style="display:inline">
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
    @include('layouts.modalCreate', ['titulo' => 'Agregar Oficina', 'vista' => 'admin.oficinas.create'])

    <!-- Modal para Show/Edit -->
    <div class="modal fade" id="showModalNew" tabindex="-1" role="dialog" aria-labelledby="showModalNewLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="showModalNewLabel">Oficina</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-edit-content">
                    <!-- El contenido se carga aquí dinámicamente -->
                </div>

            </div>
        </div>
    </div>


@endsection


@push('js')
    <script src="{{ asset('js/datatables.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.tablaIndex').DataTable();
        });

                $(document).on('click', '.showModalNew', function () {
            var url = $(this).data('attr');
            var isEdit = url.includes('/edit');
            var isShow = url.includes('/show');

            // Actualizar el título del modal según la acción
            if (isEdit) {
                $('#showModalNewLabel').text('Editar Oficina');
            } else if (isShow) {
                $('#showModalNewLabel').text('Información de Oficina');
            }

            $.get(url, function (data) {
                $('#modal-edit-content').html(data);
                $('#showModalNew').modal('show');
            }).fail(function(xhr, status, error) {
                console.error('Error al cargar el modal:', error);
            });
        });

        // Limpiar el modal cuando se cierre
        $('#showModalNew').on('hidden.bs.modal', function () {
            $('#modal-edit-content').html('');
        });
    </script>
@endpush

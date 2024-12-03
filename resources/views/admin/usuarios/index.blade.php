@extends('adminlte::page')

@section('title', 'Administración de Usuarios')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css">
@endpush
@section('content_header')
    <h3>Administración de Usuarios</h3>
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

                </div>
                <div class="col-4 col-lg-4 text-right">

                </div>
            </div>
        </div>

        <div class="card-body">
            <table class="table table-striped tablaIndex">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Id') }}</th>
                        <th class="p-3">{{ __('Usuario') }}</th>
                        <th class="p-3">{{ __('Nombre') }}</th>
                        <th class="p-3">{{ __('Email') }}</th>
                        <th class="p-3">{{ __('Roles') }}</th>
                        <th class="p-3">{{ __('Último Login') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($usuarios as $data)
                    <tr>
                            <td class="px-3">{{ $data->id }}</td>
                            <td before={{ __('Usuario') . ':' }}>
                                {{ $data->username }}</td>
                                 <td before={{ __('Nombre') . ':' }}>
                                {{ $data->name }}</td>
                                <td before="{{ __('Email') . ':' }}">
                                    {{ $data->mail }}</td>

                                    <td before="{{ __('Roles') . ':' }}">
                                        @foreach ($data->roles as $item)
                                            <span class="badge badge-success">{{ $item->name }}</span>
                                        @endforeach
                                    </td>
                                    <td before="{{ __('Último Login') . ':' }}">
                                      {{ $data->last_login_at ? (\Carbon\Carbon::parse($data->last_login_at)->format('d-m-Y (H:i:s \H\s.)')) : '' }}</td>

                            <td class="text-right">
                                <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('usuarios.edit',$data->id) }}">Asignar Rol</a>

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
    <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>
    <script>
        var $j = jQuery.noConflict();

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




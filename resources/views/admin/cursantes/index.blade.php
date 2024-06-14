@extends('adminlte::page')

@section('title', 'Administración Cursantes')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/selectize@0.12.6/dist/css/selectize.default.css"> --}}
 <link
 rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/css/selectize.default.min.css"
 integrity="sha512-pTaEn+6gF1IeWv3W1+7X7eM60TFu/agjgoHmYhAfLEU8Phuf6JKiiE8YmsNC0aCgQv4192s4Vai8YZ6VNM6vyQ=="
 crossorigin="anonymous"
 referrerpolicy="no-referrer"
/>
@endpush
@section('content_header')
    <h1>Administración de Cursantes</h1>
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
                    <h4>{{ __('Estados de Cursantes') }}</h4>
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
                        <th class="p-3">{{ __('Cursante') }}</th>
                        <th class="p-3">{{ __('Carrera') }}</th>
                        <th class="p-3">{{ __('Año') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th class="p-3">{{ __('Activo') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($datos as $data)

                    <tr class="{{ $data->activo == 0 ? 'table-danger' : '' }}">
                        <td class="px-3">{{ $data->id }}
                        </td>
                        <td>
                            {{ $data->persona->full_name }}
                            <a class="btn btn-info btn-sm showModalNew mx-2" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('personas.show',$data->persona->id) }}">
                                <i class="fas fa-info-circle"></i>
                            </a>
                        </td>
                        </td>
                        <td>{{ $data->carrera->titulo }}</td>
                        <td>{{ $data->anio }}</td>
                        <td>{{ $data->Estado }}</td>
                        <td>
                            @if($data->activo==0)
                                <span class="badge badge-danger">Eliminado</span>
                            @else
                                <span class="badge badge-success">Activo</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a class="btn btn-info btn-sm showModalNew" data-bs-toggle="modal" data-bs-target="#showModalNew" data-attr="{{ route('cursantes.edit',$data->id) }}">Editar</a>
                            <form method="POST" action="{{ route('cursantes.destroy', $data->id) }}" style="display:inline">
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
    @include('layouts.modalCreate', ['titulo' => 'Agregar Cursante', 'vista' => 'admin.cursantes.create'])
    <div id="modal-edit-content"></div>


@endsection


@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script
    src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.15.2/js/selectize.min.js"
    integrity="sha512-IOebNkvA/HZjMM7MxL0NYeLYEalloZ8ckak+NDtOViP7oiYzG5vn6WVXyrJDiJPhl4yRdmNAG49iuLmhkUdVsQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  ></script>

    <script>
       /*  $(document).ready(function() {
            $('.personas-select').selectize({
                create: false,
                sortField: 'text',

            });
            $('#carreras-select').selectize({
                create: false,
                sortField: 'text',

            });
            $('#anio').selectize({
                create: false,
                sortField: 'text',

            });
        }); */
        var $j = jQuery.noConflict();
        $j(document).ready(function() {
            console.log('Número de elementos selectize:', $j('.personas-select').length);

            $j('.tablaIndex').DataTable();
            $j('.personas-select').selectize({
                create: false,
                sortField: 'text',

            });
            $j('.carreras-select').selectize({
                create: false,
                sortField: 'text',

            });
            $j('.anio').selectize({
                create: false,
                sortField: 'text',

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




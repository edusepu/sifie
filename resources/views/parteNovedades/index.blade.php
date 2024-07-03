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
    <h1>Parte de Novedades</h1>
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
                                <li class="list-group-item">Presentes: {{ $totalesPorTipo->total_of_Presente ?? 0}}</li>
                                <li class="list-group-item">Ausentes: {{ $totalesPorTipo->total_of_Ausente ?? 0}}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Suboficiales
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva:  {{ $totalesPorTipo->total_subof_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes:  {{ $totalesPorTipo->total_subof_Presente ?? 0 }}</li>
                                <li class="list-group-item">Ausentes:  {{ $totalesPorTipo->total_subof_Ausente ?? 0 }}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Soldados Voluntarios
                              </div>
                              <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva: {{ $totalesPorTipo->total_SV_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes: {{ $totalesPorTipo->total_SV_Presente ?? 0 }} </li>
                                <li class="list-group-item">Ausentes: {{ $totalesPorTipo->total_SV_Ausente ?? 0 }}</li>
                              </ul>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                Civiles
                              </div>
                             <ul class="list-group list-group-flush">
                                <li class="list-group-item">Fuerza Efectiva: {{ $totalesPorTipo->total_civiles_FE ?? 0 }}</li>
                                <li class="list-group-item">Presentes: {{ $totalesPorTipo->total_Civiles_Presente ?? 0 }}</li>
                                <li class="list-group-item">Ausentes: {{ $totalesPorTipo->total_civiles_Ausente ?? 0 }}</li>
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
        <div class="text-right pt-2 pr-5">
            @if($listo==0)
                <a class="btn btn-primary btn-sm" href="{{ route('parteNovedades.confeccionarPDF') }}" target="_blank"><i class="fa fa-file"></i> GENERAR PARTE DE NOVEDADES</a>
            @else
                <button class="btn btn-primary btn-sm" type="button" disabled> GENERAR PARTE DE NOVEDADES</button>
            @endif
        </div>
        <div class="card-body">
            <table class="table table-striped ">
                <thead class="text-sm">
                    <tr>
                        <th class="p-3">{{ __('Dependencia') }}</th>
                        <th class="p-3">{{ __('Oficiales') }}</th>
                        <th class="p-3">{{ __('Suboficiales') }}</th>
                        <th class="p-3">{{ __('Soldados Voluntarios') }}</th>
                        <th class="p-3">{{ __('Civiles') }}</th>
                        <th class="p-3">{{ __('Estado') }}</th>
                        <th>Confirmado por</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($datos as $data)
                    <tr>
                            <td class="">{{ $data->departamento->descripcion }}</td>
                            <td>Fuerza Efectiva: {{ $data->of_FE}}<br>
                                Presente: {{ $data->of_Presente}}<br>
                                Ausente: {{ $data->of_Ausente}}</td>
                            <td>Fuerza Efectiva: {{ $data->subof_FE}}<br>
                                Presente: {{ $data->subof_Presente}}<br>
                                Ausente: {{ $data->subof_Ausente}}</td>
                            <td>Fuerza Efectiva: {{ $data->SV_FE}}<br>
                                Presente: {{ $data->SV_Presente}}<br>
                                Ausente: {{ $data->SV_Ausente}}</td>
                            <td>Fuerza Efectiva: {{ $data->Civiles_FE}}<br>
                                Presente: {{ $data->Civiles_Presente}}<br>
                                Ausente: {{ $data->Civiles_Ausente}}</td>
                            <td>@if ($data->estado ==1) <span  style="font-size: 0.8rem; color: #080808;" class="badge badge-warning">Sin Confeccionar</span>
                                 @else <span  style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-success">Confirmado</span> @endif</td>
                                 <td>{{$data->responsable ? $data->responsable->persona->full_name: ''}}</td>
                            <td class="text-right">
                              {{--   @can('tarjetas.ver') --}}

                            @if ($data->estado ==1)
                                @can('novedades.confirmar')
                                <a class="btn btn-info btn-sm" href="{{ route('parte-novedades.confeccionarParte',['id' => $data->id, 'departamento_id' => $data->departamento_id, 'fecha' => $data->fecha]) }}"><i class="fa fa-edit"></i>  Confeccionar</a>
                                @endcan
                            @else
                                <a class="btn btn-dark btn-sm" href="{{ route('parte-novedades.confeccionarParte',['id' => $data->id, 'departamento_id' => $data->departamento_id, 'fecha' => $data->fecha]) }}"{{--  target="_blank" --}}><i class="fa fa-eye"></i>  Ver</a>
                            @endif
                               {{--  @endcan --}}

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




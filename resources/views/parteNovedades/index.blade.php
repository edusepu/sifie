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
            <div class="row d-none d-md-block" id="resumen">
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
            </div>
        </div>
        <div class="row">
            <div class="col-12 text-right pt-2 pr-5">
                @if($listo==0)
                    <a class="btn btn-primary btn-sm" href="{{ route('parteNovedades.confeccionarPDF', ['fecha' => $today]) }}" target="_blank"><i class="fa fa-file"></i> GENERAR PARTE DE NOVEDADES</a>
                @else
                    <button class="btn btn-primary btn-sm" type="button" disabled> GENERAR PARTE DE NOVEDADES</button>
                @endif
            </div>
            <div class="col-12 text-right pt-2 pr-5">
                @if($listoTarde==0)
                    <a class="btn btn-info btn-sm" href="{{ route('parteNovedades.confeccionarPDF.tarde', ['fecha' => $today]) }}" target="_blank"><i class="fa fa-file"></i> PARTE DE NOVEDADES TURNO TARDE</a>

                @else
                <button class="btn btn-primary btn-sm" type="button" disabled> PARTE DE NOVEDADES TURNO TARDE</button>

{{--                     <button class="btn btn-primary btn-sm" type="button" disabled>PARTE DE NOVEDADES TURNO TARDE</button>
 --}}                @endif
            </div>
        </div>
        <div class="row px-2 mx-2">
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 d-flex flex-column justify-content-end mb-2">
                {!! Form::open(['route' => 'parte-novedades.index', 'method' => 'GET', 'id' => 'fecha-form']) !!}
                    <div class="">
                        {!! Form::label('fecha', 'Seleccione una fecha:') !!}
                        {!! Form::date('fecha', $today ?? \Carbon\Carbon::now(), ['class' => 'form-control', 'required' => 'required', 'max' => \Carbon\Carbon::now()->format('Y-m-d')]) !!}
                    </div>
            </div>
            <div class="col-12 col-sm-4 col-md-3 col-lg-1 d-flex flex-column justify-content-end">
                {!! Form::button('<i class="fa fa-refresh"></i> Cambiar', ['type' => 'submit', 'class' => 'btn btn-primary btn-sm mb-1']) !!}
                {!! Form::close() !!}
            </div>
        </div>

        <div class="card-body p-0 mx-2 mt">
            <div class="table-responsive">
                <table class="table table-striped table-sm mx-2">
                    <thead class="text-sm">
                        <tr>
                            <th class="p-2">{{ __('Dependencia') }}</th>
                            <th class="d-none d-md-table-cell p-2">{{ __('Oficiales') }}</th>
                            <th class="d-none d-md-table-cell p-2">{{ __('Suboficiales') }}</th>
                            <th class="d-none d-md-table-cell p-2">{{ __('Soldados Voluntarios') }}</th>
                            <th class="d-none d-md-table-cell p-2">{{ __('Civiles') }}</th>
                            <th class="p-2">{{ __('Estado') }}</th>
                            <th class="d-none d-md-table-cell">Confirmado por</th>
                            <th class="p-2">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($datos as $data)
                        <tr>
                            <td class="">
                                {{ $data->departamento->descripcion }}
                                <div class="d-md-none">
                                    <small class="d-block mt-2">
                                        <strong>Oficiales:</strong><br>
                                        FE: {{ $data->of_FE}} | P: {{ $data->of_Presente}} | A: {{ $data->of_Ausente}}<br>
                                        <strong>Suboficiales:</strong><br>
                                        FE: {{ $data->subof_FE}} | P: {{ $data->subof_Presente}} | A: {{ $data->subof_Ausente}}<br>
                                        <strong>Soldados Voluntarios:</strong><br>
                                        FE: {{ $data->SV_FE}} | P: {{ $data->SV_Presente}} | A: {{ $data->SV_Ausente}}<br>
                                        <strong>Civiles:</strong><br>
                                        FE: {{ $data->Civiles_FE}} | P: {{ $data->Civiles_Presente}} | A: {{ $data->Civiles_Ausente}}
                                    </small>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">Fuerza Efectiva: {{ $data->of_FE}}<br>
                                Presente: {{ $data->of_Presente}}<br>
                                Ausente: {{ $data->of_Ausente}}</td>
                            <td class="d-none d-md-table-cell">Fuerza Efectiva: {{ $data->subof_FE}}<br>
                                Presente: {{ $data->subof_Presente}}<br>
                                Ausente: {{ $data->subof_Ausente}}</td>
                            <td class="d-none d-md-table-cell">Fuerza Efectiva: {{ $data->SV_FE}}<br>
                                Presente: {{ $data->SV_Presente}}<br>
                                Ausente: {{ $data->SV_Ausente}}</td>
                            <td class="d-none d-md-table-cell">Fuerza Efectiva: {{ $data->Civiles_FE}}<br>
                                Presente: {{ $data->Civiles_Presente}}<br>
                                Ausente: {{ $data->Civiles_Ausente}}</td>
                            <td>@if ($data->estado ==1)
                                <span style="font-size: 0.8rem; color: #080808;" class="badge badge-warning">Sin Confeccionar</span>
                                @else
                                <span style="font-size: 0.8rem; color: #eeeeee;" class="badge badge-success">Confirmado</span>
                                @endif
                                <div class="d-md-none">
                                    <small class="d-block mt-1">
                                        <strong>Confirmado por:</strong><br>
                                        {{$data->responsable ? $data->responsable->persona->full_name: 'N/A'}}
                                    </small>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">{{$data->responsable ? $data->responsable->persona->full_name: ''}}</td>
                            <td class="text-right">
                                @if ($data->estado ==1)
                                    @can('novedades.confirmar')
                                    <a class="btn btn-info btn-sm" href="{{ route('parte-novedades.confeccionarParte',['id' => $data->id, 'departamento_id' => $data->departamento_id, 'fecha' => $data->fecha]) }}"><i class="fa fa-edit"></i> <span class="d-none d-md-inline">Confeccionar</span></a>
                                    @endcan
                                @else
                                    <a class="btn btn-dark btn-sm" href="{{ route('parte-novedades.confeccionarParte',['id' => $data->id, 'departamento_id' => $data->departamento_id, 'fecha' => $data->fecha]) }}"><i class="fa fa-eye"></i> <span class="d-none d-md-inline">Ver</span></a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
            $j('.table').DataTable({
                "order": [[0, 'desc']],
                "responsive": true,
                "autoWidth": false,
                "scrollX": false,
                "paging": false,
                "searching": false, 
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
                }
            });
        });
        $j(document).on('click', '.showModalNew', function () {
            var url = $(this).data('attr');
            $.get(url, function (data) {
                $('#modal-edit-content').html(data);
                $('#showModalNew').modal('show');
            });
        });
        function submitFechaForm() {
            document.getElementById('fecha-form').submit();
        }
    </script>
@endpush




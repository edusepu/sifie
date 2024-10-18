<div class="modal-body">
@if (isset($data))
    <div class="card">
        <div>
            <div class="card-header" style=" color: #eeeeee;   background-color: {{$data ? $data->estado->color:''}};">
                <h5>Estado: <strong>{{$data ? $data->estado->descripcion:''}}</strong>
                </h5>
            </div>
            <div class="card-body">
                <div class="row justify-content-center align-items-center" style="text-align: center">
                    <div class="col-6">
                        <a href="{{ route('descargar.foto', ['dni' => $data->dni]) }}">
                        <img src="{{ asset('storage/fotos/'.$data->dni.'.jpg') }}" alt="Usuario" style="width: 100%;">
                        </a>
                    </div>
                    @if(file_exists(public_path('storage/firmas/firma_' . $data->dni . '.png')))
                        <div class="col-6" style="border: 1px solid black; padding: 10px;">
                            <strong>Firma</strong>
                            <img src="{{ asset('storage/firmas/firma_'.$data->dni.'.png') }}" alt="Usuario" style="width: 100%;">
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                {{$data->tipoPersona->descripcion}}
                <div>
                    <strong>Solicitante:</strong> {{ $data->grado?$data->grado->descripcion:''}} {{ $data->nombre }} {{ $data->apellido }}
                </div>
                <div>
                    <strong>DNI:</strong> {{ $data->dni }}
                </div>
                <div>
                    <strong>Email:</strong> {{ $data->email }}
                </div>
                <div>
                    <strong>Celular:</strong> {{ $data->celular }}
                </div>
                <div>
                    @if($data->nro_tarjeta)
                        <strong>Nro. Tarjeta:</strong> {{ $data->nro_tarjeta }}
                    @endif
                </div>
                <div>
                  {{--   <a href="{{ route('descargar.foto', ['dni' => $data->dni]) }}" class="btn btn-primary">Descargar Foto</a> --}}
                    @php
                        $extensions = ['pdf', 'jpg', 'jpeg', 'png'];
                        $fileExists = false;
                        $filePath = '';

                        foreach ($extensions as $ext) {
                            $path = 'recibos/' . $data->dni . '.' . $ext;
                            if (Storage::disk('public')->exists($path)) {
                                $fileExists = true;
                                $filePath = $path;
                                break;
                            }
                        }
                    @endphp

                    @if($fileExists)
                        <strong>REPOSICIÓN</strong>
                        <a href="{{ route('descargar.recibo', ['dni' => $data->dni, 'extension' => pathinfo($filePath, PATHINFO_EXTENSION)]) }}" class="btn btn-sm btn-primary">Comprobante de Pago</a>
                    @endif
                </div>

            </div>

        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        @can('tarjetas.abm')
            @if ($data->estado_id==1)
            {!! link_to_route('tarjeta.elevar', 'Confirmar', ['id' => $data->id], ['class' => 'btn btn-success']) !!}
            @endif
            @if ($data->estado_id==5||$data->estado_id==6)
            {!! link_to_route('tarjeta.entregar', 'Entregar Tarjeta', ['id' => $data->id], ['class' => 'btn btn-success']) !!}
            @endif
        @endcan
        @can('tarjetas.aprobar')
            @if ($data->estado_id==2)
                {!! link_to_route('tarjeta.confirmar', 'Aprobar', ['id' => $data->id], ['class' => 'btn btn-success']) !!}
                {!! link_to_route('tarjeta.rechazar', 'Rechazar', ['id' => $data->id], ['class' => 'btn btn-danger']) !!}
            @endif
        @endcan
        @can('tarjetas.imprimir')
        <div>
            @if ($data->estado_id==3)
            {!! Form::open(['route' => 'tarjeta.confirmar-impresion']) !!}
                {!! Form::label('nro_tarjeta', 'Número de Tarjeta:') !!}
                {!! Form::text('nro_tarjeta', null,) !!}
                {!! Form::hidden('id', $data->id) !!}
{{--                             {!! link_to_route('tarjeta.confirmar-impresion', 'Tarjeta Lista', ['id' => $data->id], ['class' => 'btn btn-success']) !!}
--}}                            {!! Form::submit('Tarjeta Lista', ['class' => 'btn btn-primary']) !!}
            {!! Form::close() !!}
            @endif
        </div>
        @endcan
        <div>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        </div>
    </div>
@endif
</div>


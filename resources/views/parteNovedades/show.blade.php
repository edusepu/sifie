<div class="modal-body">
@if (isset($data))
{!! Form::open(['route' => ['parteNovedades.update', $data[0]->id], 'method' => 'PUT', 'files' => true]) !!}

    <div class="card">
        <div>
            <div class="card-header">
                <h5>Estado:</h5>
                    {!! Form::text('parte_id', $data[0]->parte_novedades_id) !!}
                    {!! Form::text('persona_id', $data[0]->persona_id) !!}
                    {!! Form::select('presente', [1 => 'Presente', 2 => 'Ausente'], $data[0]->presente, ['class' => 'form-control']) !!}
            </div>
            <div class="card-body">
                <div style="text-align: center">
                    {!! Form::label('novedad', 'Observación') !!}
                    {!! Form::text('novedad', $data[0]->novedad, ['class' => 'form-control']) !!}
                </div>
                <div style="text-align: center">
                    {!! Form::label('certificado', 'Cargar Certificado (Si corresponde)') !!}
                    {!! Form::file('certificado', ['class' => 'form-control']) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer d-flex justify-content-center">
            {!! Form::submit('Guardar Cambios', ['class' => 'btn btn-primary']) !!}

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
    </div>
    {!! Form::close() !!}
@endif
</div>


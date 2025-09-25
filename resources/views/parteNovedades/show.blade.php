<style>
    .form-group {
        background-color: #f8f9fa; /* Light background color */
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    .form-label {
        font-weight: bold;
    }
    .invoiceBox > input {
  display: none;
}
.invoiceBox label {
	display: block;
}
.boxFile {
	display: inline-block;
  width: 100%;
  border: 1px solid grey;
  background: #fff;
  color: grey;
  padding: 10px;
  text-align: center;
  font-weight: 500;
  font-size: 14px;
  -webkit-transition: all 0.3s;
  transition: all 0.3s;
}
.boxFile:hover {
	cursor: pointer;
	background: grey;
	color: #fff;
}
.boxFile i {
	display: block;
	font-size: 26px;
	margin-bottom: 5px;
}
.attached,
.attached:hover,
.attached:focus {
	background: green;
  color: #fff;
  border: 1px solid green;
}
</style>
<div class="modal-body">
    
@if (isset($data) && $data->count() > 0)
{!! Form::open(['route' => ['parteNovedades.update', $data->first()->id], 'method' => 'PUT', 'files' => true]) !!}<div class="card">

            @if ( $data->first()->presente == 1)
            <div class="card-header bg-success text-white">
                <h5>Estado: <strong>Presente</strong></h5>
            @else
                <div class="card-header bg-danger text-white">
                    <h5>Estado: <strong>Ausente</strong></h5>
            @endif


            </div>
            <div class="card-body">
                {!! Form::hidden('parte_id', $data->first()->parte_novedades_id) !!}
                {!! Form::hidden('persona_id', $data->first()->persona_id) !!}
                {!! Form::select('presente', [1 => 'Presente', 2 => 'Ausente'], $data->first()->presente, ['class' => 'form-control']) !!}
                <div style="text-align: center">
                    {!! Form::label('novedad', 'Observación') !!}
                    {!! Form::textarea('novedad', $data->first()->novedad, ['class' => 'form-control', 'rows' => 2]) !!}
                </div>
                <div class="container pt-4">
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="form-group text-center">
                                {!! Form::label('certificado', 'Cargar Certificado (Si corresponde)', ['class' => 'form-label h6 mb-3']) !!}
                                {!! Form::file('certificado', ['class' => 'form-control-file boxFile']) !!}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
    </div>

    <div class="modal-footer d-flex justify-content-center">
            {!! Form::submit('Guardar Cambios', ['class' => 'btn btn-primary']) !!}

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
    </div>
    {!! Form::close() !!}
@else
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>No hay datos disponibles</strong><br>
        No se encontraron registros para mostrar.
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
    </div>
@endif

{{-- @endif --}}
</div>

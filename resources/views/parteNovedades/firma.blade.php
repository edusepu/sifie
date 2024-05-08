@extends($extends ?? 'layouts.appFirmas')
@section('content')
<style>
  /* .signature-pad {
  position: absolute;
  left: 0;
  top: 0;
  width: 100%;
  height: 300px;
  border: solid 1px slategrey;
} */
</style>

{!! Form::open(['route' =>  ['tarjeta.firmar', $id], 'method' => 'POST', 'id'=>'formFirma']) !!}
{!! Form::hidden("tarjeta_id",$id) !!}
<div class="p-1 card">
@if ($tarjeta->estado_id==5)
  <div class="p-1 text-center card-header">
    <h3>Recibí Conforme</h3>
  </div>
  <div class="p-1 card-body">
    <div class="shadow-lg row">
      <div class="col-12 col-lg-12 bg-slate-400">

        <div class="wrapperQr">
          <canvas id="signature-pad" class="signature-pad " height=250 width=350 {{-- style="border: 2px solid #000;"
            --}}></canvas>
        </div>
        <input type="hidden" name="firmaDigital" id="firmaDigital" />

        <div class="col-lg-8">

        </div>

      </div>
    </div>
  </div>
  <div class="text-center card-footer">
    <button type="button" class="btn btn-success me-2" id="save">Guardar</button>
    <button type="button" class="btn btn-secondary" id="clear">Limpiar</button>
  </div>
  @else
  <h1>La tarjeta ya fue Firmada</h1>
@endif
</div>
{!! Form::close() !!}

@push('js')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@3.0.0-beta.3/dist/signature_pad.umd.min.js"></script>
<script>
  var signaturePad = new SignaturePad(document.getElementById('signature-pad'), {
  backgroundColor: 'rgba(255, 255, 255, 0)',
  penColor: 'rgb(0, 0, 0)'
});
var saveButton = document.getElementById('save');
var cancelButton = document.getElementById('clear');

saveButton.addEventListener('click', function (event) {
  const data = signaturePad.toDataURL();
    if( signaturePad.isEmpty()){
      $('#name-error2').text('La Firma es Obligatoria');
      alert('La Firma es Obligatoria');
      return false;
    }
    $("#firmaDigital").val(data);
    $("#formFirma").submit();
    $('.card-body').empty();
    $('.card-footer').empty();
    $('.card-body').html('<div class="p-1 text-center card-header"><h3>FIRMA REGISTRADA CORRECTAMENTE</h3></div>');

});

cancelButton.addEventListener('click', function (event) {
  signaturePad.clear();
});
</script>
@endpush
@endsection

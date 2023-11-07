@foreach($datos as $dato)
<div class="modal fade" id="modalEditar{{$dato->id}}" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel{{$dato->id}}" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editarModalLabel">Editar Datos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="edistarForm" action="{{ route('guiatelefonica.update', $dato->id) }}" method="POST">

            <div class="modal-body">
                    
                    @method('PUT')
                    <div class="form-group">
                        <label for="id{{$dato->id}}">Id:</label>
                        <input type="text" id="id" name="id" class="form-control" value="{{$dato->id}}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="numero{{$dato->numero}}">Número:</label>
                        <input type="text" id="numero{{$dato->numero}}" name="numero" class="form-control" value="{{$dato->numero}}">
                    </div>
                    <div class="form-group">
                        <label for="grado_cat">Grado/Categoría:</label>
                        <input type="text" id="grado_cat{{$dato->grado_cat}}" name="grado_cat" class="form-control" value="{{$dato->grado_cat}}">
                    </div>
                    <div class="form-group">
                        <label for="apellido_nombre">Apellido/Nombre:</label>
                        <input type="text" id="apellido_nombre{{$dato->apellido_nombre}}" name="apellido_nombre" class="form-control" value="{{$dato->apellido_nombre}}">
                    </div>
                    <div class="form-group">
                        <label for="cargo_puesto">Cargo/Puesto:</label>
                        <input type="text" id="cargo_puesto{{$dato->cargo_puesto}}" name="cargo_puesto" class="form-control" value="{{$dato->cargo_puesto}}">
                    </div>
                    <div class="form-group">
                        <label for="departamento">Departamento: </label>
                        {!! Form::select('id_departamento', $departamentos, null, ['placeholder' => 'Seleccione', 'class' => 'form-control']) !!}
                    </div>
                
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary" >Guardar Cambios</button>
                </div>
        </form>
       
        </div>
    </div>
</div>
@endforeach
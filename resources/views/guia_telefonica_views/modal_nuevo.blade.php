
<div class="modal fade" id="modalNuevo" tabindex="-1" role="dialog" aria-labelledby="modalNuevoLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ModalnuevoLabel">Nuevo Registro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               
                <form id="nuevoForm" action="{{ route('guiatelefonica.store') }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="form-group">
                        <label for="numero">Número:</label>
                        <input type="text" id="numero" name="numero" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <label for="grado_cat">Grado/Categoría:</label>
                        <input type="text" id="grado_cat" name="grado_cat" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <label for="apellido_nombre">Apellido/Nombre:</label>
                        <input type="text" id="apellido_nombre" name="apellido_nombre" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <label for="cargo_puesto">Cargo/Puesto:</label>
                        <input type="text" id="cargo_puesto" name="cargo_puesto" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <label for="id_departamento">Departamento:</label>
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

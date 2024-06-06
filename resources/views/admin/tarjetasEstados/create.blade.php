<div class="modal-body">
    <form method="post" action="{{ route('tarjetasEstados.store') }}">
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" id="descripcion" class="form-control" required>
            <label for="color">Color:</label>
            <input type="color" name="color" id="color" class="form-control" required>
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>





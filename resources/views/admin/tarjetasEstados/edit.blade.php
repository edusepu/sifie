<form method="post" action="{{ route('tarjetasEstados.update', $data->id) }}">
    @method('PUT')
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" value="{{$data->descripcion}}" id="descripcion" class="form-control" required>
            <label for="color">Color:</label>
            <input type="color" name="color" id="color" class="form-control" value="{{$data->color}}" required>
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>





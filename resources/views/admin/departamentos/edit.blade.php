<form method="post" action="{{ route('departamentos.update', ['departamento' => $data->id]) }}">
    @method('PUT')
        <div class="form-group">
            <label for="descripcion">Descripción:</label>
            <input type="text" name="descripcion" value="{{$data->descripcion}}" id="descripcion" class="form-control" required>
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>





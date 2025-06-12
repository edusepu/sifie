<div class="card">
    <div class="card-header" style="color: #eeeeee; background-color: gray;">
        <h5>Comentarios del Ticket #{{ $ticket->id }}</h5>
    </div>
    <div class="card-body">
        <!-- Lista de comentarios -->
        @foreach($ticket->comentarios()->orderBy('created_at', 'desc')->get() as $comentario)
            <div class="media mb-4">
                <div class="media-body">
                    <h5 class="mt-0">{{ $comentario->usuario->name }}
                        <small class="text-muted">- {{ $comentario->created_at->format('d/m/Y H:i') }}</small>
                        @if($comentario->usuario_id === Auth::id())
                            <form action="{{ route('tickets.comentarios.destroy', $comentario) }}" method="POST" class="float-right">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </h5>
                    <p>{{ $comentario->comentario }}</p>
                    <hr>
                </div>
            </div>
        @endforeach

        <!-- Formulario para nuevo comentario -->
        <form action="{{ route('tickets.comentarios.store', $ticket) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="comentario">Nuevo comentario</label>
                <textarea class="form-control @error('comentario') is-invalid @enderror"
                          id="comentario"
                          name="comentario"
                          rows="3"
                          required></textarea>
                @error('comentario')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-2">Enviar comentario</button>
        </form>
    </div>
</div>

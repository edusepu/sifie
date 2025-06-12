<div class="card">
    <div class="card-header" style="color: #eeeeee; background-color: gray;">
        <h5>Historial del Ticket #{{ $ticket->id }}</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($colecciones as $item)
                        <tr>
                            <td>{{ $item['usuario'] }}</td>
                            <td>{{ $item['accion'] }}</td>
                            <td>{{ $item['fecha_creacion']->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No hay historial disponible</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header" style="color: #eeeeee; background-color: gray;">
        <h3 class="card-title">Comentarios</h3>
    </div>
    <div class="card-body">
        <!-- Lista de comentarios -->
        @foreach($ticket->comentarios()->orderBy('created_at', 'desc')->get() as $comentario)
            <div class="media mb-1">
                <div class="media-body">
                    <h6 class="mt-0">{{ $comentario->usuario->name }}
                        <small class="text-muted">- {{ $comentario->created_at->format('d/m/Y H:i') }}</small>
                    </h6>
                    <p>{{ $comentario->comentario }}</p>
                    <hr>
                </div>
            </div>
        @endforeach
    </div>
</div>

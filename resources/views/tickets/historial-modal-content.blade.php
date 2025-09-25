{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
    .btn-adjunto {
        font-size: 0.875rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
    }

    .btn-adjunto:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .btn-adjunto i {
        margin-right: 0.25rem;
    }

    .adjuntos-container {
        background-color: #f8f9fa;
        border-radius: 0.375rem;
        padding: 0.75rem;
        border-left: 3px solid #0d6efd;
        margin-top: 0.5rem;
    }

    .comentario-content {
        margin-bottom: 0.5rem;
    }

    .comentario-meta {
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 0.5rem;
        margin-bottom: 0.75rem;
    }
</style>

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
        <h3 class="card-title">
            <i class="bi bi-chat-dots"></i>
            Comentarios ({{ $ticket->comentarios->count() }})
        </h3>
    </div>
    <div class="card-body">
        <!-- Lista de comentarios -->
        @forelse($ticket->comentarios()->orderBy('created_at', 'desc')->get() as $comentario)
            <div class="media mb-4">
                <div class="media-body">
                    <div class="comentario-meta">
                        <h6 class="mt-0 mb-0">
                            <i class="bi bi-person-circle text-primary"></i>
                            {{ $comentario->usuario->name }}
                            <small class="text-muted">- {{ $comentario->created_at->format('d/m/Y H:i') }}</small>
                        </h6>
                    </div>
                    <div class="comentario-content">
                        <p class="mb-2">{{ $comentario->comentario }}</p>
                    </div>

                                        <!-- Mostrar adjuntos del comentario -->
                    @if($comentario->adjuntos->count() > 0)
                        <div class="adjuntos-container mt-2">
                            <small class="text-muted fw-bold">
                                <i class="bi bi-paperclip"></i>
                                Adjuntos ({{ $comentario->adjuntos->count() }}):
                            </small>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach($comentario->adjuntos as $adjunto)
                                    @php
                                        $extension = pathinfo($adjunto->archivo, PATHINFO_EXTENSION);
                                        $isPdf = strtolower($extension) === 'pdf';
                                        $fileName = basename($adjunto->archivo);
                                        // Truncar nombre si es muy largo
                                        $displayName = strlen($fileName) > 20 ? substr($fileName, 0, 17) . '...' : $fileName;
                                    @endphp
                                    <a href="{{ Storage::url($adjunto->archivo) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary btn-adjunto"
                                       title="Abrir {{ $fileName }}">
                                        @if($isPdf)
                                            <i class="bi bi-file-earmark-pdf text-danger"></i>
                                            <span class="d-none d-sm-inline">{{ $displayName }}</span>
                                            <span class="d-inline d-sm-none">PDF</span>
                                        @else
                                            <i class="bi bi-image text-success"></i>
                                            <span class="d-none d-sm-inline">{{ $displayName }}</span>
                                            <span class="d-inline d-sm-none">IMG</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <hr>
                </div>
            </div>
        @empty
            <div class="text-center py-4">
                <i class="bi bi-chat-text text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2">No hay comentarios en este ticket.</p>
            </div>
        @endforelse
    </div>
</div>

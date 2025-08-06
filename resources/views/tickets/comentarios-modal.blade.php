<style>
    /* Preview thumbnails compactas */
    .preview-thumbnails {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        flex-wrap: wrap;
    }

    .preview-thumbnail {
        position: relative;
        width: 50px;
        height: 50px;
        border-radius: 6px;
        overflow: hidden;
        border: 2px solid #dee2e6;
    }

    .preview-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-thumbnail .remove-thumb {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        font-size: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Loading spinner */
    .loading-spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #0d6efd;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .compression-info {
        font-size: 0.8rem;
        color: #28a745;
        margin-top: 5px;
    }

    .file-input-compact {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .file-input-compact input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-input-compact .file-input-label {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.9rem;
        min-height: 38px;
    }

    .file-input-compact .file-input-label:hover {
        background: #e9ecef;
        border-color: #0d6efd;
    }

    .file-input-compact .file-input-label i {
        margin-right: 8px;
        color: #6c757d;
    }

    .file-input-compact .file-input-text {
        flex: 1;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .file-input-compact.has-files .file-input-text {
        color: #198754;
        font-weight: 500;
    }

    .file-input-compact .file-count {
        background: #0d6efd;
        color: white;
        font-size: 0.75rem;
        padding: 2px 6px;
        border-radius: 10px;
        margin-left: 8px;
    }

    /* Lista de archivos seleccionados */
    .selected-files-list {
        max-height: 200px;
        overflow-y: auto;
    }

    .file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        margin-bottom: 5px;
        background: #f8f9fa;
        font-size: 0.9rem;
    }

    .file-item:last-child {
        margin-bottom: 0;
    }

    .file-info {
        display: flex;
        align-items: center;
        flex: 1;
    }

    .file-icon {
        margin-right: 8px;
        width: 20px;
        text-align: center;
    }

    .file-details {
        flex: 1;
    }

    .file-name {
        font-weight: 500;
        color: #495057;
        word-break: break-all;
    }

    .file-size {
        font-size: 0.8rem;
        color: #6c757d;
    }

    .remove-file-btn {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 8px;
    }

    .remove-file-btn:hover {
        background: #c82333;
    }
</style>

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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

                    <!-- Mostrar adjuntos del comentario -->
                    @if($comentario->adjuntos->count() > 0)
                        <div class="mt-2">
                            <small class="text-muted">Adjuntos:</small>
                            <div class="d-flex flex-wrap gap-2 mt-1">
                                @foreach($comentario->adjuntos as $adjunto)
                                    @php
                                        $extension = pathinfo($adjunto->archivo, PATHINFO_EXTENSION);
                                        $isPdf = strtolower($extension) === 'pdf';
                                    @endphp
                                    <a href="{{ Storage::url($adjunto->archivo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        @if($isPdf)
                                            <i class="bi bi-file-earmark-pdf"></i> Ver PDF
                                        @else
                                            <i class="bi bi-image"></i> Ver imagen
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <hr>
                </div>
            </div>
        @endforeach

        <!-- Formulario para nuevo comentario -->
        <form action="{{ route('tickets.comentarios.store', $ticket) }}" method="POST" enctype="multipart/form-data" id="form-comentario">
            @csrf
            <div class="form-group mb-3">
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

            <!-- Input de adjuntos -->
            <div class="mb-3">
                <label class="form-label">Adjuntar Archivos (Imágenes o PDF - 5 MB Máximo)</label>
                <div class="file-input-compact" id="fileInputCompactComentario">
                    <input type="file" name="imagenes[]" multiple accept="image/*,.pdf" id="imageFilesComentario">
                    <label for="imageFilesComentario" class="file-input-label">
                        <i class="bi bi-paperclip"></i>
                        <span class="file-input-text">Seleccionar archivos...</span>
                        <span class="file-count" id="fileCountComentario" style="display: none;">0</span>
                    </label>
                </div>
                <div class="preview-thumbnails" id="thumbnailsComentario"></div>

                <!-- Lista de archivos seleccionados -->
                <div class="selected-files-list mt-2" id="selectedFilesListComentario" style="display: none;">
                    <small class="text-muted">Archivos seleccionados:</small>
                    <div class="list-group list-group-flush" id="fileListComentario"></div>
                </div>

                <div class="compression-info" id="compressionInfoComentario" style="display: none;"></div>
                @error('imagenes.*')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button onclick="enviar()" class="btn btn-primary mt-2" id="btn-enviar-comentario">
                Enviar comentario
            </button>
        </form>
        <!-- Spinner para envío de comentario -->
        <div id="spinner-comentario" style="display:none; text-align:center; margin-top: 10px;">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Enviando...</span>
            </div>
            <p>Enviando comentario...</p>
        </div>
    </div>
</div>

<!-- JavaScript está incluido en tickets/index.blade.php para manejo correcto de elementos dinámicos -->

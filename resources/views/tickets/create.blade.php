@extends('adminlte::page')

@section('title', 'Nuevo Ticket')

{{-- Estilos personalizados --}}
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
 <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">

@endpush
@section('content_header')
   {{--  <h1>Nuevo Ticket</h1> --}}
@stop

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f8;
    }

    h1 {
        font-weight: 600;
        color: #333;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
    }

    .card-title {
        color: #6c63ff;
        font-weight: 600;
    }

    .form-control, .form-select {
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .btn-primary {
        background-color: #6c63ff;
        border: none;
        border-radius: 12px;
    }

    .btn-primary:hover {
        background-color: #574fd6;
    }

    .btn-secondary {
        border-radius: 12px;
    }

    .input-group-text {
        background-color: #f0f0f0;
        border: none;
        border-radius: 12px 0 0 12px;
    }


    /* Estilo del spinner */
    .spinner {
        border: 10px solid #f3f3f3;        /* Gris claro */
        border-top: 10px solid #3498db;    /* Azul */
        border-radius: 50%;
        width: 100px;
        height: 100px;
        animation: spin 1s linear infinite;
    }

    /* Animación */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }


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

        .demo-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: #f8f9fa;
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
    </style>
{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<div id="loaderOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center;">
    <div class="spinner"></div>
    <div style="color: white; margin-top: 15px; font-size: 1.2rem;">Cargando ticket...</div>
</div>
<div class="container mt-4">


    <h1 class="mb-4">Crear Nuevo Ticket</h1>

    {{-- Datos del Usuario --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-1">
            <h5 class="card-title mb-2">👤 Datos del Usuario</h5>
            </div>
            <div class="row mb-1">
                <div class="col-md-6">
                    <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Correo Electrónico:</strong> {{ Auth::user()->mail }}</p>
                </div>
            </div>
            <div class="row mb-1">
                <div class="col-md-12">
                    <p><strong>Departamento:</strong> {{ Auth::user()->persona->departamento->descripcion }}</p>

                </div>
            </div>

{{--             <p class="mb-3 p3"><strong>   </strong> {{ Auth::user()->name }}</p>
            <p class="mb-3"><strong>Departamento:</strong> Sistemas</p> --}}
        </div>
    </div>

    {{-- Errores --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <div class="card">
        <div class="card-body">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" id="formTicket">
                {{-- CSRF Token --}}
                @csrf

                {{-- Título --}}
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-pencil-square"></i></span>
                        <input type="text" name="titulo" class="form-control" id="titulo" value="{{ old('titulo') }}" required>
                    </div>
                </div>

                {{-- Descripción --}}
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <textarea name="descripcion" class="form-control" id="descripcion" rows="5" required>{{ old('descripcion') }}</textarea>
                    </div>
                </div>

                {{-- Prioridad --}}
                <div class="mb-3">
                    <label for="prioridad" class="form-label">Prioridad</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-exclamation-circle"></i></span>
                        <select name="prioridad" id="prioridad" class="form-select">
                            <option value="1" {{ old('prioridad') == 1 ? 'selected' : '' }}>Baja</option>
                            <option value="2" {{ old('prioridad') == 2 ? 'selected' : '' }} selected>Normal</option>
                            <option value="3" {{ old('prioridad') == 3 ? 'selected' : '' }}>Alta</option>
                        </select>
                    </div>
                </div>

                {{-- Categoría --}}
                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tags"></i></span>
                        <select name="tipo" class="form-control" required>
                            <option value="1">Informática</option>
                            <option value="2">Mantenimiento</option>
                            <option value="3">SIU</option>
                            <option value="4">Planes y Programas</option>
                        </select>
                    </div>
                </div>

                {{-- Adjuntar Imagen --}}
               {{--  <div class="mb-3">
                    <label for="imagen" class="form-label">Adjuntar Imagen (5 MB Máximo)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-image"></i></span>
                        <input type="file" name="imagenes[]" class="form-control" multiple accept="image/*">

                    </div>
                </div> --}}
                <div class="demo-section">
                    <div class="mb-3">
                        <label class="form-label">Adjuntar Imagen (5 MB Máximo)</label>
                        <div class="file-input-compact" id="fileInputCompact1">
                            <input type="file" name="imagenes[]" multiple accept="image/*" id="imageFiles1">
                            <label for="imageFiles1" class="file-input-label">
                                <i class="bi bi-image"></i>
                                <span class="file-input-text">Seleccionar imágenes...</span>
                                <span class="file-count" id="fileCount1" style="display: none;">0</span>
                            </label>
                        </div>
                        <div class="preview-thumbnails" id="thumbnails1"></div>
                        <div class="compression-info" id="compressionInfo1" style="display: none;"></div>
                    </div>
                </div>

                {{-- Botones --}}
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send-fill me-1"></i> Crear Ticket
                </button>
                <a href="{{ route('tickets.index') }}" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left me-1"></i> Cancelar
                </a>
            </form>
        </div>
    </div>
</div>
@stop

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#tipo_persona_id').on('change', function() {
            var selectedValue = $(this).val();
            if (selectedValue === '1' || selectedValue === '5') {
                $('#divGrado').show();
            } else {
                $('#divGrado').hide();
                $('#grado_id').val('');
            }
        });
        var reposicionRadioButton = document.getElementById('reposicion');
        var primeraRadioButton = document.getElementById('primera_vez');
        var ticketDiv = document.querySelector('.ticket');

        if (reposicionRadioButton) {
            reposicionRadioButton.addEventListener('change', function() {
                if (this.checked) {
                    ticketDiv.style.display = 'block';
                }
            });
        }
        if (primeraRadioButton) {
            primeraRadioButton.addEventListener('change', function() {
                if (this.checked) {
                    ticketDiv.style.display = 'none';
                }
            });
        }
        var form = document.getElementById('formTicket');
        form.addEventListener('submit', function() {
            var overlay = document.getElementById('loaderOverlay');
            if (overlay) overlay.style.display = 'flex';

            var submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) submitButton.disabled = true;
        });


            // Ocultar el loader al cargar la página (por si queda activo por error)
            window.addEventListener('load', function() {
                // Asegurarse que siempre esté oculto al iniciar
                var overlay = document.getElementById('loaderOverlay');
                if (overlay) overlay.style.display = 'none';
            });



    });

// Clase para manejar la compresión de imágenes
class ImageCompressor {
    constructor(options = {}) {
        this.compressionQuality = options.quality || 0.8;
        this.maxWidth = options.maxWidth || 1920;
        this.maxHeight = options.maxHeight || 1080;
        this.maxFileSize = options.maxFileSize || 5 * 1024 * 1024; // 5MB
    }

    // Método principal para comprimir múltiples imágenes
    async compressImages(files) {
        const compressedFiles = [];

        for (const file of files) {
            if (!this.isValidImage(file)) {
                console.warn(`Archivo ${file.name} no es válido`);
                continue;
            }

            try {
                const compressedFile = await this.compressImage(file);
                compressedFiles.push(compressedFile);
            } catch (error) {
                console.error(`Error comprimiendo ${file.name}:`, error);
                // Opcional: usar archivo original si falla la compresión
                compressedFiles.push(file);
            }
        }

        return compressedFiles;
    }

    // Comprimir una imagen individual
    compressImage(file) {
        return new Promise((resolve, reject) => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            const img = new Image();

            img.onload = () => {
                try {
                    // Calcular nuevas dimensiones
                    const { width, height } = this.calculateDimensions(img.width, img.height);

                    canvas.width = width;
                    canvas.height = height;

                    // Dibujar imagen redimensionada
                    ctx.drawImage(img, 0, 0, width, height);

                    // Convertir a blob comprimido
                    canvas.toBlob((blob) => {
                        if (blob) {
                            const compressedFile = new File([blob], file.name, {
                                type: file.type,
                                lastModified: Date.now()
                            });
                            resolve(compressedFile);
                        } else {
                            reject(new Error('Error en la compresión'));
                        }
                    }, file.type, this.compressionQuality);

                } catch (error) {
                    reject(error);
                } finally {
                    // Limpiar URL del objeto
                    URL.revokeObjectURL(img.src);
                }
            };

            img.onerror = () => {
                URL.revokeObjectURL(img.src);
                reject(new Error('Error cargando imagen'));
            };

            img.src = URL.createObjectURL(file);
        });
    }

    // Calcular dimensiones manteniendo aspect ratio
    calculateDimensions(originalWidth, originalHeight) {
        let width = originalWidth;
        let height = originalHeight;

        if (width > this.maxWidth || height > this.maxHeight) {
            const ratio = Math.min(this.maxWidth / width, this.maxHeight / height);
            width = Math.round(width * ratio);
            height = Math.round(height * ratio);
        }

        return { width, height };
    }

    // Validar si el archivo es una imagen válida
    isValidImage(file) {
        if (!file.type.startsWith('image/')) {
            return false;
        }

        if (file.size > this.maxFileSize) {
            return false;
        }

        return true;
    }

    // Obtener estadísticas de compresión
    getCompressionStats(originalFiles, compressedFiles) {
        const originalSize = originalFiles.reduce((sum, file) => sum + file.size, 0);
        const compressedSize = compressedFiles.reduce((sum, file) => sum + file.size, 0);

        return {
            originalSize,
            compressedSize,
            savedBytes: originalSize - compressedSize,
            compressionRatio: ((originalSize - compressedSize) / originalSize * 100).toFixed(1)
        };
    }
}

// Función helper para usar con jQuery/formularios existentes
async function compressImagesForUpload(fileInput, options = {}) {
    const files = Array.from(fileInput.files);

    if (files.length === 0) {
        return { success: false, message: 'No hay archivos seleccionados' };
    }

    const compressor = new ImageCompressor(options);

    try {
        const compressedFiles = await compressor.compressImages(files);
        const stats = compressor.getCompressionStats(files, compressedFiles);

        return {
            success: true,
            files: compressedFiles,
            stats: stats,
            message: `${compressedFiles.length} imagen(es) comprimida(s). Reducción: ${stats.compressionRatio}%`
        };

    } catch (error) {
        return {
            success: false,
            message: 'Error al comprimir las imágenes: ' + error.message
        };
    }
}

// Función para integrar con FormData
function addCompressedImagesToFormData(formData, compressedFiles, fieldName = 'imagenes[]') {
    compressedFiles.forEach(file => {
        formData.append(fieldName, file);
    });
}
$(document).ready(function() {
    $('input[name="imagenes[]"]').on('change', async function() {
        const result = await compressImagesForUpload(this);

        if (result.success) {
            // Mostrar mensaje de éxito
            console.log(`Imágenes comprimidas: ${result.message}`);

            // Opcional: Actualizar el input con archivos comprimidos
            const dt = new DataTransfer();
            result.files.forEach(file => dt.items.add(file));
            this.files = dt.files;
        } else {
            alert(result.message);
        }
    });
    $('#imageFiles1').on('change', function() {
        handleFileSelection(this, 'fileInputCompact1');
    });
});
  async function handleFileSelection(input, containerId, options = {}) {
            const files = Array.from(input.files);
            if (files.length === 0) return;

            // Mostrar loading
            showLoading(containerId, true);

            // Comprimir imágenes
            const compressor = new ImageCompressor();
            const compressedFiles = await compressor.compressImages(files);
            const stats = compressor.getCompressionStats(files, compressedFiles);

            // Actualizar el input con archivos comprimidos
            const dt = new DataTransfer();
            compressedFiles.forEach(file => dt.items.add(file));
            input.files = dt.files;

            // Actualizar interfaz
            updateFileDisplay(input, containerId, stats);

            // Ocultar loading
            showLoading(containerId, false);
        }

        function updateFileDisplay(input, containerId, stats = null) {
            const container = document.getElementById(containerId);
            const files = Array.from(input.files);

            if (containerId.includes('Compact') || containerId.includes('Form')) {
                updateCompactDisplay(container, files, stats);
            } else if (containerId.includes('Minimal')) {
                updateMinimalDisplay(container, files, stats);
            } else if (containerId.includes('Button')) {
                updateButtonDisplay(container, files, stats);
            }

            // Crear thumbnails
            const thumbnailsId = containerId.replace('fileInput', 'thumbnails').replace('Compact', '').replace('Minimal', '').replace('Button', '');
            createThumbnails(files, document.getElementById(thumbnailsId));

            // Mostrar info de compresión
            if (stats) {
                const compressionInfoId = containerId.replace('fileInput', 'compressionInfo').replace('Compact', '').replace('Minimal', '').replace('Button', '');
                showCompressionInfo(compressionInfoId, stats);
            }
        }

        function updateCompactDisplay(container, files, stats) {
            const countElement = container.querySelector('.file-count');
            const textElement = container.querySelector('.file-input-text');

            if (files.length > 0) {
                container.classList.add('has-files');
                countElement.style.display = 'inline';
                countElement.textContent = files.length;
                textElement.textContent = `${files.length} imagen${files.length > 1 ? 'es' : ''} seleccionada${files.length > 1 ? 's' : ''}`;
            } else {
                container.classList.remove('has-files');
                countElement.style.display = 'none';
                textElement.textContent = 'Seleccionar imágenes...';
            }
        }

       /*  function updateMinimalDisplay(container, files, stats) {
            const placeholder = container.querySelector('.form-control-placeholder');

            if (files.length > 0) {
                container.classList.add('has-files');
                placeholder.textContent = `${files.length} imagen${files.length > 1 ? 'es' : ''} seleccionada${files.length > 1 ? 's' : ''}`;
            } else {
                container.classList.remove('has-files');
                placeholder.textContent = 'Seleccionar imágenes...';
            }
        } */

       /*  function updateButtonDisplay(container, files, stats) {
            const infoElement = container.querySelector('.file-info');
            const textElement = container.querySelector('[id*="fileText"]');
            const badgeElement = container.querySelector('[id*="compressionBadge"]');

            if (files.length > 0) {
                infoElement.style.display = 'flex';
                textElement.textContent = `${files.length} archivo${files.length > 1 ? 's' : ''}`;
                if (stats && stats.compressionRatio > 0) {
                    badgeElement.style.display = 'inline';
                }
            } else {
                infoElement.style.display = 'none';
            }
        } */

        function createThumbnails(files, container) {
            container.innerHTML = '';

            files.forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const thumbnail = document.createElement('div');
                        thumbnail.className = 'preview-thumbnail';
                        thumbnail.innerHTML = `
                            <img src="${e.target.result}" alt="Preview">
                            <button type="button" class="remove-thumb" onclick="removeFile(${index}, '${container.id}')">
                                <i class="bi bi-x"></i>
                            </button>
                        `;
                        container.appendChild(thumbnail);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function showCompressionInfo(infoId, stats) {
            const infoElement = document.getElementById(infoId);
            if (infoElement && stats.compressionRatio > 0) {
                infoElement.style.display = 'block';
                infoElement.innerHTML = `
                    <i class="bi bi-check-circle me-1"></i>
                    Compresión aplicada: ${stats.compressionRatio}% de reducción
                    (${formatFileSize(stats.savedBytes)} ahorrados)
                `;
            }
        }

        function showLoading(containerId, show) {
            const container = document.getElementById(containerId);
            const label = container.querySelector('.file-input-label, .form-control-placeholder, .btn');

            if (show) {
                const spinner = '<span class="loading-spinner"></span>';
                if (label.innerHTML.indexOf('loading-spinner') === -1) {
                    label.innerHTML = spinner + label.innerHTML;
                }
            } else {
                const spinner = label.querySelector('.loading-spinner');
                if (spinner) spinner.remove();
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function removeFile(index, containerId) {
            console.log('Remover archivo:', index, 'del contenedor:', containerId);
            // Implementar lógica de eliminación
        }


</script>





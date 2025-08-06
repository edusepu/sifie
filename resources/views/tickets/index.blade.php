@extends('adminlte::page')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
{{-- Modal de Historial (Fuera de todo) --}}
<div class="modal fade" id="historialModal" tabindex="-1" aria-labelledby="historialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historialModalLabel">Historial del Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="historialModalBody">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal de Comentarios --}}
<div class="modal fade" id="comentariosModal" tabindex="-1" aria-labelledby="comentariosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="comentariosModalLabel">Comentarios del Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="comentariosModalBody">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            {{-- Panel --}}
            <div class="card mb-4">
                <div class="card-header h4">{{ __('Panel de Tickets') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle"></i> Nuevo Ticket
                        </a>
                        <button id="btnMostrarTickets" class="btn btn-secondary btn-lg">
                            <i class="fas fa-ticket-alt"></i> Mis Tickets
                        </button>
                    </div>
                </div>
            </div>




            {{-- Tabla oculta con animación --}}
            <div id="tablaTickets" class="fade-table">
                <div class="card">
                    <div class="card-header h5"><i class="fas fa-list"></i> Lista de Tickets</div>
                    <div class="card-body">
                        <div class="card card-primary card-tabs">
                            <div class="card-header p-0 pt-1">
                              <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                                <li class="nav-item">
                                  <a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">Activos</a>
                                </li>
                                <li class="nav-item">
                                  <a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">Cerrados</a>
                                </li>

                              </ul>
                            </div>
                            <div class="card-body">
                              <div class="tab-content" id="custom-tabs-one-tabContent">
                                <div class="tab-pane fade active show" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                                    <div class="table-responsive">
                                        <table id="tablaActivos" class="table table-striped table-bordered table-hover tablaIndex dt-responsive nowrap">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Nro</th>
                                                    <th>Usuario</th>
                                                    <th>Título</th>
                                                    <th>Categoría</th>
                                                    <th>Prioridad</th>
                                                    <th>Estado</th>
                                                    <th>Fecha</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tickets->whereIn('estado', [1, 2]) as $ticket)
                                                <tr class="text-sm text-nowrap py-1" data-id="{{ $ticket->id }}">
                                                        <td>{{ $ticket->id }}</td>
                                                        <td>{{ $ticket->usuario->name }}</td>
                                                        <td  class="texto-limitado">{{ $ticket->titulo }}</td>
                                                        <td>{{ $ticket->tipo_nombre }}</td>
                                                        <td>{{$ticket->prioridad_nombre}}</td>
                                                        <td class="estado-texto">{{$ticket->estado_nombre}}</td>
                                                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>

                                                        {{--  @if ($ticket->adjunto)
                                                                <a href="{{ asset('storage/tickets/' . $ticket->adjunto) }}" target="_blank">Ver Adjunto</a>
                                                            @else
                                                                Sin Adjunto
                                                            @endif --}}

                                                            <td class="d-flex justify-content-center" style="padding-top: 0.5rem; padding-bottom: 0.5rem;">
                                                                <button class="btn btn-info btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#ticketModal{{ $ticket->id }}">
                                                                Ver
                                                            </button>
                                                            <button type="button" class="btn btn-warning btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#historialModal" onclick="cargarHistorial('{{ $ticket->id }}')">
                                                                Historial
                                                            </button>
                                                            <button type="button" class="btn btn-success btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#comentariosModal" onclick="cargarComentarios('{{ $ticket->id }}')">
                                                                Comentarios
                                                            </button>
                                                           {{--  @can('tickets.cambiarEstado')
                                                            <div class="dropdown">
                                                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    {{ $ticket->estado == 1 ? 'Abierto' : ($ticket->estado == 2 ? 'En Proceso' : 'Cerrado') }}
                                                                </button>
                                                                <ul class="dropdown-menu cambiar-estado-dropdown" data-id="{{ $ticket->id }}" data-url="{{ url('tickets/' . $ticket->id . '/cambiar-estado') }}">
                                                                    <li><a class="dropdown-item" data-estado="1" href="#">Abierto</a></li>
                                                                    <li><a class="dropdown-item" data-estado="2" href="#">En Proceso</a></li>
                                                                    <li><a class="dropdown-item" data-estado="3" href="#">Resuelto</a></li>
                                                                    <li><a class="dropdown-item" data-estado="4" href="#">Cerrado</a></li>
                                                                </ul>
                                                            </div>
                                                            @endcan --}}
                                                        </td>
                                                    </tr>
                                                    <!-- Modal -->
                                                    <div class="modal fade" id="ticketModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="ticketModalLabel{{ $ticket->id }}" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg">
                                                            <div class="modal-content">
                                                                <div class="modal-header bg-primary text-white">
                                                                    <h5 class="modal-title" id="ticketModalLabel{{ $ticket->id }}">Detalle Ticket #{{ $ticket->id }}</h5>
                                                                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Cerrar">X</button>

                                                                </div>
                                                                <div class="modal-body">
                                                                    <p><strong>Usuario:</strong> {{ $ticket->usuario->name }}</p>
                                                                    <p><strong>Departamento:</strong> {{ $ticket->departamento->descripcion }}</p>
                                                                    <hr class="hr" />
                                                                    <p><strong>Título:</strong> {{ $ticket->titulo }}</p>
                                                                    <p class="mb-5"><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
                                                                    <hr class="hr" />
                                                                    <p><strong>Categoría:</strong> {{ $ticket->tipo_nombre }}</p>
                                                                    <p><strong>Prioridad:</strong>
                                                                        @if ($ticket->prioridad == 1)
                                                                            Baja
                                                                        @elseif ($ticket->prioridad == 2)
                                                                            Media
                                                                        @else
                                                                            Alta
                                                                        @endif
                                                                    </p>
                                                                    <p><strong>Fecha de Creación:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                                                                    <p><strong>Estado:</strong>
                                                                        @if ($ticket->estado == 1)
                                                                            Abierto
                                                                        @elseif ($ticket->estado == 2)
                                                                            En Proceso
                                                                        @elseif ($ticket->estado == 3)
                                                                            Resuelto
                                                                        @elseif ($ticket->estado == 4)
                                                                            Cerrado
                                                                        @endif
                                                                    </p>

                                                                    {{-- Archivos adjuntos (imágenes y PDFs) --}}
                                                                    @if ($ticket->adjuntos->count() > 0)
                                                                        <hr>
                                                                        <h5>Archivos Adjuntos</h5>
                                                                        <div class="row">
                                                                            @foreach ($ticket->adjuntos as $adjunto)
                                                                                @php
                                                                                    $extension = pathinfo($adjunto->archivo, PATHINFO_EXTENSION);
                                                                                    $isPdf = strtolower($extension) === 'pdf';
                                                                                @endphp
                                                                                <div class="col-md-4 mb-3">
                                                                                    @if($isPdf)
                                                                                        <div class="text-center p-3 border rounded">
                                                                                            <a href="{{ asset('storage/' . $adjunto->archivo) }}" target="_blank" class="text-decoration-none">
                                                                                                <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                                                                                                <p class="mt-2 mb-0">Ver PDF</p>
                                                                                            </a>
                                                                                        </div>
                                                                                    @else
                                                                                        <a href="{{ asset('storage/' . $adjunto->archivo) }}" download>
                                                                                            <img src="{{ asset('storage/' . $adjunto->archivo) }}" class="img-fluid rounded" style="cursor: pointer;" title="Haz clic para descargar">
                                                                                        </a>
                                                                                    @endif
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif

                                                                </div>
                                                                <div class="modal-footer">
                                                                    @can('tickets.cambiarEstado')
                                                                    <form action="{{ route('tickets.cambiarEstado', $ticket->id) }}" method="POST">
                                                                        @csrf
                                                                    {{--   @method('PUT') --}}

                                                                        <div class="mb-3">
                                                                            <label for="estado_{{ $ticket->id }}" class="form-label"><strong>Cambiar Estado:</strong></label>
                                                                            <select name="estado" id="estado_{{ $ticket->id }}" class="form-select">
                                                                                <option value="1" {{ $ticket->estado == 1 ? 'selected' : '' }}>Abierto</option>
                                                                                <option value="2" {{ $ticket->estado == 2 ? 'selected' : '' }}>En Proceso</option>
                                                                                <option value="3" {{ $ticket->estado == 3 ? 'selected' : '' }}>Resuelto</option>
                                                                                <option value="4" {{ $ticket->estado == 4 ? 'selected' : '' }}>Cerrado</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="modal-footer">
                                                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                                                        </div>
                                                                    </form>
                                                                    @endcan
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
                                    <div class="table-responsive">
                                        <table id="tablaCerrados" class="table table-striped table-bordered table-hover tablaIndex dt-responsive nowrap">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Nro</th>
                                                    <th>Usuario</th>
                                                    <th>Título</th>
                                                    <th>Categoría</th>
                                                    <th>Prioridad</th>
                                                    <th>Estado</th>
                                                    <th>Fecha</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tickets->whereIn('estado', [3, 4]) as $ticket)
                                                <tr class="text-sm text-nowrap py-1" data-id="{{ $ticket->id }}">
                                                        <td>{{ $ticket->id }}</td>
                                                        <td>{{ $ticket->usuario->name }}</td>
                                                        <td  class="texto-limitado">{{ $ticket->titulo }}</td>
                                                        <td>{{ $ticket->tipo_nombre }}</td>
                                                        <td>{{$ticket->prioridad_nombre}}</td>
                                                        <td class="estado-texto">{{$ticket->estado_nombre}}</td>
                                                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                                                       {{--  @if ($ticket->adjunto)
                                                            <a href="{{ asset('storage/tickets/' . $ticket->adjunto) }}" target="_blank">Ver Adjunto</a>
                                                        @else
                                                            Sin Adjunto
                                                        @endif --}}
                                                    <td class="d-flex justify-content-center" style="padding-top: 0.5rem; padding-bottom: 0.5rem;">

                                                        <button class="btn btn-info btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#ticketModal{{ $ticket->id }}">
                                                            Ver
                                                        </button>

                                                        <button type="button" class="btn btn-warning btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#historialModal" onclick="cargarHistorial('{{ $ticket->id }}')">
                                                            Historial
                                                        </button>

                                                        <button type="button" class="btn btn-success btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#comentariosModal" onclick="cargarComentarios('{{ $ticket->id }}')">
                                                            Comentarios
                                                        </button>
{{--
                                                        @can('tickets.cambiarEstado')
                                                        <div class="dropdown mx-1">
                                                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                {{ $ticket->estado == 3 ? 'Resuelto' : ($ticket->estado == 4 ? 'Cerrado' : 'Cerrado') }}
                                                            </button>
                                                            <ul class="dropdown-menu cambiar-estado-dropdown" data-id="{{ $ticket->id }}" data-url="{{ url('tickets/' . $ticket->id . '/cambiar-estado') }}">
                                                                <li><a class="dropdown-item" data-estado="1" href="#">Abierto</a></li>
                                                                <li><a class="dropdown-item" data-estado="2" href="#">En Proceso</a></li>
                                                                <li><a class="dropdown-item" data-estado="3" href="#">Resuelto</a></li>
                                                                <li><a class="dropdown-item" data-estado="4" href="#">Cerrado</a></li>
                                                            </ul>
                                                        </div>
                                                        @endcan --}}
                                                    </td>
                                                </tr>
                                                <div class="modal fade" id="ticketModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="ticketModalLabel{{ $ticket->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h5 class="modal-title" id="ticketModalLabel{{ $ticket->id }}">Detalle Ticket #{{ $ticket->id }}</h5>
                                                                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button> --}}

                                                                <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Cerrar">X</button>

                                                            </div>
                                                            <div class="modal-body">
                                                                <p><strong>Usuario:</strong> {{ $ticket->usuario->name }}</p>
                                                                <p><strong>Departamento:</strong> {{ $ticket->departamento->descripcion }}</p>
                                                                <hr class="hr" />
                                                                <p><strong>Título:</strong> {{ $ticket->titulo }}</p>
                                                                <p class="mb-5"><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
                                                                <hr class="hr" />
                                                                <p><strong>Categoría:</strong> {{ $ticket->tipo_nombre }}</p>
                                                                <p><strong>Prioridad:</strong>
                                                                    @if ($ticket->prioridad == 1)
                                                                        Baja
                                                                    @elseif ($ticket->prioridad == 2)
                                                                        Media
                                                                    @else
                                                                        Alta
                                                                    @endif
                                                                </p>
                                                                <p><strong>Fecha de Creación:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                                                                <p><strong>Estado:</strong>
                                                                    @if ($ticket->estado == 1)
                                                                        Abierto
                                                                    @elseif ($ticket->estado == 2)
                                                                        En Proceso
                                                                    @elseif ($ticket->estado == 3)
                                                                        Resuelto
                                                                    @else
                                                                        Cerrado
                                                                    @endif
                                                                </p>

                                                                {{-- Archivos adjuntos (imágenes y PDFs) --}}
                                                                @if ($ticket->adjuntos->count() > 0)
                                                                    <hr>
                                                                    <h5>Archivos Adjuntos</h5>
                                                                    <div class="row">
                                                                         @foreach ($ticket->adjuntos as $adjunto)
                                                                            @php
                                                                                $extension = pathinfo($adjunto->archivo, PATHINFO_EXTENSION);
                                                                                $isPdf = strtolower($extension) === 'pdf';
                                                                            @endphp
                                                                            <div class="col-md-4 mb-3">
                                                                                @if($isPdf)
                                                                                    <div class="text-center p-3 border rounded">
                                                                                        <a href="{{ asset('storage/' . $adjunto->archivo) }}" target="_blank" class="text-decoration-none">
                                                                                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                                                                                            <p class="mt-2 mb-0">Ver PDF</p>
                                                                                        </a>
                                                                                    </div>
                                                                                @else
                                                                                    <a href="{{ asset('storage/' . $adjunto->archivo) }}" download>
                                                                                        <img src="{{ asset('storage/' . $adjunto->archivo) }}" class="img-fluid rounded" style="cursor: pointer;" title="Haz clic para descargar">
                                                                                    </a>
                                                                                @endif
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif

                                                            </div>
                                                            <div class="modal-footer">
                                                                @can('tickets.cambiarEstado')
                                                                <form action="{{ route('tickets.cambiarEstado', $ticket->id) }}" method="POST">
                                                                    @csrf
                                                                  {{--   @method('PUT') --}}

                                                                    <div class="mb-3">
                                                                        <label for="estado_{{ $ticket->id }}" class="form-label"><strong>Cambiar Estado:</strong></label>
                                                                        <select name="estado" id="estado_{{ $ticket->id }}" class="form-select">
                                                                            <option value="1" {{ $ticket->estado == 1 ? 'selected' : '' }}>Abierto</option>
                                                                            <option value="2" {{ $ticket->estado == 2 ? 'selected' : '' }}>En Proceso</option>
                                                                            <option value="3" {{ $ticket->estado == 3 ? 'selected' : '' }}>Resuelto</option>
                                                                            <option value="4" {{ $ticket->estado == 4 ? 'selected' : '' }}>Cerrado</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                                                    </div>
                                                                </form>
                                                                @endcan
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    </div>
                                </div>

                              </div>
                            </div>
                            <!-- /.card -->
                          </div>
                          <div id="spinner-comentario" style="display:none; text-align:center; margin-top: 10px;">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Enviando...</span>
                            </div>
                            <p>Enviando comentario...</p>
                        </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- CSS para fade/slide --}}
<style>
    html, body {
        min-height: 100vh;
    }

    body {
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        flex: 1;
        background-color: #3c8dbc !important; /* Color azul de AdminLTE */
        min-height: 100vh !important;
    }

    .fade-table {
        max-height: 0;
        /* overflow: hidden; */
        opacity: 0;
        transition: all 0.5s ease;
    }
    .fade-table.show {
        max-height: 1000px;
        opacity: 1;
        margin-top: 20px;
    }
    .texto-limitado {
        /* width: 150px; */
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Asegurar que las cards tengan fondo blanco */
    .card {
        background-color: white;
    }
</style>

{{-- Scripts --}}
@section('js')
    {{-- Bootstrap Bundle con Popper --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        // Mostrar/Ocultar con animación
        const CSRF_TOKEN = '{{ csrf_token() }}';

        function enviar() {
            const btnEnviar = $('#btn-enviar-comentario');
            btnEnviar.prop('disabled', false    )
                             .html('<i class="fas fa-spinner fa-spin"></i> Enviando comentario...');

                             return true;
            }
        $(document).ready(function() {
            // Variables para almacenar las instancias de las tablas
            let tablaActivos;
            let tablaCerrados;

            // Configuración común para ambas tablas
            const configTabla = {
                "scrollX": true,
                "autoWidth": false,
                "ordering": false,
                "order": [[0, "desc"]],
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Todos"]],
                "responsive": false,
                "columnDefs": [
                    { "width": "auto", "targets": 0 },  // Nro - ajuste automático
                    { "width": "150px", "targets": 1 }, // Usuario
                    { "width": "200px", "targets": 2 }, // Título
                    { "width": "120px", "targets": 3 }, // Categoría
                    { "width": "100px", "targets": 4 }, // Prioridad
                    { "width": "100px", "targets": 5 }, // Estado
                    { "width": "120px", "targets": 6 }, // Fecha
                    { "width": "200px", "targets": 7 }  // Acciones
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json",
                    "lengthMenu": "Mostrar _MENU_ registros",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "search": "Buscar:",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                }
            };

            // Inicializar las tablas
            tablaActivos = $('#tablaActivos').DataTable(configTabla);
            tablaCerrados = $('#tablaCerrados').DataTable(configTabla);

            // Función para ajustar las tablas
            function ajustarTablas() {
                setTimeout(function() {
                    tablaActivos.columns.adjust();
                    tablaCerrados.columns.adjust();
                }, 200);
            }

            // Evento para cuando se muestra una pestaña
            $('a[data-toggle="pill"]').on('shown.bs.tab', function (event) {
                ajustarTablas();
            });

            // También ajustar cuando la tabla se hace visible por primera vez
            document.getElementById('btnMostrarTickets').addEventListener('click', function() {
                var tabla = document.getElementById('tablaTickets');
                tabla.classList.toggle('show');

                if (tabla.classList.contains('show')) {
                    this.innerHTML = '<i class="fas fa-times-circle"></i> Ocultar Tickets';
                    ajustarTablas();
                } else {
                    this.innerHTML = '<i class="fas fa-ticket-alt"></i> Mis Tickets';
                }
            });

            // Ajustar las tablas cuando la ventana cambie de tamaño
            $(window).on('resize', ajustarTablas);

            // Ajuste inicial
            ajustarTablas();

            // Inicializar los modales de Bootstrap
            var historialModal = new bootstrap.Modal(document.getElementById('historialModal'));

            // Función para cargar el historial
            function cargarHistorial(ticketId) {
                console.log('=== DEBUG HISTORIAL ===');
                console.log('Ticket ID recibido:', ticketId);

                const baseUrl = "{{ url('/') }}";
                const url = `${baseUrl}/tickets/${ticketId}/historial`;

                console.log('URL base:', baseUrl);
                console.log('URL completa:', url);

                // Mostrar spinner
                document.getElementById('historialModalBody').innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                    </div>
                `;

                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Datos recibidos:', data);
                    document.getElementById('historialModalBody').innerHTML = data.html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('historialModalBody').innerHTML = `
                        <div class="alert alert-danger">
                            Error al cargar el historial: ${error.message}
                        </div>
                    `;
                });
            }

            // Exponer la función globalmente
            window.cargarHistorial = cargarHistorial;
        });

        $(document).ready(function () {
            $(document).on('click', '.cambiar-estado-dropdown .dropdown-item', function (e) {
                e.preventDefault();

                let estado = $(this).data('estado');
                let menu = $(this).closest('.cambiar-estado-dropdown');
                let ticketId = menu.data('id');
                let url = menu.data('url');
                let btn = menu.prev('.dropdown-toggle');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        estado: estado,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        const estadoTexto = {
                            1: 'Abierto',
                            2: 'En Proceso',
                            3: 'Resuelto',
                            4: 'Cerrado'
                        };

                        btn.text(estadoTexto[estado]);
                        $('tr[data-id="' + ticketId + '"]').find('.estado-texto').text(estadoTexto[estado]);
                    },
                    error: function () {
                        alert('Error al actualizar el estado');
                    }
                });
            });
        });

        // Función para cargar comentarios
        function cargarComentarios(ticketId) {
            console.log('=== DEBUG COMENTARIOS ===');
            console.log('Ticket ID recibido:', ticketId);

            const baseUrl = "{{ url('/') }}";
            const url = `${baseUrl}/tickets/${ticketId}/comentarios`;

            console.log('URL base:', baseUrl);
            console.log('URL completa:', url);

            // Mostrar spinner
            document.getElementById('comentariosModalBody').innerHTML = `
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            `;

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data);
                document.getElementById('comentariosModalBody').innerHTML = data.html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('comentariosModalBody').innerHTML = `
                    <div class="alert alert-danger">
                        Error al cargar los comentarios: ${error.message}
                    </div>
                `;
            });
        }

        // Exponer la función globalmente
        window.cargarComentarios = cargarComentarios;

        // Event delegation para elementos dinámicos del modal de comentarios
        $(document).on('change', '#imageFilesComentario', function() {
            console.log('Archivos seleccionados en modal:', this.files.length);
            if (typeof handleFileSelection === 'function') {
                handleFileSelection(this, 'fileInputCompactComentario');
            }
        });

        // ===== FUNCIONES PARA MODAL DE COMENTARIOS =====

        // Clase para manejar compresión de archivos
        class ImageCompressor {
            constructor(options = {}) {
                this.compressionQuality = options.quality || 0.8;
                this.maxWidth = options.maxWidth || 1920;
                this.maxHeight = options.maxHeight || 1080;
                this.maxFileSize = options.maxFileSize || 5 * 1024 * 1024; // 5MB
            }

            async compressImages(files) {
                const processedFiles = [];
                for (const file of files) {
                    if (!this.isValidFile(file)) {
                        console.warn(`Archivo ${file.name} no es válido`);
                        continue;
                    }
                    try {
                        if (this.isImage(file)) {
                            const compressedFile = await this.compressImage(file);
                            processedFiles.push(compressedFile);
                        } else {
                            processedFiles.push(file);
                        }
                    } catch (error) {
                        console.error(`Error procesando ${file.name}:`, error);
                        processedFiles.push(file);
                    }
                }
                return processedFiles;
            }

            compressImage(file) {
                return new Promise((resolve, reject) => {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const img = new Image();

                    img.onload = () => {
                        try {
                            const { width, height } = this.calculateDimensions(img.width, img.height);
                            canvas.width = width;
                            canvas.height = height;
                            ctx.drawImage(img, 0, 0, width, height);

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

            isValidFile(file) {
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                return validTypes.includes(file.type) && file.size <= this.maxFileSize;
            }

            isImage(file) {
                return file.type.startsWith('image/');
            }

            isPdf(file) {
                return file.type === 'application/pdf';
            }

            getCompressionStats(originalFiles, processedFiles) {
                const originalSize = originalFiles.reduce((sum, file) => sum + file.size, 0);
                const processedSize = processedFiles.reduce((sum, file) => sum + file.size, 0);

                return {
                    originalSize,
                    compressedSize: processedSize,
                    savedBytes: originalSize - processedSize,
                    compressionRatio: originalSize > 0 ? ((originalSize - processedSize) / originalSize * 100).toFixed(1) : 0
                };
            }
        }

        // Funciones de manejo de archivos
        async function handleFileSelection(input, containerId) {
            const files = Array.from(input.files);
            if (files.length === 0) return;

            showLoading(containerId, true);

            const compressor = new ImageCompressor();
            const processedFiles = await compressor.compressImages(files);
            const stats = compressor.getCompressionStats(files, processedFiles);

            const dt = new DataTransfer();
            processedFiles.forEach(file => dt.items.add(file));
            input.files = dt.files;

            updateFileDisplay(input, containerId, stats);
            showLoading(containerId, false);
        }

        function updateFileDisplay(input, containerId, stats = null) {
            const container = document.getElementById(containerId);
            const files = Array.from(input.files);

            console.log('updateFileDisplay llamada con:', containerId, 'archivos:', files.length);

            updateCompactDisplay(container, files, stats);

            const thumbnailsId = containerId.replace('fileInputCompact', 'thumbnails');
            createThumbnails(files, document.getElementById(thumbnailsId));

            const fileListId = containerId.replace('fileInputCompact', 'selectedFilesList');
            console.log('Calculando fileListId:', fileListId);
            createFileList(files, fileListId, input);

            if (stats) {
                const compressionInfoId = containerId.replace('fileInputCompact', 'compressionInfo');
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
                textElement.textContent = `${files.length} archivo${files.length > 1 ? 's' : ''} seleccionado${files.length > 1 ? 's' : ''}`;
            } else {
                container.classList.remove('has-files');
                countElement.style.display = 'none';
                textElement.textContent = 'Seleccionar archivos...';
            }
        }

        function createThumbnails(files, container) {
            if (!container) return;
            container.innerHTML = '';

            files.forEach((file, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = 'preview-thumbnail';

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        thumbnail.innerHTML = `
                            <img src="${e.target.result}" alt="Preview">
                            <button type="button" class="remove-thumb" onclick="removeFileComentario(${index})">
                                <i class="bi bi-x"></i>
                            </button>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    thumbnail.innerHTML = `
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f8f9fa; color: #dc3545;">
                            <i class="bi bi-file-earmark-pdf" style="font-size: 24px;"></i>
                        </div>
                        <button type="button" class="remove-thumb" onclick="removeFileComentario(${index})">
                            <i class="bi bi-x"></i>
                        </button>
                    `;
                }

                container.appendChild(thumbnail);
            });
        }

        function createFileList(files, containerId, inputElement) {
            const container = document.getElementById(containerId);

            let listContainerId;
            if (containerId === 'selectedFilesListComentario') {
                listContainerId = 'fileListComentario';
            } else {
                listContainerId = containerId.replace('selectedFilesList', 'fileList');
            }

            const listContainer = document.getElementById(listContainerId);

            if (!container || !listContainer) {
                console.log('Contenedores no encontrados:', containerId, listContainerId);
                return;
            }

            if (files.length === 0) {
                container.style.display = 'none';
                return;
            }

            container.style.display = 'block';
            listContainer.innerHTML = '';

            console.log('Creando lista con', files.length, 'archivos');

            files.forEach((file, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';

                const isPdf = file.type === 'application/pdf';
                const icon = isPdf ? 'bi-file-earmark-pdf' : 'bi-image';
                const iconColor = isPdf ? 'text-danger' : 'text-primary';

                fileItem.innerHTML = `
                    <div class="file-info">
                        <div class="file-icon">
                            <i class="bi ${icon} ${iconColor}"></i>
                        </div>
                        <div class="file-details">
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${formatFileSize(file.size)}</div>
                        </div>
                    </div>
                    <button type="button" class="remove-file-btn" onclick="removeFileFromList(${index}, '${inputElement.id}')">
                        <i class="bi bi-x"></i>
                    </button>
                `;

                listContainer.appendChild(fileItem);
            });
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function removeFileFromList(index, inputId) {
            const input = document.getElementById(inputId);
            if (!input) return;

            const files = Array.from(input.files);

            const dt = new DataTransfer();
            files.forEach((file, i) => {
                if (i !== index) {
                    dt.items.add(file);
                }
            });

            input.files = dt.files;

            const containerId = inputId.replace('imageFiles', 'fileInputCompact');
            updateFileDisplay(input, containerId);
        }

        function removeFileComentario(index) {
            removeFileFromList(index, 'imageFilesComentario');
        }

        function showCompressionInfo(infoId, stats) {
            const infoElement = document.getElementById(infoId);
            if (infoElement && stats.compressionRatio > 0) {
                infoElement.style.display = 'block';
                infoElement.innerHTML = `
                    <i class="bi bi-check-circle me-1"></i>
                    Compresión aplicada: ${stats.compressionRatio}% de reducción
                `;
            }
        }

        function showLoading(containerId, show) {
            const container = document.getElementById(containerId);
            if (!container) return;

            const label = container.querySelector('.file-input-label');
            if (!label) return;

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

        // Exponer funciones globalmente
        window.handleFileSelection = handleFileSelection;
        window.updateFileDisplay = updateFileDisplay;
        window.createFileList = createFileList;
        window.removeFileFromList = removeFileFromList;
        window.removeFileComentario = removeFileComentario;
    </script>

@endsection

{{-- DataTables CSS --}}
@section('css')
    <style>
        /* Estilos para modal de comentarios */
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <style>
        .table-responsive {
            width: 100%;
            margin-bottom: 1rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .texto-limitado {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Estilos específicos para los encabezados y celdas */
        .table th, .table td {
            white-space: nowrap;
            min-width: 100px; /* Ancho mínimo base */
            padding: 8px;
            vertical-align: middle;
        }

        /* La primera columna (Nro) se ajusta al contenido */
        .table th:first-child,
        .table td:first-child {
            width: auto !important;
            min-width: auto !important;
            white-space: nowrap;
        }

        /* Anchos específicos para las demás columnas (th y td) */
        .table th:nth-child(2), .table td:nth-child(2) { min-width: 100px; width: 150px; } /* Usuario */
        .table th:nth-child(3), .table td:nth-child(3) { min-width: 200px; width: 200px; } /* Título */
        .table th:nth-child(4), .table td:nth-child(4) { min-width: 80px; width: 120px; } /* Categoría */
        .table th:nth-child(5), .table td:nth-child(5) { min-width: 80px; width: 100px; } /* Prioridad */
        .table th:nth-child(6), .table td:nth-child(6) { min-width: 70px; width: 100px; } /* Estado */
        .table th:nth-child(7), .table td:nth-child(7) { min-width: 100px; width: 120px; } /* Fecha */
        .table th:nth-child(8), .table td:nth-child(8) { min-width: 180px; width: 200px; } /* Acciones */

        @media screen and (max-width: 768px) {
            .dataTables_wrapper {
                overflow-x: auto;
            }

            .table {
                width: 100% !important;
            }

            .texto-limitado {
                max-width: 100px;
            }
        }

        /* Asegurar consistencia en el diseño de ambas tablas */
        #tablaActivos, #tablaCerrados {
            width: 100% !important;
        }

        .dataTables_wrapper {
            width: 100%;
        }
    </style>
@endsection

@endsection

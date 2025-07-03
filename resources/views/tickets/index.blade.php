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

                                                                    {{-- Si querés, mostramos imágenes adjuntas (si hay) --}}
                                                                    @if ($ticket->adjuntos->count() > 0)
                                                                        <hr>
                                                                        <h5>Imágenes Adjuntas</h5>
                                                                        <div class="row">
                                                                            @foreach ($ticket->adjuntos as $adjunto)
                                                                                <div class="col-md-4 mb-3">
                                                                                    <a href="{{ asset('storage/' . $adjunto->archivo) }}" download>
                                                                                        <img src="{{ asset('storage/' . $adjunto->archivo) }}" class="img-fluid rounded" style="cursor: pointer;" title="Haz clic para descargar">
                                                                                    </a>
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

                                                                {{-- Si querés, mostramos imágenes adjuntas (si hay) --}}
                                                                @if ($ticket->adjuntos->count() > 0)
                                                                    <hr>
                                                                    <h5>Imágenes Adjuntas</h5>
                                                                    <div class="row">
                                                                         @foreach ($ticket->adjuntos as $adjunto)
                                                                            <div class="col-md-4 mb-3">
                                                                                <a href="{{ asset('storage/' . $adjunto->archivo) }}" download>
                                                                                    <img src="{{ asset('storage/' . $adjunto->archivo) }}" class="img-fluid rounded" style="cursor: pointer;" title="Haz clic para descargar">
                                                                                </a>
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
    </script>

@endsection

{{-- DataTables CSS --}}
@section('css')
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

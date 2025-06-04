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
                                    <div class="">
                                        <table id="tablaActivos" class="table table-striped table-bordered table-hover tablaIndex">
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
                                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#historialModal" onclick="cargarHistorial('{{ $ticket->id }}')">
                                                                Historial
                                                            </button>
                                                            @can('tickets.cambiarEstado')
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
                                                            @endcan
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
                                    <div class="">
                                        {{-- Tabla de Tickets Cerrados --}}

                                    <table id="tablaCerrados" class="table table-striped table-bordered table-hover tablaIndex">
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

                                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#historialModal" onclick="cargarHistorial('{{ $ticket->id }}')">
                                                            Historial
                                                        </button>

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
                                                        @endcan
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
    {{-- FontAwesome (iconos) ya lo trae AdminLTE --}}

    {{-- DataTables --}}
    <!-- Bootstrap Bundle con Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="{{ asset('js/datatables.min.js') }}"></script>

    <script>
        // Mostrar/Ocultar con animación
        const CSRF_TOKEN = '{{ csrf_token() }}';

        $(document).ready(function() {
            // Inicializar los modales de Bootstrap
            var myModal = new bootstrap.Modal(document.getElementById('historialModal'));

            // Manejador para los botones de historial
            $(document).on('click', '[data-bs-target="#historialModal"]', function(e) {
                e.preventDefault();
                myModal.show();
            });

            document.getElementById('btnMostrarTickets').addEventListener('click', function() {
                var tabla = document.getElementById('tablaTickets');
                tabla.classList.toggle('show');

                if (tabla.classList.contains('show')) {
                    this.innerHTML = '<i class="fas fa-times-circle"></i> Ocultar Tickets';
                } else {
                    this.innerHTML = '<i class="fas fa-ticket-alt"></i> Mis Tickets';
                }
            });
        });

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
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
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
                document.getElementById('historialModalBody').innerHTML = data.html;
                document.getElementById('historialModalLabel').textContent = `Historial del Ticket #${data.ticket.id}`;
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

        var $j = jQuery.noConflict();
        $j(document).ready(function() {
            $j('.tablaIndex').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],

                "order": [[0, "desc"]]
            });
        });

    </script>

@endsection

{{-- DataTables CSS --}}
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endsection

@endsection

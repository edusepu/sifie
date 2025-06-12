<div class="modal fade" id="showModalNew" tabindex="-1" role="dialog" aria-labelledby="showModalNewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showModalNewLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body">

                    <div class="card">
                        <div>
                            <div class="card-header" style=" color: #eeeeee;   background-color: gray;">
                                <h5>Solicitud Número: <strong>{{$ticket->id}}</strong>
                                </h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Acción</th>
                                    <th>Usuario</th>
                                    <th style="">Fecha</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                        @isset($colecciones)
                                        @php
                                            $cont=1;
                                        @endphp
                                        @forelse($colecciones as $actividad)
                                            <tr>
                                                <td>{{ $cont++ }}</td>
                                                <td>{{$actividad['accion']}}</td>
                                                <td>{{ $actividad['usuario'] }}</td>
                                                <td> {{ $actividad['fecha_creacion']->format('d-m-Y H:i') }}Hs</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">No hay actividades disponibles.</td>
                                            </tr>
                                        @endforelse
                                    @endisset
                                    </tbody>
                                    </table>

                            </div>


                        </div>
                    </div>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">Comfffffffffffentarios</h3>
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
                                    </div>
                                </div>
                            @endforeach

                            <!-- Formulario para nuevo comentario -->
                            <form action="{{ route('tickets.comentarios.store', $ticket) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="comentario">Nuevo comenssstario</label>
                                    <textarea class="form-control @error('comentario') is-invalid @enderror"
                                              id="comentario"
                                              name="comentario"
                                              rows="3"
                                              required></textarea>
                                    @error('comentario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Enviar comentario</button>
                            </form>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <div>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>

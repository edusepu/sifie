<div class="modal fade" id="showModalNew" tabindex="-1" role="dialog" aria-labelledby="showModalNewLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showModalNewLabel">{{$titulo}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body">

                    <div class="card">
                        <div>
                            <div class="card-header" style=" color: #eeeeee;   background-color: gray;">
                                <h5>Solicitud Número: <strong>{{$data->id}}</strong>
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

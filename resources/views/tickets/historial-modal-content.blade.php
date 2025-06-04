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
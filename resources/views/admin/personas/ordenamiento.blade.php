@extends('adminlte::page')

@section('title', 'Administración Personas')
@push('css')
 <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
@endpush
@section('content_header')
    <h1>Administración de Personas</h1>
@stop

@section('content')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="container">
    <h1>Ordenamiento por Antigüedad</h1>

    <div class="form-group">
        <label for="grado_id">Selecciona un Grado:</label>
        <select id="grado_id" class="form-control">
            <option value="">Seleccione un grado</option>
            @foreach($grados as $grado)
                <option value="{{ $grado ? $grado->id : ''  }}">{{ $grado ? $grado->descripcion : ''}}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-4">
        <table class="table table-striped" id="personasTable" style="display:none;">
            <thead>
                <tr>
                    <th>Nombre</th>                    
                    <th>DNI</th>
                    <th>Antigüedad</th>
                    <th>Acciones</th>

                </tr>
            </thead>
            <tbody>
                <!-- Los datos se llenarán dinámicamente -->
            </tbody>
        </table>
    </div>
</div>



<script>
    document.getElementById('grado_id').addEventListener('change', function () {
        const gradoId = this.value;
        if (gradoId) {
            fetchPersonasByGrado(gradoId);
        } else {
            document.getElementById('personasTable').style.display = 'none';
        }
    });

    function fetchPersonasByGrado(gradoId) {
    fetch('{{ route('personas.getPersonasByGrado') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ grado_id: gradoId })
    })
    .then(response => response.json())
    .then(data => {
        const tbody = document.querySelector('#personasTable tbody');
        tbody.innerHTML = '';

        if (data.length > 0) {
            document.getElementById('personasTable').style.display = '';
            data.forEach(persona => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${persona.nombre} ${persona.apellido}</td>
                    <td>${persona.dni}</td>
                    <td>${persona.antiguedad}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="swapAntiguedad(${persona.id}, 'up')">⬆️</button>
                        <button class="btn btn-sm btn-outline-primary" onclick="swapAntiguedad(${persona.id}, 'down')">⬇️</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        } else {
            document.getElementById('personasTable').style.display = 'none';
        }
    });
}

function swapAntiguedad(personaId, direccion) {
    fetch('{{ route('personas.swapAntiguedad') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ persona_id: personaId, direccion: direccion })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Recargar la lista de personas para reflejar los cambios sin recargar la página
            const gradoId = document.getElementById('grado_id').value;
            fetchPersonasByGrado(gradoId);
        } else {
            alert(data.message);
        }
    });
}



</script>
@endsection




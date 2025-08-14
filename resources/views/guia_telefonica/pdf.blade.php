<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía Telefónica - {{ date('d/m/Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.2;
            margin: 0;
            padding: 20px;
        }

                .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .logo-container {
            margin-bottom: 15px;
        }

        .logo {
            width: 80px;
            height: auto;
            max-height: 80px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #333;
            line-height: 1.2;
        }

        .header .subtitle {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }


                .department-separator {
            height: 8px;
            background-color: transparent;
        }

                .table th {
            background-color: #d0d0d0;
            border: 1px solid #333;
            padding: 6px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }

        .table td {
            border: 1px solid #333;
            padding: 4px 6px;
            text-align: left;
            font-size: 10px;
            vertical-align: middle;
        }




        .department-header {
            background-color: #e8e8e8;
            font-weight: bold;
            font-size: 12px;
            text-align: center;
            border: 1px solid #333;
            padding: 8px;
            color: #333;
            text-transform: uppercase;
        }

        .person-row {
            background-color: #ffffff;
        }

        .office-row {
            background-color: #f8f9fa;
        }

        .office-row td {
            font-style: italic;
        }

                .number-col {
            width: 12%;
            text-align: center;
            font-weight: bold;
        }

                .grade-col {
            width: 15%;
            text-align: center;
        }

        .name-col {
            width: 28%;
        }

        .position-col {
            width: 45%;
        }

        .page-break {
            page-break-before: always;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            <img src="{{ public_path('imagenes/Escudo FIE + EJERCITO.png') }}" alt="Logo FIE" class="logo">
        </div>
        <h1>GUÍA TELEFÓNICA DE LA FACULTAD DE INGENIERÍA DEL EJÉRCITO</h1>
                               {{--  <div class="subtitle">
            Fecha de emisión: {{ date('d/m/Y') }} | Total de entidades: {{ $departamentosPrincipales->sum(function($deptPrincipal) {
                return $deptPrincipal->todasPersonas->count() + $deptPrincipal->todasOficinas->count();
            }) }}
        </div> --}}
    </div>

                    @foreach($departamentosPrincipales as $departamentoPrincipal)
        @if($departamentoPrincipal->todasPersonas->count() > 0 || $departamentoPrincipal->todasOficinas->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <td colspan="4" class="department-header">
                            {{ strtoupper($departamentoPrincipal->descripcion) }}
                        </td>
                    </tr>
                    <tr>
                        <th class="number-col">Interno</th>
                        <th class="grade-col">Grado Cat.</th>
                        <th class="name-col">Apellido y Nombre</th>
                        <th class="position-col">Cargo / Puesto de Trabajo</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Encabezado del departamento principal dentro de la tabla -->


                    <!-- Personas del departamento principal y subdepartamentos -->
                    @foreach($departamentoPrincipal->todasPersonas as $persona)
                        <tr class="person-row">
                            <td class="number-col">{{ $persona->interno ?? '-' }}</td>
                            <td class="grade-col">
                                @if($persona->grado)
                                    {{ $persona->grado->abreviatura ?? $persona->grado->descripcion }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="name-col">
                                {{ $persona->apellido }}, {{ $persona->nombre }}
                            </td>
                            <td class="position-col">
                                {{ $persona->cargo ?? 'Sin cargo especificado' }}
                            </td>
                        </tr>
                    @endforeach

                    <!-- Oficinas del departamento principal y subdepartamentos -->
                    @foreach($departamentoPrincipal->todasOficinas as $oficina)
                        <tr class="office-row">
                            <td class="number-col">{{ $oficina->interno ?? '-' }}</td>
                            <td class="grade-col">OFICINA</td>
                            <td class="name-col">
                                {{ $oficina->nombre }}
                            </td>
                            <td class="position-col">
                                {{ $oficina->descripcion_corta ?? 'Sin descripción' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if(!$loop->last)
                <div class="department-separator"></div>
            @endif
        @endif
    @endforeach

    <div class="footer">
        <p>Documento generado automáticamente el {{ date('d/m/Y H:i:s') }}</p>
        <p>Facultad de Ingeniería del Ejército - Sistema SIFIE</p>
    </div>
</body>
</html>

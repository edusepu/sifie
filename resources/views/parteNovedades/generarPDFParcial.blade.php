<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        table {
            border-collapse: collapse;

        }

        th,
        td {
            border: 1px solid #dddddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;

        }

        span {
            font-size: 12px;
        }

        h1 {
            font-size: 16px;
        }

        h2 {
            font-size: 14px;
        }

        .cantidadesOfSubSol p {
            font-size: 14px;
        }
    </style>
</head>

<body>

    <body>
        <div class="d-flex" style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin-left: 1.5em; margin-bottom:0;">EJÉRCITO ARGENTINO<span style="margin-left: 12.8em">"Año de
                    la Defensa de
                    la Vida, la Libertad y la Propiedad"</span></h1>
        </div>
        <div>
            <h2 style="margin-left:1em; margin-top:0">Facultad de Ingeniería del Ejército</h2>
        </div>

        <h1 style="text-align: center; margin-top:2em"><u>PARTE DE NOVEDADES DEL DÍA {{ $fecha_actual_parte2 }}</u></h1>

        <div class="cantidadesOfSubSol">
            <p>Oficiales: <span style="margin-left: 2.5em">FE: {{ $totalesPorTipo->total_of_FE ?? 0 }}</span>
                <span style="margin-left: 3em">P: {{ $totalesPorTipo->total_of_Presente ?? 0}}</span>
                <span style="margin-left: 3em">A: {{ $totalesPorTipo->total_of_Ausente ?? 0}}</span>
            </p>

            <p>Suboficiales:<span style="margin-left: 1.27em">FE: {{ $totalesPorTipo->total_subof_FE ?? 0 }}</span>
                <span style="margin-left: 3em">P: {{ $totalesPorTipo->total_subof_Presente ?? 0 }}</span>
                <span style="margin-left: 3.22em">A: {{ $totalesPorTipo->total_subof_Ausente ?? 0 }}</span>
            </p>

            <p>Soldados: <span
                    style="margin-left: 2.5em">FE:{{ $totalesPorTipo->total_SV_FE ?? 0 }}</span>
                <span style="margin-left: 3.22em">P: {{ $totalesPorTipo->total_SV_Presente ?? 0 }}</span>
                <span style="margin-left: 2.98em">A: {{ $totalesPorTipo->total_SV_Ausente ?? 0 }}</span>
            </p>
            <p style="margin-bottom:3em">Civiles:
            <span style="margin-left: 1.27em">FE:{{ $totalesPorTipo->total_Civiles_FE ?? 0 }}</span>
            <span style="margin-left: 3.22em">P: {{ $totalesPorTipo->total_Civiles_Presente ?? 0 }}</span>
            <span style="margin-left: 2.98em">A: {{ $totalesPorTipo->total_Civiles_Ausente ?? 0 }}</span>
        </p>
        </div>
        <div style="text-align: center;">
            <table style="margin: auto; width:100%">
                <thead>
                    <tr>
                        <th>NRO</th>
                        <th>GRADO</th>
                        <th style="display:none">Arm -Esp</th>
                        <th>APELLIDO Y NOMBRE</th>
                        <th>Novedades</th>
                        <th>Obs</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" style="text-align: center;">OFICIALES</td>
                    </tr>
                    @foreach ($oficiales as $index => $parte_novedad)
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td style="text-align: center">{{ $parte_novedad->persona->grado->abreviatura }}</td>
                            <td style="display:none">{{ $parte_novedad->persona->tipoArma }}</td>
                            <td>{{ $parte_novedad->persona->apellido }}, {{ $parte_novedad->persona->nombre }} </td>
                            <td style="text-align: center">{{ $parte_novedad->presente==1 ? 'P' : 'A' }}</td>
                            <td>{{ $parte_novedad->novedad }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="5" style="text-align: center;">SUBOFICIALES</td>
                    </tr>
                    @foreach ($suboficiales as $index => $parte_novedad)
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td style="text-align: center">{{ $parte_novedad->persona->grado->abreviatura }}</td>
                            <td style="display:none">{{ $parte_novedad->persona->tipoArma }}</td>
                            <td>{{ $parte_novedad->persona->apellido }}, {{ $parte_novedad->persona->nombre }} </td>
                            <td style="text-align: center">{{ $parte_novedad->presente==1 ? 'P' : 'A' }}</td>
                            <td>{{ $parte_novedad->novedad }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="5" style="text-align: center;">SOLDADOS VOLUNTARIOS</td>
                    </tr>
                    @foreach ($soldados_voluntarios as $index => $parte_novedad)
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td style="text-align: center">{{ $parte_novedad->persona->grado->abreviatura }}</td>
                            <td style="display:none">{{ $parte_novedad->persona->tipoArma }}</td>
                            <td>{{ $parte_novedad->persona->apellido }}, {{ $parte_novedad->persona->nombre }} </td>
                            <td style="text-align: center">{{ $parte_novedad->presente==1 ? 'P' : 'A' }}</td>
                            <td>{{ $parte_novedad->novedad }}</td>

                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="5" style="text-align: center;">PERSONAL CIVIL</td>
                    </tr>
                    @foreach ($civiles as $index => $parte_novedad)
                        <tr>
                            <td style="text-align: center">{{ $index + 1 }}</td>
                            <td style="text-align: center"></td>
                            <td style="display:none"></td>
                            <td>{{ $parte_novedad->persona->apellido }}, {{ $parte_novedad->persona->nombre }} </td>
                            <td style="text-align: center">{{ $parte_novedad->presente==1 ? 'P' : 'A' }}</td>
                            <td>{{ $parte_novedad->novedad }}</td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        </div>




        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>

</html>

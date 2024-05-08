<!DOCTYPE html>
<html>
<head>
    <title>Imprimir Tarjetas Seleccionadas</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .columna {
            height: 360px;
            width: 276px;
            border: 1px solid #000;
            margin-left: 40px;
            margin-bottom: 16px;
        }
        p {
            text-align: center;
            margin: 0;
        }
        @media print {
            .btn-imprimir {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center">
                <button onclick="window.print()" class="btn btn-primary btn-imprimir">Imprimir</button>
            </div>
        </div>
        <div class="row">
            @foreach ($tarjetas as $tarjeta)
                @if (file_exists(storage_path('app/public/fotos/' . $tarjeta->dni . '.jpg')))
                <div class="card columna">
                    <div class="card-header" style="background: white; padding:2px 10px;">
                        <div class="row align-items-center">
                            <div class="col-2 text-center">
                                <div class="">
                                    <img src="{{ asset('imagenes/Logo-EST-vector.png') }}" alt="Logo" style="max-height: 40px; max-width: 50px">
                                </div>
                            </div>
                            <div class="col-10 text-center">
                                <img src="{{ asset('imagenes/banner.png') }}" alt="Logo" style="max-height: 50px; width: 200px">
                            </div>
                        </div>
                    </div>

                    <div class="card-body" style="padding-top: 10px">
                        <div class="col-12 text-center">
                            <img style="height: 160px; width: 160px" src="{{ asset('storage/fotos/' . $tarjeta->dni . '.jpg') }}" alt="Foto de tarjeta">
                        </div>
                    </div>
                    <div class="card-footer" style="background: {{$tarjeta->tipoPersona->color}}">
                        <p class="card-text">{{ $tarjeta->tipoPersona->descripcion}}</p>
                        <p class="card-text">{{$tarjeta->apellido}}</p>
                        <p class="card-text">{{ $tarjeta->nombre }}</p>
                        <p class="card-text">DNI: {{ $tarjeta->dni }}</p>
                        <p class="card-text" style="font-size: 10px">En caso de extravío llamar al 4779-3300</p>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</body>
</html>

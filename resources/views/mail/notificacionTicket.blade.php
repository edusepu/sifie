<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificación SIFIE</title>
</head>
<body>
    <p>Hola, </p>
    <p>{{ $mensaje }} </p>
    <p>El ticket fue creado por {{ $ticket->usuario->name }} y tiene el siguiente contenido:</p>
    <p><strong>Título:</strong> {{ $ticket->titulo }}</p>
    <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
    <p><strong>Fecha de Creación:</strong> {{ $ticket->created_at }}</p>
    
    <a href="{{ url('/tickets') }}">Ver Nuevo Ticket</a>


</body>
</html>

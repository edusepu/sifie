<!DOCTYPE html>
<html>
<head>
    <!-- Aquí coloca tus etiquetas de encabezado comunes, como metadatos, enlaces a CSS y scripts -->
</head>
<body>
    <div class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- Contenido del encabezado del modal -->
                </div>
                <div class="modal-body">
                    @yield('modal_content') <!-- Aquí se incluirá el contenido específico de cada modal -->
                </div>
                <div class="modal-footer">
                    <!-- Contenido del pie del modal -->
                </div>
            </div>
        </div>
    </div>

    <!-- Incluye tus scripts JavaScript comunes, como jQuery y Bootstrap -->
</body>
</html>


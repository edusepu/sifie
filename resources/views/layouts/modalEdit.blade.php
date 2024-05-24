<div class="modal fade" id="showModalNew" tabindex="-1" role="dialog" aria-labelledby="showModalNewLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 800px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="showModalNewLabel">{{$titulo}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Aquí se cargarán los datos de edición -->
                @include($vista)
            </div>
        </div>
    </div>
</div>

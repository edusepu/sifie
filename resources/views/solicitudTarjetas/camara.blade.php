<div class="modal fade" id="camaraModal" tabindex="-1" role="dialog" aria-labelledby="camaraModal" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 550px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="camaraModalLabel">Foto para Credencial de Ingreso</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-body">
                    <div class="" style="text-align: center">
                        <div id="my_camera"></div>
                        <br/>

                        <button type="button" class="btn btn-primary" value="Take Snapshot" data-dismiss="modal" aria-label="Cerrar" onClick="take_snapshot()">
                            Tomar Foto
                        </button>
                        <input type="file" name="fileInput" id="fileInput" style="display: none;">
                        <button type="button" class="btn btn-primary m-2" onclick="openFileInput()">
                            Cargar desde PC
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function openFileInput() {
        document.getElementById('fileInput').click();
    }

    /* document.getElementById('fileInput').addEventListener('change', function (e) {
        var file = e.target.files[0];

        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('results').innerHTML = '<img src="' + e.target.result + '" alt="Usuario" style="width: 50%;">';
                document.getElementById('image').value = e.target.result;
                $('#camaraModal').modal('hide');
            };
            reader.readAsDataURL(file);
        }
    }); */
    document.getElementById('fileInput').addEventListener('change', function (e) {
        var file = e.target.files[0];

        if (file) {
            var reader = new FileReader();
            reader.onload = function (event) {
                var img = new Image();
                img.src = event.target.result;

                img.onload = function () {
                    var canvas = document.createElement('canvas');
                    var ctx = canvas.getContext('2d');

                    var MAX_WIDTH = 600; // Define el ancho máximo deseado
                    var MAX_HEIGHT = 800; // Define el alto máximo deseado
                    var width = img.width;
                    var height = img.height;

                    if (width > height) {
                        if (width > MAX_WIDTH) {
                            height *= MAX_WIDTH / width;
                            width = MAX_WIDTH;
                        }
                    } else {
                        if (height > MAX_HEIGHT) {
                            width *= MAX_HEIGHT / height;
                            height = MAX_HEIGHT;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    var resizedImage = canvas.toDataURL('image/jpeg'); // Cambia 'image/jpeg' al formato deseado

                    document.getElementById('results').innerHTML = '<img src="' + resizedImage + '" alt="Usuario" style="width: 50%;">';
                    document.getElementById('image').value = resizedImage;
                    $('#camaraModal').modal('hide');
                };
            };
            reader.readAsDataURL(file);
        }
    });

</script>








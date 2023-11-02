var $j = jQuery.noConflict();

   $j(document).ready(function() {
    var table = $j('#guia-telefonica').DataTable({
            "rowGroup": {
                dataSrc: 5 // Índice de la columna por la que se agruparán las filas
            }
        
            });
       

    $j('#buscar').on('click', function() {
        var numero = $j('#numero').val();
        var gradoCat = $j('#grado-cat').val();
        var apellidoNombre = $j('#apellido-nombre').val();
        var cargoPuesto = $j('#cargo-puesto').val();

        table.column(1).search(numero).draw();
        table.column(2).search(gradoCat).draw();
        table.column(3).search(apellidoNombre).draw();
        table.column(4).search(cargoPuesto).draw();
        

    });

    $j('#limpiar').on('click', function() {
        $j('#numero').val("");
        $j('#grado-cat').val("");
        $j('#apellido-nombre').val("");
        $j('#cargo-puesto').val();

        table.search('').columns().search('').draw();
    });

    //modal
    document.addEventListener('DOMContentLoaded', function() {
        const btnEditar = document.querySelectorAll('.btn-editar');
        btnEditar.forEach(btn => {
            btn.addEventListener('click', function() {
                const datoId = this.getAttribute('data-id');
                const modalEditar = document.getElementById(`modalEditar${datoId}`);
                $j(modalEditar).modal('show'); // Utilizamos jQuery para abrir el modal
            });
        });
    });
  });

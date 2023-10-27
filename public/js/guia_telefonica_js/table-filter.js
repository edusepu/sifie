var $j = jQuery.noConflict();
jQuery(document).ready(function() {
    
    jQuery('#guia-telefonica').DataTable({
         "bPaginate": false,
         "language": {
            "zeroRecords": "No se han encontrado resultados "
          },
          responsive: true,
          "columnDefs":[
            {
                "targets": [],
                "visible": false,
            }            
             
        ]
    } );
    
    jQuery('#buscar').on('click', function() {
      
        var numero = jQuery('#numero').val();
        var gradoCat = jQuery('#grado-cat').val();
        var apellidoNombre = jQuery('#apellido-nombre').val();
        var cargoPuesto = jQuery('#cargo-puesto').val();   
      
      jQuery('#guia-telefonica').DataTable().column(1).search(numero).draw();
      jQuery('#guia-telefonica').DataTable().column(2).search(gradoCat).draw();
      jQuery('#guia-telefonica').DataTable().column(3).search(apellidoNombre).draw();
      jQuery('#guia-telefonica').DataTable().column(4).search(cargoPuesto).draw();
    });


    jQuery('#limpiar').on('click', function() {

          jQuery('#numero').val("");
          jQuery('#grado-cat').val("");
          jQuery('#apellido-nombre').val("");
          jQuery('#cargo-puesto').val("");

          jQuery('#guia-telefonica').DataTable().search('').columns().search('').draw();
      });
  });


//modal

document.addEventListener('DOMContentLoaded', function() {
  const btnEditar = document.querySelectorAll('.btn-editar');
  btnEditar.forEach(btn => {
      btn.addEventListener('click', function() {
          const datoId = this.getAttribute('data-id');
          const modalEditar = document.getElementById(`modalEditar${datoId}`);
          $(modalEditar).modal('show'); // Aquí utilizamos jQuery para abrir el modal
      });
  });
});


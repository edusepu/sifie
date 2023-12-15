var $j = jQuery.noConflict();

jQuery(document).ready(function() {
    jQuery('#guia-telefonica').DataTable({
            "rowGroup": {
                dataSrc: 5 // Índice de la columna por la que se agruparán las filas
            },"lengthChange": false,
            responsive:true,
            "dom": '<"top"f>tiete<"bottom"lip>',
            });
       

            jQuery('#buscar').on('click', function() {
      
                var numero = jQuery('#numero').val();
                var gradoCat = jQuery('#grado-cat').val();
                var apellidoNombre = jQuery('#apellido-nombre').val();
                var cargoPuesto = jQuery('#cargo-puesto').val();   
                
                var seleccionDepartamento = jQuery('#selectDepartamento option:selected').text();

            jQuery('#guia-telefonica').DataTable().column(1).search(numero).draw();
            jQuery('#guia-telefonica').DataTable().column(2).search(gradoCat).draw();
            jQuery('#guia-telefonica').DataTable().column(3).search(apellidoNombre).draw();
            jQuery('#guia-telefonica').DataTable().column(4).search(cargoPuesto).draw();
    
            if (seleccionDepartamento !== 'Seleccione Departamento') {
                jQuery('#guia-telefonica').DataTable().column(5).search("^" + seleccionDepartamento + "$", true, false).draw();
              }
              console.log("Numero:", numero);
              console.log("Grado Cat:", gradoCat);
              console.log("Apellido Nombre:", apellidoNombre);
              console.log("Cargo Puesto:", cargoPuesto);
              console.log("Seleccion Departamento:", seleccionDepartamento);
            });

            jQuery('#limpiar').on('click', function() {

                jQuery('#numero').val("");
                jQuery('#grado-cat').val("");
                jQuery('#apellido-nombre').val("");
                jQuery('#cargo-puesto').val("");
                jQuery('#selectDepartamento').val("");
                jQuery('#guia-telefonica').DataTable().search('').columns().search('').draw();
            });
        });
   
    

//Modal Editar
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

//Modal Nuevo
document.addEventListener('DOMContentLoaded', function() {
    
    const btnNuevo = document.querySelectorAll('.btn-nuevo');
  
    btnNuevo.forEach(btn => {
      btn.addEventListener('click', function() {
        
        $(modalNuevo).modal('show');
      });
    });
  });


  

    



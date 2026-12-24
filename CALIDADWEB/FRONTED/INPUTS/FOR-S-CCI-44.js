$(document).ready(function() {
      $('#productoControlLiberacion').select2({
          placeholder: "Seleccionar Producto",
          allowClear: true,
          width: '50%'
      });
      $('#productoControlLiberacion2').select2({
          placeholder: "Seleccionar Producto",
          allowClear: true,
          width: '50%'
      });
  });
  
// funcion para el sweet alert
document.addEventListener('DOMContentLoaded', function () {

  if (typeof window.swalData !== 'undefined') {

    Swal.fire({
        title: window.swalData.title,
        text: window.swalData.text,
        icon: window.swalData.icon,
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#3085d6'
    });

  }

});

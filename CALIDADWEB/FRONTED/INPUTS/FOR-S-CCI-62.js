
      $(document).ready(function () {

      // 🔍 Función para buscar empleado por cédula
      function buscarEmpleado(inputId) {
        let cedula = $(inputId).val().trim();

        if (cedula !== '') {
          $.ajax({
            url: '../../BACKEND/models/buscar_empleado.php',
            type: 'POST',
            data: { cedula: cedula },
            dataType: 'json',
            success: function (response) {
              if (response.error) {
                $(inputId).val('NO ENCONTRADO');
              } else if (response.mostrar) {
                // ✅ muestra la respuesta en el mismo input
                $(inputId).val(response.mostrar);
              } else {
                $(inputId).val('SIN DATOS');
              }
            },
            error: function () {
              $(inputId).val('ERROR SERVIDOR');
            }
          });
        }
      }

      // 👂 Detectar cuando el input pierde el foco (blur)
      $('#entregoConsumo').on('blur', function () {
        buscarEmpleado('#entregoConsumo');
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

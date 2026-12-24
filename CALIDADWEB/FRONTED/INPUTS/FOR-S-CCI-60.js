$(document).ready(function () {

    // Función para buscar empleado por cédula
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
              //  muestra la respuesta en el mismo input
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
    $('#verificoChequeo').on('blur', function () {
      buscarEmpleado('#verificoChequeo');
    });

  });

// funcion para bloquear el campo de observacion cuando se selecciona "cumple"
  function toggleObservacion(select) {
    const row = select.closest('.row');
    const textarea = row.querySelector('textarea');

    if (!textarea) return;

    if (select.value === 'Cumple') {
      textarea.readOnly = true;
      textarea.value = 'N/A';
    } else {
      textarea.readOnly = false;
      textarea.value = '';
    }
  }

function cambiarColorChequeo(selectElement) {
    var valorSeleccionado = selectElement.value;

    // Restablecer el color de fondo por defecto
    selectElement.style.backgroundColor = ""; // Restaura el fondo predeterminado

    // Aplicar el color según la opción seleccionada
    if (valorSeleccionado === "Cumple") {
      selectElement.style.backgroundColor = "lightgreen"; // Fondo verde para 'CUMPLE'
    } else if (valorSeleccionado === "No Cumple") {
      selectElement.style.backgroundColor = "lightcoral"; // Fondo rojo para 'NO CUMPLE'
    } else if (valorSeleccionado === "Cumple Parcialmente") {
      selectElement.style.backgroundColor = "lightblue"; // Fondo amarillo para 'NO CUMPLE POR LIMPIEZA'
    }
  }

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

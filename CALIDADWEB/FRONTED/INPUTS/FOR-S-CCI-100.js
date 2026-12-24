/* FUNION PARA TARER CEDULA Y NOMBRE DEL FOR-S-CCI-100 DESINFECCION DE GUANTES */
$(document).ready(function () {

  // 📌 Función para buscar empleado por cédula
  function buscarEmpleado(inputId) {
    let cedula = $(inputId).val().trim();

    // ❌ Si el usuario escribe letras → NO buscar
   /* if (!/^[0-9]+$/.test(cedula)) {
      $(inputId).val("DATO INVÁLIDO");
      return;
    }
    */
    $.ajax({
      url: '../../BACKEND/models/buscar_empleado.php',
      type: 'POST',
      data: { cedula: cedula },
      dataType: 'json',

      success: function (response) {
        if (response.error) {
          $(inputId).val("NO ENCONTRADO");
        } else if (response.mostrar) {
          $(inputId).val(response.mostrar); // Nombre del empleado
        } else {
          $(inputId).val("SIN DATOS");
        }
      },

      error: function () {
        $(inputId).val("ERROR SERVIDOR");
      }
    });
  }

  // ✔ EVENTOS QUE SÍ FUNCIONAN
  $('#nombreProceso14').on('change', function () {
    buscarEmpleado('#nombreProceso14');
  });

  $('#nombreProceso15').on('change', function () {
    buscarEmpleado('#nombreProceso15');
  });

  $('#nombreProceso16').on('change', function () {
    buscarEmpleado('#nombreProceso16');
  });

});
//--- Funcion Desinfectantes ------------------------------------------------------------------------------------------------//

document.addEventListener("DOMContentLoaded", function () {
  const concentracionesPorDesinfectante = {
    "Acido Peracetico": "160",
	"Amonio Cuaternario": "200",
    "Hipoclorito Sodio": "200"
  };

  // Configuración de los pares de elementos
  const configuraciones = [
    { selectId: "dDesinfeccionG", inputId: "concentracionDesinfeccionG" },
    { selectId: "dVerificacionC", inputId: "concentracionVerificacionC" }
  ];

  configuraciones.forEach(config => {
    const desinfectanteSelect = document.getElementById(config.selectId);
    const concentracionInput = document.getElementById(config.inputId);

    if (!desinfectanteSelect || !concentracionInput) {
      console.error(`No se encontraron los elementos: ${config.selectId} o ${config.inputId}`);
      return;
    }

    function actualizarConcentracion() {
      const desinfectanteSeleccionado = desinfectanteSelect.value;

      if (desinfectanteSeleccionado && concentracionesPorDesinfectante[desinfectanteSeleccionado]) {
        concentracionInput.value = `${concentracionesPorDesinfectante[desinfectanteSeleccionado]} ppm`;
      } else {
        concentracionInput.value = "";
        concentracionInput.placeholder = "Seleccione un desinfectante";
      }
    }

    desinfectanteSelect.addEventListener("change", actualizarConcentracion);
    actualizarConcentracion(); // Inicializar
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

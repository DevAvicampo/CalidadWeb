
$(document).ready(function () {

  // Función para buscar empleado por cédula
  function buscarEmpleado(inputId) {
    let cedula = $(inputId).val().trim();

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
  $('#nombreProceso11').on('change', function () {
    buscarEmpleado('#nombreProceso11');
  });

  $('#nombreProceso12').on('change', function () {
    buscarEmpleado('#nombreProceso12');
  });

  $('#nombreProceso13').on('change', function () {
    buscarEmpleado('#nombreProceso13');
  });

});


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

//  FUNCION DE AREAS PARA CADA PLANTA
document.addEventListener("DOMContentLoaded", function () {

  const areasPorPlanta = {
    "DERIVADOS CARNICOS":  [
        "COCCIÓN",
        "TUNEL Y ALMACENAMIENTO DE CANASTILLAS"
    ],
    "BENEFICIO Y PRODUCCION": [
      "FILETEO Y MARINADO DE PAVOS",
      "DESPRESE Y MARINADO",
      "ENFRIAMIENTO DE VISCERAS",
      "PLANTA DE HIELO - SALMUERA",
      "POST PROCESO",
      "ALMACENAMIENTO",
      "ENFRIAMIENTO DE CANAL",
      "EVISCERACION",
      "PLATAFORMA",
      "FILETEO DE POLLO",
      "ALMACENAMIENTO",
      "DESPACHOS",
      "LAVADO DE CANASTILLAS",
      "CARNES MOLIDAS",
      "LOTEO",
      "PESAJE DE NMPC",
      "ALMACEN",
    ],
  };

  // Referencias a los selects por sus IDs
  const plantaSelect = document.getElementById("plantaVerificacionC");
  const areasSelect = document.getElementById("areaVerificacionC");

  if (!plantaSelect || !areasSelect) {
    console.warn("No se encontraron los selectores plantaChequeo o areasChequeo.");
    return;
  }

  // Escucha cambios en planta
  plantaSelect.addEventListener("change", function () {
    const planta = this.value;

    // Limpiar select de áreas
    areasSelect.innerHTML = '<option value="" selected hidden>Selecciona...</option>';

    // Llenar select de áreas según la planta
    if (areasPorPlanta[planta]) {
      areasPorPlanta[planta].forEach(area => {
        const option = document.createElement("option");
        option.value = area;
        option.textContent = area;
        areasSelect.appendChild(option);
      });
    }
  });

});

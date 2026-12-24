//---------------------------------------------------------------- Frecuencia Inspeccion----------------------------------//----------------------------------------------------------------------------
document.addEventListener("DOMContentLoaded", function () {

  // ==========================
  // 1️⃣ Selector dependiente
  // ==========================
  const areasPorPlanta = {
    "DERIVADOS CÁRNICOS PEREIRA": [
      "L&D",
      "AMBIENTAL",
      "CUARTO DE PRODUCTO EN PROCESO",
      "TERMOFORMADO",
      "CUARTOS DE ALMACENAMIENTO DE PT"

    ],
    "BENEFICIO Y PRODUCCIÓN PEREIRA": [
      "ALMACENAMIENTO",
      "DESPACHOS",
      "FILETEO DE PAVOS",
      "POSTPROCESO",
      "ENFRIAMIENTO Y EMPAQUE DE CANAL",
      "ENFRIAMIENTO DE VISCERAS",
      "L&D",
      "LOTEO",
      "AMBIENTAL"
    ]
  };

  const tipoPlantaSelect = document.getElementById("tipoPlantaSelect");
  const procesoSelect = document.getElementById("procesoSelect");
  const nivelSelect = document.getElementById("nivelInspeccion");
  const nivelSelectaseo = document.getElementById("nivelaseo");
  const tbody = document.querySelector("#tblFrecuenciaDatos tbody");
  const btnCargarFrecuenciaDatos = document.querySelector(".btnCargarFrecuenciaDatos");
  const form = document.getElementById("formFrecuenciaInspeccion");

  // ==========================
  // 1️⃣.1 Llenar procesos según la planta
  // ==========================
  tipoPlantaSelect.addEventListener("change", function () {
    const tipoSeleccionado = this.value;
    procesoSelect.innerHTML = '<option value="" selected hidden>Selecciona Proceso</option>';

    if (areasPorPlanta[tipoSeleccionado]) {
      areasPorPlanta[tipoSeleccionado].forEach(area => {
        const option = document.createElement("option");
        option.value = area;
        option.textContent = area;
        procesoSelect.appendChild(option);
      });
    }
  });

  // ==========================
  // 2️⃣ Cargar datos en la tabla
  // ==========================

});
$(document).ready(function () {

  // 🔍 Función para buscar empleado por cédula
  function buscarEmpleado(inputId) {
    let cedula = $(inputId).val().trim();

    if (cedula !== '') {
      $.ajax({
        url: '../../BACKEND/models/buscar_empleado.php', // ✅ revisa si necesitas ../models/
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
  $('#nombreCalidadfrecuencia').on('blur', function () {
    buscarEmpleado('#nombreCalidadfrecuencia');
  });
  $('#nombreCalidadfrecuencia2').on('blur', function () {
    buscarEmpleado('#nombreCalidadfrecuencia2');
  });

});

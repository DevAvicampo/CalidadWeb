  function cambiarColor(selectElement) {
            var valorSeleccionado = selectElement.value;

            // Restablecer el color de fondo por defecto
            selectElement.style.backgroundColor = ""; // Restaura el fondo predeterminado

            // Aplicar el color según la opción seleccionada
            if (valorSeleccionado === "Cumple") {
              selectElement.style.backgroundColor = "lightgreen"; // Fondo verde para 'CUMPLE'
            } else if (valorSeleccionado === "NoCumple") {
              selectElement.style.backgroundColor = "lightcoral"; // Fondo rojo para 'NO CUMPLE'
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


    document.addEventListener("DOMContentLoaded", function () {

      // Mapeo de plantas a áreas
      const areasPorPlanta = {
        "DERIVADOS CARNICOS":  [
            "AREA DE EMPAQUE",
            "AREA DE PRODUCCION",
        ],
        "BENEFICIO Y PRODUCCION": [
          "FILETEO DE PAVOS",
          "MARINADO DE PAVOS",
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
      const plantaSelect = document.getElementById("plantaLockers");
      const areasSelect = document.getElementById("areaLockers");

      if (!plantaSelect || !areasSelect) {
        console.warn("No se encontraron los selectores plantaChequeo o areasChequeo.");
        return;
      }

      // Escucha cambios en planta
      plantaSelect.addEventListener("change", function () {
        const planta = this.value;

        // Limpiar select de áreas
        areasSelect.innerHTML = '<option value="" selected hidden>Selecciona Área</option>';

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

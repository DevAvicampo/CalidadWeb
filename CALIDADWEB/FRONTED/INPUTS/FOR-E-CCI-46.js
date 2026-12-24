//  Función para buscar empleado por cédula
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
      
     // Inputs que deben usar la búsqueda
    const camposBusqueda = [
      '#responsableFrisby',
      '#verificoFrisby',
    ];

    // Activar blur para cada uno
    camposBusqueda.forEach(function (campo) {
      $(campo).on('blur', function () {
        buscarEmpleado(campo);
      });
    });
    
    

function cargarIDFrisby(id) {
  // Si ID está vacío → es registro nuevo
  if (!id || id.trim() === "") {
    estadoInicialFrisby();
    return;
  }

  // Si hay ID → cargar datos
  $.ajax({
    url: "../../BACKEND/controltablas/FOR-E-CCI-46.php",
    type: "POST",
    dataType: "json",
    data: { opcion: 76, id: id },

    success: function (data) {

      if (data && data.id) {

        // Primeros 6 llenados
        $("#tunelFrisby").val(data.tunel);
        $("#loteFrisby").val(data.lote);
        $("#horaEntrada").val(data.hora_entrada);
        $("#tempInicialPro").val(data.temp_inicial);
        $("#tempAmbiente").val(data.temp_ambiente);
        $("#responsableFrisby").val(data.responsable);

        // Últimos 6 llenados
        $("#horaSalida").val(data.hora_salida);
        $("#tempFinalPro").val(data.temp_final);
        $("#tempAmbienteFinal").val(data.temp_ambiente_final);
        $("#liberado").val(data.liberado);
        $("#verificoFrisby").val(data.verifico);
        $("#aproboFrisby").val(data.aprobo);

        // PRIMEROS 6 → Bloqueados
        $("#tunelFrisby").prop("disabled", true);
        $("#loteFrisby, #horaEntrada, #tempInicialPro, #tempAmbiente, #responsableFrisby")
          .prop("readonly", true);

        // ÚLTIMOS 6 → Habilitados
        $("#horaSalida, #tempFinalPro, #tempAmbienteFinal, #liberado, #verificoFrisby, #aproboFrisby")
          .prop("disabled", false)
          .prop("readonly", false);

      } else {
        Swal.fire("Atención", "No se encontró un registro con ese ID", "warning");
      }
    }
  });
}
$(document).ready(function () {
  estadoInicialFrisby();
});

function estadoInicialFrisby() {

  // Desbloquear los primeros 6
  $("#tunelFrisby, #loteFrisby, #horaEntrada, #tempInicialPro, #tempAmbiente, #responsableFrisby")
    .prop("readonly", false)
    .prop("disabled", false)
    .prop("required", false);

  // Bloquear los últimos 6
  $("#horaSalida, #tempFinalPro, #tempAmbienteFinal, #liberado, #verificoFrisby, #aproboFrisby")
    .each(function () {
      console.log("Bloqueando: ", this.id); // Diagnóstico
      $(this).prop("disabled", true);
    })
    .prop("required", false);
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
   //FUNCION PARA PUNTOS DE DESINFECCION
        function cambiarColor(selectElement) {
          var valorSeleccionado = selectElement.value;

          // Restablecer el color de fondo por defecto
          selectElement.style.backgroundColor = ""; // Restaura el fondo predeterminado

          // Aplicar el color según la opción seleccionada
          if (valorSeleccionado === "CUMPLE") {
            selectElement.style.backgroundColor = "lightgreen"; // Fondo verde para 'CUMPLE'
          } else if (valorSeleccionado === "NO CUMPLE") {
            selectElement.style.backgroundColor = "lightcoral"; // Fondo rojo para 'NO CUMPLE'
          } else if (valorSeleccionado === "NO CUMPLE POR LIMPIEZA") {
            selectElement.style.backgroundColor = "lightblue"; // Fondo amarillo para 'NO CUMPLE POR LIMPIEZA'
          } else if (valorSeleccionado === "N/A") {
            selectElement.style.backgroundColor = "gray"; // Fondo amarillo para 'NO APLICA'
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

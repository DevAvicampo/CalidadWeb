 // Función para cambiar el color del select, tomada de tu código original
        function cambiarColor(selectElement) {
            const valor = selectElement.value;
            // Limpiar clases de color previas
            selectElement.classList.remove('bg-success', 'bg-danger', 'text-black');
        
            if (valor === 'CUMPLE' || valor === 'Operativa' || valor === 'Preoperativa') {
                selectElement.classList.add('bg-success', 'text-black');
            } else if (valor === 'NO CUMPLE') {
                selectElement.classList.add('bg-danger', 'text-black');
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

});/*  */
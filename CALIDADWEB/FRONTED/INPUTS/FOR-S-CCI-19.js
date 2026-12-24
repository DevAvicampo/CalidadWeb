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
/* primera */
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script cargado correctamente");
    const areaSelect = document.getElementById('cProcVArea');
    const estadoSelect = document.getElementById('estadopro');
    const divMari1 = document.getElementById('div_mari1');
    const divMari2 = document.getElementById('div_mari2');
    const divMari3 = document.getElementById('div_mari3');
    const labelMari1 = document.querySelector('label[for="mari1"]');
    const divLote = document.getElementById('div_lote'); // Contenedor del campo de lote
    const labelLote = document.querySelector('label[for="lote4"]'); // Etiqueta del lote

    // Verificar que todos los elementos existen
    if (!areaSelect || !estadoSelect || !divMari1 || !divMari2 || !divMari3 || !labelMari1 || !divLote || !labelLote) {
        console.error("Faltan elementos en el DOM. Revisa los IDs.");
        return;
    }
    function actualizarOpcionesEstado() {
        const area = areaSelect.value;
        const todasOpciones = [
            { value: 'PRODUCTO SIN TRANFORMAR', text: 'PRODUCTO SIN TRANFORMAR' },
            { value: 'PRODUCTO MARINADO', text: 'PRODUCTO MARINADO' },
            { value: 'PRODUCTO ADOBADO', text: 'PRODUCTO ADOBADO' },
            { value: 'PRODUCTO MOLIDO', text: 'PRODUCTO MOLIDO' }
        ];
        const permisos = {
            'POST PROCESO': ['PRODUCTO SIN TRANFORMAR', 'PRODUCTO ADOBADO'],
            'MARINADO DE PAVOS': ['PRODUCTO SIN TRANFORMAR', 'PRODUCTO MARINADO'],
            'DESPRESE Y MARINADO': ['PRODUCTO SIN TRANFORMAR', 'PRODUCTO MARINADO'],
            'CARNES ESPECIALES': ['PRODUCTO SIN TRANFORMAR', 'PRODUCTO MOLIDO']
        };

        let valoresPermitidos = permisos[area] || ['PRODUCTO SIN TRANFORMAR'];
        const valorActual = estadoSelect.value;

        estadoSelect.innerHTML = '';
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.text = 'Selecciona...';
        defaultOption.selected = true;
        estadoSelect.appendChild(defaultOption);

        todasOpciones.forEach(opcion => {
            if (valoresPermitidos.includes(opcion.value)) {
                const option = document.createElement('option');
                option.value = opcion.value;
                option.text = opcion.text;
                estadoSelect.appendChild(option);
            }
        });

        if (valorActual && valoresPermitidos.includes(valorActual)) {
            estadoSelect.value = valorActual;
        }
    }

    function actualizarCampos() {
        const area = areaSelect.value;
        const estado = estadoSelect.value;
        // Ocultar todos los campos de marinadora por defecto
        divMari1.style.display = 'none';
        divMari2.style.display = 'none';
        divMari3.style.display = 'none';
        labelMari1.textContent = 'MARINADORA 1';
        // OCULTAR EL CAMPO DE LOTE POR DEFECTO (solo se mostrará en la condición especial)
        divLote.style.display = 'none';
        // CASO 1: MARINADO DE PAVOS + PRODUCTO MARINADO → mostrar solo mari1
        if (area === 'MARINADO DE PAVOS' && estado === 'PRODUCTO MARINADO') {
            divMari1.style.display = 'block';
        }
        // CASO 2: DESPRESE Y MARINADO + PRODUCTO MARINADO → mostrar tres marinadoras
        else if (area === 'DESPRESE Y MARINADO' && estado === 'PRODUCTO MARINADO') {
            divMari1.style.display = 'block';
            divMari2.style.display = 'block';
            divMari3.style.display = 'block';
        }
        // CASO 3: POST PROCESO + PRODUCTO ADOBADO → mostrar mari1 como ADOBO y MOSTRAR EL LOTE
        else if (area === 'POST PROCESO' && estado === 'PRODUCTO ADOBADO') {
            divMari1.style.display = 'block';
            labelMari1.textContent = 'ADOBO/TEMPERATURA';
            divLote.style.display = 'block';  // MOSTRAMOS EL LOTE
            labelLote.textContent = 'Lote del Adobo'; // Cambiamos su etiqueta
        }
        // En cualquier otro caso, todo permanece oculto (ya lo estamos haciendo al inicio)
    }

    areaSelect.addEventListener('change', function() {
        actualizarOpcionesEstado();
        actualizarCampos();
    });

    estadoSelect.addEventListener('change', function() {
        actualizarCampos();
    });

    actualizarOpcionesEstado();
    actualizarCampos();
});
/* SEGUNDO       */
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script cargado correctamente");
    const areaSelect = document.getElementById('area');                 
    const estadoSelect = document.getElementById('estado');             
    const divMari1 = document.getElementById('div_marinadora1');       
    const divMari2 = document.getElementById('div_marinadora2');       
    const divMari3 = document.getElementById('div_marinadora3');       
    const labelMari1 = document.querySelector('label[for="marinadora1"]'); 
    const divLoteo = document.getElementById('div_loteo');             
    const labelLoteo = document.querySelector('label[for="loteo"]');   // Etiqueta del lote

    // Verificar que todos los elementos existen
    if (!areaSelect || !estadoSelect || !divMari1 || !divMari2 || !divMari3 || !labelMari1 || !divLoteo || !labelLoteo) {
        console.error("Faltan elementos en el DOM. Revisa los IDs.");
        return;
    }

    const todasOpciones = [
        { value: 'PRODUCTO SIN TRANSFORMAR', text: 'PRODUCTO SIN TRANSFORMAR' },
        { value: 'PRODUCTO MARINADO', text: 'PRODUCTO MARINADO' },
        { value: 'PRODUCTO ADOBADO', text: 'PRODUCTO ADOBADO' },
        { value: 'PRODUCTO MOLIDO', text: 'PRODUCTO MOLIDO' }
    ];

    const permisos = {
        'POST PROCESO': ['PRODUCTO SIN TRANSFORMAR', 'PRODUCTO ADOBADO'],
        'MARINADO DE PAVOS': ['PRODUCTO SIN TRANSFORMAR', 'PRODUCTO MARINADO'],
        'DESPRESE Y MARINADO': ['PRODUCTO SIN TRANSFORMAR', 'PRODUCTO MARINADO'],
        'CARNES ESPECIALES': ['PRODUCTO SIN TRANSFORMAR', 'PRODUCTO MOLIDO']
    };

    function actualizarOpcionesEstado() {
        const area = areaSelect.value;
        console.log('Área seleccionada:', area);

        let valoresPermitidos = permisos[area] || ['PRODUCTO SIN TRANSFORMAR'];
        console.log('Valores permitidos:', valoresPermitidos);

        const valorActual = estadoSelect.value;

        // Limpiar el select
        estadoSelect.innerHTML = '';

        // Opción por defecto
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.text = 'Selecciona...';
        defaultOption.selected = true;
        estadoSelect.appendChild(defaultOption);

        // Agregar opciones permitidas
        todasOpciones.forEach(opcion => {
            if (valoresPermitidos.includes(opcion.value)) {
                const option = document.createElement('option');
                option.value = opcion.value;
                option.text = opcion.text;
                estadoSelect.appendChild(option);
            }
        });

        // Restaurar el valor anterior si es válido
        if (valorActual && valoresPermitidos.includes(valorActual)) {
            estadoSelect.value = valorActual;
        }
        console.log('Nuevo valor de estado:', estadoSelect.value);
    }
    function actualizarCampos() {
        const area = areaSelect.value;
        const estado = estadoSelect.value;
        console.log('Actualizando campos - Área:', area, 'Estado:', estado);

        // Ocultar todos los campos de marinadora por defecto
        divMari1.style.display = 'none';
        divMari2.style.display = 'none';
        divMari3.style.display = 'none';
        labelMari1.textContent = 'MARINADORA 1';  // restaurar texto original

        // Ocultar el campo de lote por defecto (solo se mostrará en la condición especial)
        divLoteo.style.display = 'none';
        labelLoteo.textContent = 'LOTEO';         // restaurar texto original

        // CASO 1: MARINADO DE PAVOS + PRODUCTO MARINADO → mostrar solo marinadora 1
        if (area === 'MARINADO DE PAVOS' && estado === 'PRODUCTO MARINADO') {
            console.log('Caso: MARINADO DE PAVOS + MARINADO -> mostrar solo mari1');
            divMari1.style.display = 'block';
        }
        // CASO 2: DESPRESE Y MARINADO + PRODUCTO MARINADO → mostrar tres marinadoras
        else if (area === 'DESPRESE Y MARINADO' && estado === 'PRODUCTO MARINADO') {
            console.log('Caso: DESPRESE Y MARINADO + MARINADO -> mostrar tres marinadoras');
            divMari1.style.display = 'block';
            divMari2.style.display = 'block';
            divMari3.style.display = 'block';
        }
        // CASO 3: POST PROCESO + PRODUCTO ADOBADO → mostrar mari1 como ADOBO y mostrar el lote
        else if (area === 'POST PROCESO' && estado === 'PRODUCTO ADOBADO') {
            console.log('Caso: POST PROCESO + ADOBADO -> mostrar mari1 como ADOBO y lote especial');
            divMari1.style.display = 'block';
            labelMari1.textContent = 'ADOBO/TEMPERATURA';   // Cambia la etiqueta de la marinadora
            divLoteo.style.display = 'block';               // MUESTRA EL CAMPO DE LOTE
            labelLoteo.textContent = 'Lote del Adobo';           // Cambia la etiqueta del lote
        }
        // En cualquier otro caso, todo permanece oculto (ya lo hemos ocultado al inicio)
    }


    areaSelect.addEventListener('change', function() {
        console.log('Cambió el área');
        actualizarOpcionesEstado();  // Actualiza las opciones de estado según el área
        actualizarCampos();          // Ajusta la visibilidad de campos
    });

    estadoSelect.addEventListener('change', function() {
        console.log('Cambió el estado');
        actualizarCampos();          // Solo ajusta visibilidad (las opciones ya están filtradas)
    });


    actualizarOpcionesEstado();
    actualizarCampos();
});
// Esperar a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function () {
    // ID correcto del select "AREA"
    const selectProceso = document.getElementById('cProcVArea');
    const campoOculto = document.getElementById('campoOculto');
  
    function toggleCampoOculto() {
      // Por seguridad, verificamos que exista el select
      if (!selectProceso) return;
  
      if (selectProceso.value === 'ENFRIAMIENTO-EMPAQUE DE CANAL') {
        campoOculto.style.display = 'block'; // Mostrar div completo
      } else {
        campoOculto.style.display = 'none';  // Ocultar
      }
    }
  
    // Evaluar estado inicial
    toggleCampoOculto();
  
    // Escuchar cambios
    selectProceso.addEventListener('change', toggleCampoOculto);
  });
  // Esperar a que el DOM esté listo
  document.addEventListener('DOMContentLoaded', function () {
    // ID correcto del select "AREA"
    const selectProceso = document.getElementById('area');
    const campoOculto = document.getElementById('campoOculto1');
  
    function toggleCampoOculto() {
      // Por seguridad, verificamos que exista el select
      if (!selectProceso) return;
  
      if (selectProceso.value === 'ENFRIAMIENTO-EMPAQUE DE CANAL') {
        campoOculto.style.display = 'block'; // Mostrar div completo
      } else {
        campoOculto.style.display = 'none';  // Ocultar
      }
    }
  
    // Evaluar estado inicial
    toggleCampoOculto();
  
    // Escuchar cambios
    selectProceso.addEventListener('change', toggleCampoOculto);
  });
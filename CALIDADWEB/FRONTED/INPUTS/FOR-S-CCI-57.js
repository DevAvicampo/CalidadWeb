$(document).ready(function () {
  inicializarSelect2Inicial();
  configurarEventosDevoluciones();
  configurarReloj();
});

function inicializarSelect2Inicial() {
  // Select2 en la primera devolución
  $('#devolReco1, #devolProduc1, #devolDestino1, #devolCausa1, #devolRuta1, #vendedor1').select2({
    width: '100%',
    allowClear: true
  });
}

function inicializarSelect2Dinamico(contenedor) {
  // Destruir cualquier Select2 existente primero
  contenedor.find('select').each(function () {
    if ($(this).hasClass('select2-hidden-accessible')) {
      $(this).select2('destroy');
    }
  });

  // Esperar un momento antes de reinicializar
  setTimeout(function () {
    // Inicializar Select2 en cada select individualmente
    contenedor.find('select[name="devolReco[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR TIPO'
    });

    contenedor.find('select[name="devolProduc[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR PRODUCTO'
    });

    contenedor.find('select[name="devolDestino[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR DESTINO'
    });

    contenedor.find('select[name="devolCausa[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR CAUSA'
    });

    contenedor.find('select[name="devolRuta[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR RUTA'
    });

    contenedor.find('select[name="vendedor[]"]').select2({
      width: '100%',
      allowClear: true,
      placeholder: 'SELECCIONAR VENDEDOR'
    });

    console.log('✓ Select2 inicializados correctamente en nueva fila');
  }, 150);
}

function generarFilaDevolucion(numeroDevolucion) {
  return `
    <div class="grupoCampos" data-index="${numeroDevolucion}">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
          <i class='bx bx-receipt'></i> Detalle de Devolución #${numeroDevolucion}
        </h4>
        <button type="button" class="btn btn-danger btn-sm btnEliminarDevolucion" data-index="${numeroDevolucion}">
          <i class='bx bx-trash'></i> Eliminar
        </button>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label>TIPO DE REGISTRO</label>
          <select class="form-select" name="devolReco[]" required>
            <option value="" selected hidden>SELECCIONAR TIPO</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>PRODUCTO-ITEM</label>
          <select class="form-select" name="devolProduc[]">
            <option value="" selected hidden>SELECCIONAR PRODUCTO</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>DOCUMENTO DEVOLUCIÓN</label>
          <input type="number" name="devolDocum[]" step="0.0001" class="form-control">
        </div>

        <div class="col-md-3">
          <label>NIT CLIENTE</label>
          <input type="text" name="clientNit[]" class="form-control" placeholder="Ej: 1234567890">
        </div>

        <div class="col-md-3">
          <label>CLIENTE</label>
          <input type="text" name="devolClient[]" class="form-control" style="text-transform:uppercase;" readonly>
        </div>

        <div class="col-md-4">
          <label>CANTIDAD (KG)</label>
          <input type="number" name="devolCant[]" step="0.0001" class="form-control">
        </div>

        <div class="col-md-4">
          <label>UNIDADES</label>
          <input type="number" name="devolUnidad[]" step="0.0001" class="form-control">
        </div>

        <div class="col-md-4">
          <label>LOTE</label>
          <input type="text" name="devolLot[]" class="form-control" style="text-transform:uppercase;">
        </div>

        <div class="col-md-4">
          <label>FECHA VENCIMIENTO</label>
          <input type="date" name="devolFv[]" class="form-control">
        </div>

        <div class="col-md-4">
          <label>TEMPERATURA ºC</label>
          <input type="number" name="devolTemp[]" step="0.01" class="form-control">
        </div>

        <div class="col-md-4">
          <label>DESTINO</label>
          <select class="form-select" name="devolDestino[]">
            <option value="" selected hidden>SELECCIONAR DESTINO</option>
          </select>
        </div>
        <div id="causaDestinoDiv"></div>

        <div class="col-md-4">
          <label>CAUSA (Devolución)</label>
          <select class="form-select" name="devolCausa[]">
            <option value="" selected hidden>SELECCIONAR CAUSA</option>
          </select>
        </div>

        <div class="col-md-4">
          <label>PLACA VEHÍCULO</label>
          <input type="text" name="devolPlaca[]" class="form-control" style="text-transform:uppercase;">
        </div>

        <div class="col-md-4">
          <label>RUTA</label>
          <select class="form-select" name="devolRuta[]">
            <option value="" selected hidden>SELECCIONAR RUTA</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>VENDEDOR</label>
          <select class="form-select" name="vendedor[]">
            <option value="" selected hidden>SELECCIONAR VENDEDOR</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>RESPONSABLE CALIDAD</label>
          <input type="text" name="devolRespCali[]" class="form-control" style="text-transform:uppercase;">
        </div>

        <div class="col-md-6">
          <label>RESPONSABLE DESPACHOS</label>
          <input type="text" name="devolRespDesp[]" class="form-control" style="text-transform:uppercase;">
        </div>

        <div class="col-md-12">
          <label>OBSERVACIONES</label>
          <textarea class="form-control" name="ObservDevol[]" rows="3" style="border-radius: 10px;"></textarea>
        </div>
      </div>
    </div>
  `;
}

// FUNCIÓN PARA COPIAR DATOS DE LA ÚLTIMA DEVOLUCIÓN
function copiarDatosUltimaDevolucion(nuevaFila) {
  // Buscar la fila anterior (puede estar en contenedorCampos o contenedorDinamico)
  const todasLasFilas = $('.grupoCampos');
  const filaAnterior = todasLasFilas.eq(todasLasFilas.length - 2); // Penúltima fila (la anterior a la nueva)

  if (filaAnterior.length === 0) {
    console.log('No hay fila anterior para copiar');
    return;
  }

  console.log('Copiando datos desde fila anterior...');

  // COPIAR TODOS LOS INPUTS DE TEXTO Y NÚMERO
  filaAnterior.find('input[type="text"], input[type="number"], input[type="date"]').each(function () {
    const nombreCampo = $(this).attr('name');
    const valorCampo = $(this).val();

    // Excluir campos que NO queremos copiar (NIT y Cliente porque son específicos)
    const camposExcluir = ['clientNit[]', 'devolClient[]', 'devolDocum[]'];

    if (nombreCampo && !camposExcluir.includes(nombreCampo) && valorCampo) {
      nuevaFila.find(`input[name="${nombreCampo}"]`).val(valorCampo);
      console.log(`  ✓ Copiado ${nombreCampo}: ${valorCampo}`);
    }
  });

  // COPIAR TODOS LOS TEXTAREAS
  filaAnterior.find('textarea').each(function () {
    const nombreCampo = $(this).attr('name');
    const valorCampo = $(this).val();

    if (nombreCampo && valorCampo) {
      nuevaFila.find(`textarea[name="${nombreCampo}"]`).val(valorCampo);
      console.log(`  ✓ Copiado ${nombreCampo}: ${valorCampo}`);
    }
  });

  // COPIAR TODOS LOS SELECTS - IMPORTANTE: Esperar a que Select2 esté listo
  setTimeout(function () {
    filaAnterior.find('select').each(function () {
      const nombreCampo = $(this).attr('name');
      const valorCampo = $(this).val();

      if (nombreCampo && valorCampo) {
        // Buscar el select correspondiente en la nueva fila
        const selectNuevo = nuevaFila.find(`select[name="${nombreCampo}"]`);

        // Establecer el valor y disparar el evento change para Select2
        selectNuevo.val(valorCampo).trigger('change.select2');

        console.log(`  ✓ Copiado SELECT ${nombreCampo}: ${valorCampo}`);
      }
    });

    console.log('✓ Todos los datos copiados correctamente');
  }, 200);
}

function configurarEventosDevoluciones() {
  // Botón para agregar nueva devolución
  $(document).on('click', '#btnAgregarDevolucion', function () {
    const contenedor = $('#contenedorDinamico');
    const numeroExistente = $('#contenedorCampos .grupoCampos').length + contenedor.find('.grupoCampos').length;
    const nuevoNumero = numeroExistente + 1;

    const nuevaFila = generarFilaDevolucion(nuevoNumero);
    contenedor.append(nuevaFila);

    const ultimaFila = contenedor.find('.grupoCampos').last();

    // 1. Llenar opciones desde la primera fila
    clonarOpcionesSelect(ultimaFila);

    // 2. Inicializar Select2 en los nuevos selects
    inicializarSelect2Dinamico(ultimaFila);

    // 3. Copiar datos después de que Select2 esté completamente listo
    setTimeout(function () {
      copiarDatosUltimaDevolucion(ultimaFila);
    }, 250);

    console.log('✓ Devolución #' + nuevoNumero + ' agregada correctamente');
  });

  // Botón para eliminar devolución
  $(document).on('click', '.btnEliminarDevolucion', function () {
    const indice = $(this).data('index');
    const fila = $(this).closest('.grupoCampos');

    // Destruir Select2 antes de eliminar la fila
    fila.find('select').each(function () {
      if ($(this).hasClass('select2-hidden-accessible')) {
        try {
          $(this).select2('destroy');
        } catch (e) {
          console.log('Error al destruir Select2:', e);
        }
      }
    });

    fila.fadeOut(300, function () {
      $(this).remove();
      console.log('✓ Devolución #' + indice + ' eliminada');
    });
  });

  // Evento para cambio de destino - Mostrar campo CAUSA (DESTINO)
  $(document).on('change', 'select[name="devolDestino[]"]', function () {
    const destino = $(this).val();
    const filaActual = $(this).closest('.grupoCampos');
    const causaDestinoDiv = filaActual.find('#causaDestinoDiv');

    console.log('Destino seleccionado:', destino);

    if (destino === 'DESCARTE' || destino === 'PASTA') {
      // Obtener las opciones de causa desde el select original
      const opcionesCausa = $('#devolCausa1').html();

      const nuevoDiv = '<div class="col-md-4 clonable">' +
        '<label for="">CAUSA (DESTINO)</label><br>' +
        '<select class="form-select" name="devolCausaDestino[]" id="devolCausaDestino">' +
        opcionesCausa +
        '</select>' +
        '</div>';

      causaDestinoDiv.html(nuevoDiv);

      // Inicializar select2 en el nuevo campo con un pequeño delay
      setTimeout(function () {
        causaDestinoDiv.find('select').select2({
          width: '100%',
          allowClear: true,
          placeholder: 'SELECCIONAR CAUSA DESTINO'
        });
        console.log('✓ Campo CAUSA (DESTINO) agregado con Select2');
      }, 100);

    } else {
      // Destruir select2 antes de eliminar
      const selectCausaDestino = causaDestinoDiv.find('select');
      if (selectCausaDestino.hasClass('select2-hidden-accessible')) {
        try {
          selectCausaDestino.select2('destroy');
        } catch (e) {
          console.log('Error al destruir Select2 de causa destino:', e);
        }
      }
      causaDestinoDiv.html('');
      console.log('✓ Campo CAUSA (DESTINO) removido');
    }
  });
}

function fetchClientName(nitInput) {
  var clientNit = nitInput.value;
  var devolClientInput = nitInput
    .parentElement
    .nextElementSibling
    .querySelector('input[name="devolClient[]"]');

  if (!clientNit) {
    devolClientInput.value = '';
    return;
  }

  $.ajax({
    url: '/CALIDADWEB/CALIDADWEB/BACKEND/models/traercliente.php',
    type: 'GET',
    dataType: 'json',
    data: { nit: clientNit },
    success: function (data) {
      devolClientInput.value = data.clientName
        ? data.clientName.toUpperCase()
        : '';
    },
    error: function () {
      console.error('Error fetching client name');
    }
  });
}

$(document).on('blur', 'input[name="clientNit[]"]', function () {
  fetchClientName(this);
});

function clonarOpcionesSelect(nuevoContenedor) {
  const selectsOriginales = {
    'select[name="devolReco[]"]': '#devolReco1',
    'select[name="devolProduc[]"]': '#devolProduc1',
    'select[name="devolDestino[]"]': '#devolDestino1',
    'select[name="devolCausa[]"]': '#devolCausa1',
    'select[name="devolRuta[]"]': '#devolRuta1',
    'select[name="vendedor[]"]': '#vendedor1'
  };

  for (let selectorNuevo in selectsOriginales) {
    const selectorOriginal = selectsOriginales[selectorNuevo];
    const opcionesOriginales = $(selectorOriginal).html();
    $(nuevoContenedor).find(selectorNuevo).html(opcionesOriginales);
  }
}

function configurarReloj() {
  setInterval(function () {
    const ahora = new Date();
    const horas = String(ahora.getHours()).padStart(2, '0');
    const minutos = String(ahora.getMinutes()).padStart(2, '0');
    const segundos = String(ahora.getSeconds()).padStart(2, '0');

    $('#tiempo').text(horas + ' : ' + minutos + ' : ' + segundos);

    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const fechaFormato = ahora.toLocaleDateString('es-CO', opciones);
    $('#fecha').text(fechaFormato);
  }, 1000);
}

$('#formDevoluciones').on('submit', function (e) {
  const filasDevolucion = $('#contenedorCampos .grupoCampos').length + $('#contenedorDinamico .grupoCampos').length;

  if (filasDevolucion === 0) {
    e.preventDefault();
    swal({
      title: "Error",
      text: "Debes agregar al menos una devolución",
      icon: "error"
    });
    return false;
  }

  console.log('✓ Formulario con ' + filasDevolucion + ' devoluciones listo para enviar');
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
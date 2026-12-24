// ===============================
// VARIABLES GLOBALES
// ===============================
var tablaFrecuenciaDatos;
var tablaFrecuenciaIn;

var filtrosActuales = {
  planta: "",
  proceso: "",
  frecuencia: "",
  aseo: ""
};

// ===============================
// 🔹 BOTÓN: CARGAR DATOS (Case 100 - Items NO guardados)
// ===============================
$(".btnCargarFrecuenciaDatos").click(function (e) {
  e.preventDefault();

  const planta = $("#tipoPlantaSelect").val();
  const proceso = $("#procesoSelect").val();
  const frecuencia = $("#nivelInspeccion").val();
  const aseo = $("#nivelaseo").val();

  if (!planta || !proceso || !frecuencia || !aseo) {
    swal("Selecciona Planta, Proceso, Nivel de Inspección y Nivel de Aseo", "", "warning");
    return;
  }

  // Guardar filtros actuales
  filtrosActuales = {
    planta: planta,
    proceso: proceso,
    frecuencia: frecuencia,
    aseo: aseo
  };

  swal({
    title: "Cargando datos...",
    icon: "info",
    buttons: false,
    closeOnClickOutside: false,
    closeOnEsc: false
  });

  // 🔹 Reiniciar tabla si ya existe
  if ($.fn.DataTable.isDataTable("#tblFrecuenciaDatos")) {
    tablaFrecuenciaDatos.destroy();
    $("#tblFrecuenciaDatos tbody").empty();
  }

  tablaFrecuenciaDatos = $("#tblFrecuenciaDatos").DataTable({
    ajax: {
      url: "../../BACKEND/controltablas/FOR-S-CCI-70.php",
      type: "POST",
      data: {
        opcion: 100,
        planta: planta,
        proceso: proceso,
        frecuencia: frecuencia,
        aseo: aseo
      },
      dataSrc: function (json) {
        swal.close();

        // ✅ Maneja ambos formatos de respuesta:
        // { ok:true, sample:[...] }  o  [ ... ]
        if (json && json.ok && Array.isArray(json.sample)) {
          // Mostrar cuántos items quedan por guardar
          if (json.sample.length === 0) {
            swal("¡Perfecto! ✅", "Ya guardaste todos los ítems de hoy con estos filtros", "success");
          } else {
            swal("Datos actualizados", `Te quedan ${json.sample.length} ítem(s) pendiente(s) por guardar hoy`, "info");
          }
          return json.sample;
        } else if (Array.isArray(json)) {
          if (json.length === 0) {
            swal("¡Perfecto! ✅", "Ya guardaste todos los ítems de hoy con estos filtros", "success");
          } else {
            swal("Datos actualizados", `Te quedan ${json.length} ítem(s) pendiente(s) por guardar hoy`, "info");
          }
          return json;
        } else {
          console.error("⚠️ Respuesta inesperada del servidor:", json);
          swal("Error en los datos recibidos", "", "error");
          return [];
        }
      }
    },
    columns: [
      { data: "nombre_operacion" },
      { data: "tipo_operacion" },
      { data: "codigo" },
      { data: "tipo_aseo" },
      { data: "item_registro" },
      { 
        data: "chebox1", 
        render: function(data, type, row) {
            return `<div class="text-center"><input type="checkbox" class="checkCumple" style="transform: scale(1.2);"></div>`;
        } 
      },
      { 
        data: "chebox3", 
        render: function(data, type, row) {
            return `<div class="text-center"><input type="checkbox" class="checkCumple3" style="transform: scale(1.2);"></div>`;
        } 
      },
      { 
        data: "observacion1", 
        render: function(data, type, row) {
            return `<input type="text" class="form-control inputObservacion1" placeholder="Nota..." style="min-width:300px">`;
        } 
      },
      { 
        data: "porcentaje1", 
        render: function(data, type, row) {
            return `<select class="form-control selectOpcion1" style="width:150px">
                        <option value="Enforce LP">Enforce LP</option>
                        <option value="Principal">Principal</option>
                        <option value="Pi 4">Pi 4</option>
                        <option value="Alumi Clean">Alumi Clean</option>
                    </select>`;
        } 
      },
      { 
        data: "porcentaje2", 
        render: function(data, type, row) {
            return `<select class="form-control selectOpcion2" style="width:100px">
                        <option value="1%">1%</option>
                        <option value="3%">3%</option>
                        <option value="3.5%">3.5%</option>
                        <option value="5%">5%</option>
                        <option value="10%">10%</option>
                    </select>`;
        } 
      },
      { 
        data: "porcentaje3", 
        render: function(data, type, row) {
            return `<select class="form-control selectOpcion3" style="width:150px">
                        <option value="Amonio Cuaternario">Amonio Cuaternario</option>
                        <option value="Acido Peracetico">Acido Peracetico</option>
                        <option value="Boost 3200 - 3201">Boost 3200 - 3201</option>
                    </select>`;
        } 
      },
      { 
        data: "porcentaje4", 
        render: function(data, type, row) {
            return `<select class="form-control selectOpcion4" style="width:100px">
                       <option value="1%">1%</option>
                       <option value="3%">3%</option>
                       <option value="5%">5%</option>
                       <option value="10%">10%</option>
                       <option value=" 50 ppm"> 50 ppm</option>
                       <option value=" 100 ppm"> 100 ppm</option>
                       <option value="160 ppm">160 ppm</option>
                       <option value="200 ppm">200 ppm</option>
                       <option value="300 ppm">300 ppm</option>
                    </select>`;
        } 
      },
      { 
        data: "chebox2", 
        render: function(data, type, row) {
            return `<div class="text-center"><input type="checkbox" class="checkAplica" style="transform: scale(1.2);"></div>`;
        } 
      },
      { 
        data: "observacion2", 
        render: function(data, type, row) {
            return `<input type="text" class="form-control inputObservacion2" placeholder="Nota..." style="min-width:300px">`;
        } 
      }
    ],
    scrollX: true,
    autoWidth: false,
    paging: true,
    searching: true,
    info: false,
    dom: "t<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
  });
});

// ===============================
// 🔹 BOTÓN: VER REGISTROS GUARDADOS (Case 101 - Con filtros)
// ===============================
$(".btnfrecuenciaIn").click(function (e) {
  e.preventDefault();

  // Usar los filtros guardados
  const planta = filtrosActuales.planta || $("#tipoPlantaSelect").val();
  const proceso = filtrosActuales.proceso || $("#procesoSelect").val();
  const frecuencia = filtrosActuales.frecuencia || $("#nivelInspeccion").val();
  const aseo = filtrosActuales.aseo || $("#nivelaseo").val();

  if (tablaFrecuenciaIn) {
    tablaFrecuenciaIn.destroy();
  }

  tablaFrecuenciaIn = $("#tblfrecuenciaIn").DataTable({
    ajax: {
      url: "../../BACKEND/controltablas/FOR-S-CCI-70.php", 
      type: "POST",
      data: { 
        opcion: 101,
        planta: planta,
        proceso: proceso,
        frecuencia: frecuencia,
        aseo: aseo,
        fecha: new Date().toISOString().split('T')[0] // Fecha de hoy
      },
      dataSrc: ""
    },
    columns: [
      { data: "id" },
      { data: "fecha" },
      { data: "nombre_operacion" },
      { data: "tipo_operacion" },
      { data: "codigo" },
      { data: "tipo_aseo" },
      { data: "item_registro" },
      { data: "chebox1" },
      { data: "chebox3" },
      { data: "observacion1" },
      { data: "porcentaje1" },
      { data: "porcentaje2" },
      { data: "porcentaje3" },
      { data: "porcentaje4" },
      { data: "chebox2" },
      { data: "observacion2" },
      { data: "nombreCalidadfrecuencia" },
      { data: "nombreCalidadfrecuencia1" },
      { data: "nombreCalidadfrecuencia2" },
    ],
    autoWidth: false,
    scrollY: "400px",        
    scrollX: true,           
    scrollCollapse: true,    
    dom: "Bfrtip",
    buttons: [
      {
        extend: "pageLength",
        className: "btnn btn-warning",
      },
      {
        extend: "excelHtml5",
        autoFilter: true,
        sheetName: "Exported data",
        text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
        className: "btnn btn-success",
      },
    ],
  });
});

/* //////////////////////////////////////////////////////////////////////////////// */
/* -----------------------------LÓGICA DE BLOQUEO DE CAMPOS ACTUALIZADA-----------------------------------*/
/* //////////////////////////////////////////////////////////////////////////////// */

// 1. EL "VIGILANTE": Bloquea los campos automáticamente cada vez que la tabla se dibuja o recarga
$('#tblFrecuenciaDatos').on('draw.dt', function () {
    $('#tblFrecuenciaDatos tbody tr').each(function () {
        var $row = $(this);
        
        var tieneCheck1 = $row.find('.checkCumple').is(':checked');
        var tieneCheck2 = $row.find('.checkAplica').is(':checked');
        var tieneCheck3 = $row.find('.checkCumple3').is(':checked');

        // ✅ LÓGICA ACTUALIZADA
        if (tieneCheck1) {
            // Si Checkbox1 está marcado:
            // 1. Habilitar selects y Observación1
            $row.find('.selectOpcion1, .selectOpcion2, .selectOpcion3, .selectOpcion4').prop('disabled', false);
            $row.find('.inputObservacion1').prop('disabled', false);
            // 2. BLOQUEAR Checkbox3
            $row.find('.checkCumple3').prop('disabled', true);
            // 3. ✅ NUEVO: Habilitar Checkbox2
            $row.find('.checkAplica').prop('disabled', false);
            // 4. ✅ NUEVO: Observación2 se habilita solo si Checkbox2 NO está marcado
            $row.find('.inputObservacion2').prop('disabled', tieneCheck2);
            
        } else if (tieneCheck3) {
            // Si Checkbox3 está marcado:
            // 1. Deshabilitar los selects
            $row.find('.selectOpcion1, .selectOpcion2, .selectOpcion3, .selectOpcion4').prop('disabled', true);
            // 2. BLOQUEAR Checkbox1
            $row.find('.checkCumple').prop('disabled', true);
            // 3. Habilitar Observación1
            $row.find('.inputObservacion1').prop('disabled', false);
            // 4. Habilitar Checkbox2
            $row.find('.checkAplica').prop('disabled', false);
            // 5. Observación2 se habilita solo si Checkbox2 NO está marcado
            $row.find('.inputObservacion2').prop('disabled', tieneCheck2);
            
        } else {
            // Ningún checkbox marcado: deshabilitar todo excepto los checkboxes principales
            $row.find('.selectOpcion1, .selectOpcion2, .selectOpcion3, .selectOpcion4').prop('disabled', true);
            $row.find('.checkCumple').prop('disabled', false);
            $row.find('.checkCumple3').prop('disabled', false);
            $row.find('.checkAplica').prop('disabled', true);
            $row.find('.inputObservacion1').prop('disabled', true);
            $row.find('.inputObservacion2').prop('disabled', true);
        }
    });
});

// 2. EL "INTERRUPTOR": Al hacer clic en Checkbox1
$('#tblFrecuenciaDatos tbody').on('change', '.checkCumple', function() {
    var $row = $(this).closest('tr');
    var inputs = $row.find('.selectOpcion1, .selectOpcion2, .selectOpcion3, .selectOpcion4');
    var checkAplica = $row.find('.checkAplica');
    var inputObs1 = $row.find('.inputObservacion1');
    var inputObs2 = $row.find('.inputObservacion2');
    var checkCumple3 = $row.find('.checkCumple3');
    
    if (this.checked) {
        // ✅ Si marca Check1:
        // 1. Habilitar selects y Observación1
        inputs.prop('disabled', false);
        inputObs1.prop('disabled', false);
        // 2. BLOQUEAR Checkbox3
        checkCumple3.prop('disabled', true).prop('checked', false);
        // 3. ✅ NUEVO: Habilitar Checkbox2
        checkAplica.prop('disabled', false);
        // 4. ✅ NUEVO: Observación2 se habilita solo si Checkbox2 NO está marcado
        inputObs2.prop('disabled', checkAplica.is(':checked'));
        
    } else {
        // ❌ Si desmarca Check1: Resetear y habilitar Checkbox3
        inputs.prop('disabled', true);
        inputs.each(function() { $(this).val($(this).find('option:first').val()); });
        inputObs1.prop('disabled', true).val('');
        checkCumple3.prop('disabled', false);
        checkAplica.prop('disabled', true).prop('checked', false);
        inputObs2.prop('disabled', true).val('');
    }
});

// 3. EL "INTERRUPTOR": Al hacer clic en Checkbox3
$('#tblFrecuenciaDatos tbody').on('change', '.checkCumple3', function() {
    var $row = $(this).closest('tr');
    var inputs = $row.find('.selectOpcion1, .selectOpcion2, .selectOpcion3, .selectOpcion4');
    var checkCumple = $row.find('.checkCumple');
    var checkAplica = $row.find('.checkAplica');
    var inputObs1 = $row.find('.inputObservacion1');
    var inputObs2 = $row.find('.inputObservacion2');
    
    if (this.checked) {
        // ✅ Si marca Check3:
        // 1. Borrar valores de los selects y deshabilitarlos
        inputs.each(function() { 
            $(this).val($(this).find('option:first').val()); 
        });
        inputs.prop('disabled', true);
        
        // 2. BLOQUEAR Checkbox1 y limpiar sus datos
        checkCumple.prop('disabled', true).prop('checked', false);
        
        // 3. Habilitar Observación1
        inputObs1.prop('disabled', false);
        
        // 4. ✅ BLOQUEAR Checkbox2 (NUEVO)
        checkAplica.prop('disabled', true).prop('checked', false);
        
        // 5. ✅ BLOQUEAR Observación2 (NUEVO)
        inputObs2.prop('disabled', true).val('');
        
    } else {
        // ❌ Si desmarca Check3: Resetear todo y habilitar Checkbox1
        inputs.prop('disabled', true);
        checkCumple.prop('disabled', false);
        checkAplica.prop('disabled', true).prop('checked', false);
        inputObs1.prop('disabled', true).val('');
        inputObs2.prop('disabled', true).val('');
    }
});

// 4. EL "INTERRUPTOR": Al hacer clic en Checkbox2
$('#tblFrecuenciaDatos tbody').on('change', '.checkAplica', function() {
    var $row = $(this).closest('tr');
    var inputObs2 = $row.find('.inputObservacion2');
    var checkCumple1 = $row.find('.checkCumple');
    var checkCumple3 = $row.find('.checkCumple3');
    
    // ✅ NUEVO: Funciona si Checkbox1 O Checkbox3 está marcado
    if (checkCumple1.is(':checked') || checkCumple3.is(':checked')) {
        // Invertir: si Check2 está marcado, DESHABILITAR Obs2
        // Si Check2 NO está marcado, HABILITAR Obs2
        inputObs2.prop('disabled', this.checked);
        
        if (this.checked) {
            inputObs2.val(''); // Borra lo escrito si marcas Check2
        }
    }
});

/* //////////////////////////////////////////////////////////////////////////////// */
/* -----------------------------GUARDAR CON VALIDACIÓN ACTUALIZADA-----------------------------------*/
/* //////////////////////////////////////////////////////////////////////////////// */

$(".btnGuardarFrecuencia").click(function (e) {
    e.preventDefault();

    if (!$.fn.DataTable.isDataTable("#tblFrecuenciaDatos")) {
        swal("Primero carga los datos antes de guardar.", "", "warning");
        return;
    }

    const tabla = $("#tblFrecuenciaDatos").DataTable();
    const registros = [];
    let errorValidacion = false; 

    // Recorremos todas las filas de la tabla
    tabla.rows().every(function () {
        if (errorValidacion) return false; 

        const data = this.data();
        const $row = $(this.node());

        const isChecked1 = $row.find(".checkCumple").is(":checked");
        const isChecked2 = $row.find(".checkAplica").is(":checked");
        const isChecked3 = $row.find(".checkCumple3").is(":checked");

        // --- SI NO HAY Checkbox1 NI Checkbox3 MARCADO, SALTAMOS ESTA FILA ---
        if (!isChecked1 && !isChecked3) {
            return;
        }

        const obs1 = $row.find(".inputObservacion1").val();
        const inputObservacion1 = obs1 ? obs1.trim() : "";
        
        const obs2 = $row.find(".inputObservacion2").val();
        const inputObservacion2 = obs2 ? obs2.trim() : "";

        // ✅ VALIDACIÓN 1: Si Checkbox3 está marcado, Observación1 es OBLIGATORIA
        if (isChecked3 && inputObservacion1 === "") {
            swal("Atención", "Si marcas la casilla 'Cumple limpieza' (Check3), debes escribir la Observación 1.", "warning");
            errorValidacion = true;
            return false;
        }

        // ✅ VALIDACIÓN 2: Si Checkbox1 o Checkbox3 está marcado y Checkbox2 NO está marcado, Observación2 es OBLIGATORIA
        if ((isChecked1) && !isChecked2 && inputObservacion2 === "") {
            swal("Atención", "Si NO marcas la casilla 'Aplica' (Check2), debes escribir la Observación 2.", "warning");
            errorValidacion = true;
            return false;
        }

        // ✅ NUEVA LÓGICA DE ENVÍO:
        // Si Checkbox3 está marcado, enviar selects VACÍOS
        let porcentaje1 = "";
        let porcentaje2 = "";
        let porcentaje3 = "";
        let porcentaje4 = "";
        let chebox2 = "";

        if (!isChecked3) { 
            chebox2 = isChecked2 ? "SI" : "NO";
        }
// Si Check3 está marcado → queda vacío


        if (isChecked1 && !isChecked3) {
            // Solo si Checkbox1 está marcado (y Checkbox3 NO), enviar valores de selects
            porcentaje1 = $row.find(".selectOpcion1").val() || "";
            porcentaje2 = $row.find(".selectOpcion2").val() || "";
            porcentaje3 = $row.find(".selectOpcion3").val() || "";
            porcentaje4 = $row.find(".selectOpcion4").val() || "";
           
        }
        // Si Checkbox3 está marcado, los porcentajes quedan vacíos

        registros.push({
            nombre_operacion: data.nombre_operacion ?? "",
            tipo_operacion: data.tipo_operacion ?? "",
            codigo: data.codigo ?? "",
            tipo_aseo: data.tipo_aseo ?? "",
            item_registro: data.item_registro ?? "",
            chebox1: isChecked1 ? "SI" : "NO",
            chebox3: isChecked3 ? "SI" : "NO",
            observacion1: inputObservacion1, 
            porcentaje1: porcentaje1,
            porcentaje2: porcentaje2,
            porcentaje3: porcentaje3,
            porcentaje4: porcentaje4,
            chebox2: chebox2,
            observacion2: inputObservacion2
        });
    });

    if (errorValidacion) return;

    if (registros.length === 0) {
        swal("No has seleccionado ningún dato para guardar.", "Marca Checkbox1 o Checkbox3 en al menos una fila.", "warning");
        return;
    }

    // ✅ ENVIAR DATOS
    $.ajax({
        url: "../../BACKEND/controller/FOR-S-CCI-70.php",
        type: "POST",
        data: {
            formFrecuenciaInspeccion: true,
            nombre_operacion: registros.map(r => r.nombre_operacion),
            tipo_operacion: registros.map(r => r.tipo_operacion),
            codigo: registros.map(r => r.codigo),
            tipo_aseo: registros.map(r => r.tipo_aseo),
            item_registro: registros.map(r => r.item_registro),
            chebox1: registros.map(r => r.chebox1),
            chebox3: registros.map(r => r.chebox3),
            observacion1: registros.map(r => r.observacion1),
            porcentaje1: registros.map(r => r.porcentaje1),
            porcentaje2: registros.map(r => r.porcentaje2),
            porcentaje3: registros.map(r => r.porcentaje3),
            porcentaje4: registros.map(r => r.porcentaje4),
            chebox2: registros.map(r => r.chebox2),
            observacion2: registros.map(r => r.observacion2),
            nombreCalidadfrecuencia: $("#nombreCalidadfrecuencia").val().trim(),
            nombreCalidadfrecuencia1: $("#nombreCalidadfrecuencia1").val().trim(),
            nombreCalidadfrecuencia2: $("#nombreCalidadfrecuencia2").val().trim()
        },
        dataType: "json",
        success: function (response) {
            console.log("✅ Respuesta del servidor:", response);
            
            if (response.ok) {
                // Mostrar mensaje detallado
                let mensaje = `✅ Se guardaron ${response.guardados} registro(s) correctamente.`;
                if (response.duplicados > 0) {
                    mensaje += `\n⚠️ ${response.duplicados} ya estaban guardados hoy.`;
                }
                
                swal("¡Éxito!", mensaje, "success").then(() => {
                    // Recargar la tabla para mostrar solo los pendientes
                    recargarTablaDatos();
                });
            } else {
                swal("Atención", response.message || "Algunos registros no se pudieron guardar", "warning").then(() => {
                    recargarTablaDatos();
                });
            }
        },
        error: function (xhr, status, error) {
            console.error("❌ Error:", xhr.responseText);
            swal("Error al enviar los datos.", error, "error");
        }
    });
});

/* //////////////////////////////////////////////////////////////////////////////// */
/* -----------------------------FUNCIÓN PARA RECARGAR TABLA-----------------------------------*/
/* //////////////////////////////////////////////////////////////////////////////// */

function recargarTablaDatos() {
    console.log("🔄 Recargando tabla con filtros:", filtrosActuales);
    
    // Destruir la tabla actual completamente
    if ($.fn.DataTable.isDataTable("#tblFrecuenciaDatos")) {
        tablaFrecuenciaDatos.destroy();
        $("#tblFrecuenciaDatos tbody").empty();
    }
    
    // Esperar un momento para asegurar que se destruyó
    setTimeout(() => {
        // Simular clic en el botón de cargar datos para recrear la tabla
        $(".btnCargarFrecuenciaDatos").click();
    }, 300);
}

// ----------  Fin Frecuencia Inspeccion------------------
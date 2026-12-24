// ----------  Frecuencia Inspeccion------------------
  // declarar la variable en scope superior para evitar ReferenceError
  // ===============================
// Cargar datos de inspección (case 69)
// ===============================
var tablaFrecuenciaDatos;

// 🔹 BOTÓN: CARGAR DATOS
$(".btnCargarFrecuenciaDatos").click(function (e) {
  e.preventDefault();

  const planta = $("#tipoPlantaSelect").val();
  const proceso = $("#procesoSelect").val();
  const frecuencia = $("#nivelInspeccion").val();

  if (!planta || !proceso || !frecuencia) {
    swal("Selecciona Planta, Proceso y Nivel de Inspección", "", "warning");
    return;
  }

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
      url: "../../BACKEND/controltablas/FOR-S-CCI-17.php",
      type: "POST",
      data: {
        opcion: 69,
        planta: planta,
        proceso: proceso,
        frecuencia: frecuencia
      },
      dataSrc: function (json) {
        swal.close();

        // ✅ Maneja ambos formatos de respuesta:
        // { ok:true, sample:[...] }  o  [ ... ]
        if (json && json.ok && Array.isArray(json.sample)) {
          return json.sample;
        } else if (Array.isArray(json)) {
          return json;
        } else {
          console.error("⚠️ Respuesta inesperada del servidor:", json);
          swal("Error en los datos recibidos", "", "error");
          return [];
        }
      }
    },
    columns: [
      { data: "planta" },
      { data: "area" },
      { data: "detalle_material" },
      { data: "estado" },
      { data: "tipo_material" },
      { data: "frecuencia_inspeccion" },
      { data: "cantidad", render: data => `<input type="number" min="0" max="9999" maxlength="4" class="form-control inputCantidad text-center" style="width:80px" value="${data ?? ""}">` },
      { data: "ausentes", render: data => `<input type="number" min="0" max="9999" maxlength="4" class="form-control inputAusentes text-center" style="width:80px" value="${data ?? ""}">` },
      { data: "incompletos", render: data => `<input type="number" min="0" max="9999" maxlength="4" class="form-control inputIncompletos text-center" style="width:80px" value="${data ?? ""}">` }
    ],

    scrollX: true,
    initComplete: function () {
      swal("Datos cargados correctamente", "", "success");
    },
    autoWidth: false,
    paging: true,
    searching: true,
    info: false,
    dom: "t<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
  });
});

// ===============================
// Enviar datos al registro
// ===============================

var tablaFrecuenciaIn;

$(".btnfrecuenciaIn").click(function (e) {
  e.preventDefault();

  if (tablaFrecuenciaIn) {
    tablaFrecuenciaIn.destroy();
  }

  tablaFrecuenciaIn = $("#tblfrecuenciaIn").DataTable({
    ajax: {
      url: "../../BACKEND/controltablas/FOR-S-CCI-17.php", 
      type: "POST",
      data: { opcion: 70 },
      dataSrc: ""
    },
    columns: [
      { data: "id" },
      { data: "fecha" },
      { data: "planta" },
      { data: "area" },
      { data: "detalle_material" },
      { data: "estado" },
      { data: "tipo_material" },
      { data: "frecuencia_inspeccion" },
      { data: "cantidad" },
      { data: "ausentes" },
      { data: "incompletos" },
      { data: "nombreCalidadfrecuencia" },
      { data: "nombreCalidadfrecuencia1" }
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
/* -----------------------------ENVIO DE FORMULARO-----------------------------------*/
/* //////////////////////////////////////////////////////////////////////////////// */
$(".btnGuardarFrecuencia").click(function (e) {
  e.preventDefault();

  if (!$.fn.DataTable.isDataTable("#tblFrecuenciaDatos")) {
    swal("Primero carga los datos antes de guardar.", "", "warning");
    return;
  }

  const tabla = $("#tblFrecuenciaDatos").DataTable();
  const registros = [];

  let filaError = null;

  tabla.rows().every(function (index) {
    const data = this.data();
    const $row = $(this.node());

    const cantidad = $row.find(".inputCantidad").val().trim();
    const ausentes = $row.find(".inputAusentes").val().trim();
    const incompletos = $row.find(".inputIncompletos").val().trim();

    // 🔥 VALIDACIÓN: si cualquiera está vacío → error
    if (cantidad === "" || ausentes === "" || incompletos === "") {
      filaError = index + 1; // número humano (no zero-based)
      return false; // rompe el recorrido
    }

    registros.push({
      planta: data.planta,
      proceso: data.area,
      detalle_material: data.detalle_material,
      estado: data.estado,
      tipo_material: data.tipo_material,
      frecuencia_inspeccion: data.frecuencia_inspeccion,
      cantidad: parseInt(cantidad),
      ausentes: parseInt(ausentes),
      incompletos: parseInt(incompletos),
    });
  });

  // SI HAY UN ERROR EN ALGUNA FILA ❌
  if (filaError !== null) {
    swal(
      "Campos incompletos",
      `Por favor llena todos los campos numéricos en la fila ${filaError}.`,
      "warning"
    );
    return;
  }

  if (registros.length === 0) {
    swal("No hay datos en la tabla para enviar.", "", "error");
    return;
  }

  $.ajax({
    url: "../../BACKEND/controller/FOR-S-CCI-17.php",
    type: "POST",
    data: {
      formFrecuenciaInspeccion: true,
      planta: registros.map(r => r.planta),
      proceso: registros.map(r => r.proceso),
      detalle_material: registros.map(r => r.detalle_material),
      estado: registros.map(r => r.estado),
      tipo_material: registros.map(r => r.tipo_material),
      frecuencia_inspeccion: registros.map(r => r.frecuencia_inspeccion),
      cantidad: registros.map(r => r.cantidad),
      ausentes: registros.map(r => r.ausentes),
      incompletos: registros.map(r => r.incompletos),
      nombreCalidadfrecuencia: $("#nombreCalidadfrecuencia").val().trim(),
      nombreCalidadfrecuencia1: $("#nombreCalidadfrecuencia1").val().trim()
    },
    success: function (respuesta) {
      console.log("Respuesta servidor:", respuesta);
      swal("Datos guardados correctamente", "", "success");

      setTimeout(() => {
        tabla.clear().draw();
      }, 1000);
    },
    error: function (xhr, status, error) {
      console.error("Error AJAX:", error);
      swal("Error al enviar los datos.", "", "error");
    }
  });
});





  

 
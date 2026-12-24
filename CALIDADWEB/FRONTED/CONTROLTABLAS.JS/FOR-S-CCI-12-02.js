// FOR-S-CCI-12-02 CONTROL DE RECEPCION DE MATERIA PRIMA CARNICA - TABLA DE CONSULTA

const URL_CONSULTA_MPC = "../../BACKEND/controltablas/FOR-S-CCI-12-02.php";

// Opciones para las columnas que se editan con select
const OPC_CUMPLE = ["Cumple", "No Cumple"];
const OPC_ACEPTACION = ["Aceptacion", "Rechazo"];

// Columnas de la tabla, en el MISMO orden que el <thead> del HTML.
// editable: se puede modificar con el botón editar
// tipo: "text" (por defecto), "number", "date" o un arreglo de opciones para select
const COLUMNAS_MPC = [
  { data: "ID" },
  { data: "fecha" },
  // Datos generales
  { data: "mpc", editable: true },
  { data: "proveedor", editable: true },
  { data: "peso", editable: true, tipo: "number" },
  { data: "lote", editable: true },
  { data: "fechaVenc", editable: true, tipo: "date" },
  // Aspectos higiénicos del vehículo
  { data: "placa", editable: true },
  { data: "thermoking", editable: true, tipo: OPC_CUMPLE },
  { data: "paredesTecho", editable: true, tipo: OPC_CUMPLE },
  { data: "puertasCortinas", editable: true, tipo: OPC_CUMPLE },
  { data: "carnetManipulador", editable: true, tipo: OPC_CUMPLE },
  // Características organolépticas
  { data: "color", editable: true, tipo: OPC_CUMPLE },
  { data: "olor", editable: true, tipo: OPC_CUMPLE },
  { data: "textura", editable: true, tipo: OPC_CUMPLE },
  { data: "empaque", editable: true, tipo: OPC_CUMPLE },
  { data: "presenciaPluma", editable: true },
  { data: "temperaturaCuarto", editable: true, tipo: "number" },
  // Recepción
  { data: "loteRecepcion", editable: true },
  { data: "aceptacionR", editable: true, tipo: OPC_ACEPTACION },
  { data: "certificadoCalidad", editable: true, tipo: OPC_CUMPLE },
  { data: "paisOrigen", editable: true },
  { data: "consecutivo", editable: true, tipo: "number" },
  // Observaciones y firmas
  { data: "correctivas", editable: true },
  { data: "observaciones", editable: true },
  { data: "verificado", editable: true },
  { data: "aprobo", editable: true },
];

// Colores para Cumple / No Cumple dentro de la tabla
const COLORES_CELDA = {
  Cumple: "lightgreen",
  "No Cumple": "lightcoral",
  Aceptacion: "lightgreen",
  Rechazo: "lightcoral",
};

// Evita que un texto con < > " rompa el HTML de la celda
function escaparHTML(valor) {
  return String(valor ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

// Crea el input o select para editar una celda
function crearEditor(col, valor) {
  const v = escaparHTML(valor);
  if (Array.isArray(col.tipo)) {
    const opciones = col.tipo
      .map(
        (o) =>
          `<option value="${o}" ${o === valor ? "selected" : ""}>${o}</option>`,
      )
      .join("");
    return `<select class="form-select form-select-sm" data-campo="${col.data}">
              <option value="">--</option>${opciones}
            </select>`;
  }
  const tipo = col.tipo || "text";
  return `<input type="${tipo}" step="any" class="form-control form-control-sm" value="${v}" data-campo="${col.data}">`;
}

// Solo los administradores ven las columnas Editar / Eliminar (esUsuarioAdmin viene del PHP)
const PUEDE_EDITAR_MPC =
  typeof esUsuarioAdmin !== "undefined" && esUsuarioAdmin === true;

$(document).ready(function () {
  // ---------- ANCHOS DEL ENCABEZADO ----------
  // Se lee el min-width / max-width del style de cada <th> del HTML,
  // para aplicarlo también a las celdas (con scrollX DataTables no lo hace solo)
  const ANCHOS_TH = $("#tblMPC thead th")
    .map(function () {
      return { min: this.style.minWidth, max: this.style.maxWidth };
    })
    .get();

  // ---------- CREAR LA TABLA VACÍA AL CARGAR LA PÁGINA ----------
  // Así el encabezado queda dentro del scroll de DataTables desde el inicio
  const tablaMPC = $("#tblMPC").DataTable({
    data: [],
    order: [[0, "desc"]],
    columns: [
      ...COLUMNAS_MPC.map((col, i) => ({
        data: col.data,
        defaultContent: "",
        // Las celdas respetan el mismo min-width / max-width de su <th>
        createdCell: function (td) {
          if (ANCHOS_TH[i].min) td.style.minWidth = ANCHOS_TH[i].min;
          if (ANCHOS_TH[i].max) {
            td.style.maxWidth = ANCHOS_TH[i].max;
            // Permite partir palabras muy largas sin espacios para no pasarse del ancho
            td.style.wordBreak = "break-word";
          }
        },
        render: function (valor, type) {
          if (type !== "display") return valor;
          const color = COLORES_CELDA[valor];
          return color
            ? `<span class="badge text-dark" style="background:${color}">${escaparHTML(valor)}</span>`
            : escaparHTML(valor);
        },
      })),
      {
        data: null,
        orderable: false,
        searchable: false,
        visible: PUEDE_EDITAR_MPC,
        className: "text-center no-export",
        // Botón ELIMINAR (izquierda)
        render: () =>
          "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>",
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        visible: PUEDE_EDITAR_MPC,
        className: "text-center no-export",
        // Botón EDITAR (derecha)
        render: () =>
          "<button class='btn btn-primary btn-sm btnEditar'><i class='fas fa-edit'></i></button>",
      },
    ],
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json",
    },
    scrollX: true,
    scrollCollapse: true,
    autoWidth: false,
    dom: "Bfrtip",
    buttons: [
      { extend: "pageLength", className: "btn btn-warning" },
      {
        extend: "excelHtml5",
        autoFilter: true,
        sheetName: "RECEPCION MATERIA PRIMA",
        title: "FOR-S-CCI-12-02 CONTROL DE RECEPCION DE MATERIA PRIMA CARNICA",
        text: '<i class="fas fa-file-excel"></i> GENERAR EXCEL',
        className: "btn btn-success",
        exportOptions: { columns: ":not(.no-export)" },
      },
    ],
  });

  // ---------- TRAER LOS DATOS DEL SERVIDOR ----------
  // mensajeExito (opcional): texto a mostrar cuando termine de recargar (después de editar o eliminar)
  function cargarDatosMPC(mensajeExito) {
    Swal.fire({
      title: "Cargando datos...",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    $.post(URL_CONSULTA_MPC, { opcion: 41 }, null, "json")
      .done(function (resp) {
        // Si el PHP devolvió un error en vez de la lista
        if (!Array.isArray(resp)) {
          Swal.fire(
            "Error",
            resp.msg || "No se pudieron cargar los datos",
            "error",
          );
          return;
        }
        tablaMPC.clear().rows.add(resp).draw(false);
        tablaMPC.columns.adjust();
        if (mensajeExito) {
          Swal.fire("¡Éxito!", mensajeExito, "success");
        } else {
          Swal.close();
        }
      })
      .fail(function (xhr) {
        console.error(xhr.responseText);
        Swal.fire("Error", "No se pudo conectar con el servidor", "error");
      });
  }

  // ---------- BOTÓN CARGAR TABLA ----------
  $(".btnCargarMPC").on("click", function (e) {
    e.preventDefault();
    cargarDatosMPC();
  });

  // La tabla se crea dentro de un tab oculto: al mostrar el tab se recalculan los anchos
  $('a[data-bs-toggle="tab"]').on("shown.bs.tab", function () {
    tablaMPC.columns.adjust();
  });

  // ---------- EDITAR ----------
  $("#tblMPC tbody").on("click", ".btnEditar", function (e) {
    e.preventDefault();
    const $row = $(this).closest("tr");
    const datos = tablaMPC.row($row).data();

    $row.find("td").each(function (index) {
      const col = COLUMNAS_MPC[index];
      if (col && col.editable) {
        $(this).html(crearEditor(col, datos[col.data]));
      }
    });

    $(this)
      .removeClass("btn-primary btnEditar")
      .addClass("btn-success btnGuardar")
      .html('<i class="fas fa-save"></i>');
    $row
      .find(".btnBorrar")
      .removeClass("btn-danger btnBorrar")
      .addClass("btn-secondary btnCancelar")
      .html('<i class="fas fa-times"></i>');
  });

  // ---------- GUARDAR ----------
  $("#tblMPC tbody").on("click", ".btnGuardar", function (e) {
    e.preventDefault();
    const $row = $(this).closest("tr");
    const datos = tablaMPC.row($row).data();
    const enviar = { opcion: 43, id: datos.ID };

    $row.find("[data-campo]").each(function () {
      enviar[$(this).data("campo")] = $(this).val();
    });

    $.post(URL_CONSULTA_MPC, enviar, null, "json")
      .done(function (resp) {
        if (resp.status === "success") {
          cargarDatosMPC("Registro actualizado");
        } else {
          Swal.fire("Error", resp.msg || "No se pudo actualizar", "error");
        }
      })
      .fail(() =>
        Swal.fire("Error", "No se pudo conectar con el servidor", "error"),
      );
  });

  // ---------- CANCELAR EDICIÓN ----------
  $("#tblMPC tbody").on("click", ".btnCancelar", function (e) {
    e.preventDefault();
    // Volver a dibujar la fila con los datos originales, sin ir al servidor
    tablaMPC.row($(this).closest("tr")).invalidate().draw(false);
  });

  // ---------- ELIMINAR ----------
  $("#tblMPC tbody").on("click", ".btnBorrar", function (e) {
    e.preventDefault();
    const datos = tablaMPC.row($(this).closest("tr")).data();

    Swal.fire({
      title: "¿Eliminar registro?",
      text: "ID: " + datos.ID + " - " + (datos.mpc || ""),
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      confirmButtonText: "Sí, borrar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (!result.isConfirmed) return;

      $.post(URL_CONSULTA_MPC, { opcion: 42, id: datos.ID }, null, "json")
        .done(function (resp) {
          if (resp.status === "success") {
            cargarDatosMPC("Registro eliminado");
          } else {
            Swal.fire("Error", resp.msg || "No se pudo eliminar", "error");
          }
        })
        .fail(() =>
          Swal.fire("Error", "No se pudo conectar con el servidor", "error"),
        );
    });
  });
});

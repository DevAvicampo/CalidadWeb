// FOR-S-CCI-38 CONTROL DEFECTOS CANAL SALIDA CHILLER - TABLA DE CONSULTA

const URL_CONSULTA_38 = "../../BACKEND/controltablas/FOR-S-CCI-38.php";

// Separa cada registro en varias filas: una por cada defecto de granja / deficiencia de proceso
function expandirDefectos(data) {
  const newData = [];
  data.forEach(function (item) {
    try {
      const defectos = Object.entries(JSON.parse(item.defectos_granjas));
      const deficiencias = Object.entries(JSON.parse(item.deficiencia_proceso));
      const maxLength = Math.max(defectos.length, deficiencias.length);

      for (let i = 0; i < maxLength; i++) {
        newData.push({
          ...item,
          defecto: defectos[i] ? defectos[i][0] : "",
          cantidad_defecto: defectos[i] ? defectos[i][1] : "",
          deficiencia: deficiencias[i] ? deficiencias[i][0] : "",
          cantidad_deficiencia: deficiencias[i] ? deficiencias[i][1] : "",
        });
      }
    } catch (e) {
      console.error("Error al procesar los datos:", e);
      newData.push({
        ...item,
        defecto: "",
        cantidad_defecto: "",
        deficiencia: "",
        cantidad_deficiencia: "",
      });
    }
  });
  return newData;
}

$(document).ready(function () {
  // ---------- CREAR LA TABLA VACÍA AL CARGAR LA PÁGINA ----------
  // scrollX: el scroll horizontal queda solo en la tabla (no en botones ni paginación)
  // y el encabezado no se desborda antes de cargar los datos
  const tablalimpieza = $("#tblDefectosCanal").DataTable({
    data: [],
    order: [],
    columns: [
      { data: "ID" },
      { data: "fecha" },
      { data: "granjas" },
      { data: "viaje" },
      { data: "tipo_ave" },
      { data: "defecto" },
      { data: "cantidad_defecto" },
      { data: "porcentaje_granja" },
      { data: "deficiencia" },
      { data: "cantidad_deficiencia" },
      { data: "porcentaje_proceso" },
      { data: "porcentaje_global" },
      { data: "verificado" },
      { data: "aprobo" },
      {
        data: null,
        orderable: false,
        searchable: false,
        width: "80px",
        className: "text-center no-export",
        render: function () {
          return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
        },
      },
      {
        data: null,
        orderable: false,
        searchable: false,
        width: "80px",
        className: "text-center no-export",
        render: function (data, type, row) {
          return (
            "<button class='btn btn-primary btn-sm btnEditar' data-id='" +
            row.ID +
            "'><i class='fas fa-edit'></i></button>"
          );
        },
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
      {
        extend: "pageLength",
        className: "btn btn-warning",
      },
      {
        extend: "excelHtml5",
        autoFilter: true,
        sheetName: "CONTROL DEFECTOS CANAL SALIDA CHILLER",
        title: "CONTROL DEFECTOS CANAL SALIDA CHILLER",
        text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
        className: "btn btn-success",
        // Exporta todas las columnas menos los botones
        exportOptions: { columns: ":not(.no-export)" },
      },
    ],
  });

  // ---------- TRAER LOS DATOS DEL SERVIDOR ----------
  // mensajeExito (opcional): texto a mostrar al terminar (después de editar o eliminar)
  function cargarDatos38(mensajeExito) {
    Swal.fire({
      title: "Cargando datos...",
      allowOutsideClick: false,
      didOpen: () => Swal.showLoading(),
    });

    $.post(URL_CONSULTA_38, { opcion: 41 }, null, "json")
      .done(function (resp) {
        if (!Array.isArray(resp)) {
          Swal.fire(
            "Error",
            resp.message || resp.msg || "No se pudieron cargar los datos",
            "error",
          );
          return;
        }
        tablalimpieza.clear().rows.add(expandirDefectos(resp)).draw(false);
        tablalimpieza.columns.adjust();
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
  $(".btnDefectosCanal").on("click", function (e) {
    e.preventDefault();
    cargarDatos38();
  });

  // La tabla está en un tab oculto: al mostrar el tab se recalculan los anchos
  $('a[data-bs-toggle="tab"]').on("shown.bs.tab", function () {
    tablalimpieza.columns.adjust();
  });

  // ---------- ELIMINAR ----------
  $("#tblDefectosCanal tbody").on("click", ".btnBorrar", function (e) {
    e.preventDefault();
    const data = tablalimpieza.row($(this).closest("tr")).data();

    Swal.fire({
      title: "¿Eliminar registro?",
      text: "ID: " + data.ID,
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      confirmButtonText: "Sí, borrar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (!result.isConfirmed) return;

      $.post(URL_CONSULTA_38, { opcion: 42, id: data.ID })
        .done(() => cargarDatos38("Registro eliminado"))
        .fail(() => Swal.fire("Error", "No se pudo eliminar", "error"));
    });
  });

  // ---------- EDITAR ----------
  $("#tblDefectosCanal tbody").on("click", ".btnEditar", function (e) {
    e.preventDefault();
    const $row = $(this).closest("tr");
    const columnas = tablalimpieza.settings().init().columns;

    $row.find("td").each(function (index) {
      // Editamos columnas de la 1 a la 13 (evitando ID y botones)
      if (index > 0 && index < 14) {
        const valorActual = $(this).text().replace(/"/g, "&quot;");
        const nombreColumna = columnas[index].data;
        $(this).html(
          `<input type="text" class="form-control form-control-sm" value="${valorActual}" data-campo="${nombreColumna}">`,
        );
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
  $("#tblDefectosCanal tbody").on("click", ".btnGuardar", function (e) {
    e.preventDefault();
    const $row = $(this).closest("tr");
    const dataRow = tablalimpieza.row($row).data();
    const datosActualizados = { opcion: 43, id: dataRow.ID };

    $row.find("input").each(function () {
      const campo = $(this).data("campo");
      if (campo) datosActualizados[campo] = $(this).val();
    });

    $.post(URL_CONSULTA_38, datosActualizados)
      .done(() => cargarDatos38("Registro actualizado"))
      .fail(() => Swal.fire("Error", "No se pudo actualizar", "error"));
  });

  // ---------- CANCELAR EDICIÓN ----------
  $("#tblDefectosCanal tbody").on("click", ".btnCancelar", function (e) {
    e.preventDefault();
    // Volver a dibujar la fila con sus datos originales, sin ir al servidor
    tablalimpieza.row($(this).closest("tr")).invalidate().draw(false);
  });
});

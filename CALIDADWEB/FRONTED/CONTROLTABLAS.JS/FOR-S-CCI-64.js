// ============================================================
// FUNCIÓN PARA INICIALIZAR DATATABLE CON ACCIONES (EDITAR/BORRAR)
// ============================================================
function initPreopeTableConAcciones(btnClass, tableId, opcionVal) {
    $(btnClass).click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        // Destruir instancia previa si existe
        if ($.fn.DataTable.isDataTable(tableId)) {
            $(tableId).DataTable().destroy();
        }

        // Configurar columnas según la opción
        let columns, columnDefs, editableIndexes;

        if (opcionVal === 34) {
            // Opción 34: Verificación (tabla preope_variable)
            columns = [
                { data: "id" },
                { data: "fecha" },
                { data: "ptoMuestreo" },
                { data: "hora" },
                { data: "cloro" },
                { data: "desinf" },
                { data: "esteriliza" },
                // Columna de acciones (editar)
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function () {
                        return "<button class='btn btn-primary btn-sm btnEditar'><i class='fas fa-edit'></i></button>";
                    }
                },
                // Columna de acciones (borrar)
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function () {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                }
            ];
            columnDefs = [];
            // Índices editables: fecha(1), ptoMuestreo(2), hora(3), cloro(4), desinf(5), esteriliza(6)
            editableIndexes = [1, 2, 3, 4, 5, 6];
        } else {
            // Opciones 20 a 33 (preoperativos)
            columns = [
                { data: "id" },
                { data: "fecha" },
                { data: "superficie" },
                { data: "novedad" },
                { data: "observacion" },
                { data: "cumplimiento" },
                { data: "cTotal" },
                { data: "calidad" },
                { data: "correccion" },
                { data: "respon_invima" },
                { data: "firm_invima" },
                { data: "aprobo" },
                // Acciones
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function () {
                        return "<button class='btn btn-primary btn-sm btnEditar'><i class='fas fa-edit'></i></button>";
                    }
                },
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function () {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                }
            ];
            columnDefs = [
                {
                    targets: 10, // Columna firm_invima
                    render: function (data, type, row) {
                        if (data && data.length > 50) {
                            return '<img src="' + data + '" width="120" style="border:1px solid #ddd; border-radius:5px; background:white;"/>';
                        } else {
                            return '<span class="badge bg-secondary">Sin Firma</span>';
                        }
                    },
                },
            ];
            // Índices editables (sin contar id y firma): fecha(1), superficie(2), novedad(3), observacion(4), cumplimiento(5), cTotal(6), calidad(7), correccion(8), respon_invima(9), aprobo(11)
            editableIndexes = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11];
        }

        // Inicializar DataTable
        let tabla = $(tableId).DataTable({
            ajax: {
                url: "../../BACKEND/controltablas/FOR-S-CCI-64.php",
                type: "POST",
                data: { opcion: opcionVal },
                dataSrc: "",
            },
            columns: columns,
            columnDefs: columnDefs,
            autoWidth: false,
            scrollX: true,
            scrollCollapse: true,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
            },
            dom: "Bfrtip",
            buttons: [
                {
                    extend: "pageLength",
                    className: "btn btn-warning"
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "Datos",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                }
            ],
            initComplete: function () {
                swal.close();
            }
        });

        // --- EVENTOS DE EDICIÓN Y ELIMINACIÓN ---

        // ELIMINAR
        $(tableId + ' tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            let data = tabla.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-64.php",
                        type: "POST",
                        data: { 
                            opcion: 40, 
                            id: data.id,
                            tipo: (opcionVal === 34 ? 'variable' : 'preoperativo')
                        },
                        success: function () {
                            tabla.ajax.reload(null, false);
                            swal.fire("¡Éxito!", "Registro eliminado", "success");
                        }
                    });
                }
            });
        });

        // EDITAR (activar modo edición inline)
        $(tableId + ' tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            let $row = $(this).closest('tr');

            // Convertir celdas editables en inputs
            $row.find('td').each(function (index) {
                if (editableIndexes.includes(index)) {
                    let valorActual = $(this).text().trim();
                    let nombreColumna = tabla.settings().init().columns[index].data;
                    // Agregamos un estilo inline "width: 100%" y un contenedor pequeño
                        $(this).html(`
                            <input type="text" 
                                class="form-control form-control-sm" 
                                style="min-width: 70px; width: 100%; padding: 2px;" 
                                value="${valorActual}" 
                                data-campo="${nombreColumna}">
                        `);
                }
            });

            // Cambiar botón Editar por Guardar
            $(this).removeClass('btn-primary btnEditar').addClass('btn-success btnGuardar').html('<i class="fas fa-save"></i>');
            // Cambiar botón Borrar por Cancelar
            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar').addClass('btn-secondary btnCancelar').html('<i class="fas fa-times"></i>');
        });

        // GUARDAR (enviar cambios)
        $(tableId + ' tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            let $row = $(this).closest('tr');
            let dataRow = tabla.row($row).data();
            let datosActualizados = { 
                opcion: 41, 
                id: dataRow.id,
                tipo: (opcionVal === 34 ? 'variable' : 'preoperativo')
            };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                if (campo) datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-64.php",
                type: "POST",
                data: datosActualizados,
                success: function () {
                    tabla.ajax.reload(null, false);
                    swal.fire("¡Éxito!", "Registro actualizado", "success");
                }
            });
        });

        // CANCELAR (salir del modo edición sin guardar)
        $(tableId + ' tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            tabla.ajax.reload(null, false);
        });
    });
}

// ============================================================
// INICIALIZACIÓN DE TODAS LAS TABLAS (20 a 34)
// ============================================================
$(document).ready(function () {
    const preopeButtons = [
        { btn: ".btnPreopePlataforma", table: "#tblPreopePlataforma", op: 20 },
        { btn: ".btnPreopeEscaldados", table: "#tblPreopeEscaldados", op: 21 },
        { btn: ".btnPreopeEvisc", table: "#tblPreopeEvisc", op: 22 },
        { btn: ".btnPreopeEmpaque", table: "#tblPreopeEmpaque", op: 23 },
        { btn: ".btnPreopeEnfria", table: "#tblPreopeEnfria", op: 24 },
        { btn: ".btnPreopeFileteo", table: "#tblPreopeFileteo", op: 25 },
        { btn: ".btnPreopeDesprese", table: "#tblPreopeDesprese", op: 26 },
        { btn: ".btnPreopePavo", table: "#tblPreopePavo", op: 27 },
        { btn: ".btnPreopePost", table: "#tblPreopePost", op: 28 },
        { btn: ".btnPreopeHielo", table: "#tblPreopeHielo", op: 29 },
        { btn: ".btnPreopeAlimentacion", table: "#tblPreopeAlimentacion", op: 30 },
        { btn: ".btnPreopeCanastilla", table: "#tblPreopeCanastilla", op: 31 },
        { btn: ".btnPreopeLavanderia", table: "#tblPreopeLavanderia", op: 32 },
        { btn: ".btnPreopeCarnesEspeciales", table: "#tblPreopeCarnesEspeciales", op: 33 },
        { btn: ".btnPreopeVerifi", table: "#tblPreopeVerifi", op: 34 },
    ];

    preopeButtons.forEach(item => {
        initPreopeTableConAcciones(item.btn, item.table, item.op);
    });
});
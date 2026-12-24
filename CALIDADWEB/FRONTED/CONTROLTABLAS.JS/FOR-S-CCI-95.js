$(document).ready(function() {
    $(".btnroturacondicion").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable("#tblroturacondicion")) {
            $("#tblroturacondicion").DataTable().destroy();
        }

        let tablaRoturaCondicion = $("#tblroturacondicion").DataTable({
            ajax: {
                url: "../../BACKEND/controltablas/FOR-S-CCI-95.php",
                type: "POST",
                data: { opcion: 68 },
                dataSrc: "",
            },
            columns: [
                { data: "id", width: "50px" },
                { data: "fecha", width: "100px" },
                { data: "hora", width: "80px" },
                { data: "planta_recondi" },
                { data: "areas_recondi" },
                { data: "tipo_reporte" },
                { data: "tipos_reportes" },
                { data: "preguntas_rotura" },
                { data: "decripcion" },
                { data: "nombre_proceso" },
                { data: "nombre_calidad" },
                { data: "area_liberada" },
                { data: "area_siono" },
                { data: "descripcion_extra" },
                { data: "descripcion_extra1" },
                { data: "descripcion_extra2" },
                { data: "descripcion_extra3" },
                { data: "descripcion_extra4" },
                { data: "descripcion_extra5" },
                { data: "descripcion_extra6" },
                { data: "descripcion_extra7" },
                { data: "descripcion_extra8" },
                { data: "descripcion_extra9" },
                { data: "img_condicion" },
                { data: "img_condicion1" },
                { data: "fecha_despues", width: "100px" },
                { data: "hora_despues", width: "80px" },
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function() {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },
                {
                    data: null,
                    orderable: false,
                    width: "80px",
                    className: "text-center",
                    render: function(data, type, row) {
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.id + "'><i class='fas fa-edit'></i></button>";
                    }
                }
            ],
            columnDefs: [
                {
                    targets: 23,
                    data: "img_condicion",
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            return data ? '<img src="' + data + '" width="150" style="max-width: 150px; height: auto;"/>' : '';
                        }
                        if (type === 'sort' || type === 'filter' || type === 'export') {
                            return data ? 'Imagen Adjunta' : '';
                        }
                        return data;
                    },
                    type: 'html',
                    createdCell: function (td, cellData, rowData, row, col) {
                        if (cellData && cellData.startsWith('data:image/')) {
                            $(td).html('<img src="' + cellData + '" width="150" style="max-width: 150px; height: auto;"/>');
                        } else if (cellData) {
                            $(td).html(cellData);
                        } else {
                            $(td).html('');
                        }
                    }
                },
                {
                    targets: 24,
                    data: "img_condicion1",
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            return data ? '<img src="' + data + '" width="150" style="max-width: 150px; height: auto;"/>' : '';
                        }
                        if (type === 'sort' || type === 'filter' || type === 'export') {
                            return data ? 'Imagen Adjunta' : '';
                        }
                        return data;
                    },
                    type: 'html',
                    createdCell: function (td, cellData, rowData, row, col) {
                        if (cellData && cellData.startsWith('data:image/')) {
                            $(td).html('<img src="' + cellData + '" width="150" style="max-width: 150px; height: auto;"/>');
                        } else if (cellData) {
                            $(td).html(cellData);
                        } else {
                            $(td).html('');
                        }
                    }
                }
            ],
            "language": {
                "decimal": "",
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                "infoFiltered": "(Filtrado de _MAX_ total registros)",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscar:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            scrollX: false,
            scrollCollapse: false,
            autoWidth: false,
            // Solo la tabla queda dentro del scroll horizontal; botones, buscador, info y paginación quedan fuera
            dom: "Bfr<'table-responsive't>ip",
            buttons: [
                {
                    extend: "pageLength",
                    className: "btn btn-warning",
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "Rotura y Condición",
                    title: "Rotura y Condición",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: ':not(:last-child):not(:nth-last-child(2)):not(:nth-child(24)):not(:nth-child(25))'
                    }
                },
            ],
            initComplete: function() {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblroturacondicion tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tablaRoturaCondicion.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id + " - " + data.tipo_reporte,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-95.php",
                        type: "POST",
                        data: { opcion: 69, id: data.id },
                        success: function (response) {
                            tablaRoturaCondicion.ajax.reload(null, false);
                            swal.fire({
                                icon: "success",
                                title: "¡Éxito!",
                                text: "Registro eliminado correctamente",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function() {
                            swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "No se pudo eliminar el registro",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    });
                }
            });

            return false;
        });

        // --- EDITAR ---
        $('#tblroturacondicion tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tablaRoturaCondicion.row($row).data();

            $row.find('td').each(function(index) {
                // Evitar editar ID, imágenes y botones
                if (index > 0 && index < 23) {
                    let valorActual = $(this).text();
                    let nombreColumna = tablaRoturaCondicion.settings().init().columns[index].data;
                    $(this).html(`<input type="text" class="form-control form-control-sm" value="${valorActual}" data-campo="${nombreColumna}">`);
                }
            });

            $(this).removeClass('btn-primary btnEditar')
                   .addClass('btn-success btnGuardar')
                   .html('<i class="fas fa-save"></i>');

            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar')
                .addClass('btn-secondary btnCancelar')
                .html('<i class="fas fa-times"></i>');

            return false;
        });

        // --- GUARDAR ---
        $('#tblroturacondicion tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tablaRoturaCondicion.row($row).data().id;
            let datosActualizados = { opcion: 70, id: id };

            $row.find('input').each(function() {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-95.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tablaRoturaCondicion.ajax.reload(null, false);
                    swal.fire({
                        icon: "success",
                        title: "¡Éxito!",
                        text: "Registro actualizado correctamente",
                        showConfirmButton: false,
                        timer: 1500
                    });
                },
                error: function() {
                    swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo actualizar el registro",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    tablaRoturaCondicion.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblroturacondicion tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tablaRoturaCondicion.ajax.reload(null, false);

            return false;
        });
    });
});

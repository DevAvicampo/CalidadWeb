
$(document).ready(function () {
    $(".btnControlTemp").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblControlTemp')) {
            $('#tblControlTemp').DataTable().destroy();
        }

        let tabladesinfeccion = $("#tblControlTemp").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                "type": "POST",
                "data": { opcion: 44 },
                "dataSrc": ""
            },
             "order": [],
            "columns": [
                { "data": "id", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { "data": "hora", "width": "80px" },
                { data: "planta" },
                { data: "area" },
                { data: "temperatura" },
                { data: "correctivas" },
                { data: "verificado" },
                { data: "aprobo" },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function () {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function (data, type, row) {
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.id + "'><i class='fas fa-edit'></i></button>";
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
            "scrollX": false,
            "scrollCollapse": false,
            "autoWidth": false,
            "dom": "Bfrtip",
            "buttons": [
                {
                    extend: "pageLength",
                    className: "btn btn-warning"
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "CONTROL DE TEMPERATURA DE AREAS DE PROCESO",
                    title: "CONTROL DE TEMPERATURA DE AREAS DE PROCESO",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }
            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblControlTemp tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabladesinfeccion.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                        type: "POST",
                        data: { opcion: 45, id: data.id },
                        success: function (response) {
                            tabladesinfeccion.ajax.reload(null, false);
                            swal.fire({
                                icon: "success",
                                title: "¡Éxito!",
                                text: "Registro eliminado correctamente",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function () {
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
        $('#tblControlTemp tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabladesinfeccion.row($row).data();

            $row.find('td').each(function (index) {
                if (index > 0 && index < 8) {
                    let valorActual = $(this).text();
                    let nombreColumna = tabladesinfeccion.settings().init().columns[index].data;

                    $(this).html(`<input type="text" class="form-control form-control-sm" value="${valorActual}" data-campo="${nombreColumna}">`);
                    $(this).html(`
                            <input type="text"
                                class="form-control form-control-sm"
                                style="min-width: 70px; width: 100%; padding: 2px;"
                                value="${valorActual}"
                                data-campo="${nombreColumna}">
                        `);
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
        $('#tblControlTemp tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabladesinfeccion.row($row).data().id;
            let datosActualizados = { opcion: 46, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabladesinfeccion.ajax.reload(null, false);
                    swal.fire({
                        icon: "success",
                        title: "¡Éxito!",
                        text: "Registro actualizado correctamente",
                        showConfirmButton: false,
                        timer: 1500
                    });
                },
                error: function () {
                    swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo actualizar el registro",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    tabladesinfeccion.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblControlTemp tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabladesinfeccion.ajax.reload(null, false);

            return false;
        });
    });
});

/* tabla 2 */

$(document).ready(function () {
    $(".btnControlTemp1").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblControlTemp1')) {
            $('#tblControlTemp1').DataTable().destroy();
        }

        let tabladesinfeccion = $("#tblControlTemp1").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                "type": "POST",
                "data": { opcion: 49 },
                "dataSrc": ""
            },
             "order": [],
            "columns": [
                { "data": "id", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { "data": "hora", "width": "80px" },
                { data: "area" },
                { data: "temperatura" },
                { data: "correctivas" },
                { data: "verificado" },
                { data: "aprobo" },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function () {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function (data, type, row) {
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.id + "'><i class='fas fa-edit'></i></button>";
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
            "scrollX": false,
            "scrollCollapse": false,
            "autoWidth": false,
            "dom": "Bfrtip",
            "buttons": [
                {
                    extend: "pageLength",
                    className: "btn btn-warning"
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "CONTROL DE TEMPERATURA DE AREAS DE PROCESO",
                    title: "CONTROL DE TEMPERATURA DE AREAS DE PROCESO",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7]
                    }
                }
            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblControlTemp1 tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabladesinfeccion.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                        type: "POST",
                        data: { opcion: 50, id: data.id },
                        success: function (response) {
                            tabladesinfeccion.ajax.reload(null, false);
                            swal.fire({
                                icon: "success",
                                title: "¡Éxito!",
                                text: "Registro eliminado correctamente",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        },
                        error: function () {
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
        $('#tblControlTemp1 tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabladesinfeccion.row($row).data();

            $row.find('td').each(function (index) {
                if (index > 0 && index < 8) {
                    let valorActual = $(this).text();
                    let nombreColumna = tabladesinfeccion.settings().init().columns[index].data;
                    $(this).html(`<input type="text" class="form-control form-control-sm" value="${valorActual}" data-campo="${nombreColumna}">`);
                    $(this).html(`
                            <input type="text"
                                class="form-control form-control-sm"
                                style="min-width: 70px; width: 100%; padding: 2px;"
                                value="${valorActual}"
                                data-campo="${nombreColumna}">
                        `);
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
        $('#tblControlTemp1 tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabladesinfeccion.row($row).data().id;
            let datosActualizados = { opcion: 51, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-23.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabladesinfeccion.ajax.reload(null, false);
                    swal.fire({
                        icon: "success",
                        title: "¡Éxito!",
                        text: "Registro actualizado correctamente",
                        showConfirmButton: false,
                        timer: 1500
                    });
                },
                error: function () {
                    swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo actualizar el registro",
                        showConfirmButton: false,
                        timer: 1500
                    });
                    tabladesinfeccion.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblControlTemp1 tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabladesinfeccion.ajax.reload(null, false);

            return false;
        });
    });
});

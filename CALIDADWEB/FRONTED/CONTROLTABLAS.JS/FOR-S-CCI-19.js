
$(document).ready(function () {
    $(".btnVeriConProcesos").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblVeriConProcesos')) {
            $('#tblVeriConProcesos').DataTable().destroy();
        }

        let tabla19 = $("#tblVeriConProcesos").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                "type": "POST",
                "data": { opcion: 5 },
                "dataSrc": ""
            },
            "columns": [
                { data: "id" },
                { data: "fecha" },
                { data: "horaVerifi" },
                { data: "areaVeri" },
                { data: "observaHalla" },
                { data: "muestraProducto" },
                { data: "muestraTemp1" },
                { data: "muestraTem2" },
                { data: "muestraTem3" },
                { data: "muestraTem4" },
                { data: "muestraTem5" },
                { data: "muestraTem6" },
                { data: "muestraTem7" },
                { data: "muestraTem8" },
                { data: "muestraTem9" },
                { data: "muestraTem10" },
                { data: "muestraTem11" },
                { data: "muestraTem12" },
                { data: "muestraTem13" },
                { data: "muestraTem14" },
                { data: "muestraTem15" },
                { data: "muestraTem16" },
                { data: "muestraTem17" },
                { data: "trazabilidadProceso" },
                { data: "ambienTemp" },

                { data: "mari1" },
                { data: "mari2" },
                { data: "mari3" },
                { data: "estadopro" },

                { data: "trazabiliLote" },
                { data: "trazabiliFV" },
                { data: "supervisor" },
                { data: "coordCalidad" },
                { data: "aprobo" },
                { data: "lote" },
                { data: "tipoave" },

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
            "scrollX": true,
            "scrollCollapse": true,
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
                    sheetName: "CONTROL DE PROCESO",
                    title: "CONTROL DE PROCESO",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 19, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34,35]
                    }
                }

            ],

            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblVeriConProcesos tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla19.row($(this).parents('tr')).data();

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
                        url: "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                        type: "POST",
                        data: { opcion: 1, id: data.id },
                        success: function (response) {
                            tabla19.ajax.reload(null, false);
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
        $('#tblVeriConProcesos tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla19.row($row).data();

            $row.find('td').each(function (index) {
                // Obtenemos la configuración de la columna para esa celda
                let colConfig = tabla19.settings().init().columns[index];

                // Solo editamos si tiene la propiedad "data" definida y no es el ID ni botones
                if (index > 0 && index < 36) {
                    let valorActual = $(this).text();
                    let nombreColumna = colConfig.data;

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

            $(this).removeClass('btn-primary btnEditar').addClass('btn-success btnGuardar').html('<i class="fas fa-save"></i>');
            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar').addClass('btn-secondary btnCancelar').html('<i class="fas fa-times"></i>');

            return false;
        });

        // --- GUARDAR ---
        $('#tblVeriConProcesos tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla19.row($row).data().id;
            let datosActualizados = { opcion: 2, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabla19.ajax.reload(null, false);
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
                    tabla19.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---

        // --- CANCELAR ---
        $('#tblVeriConProcesos tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla19.ajax.reload(null, false);  // ✅ CORRECTO

            return false;
        });
    });
});



$(document).ready(function () {
    $(".btnReporConProceso").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblReporConProceso')) {
            $('#tblReporConProceso').DataTable().destroy();
        }

        let tabla19 = $("#tblReporConProceso").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                "type": "POST",
                "data": { opcion: 15 },
                "dataSrc": ""
            },
            "columns": [
                { data: "id" },
                { data: "fecha" },
                { data: "hora" },
                { data: "area" },
                { data: "estado" },
                { data: "muestraProducto" },
                { data: "muestraTemp1" },
                { data: "muestraTem2" },
                { data: "muestraTem3" },
                { data: "muestraTem4" },
                { data: "muestraTem5" },
                { data: "ambienTemp" },
                { data: "trazabiliLote" },
                { data: "trazabiliFV" },
                { data: "observacion" },
                { data: "accionCorrectiva" },
                { data: "responsable" },
                { data: "aprobo" },
                { data: "mari1" },
                { data: "mari2" },
                { data: "mari3" },
                { data: "lote" },
                { data: "tipoave" },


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
            "scrollX": true,
            "scrollCollapse": true,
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
                    sheetName: "Verificación Canastillas",
                    title: "Verificación Canastillas",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21,22]
                    }
                }

            ],

            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblReporConProceso tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla19.row($(this).parents('tr')).data();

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
                        url: "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                        type: "POST",
                        data: { opcion: 16, id: data.id },
                        success: function (response) {
                            tabla19.ajax.reload(null, false);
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
        $('#tblReporConProceso tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla19.row($row).data();

            $row.find('td').each(function (index) {
                // Obtenemos la configuración de la columna para esa celda
                let colConfig = tabla19.settings().init().columns[index];

                // Solo editamos si tiene la propiedad "data" definida y no es el ID ni botones
                if (index > 0 && index < 23) {
                    let valorActual = $(this).text();
                    let nombreColumna = colConfig.data;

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

            $(this).removeClass('btn-primary btnEditar').addClass('btn-success btnGuardar').html('<i class="fas fa-save"></i>');
            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar').addClass('btn-secondary btnCancelar').html('<i class="fas fa-times"></i>');

            return false;
        });

        // --- GUARDAR ---
        $('#tblReporConProceso tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla19.row($row).data().id;
            let datosActualizados = { opcion: 17, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-19.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabla19.ajax.reload(null, false);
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
                    tabla19.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---

        // --- CANCELAR ---
        $('#tblReporConProceso tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla19.ajax.reload(null, false);  // ✅ CORRECTO

            return false;
        });
    });
});

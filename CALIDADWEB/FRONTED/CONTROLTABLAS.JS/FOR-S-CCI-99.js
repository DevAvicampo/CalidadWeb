$(document).ready(function() {
    $(".btnProductoNoconforme").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblProductoNoconforme')) {
            $('#tblProductoNoconforme').DataTable().destroy();
        }

        let tablaProductoNoconforme = $("#tblProductoNoconforme").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-99.php",
                "type": "POST",
                "data": { opcion: 54 },
                "dataSrc": ""
            },
           "order":[],
           "columns": [
                { "data": "id" },
                { "data": "fecha" },
                { "data": "area" },
                { "data": "item" },
                { "data": "procedencia" },
                { "data": "cantidad" },
                { "data": "unidades" },
                { "data": "lote" },
                { "data": "vencimiento" },
                { "data": "destino" },
                { "data": "destino1" },
                { "data": "causa" },
                { "data": "observacion" },
                { "data": "responsable" },
                { "data": "verifico" },
                { "data": "aprobo" },

                {
                    "data": null,
                    "orderable": false,
                    "className": "text-center",
                    "render": function() {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },

                {
                    "data": null,
                    "orderable": false,
                    "className": "text-center",
                    "render": function(data, type, row) {
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" +
                            row.id +
                            "'><i class='fas fa-edit'></i></button>";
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
            "dom": "Bfr<'table-responsive't>ip",
            "buttons": [
                {
                    extend: "pageLength",
                    className: "btn btn-warning"
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "Producto No Conforme",
                    title: "Producto No Conforme",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16]
                    }
                }
            ],
            "initComplete": function() {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblProductoNoconforme tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tablaProductoNoconforme.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id + " - " + data.item,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-99.php",
                        type: "POST",
                        data: { opcion: 55, id: data.id },
                        success: function (response) {
                            tablaProductoNoconforme.ajax.reload(null, false);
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
        $('#tblProductoNoconforme tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tablaProductoNoconforme.row($row).data();

            $row.find('td').each(function(index) {
                if (index > 0 && index < 16) {
                    let valorActual = $(this).text();
                    let nombreColumna = tablaProductoNoconforme.settings().init().columns[index].data;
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
        $('#tblProductoNoconforme tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tablaProductoNoconforme.row($row).data().id;
            let datosActualizados = { opcion: 56, id: id };

            $row.find('input').each(function() {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-99.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tablaProductoNoconforme.ajax.reload(null, false);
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
                    tablaProductoNoconforme.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblProductoNoconforme tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tablaProductoNoconforme.ajax.reload(null, false);

            return false;
        });
    });
});

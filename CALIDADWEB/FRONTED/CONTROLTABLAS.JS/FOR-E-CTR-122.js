$(document).ready(function() {
    $(".btnEmpaque").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblEmpaque')) {
            $('#tblEmpaque').DataTable().destroy();
        }

        let tablaEmpaque = $("#tblEmpaque").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-E-CTR-122.php",
                "type": "POST",
                "data": { opcion: 37 },
                "dataSrc": ""
            },
            "columns": [
                { "data": "id", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { "data": "producto" },
                { "data": "lote_producto_terminado" },
                { "data": "fecha_de_vencimiento", "width": "100px" },
                { "data": "cantidad_unidades", "width": "80px" },
                { "data": "registro_sanitario" },
                { "data": "material_de_empaque" },
                { "data": "lote_material_de_empaque" },
                { "data": "observacion" },
                { "data": "responsable" },
                { "data": "verifica" },
                { "data": "aprobo" },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function() {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function(data, type, row) {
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
                "infoPostFix": "",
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
                },
                "aria": {
                    "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sortDescending": ": Activar para ordenar la columna de manera descendente"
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
                    sheetName: "Control Material Empaque",
                    title: "Control Material Empaque",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                    }
                }
            ],
            "initComplete": function() { 
                swal.close(); 
            }
        });

        // --- ACCIÓN ELIMINAR (SIN REDIRECCIÓN) ---
        $('#tblEmpaque tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            let data = tablaEmpaque.row($(this).parents('tr')).data();
            
            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.id + " - " + data.producto,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-E-CTR-122.php",
                        type: "POST",
                        data: { opcion: 39, id: data.id },
                        success: function (response) {
                            tablaEmpaque.ajax.reload(null, false);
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

        // --- ACCIÓN EDITAR (SIN REDIRECCIÓN) ---
        $('#tblEmpaque tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            let $row = $(this).closest('tr');
            let data = tablaEmpaque.row($row).data();
            
            // Convertir la fila en editable (columnas 1 a 12, excluyendo ID y botones)
            $row.find('td').each(function(index) {
                if (index > 0 && index < 13) {
                    let valorActual = $(this).text();
                    let nombreColumna = tablaEmpaque.settings().init().columns[index].data;
                    $(this).html(`<input type="text" class="form-control form-control-sm" value="${valorActual}" data-campo="${nombreColumna}">`);
                }
            });

            // Cambiar botón editar a guardar
            $(this).removeClass('btn-primary btnEditar')
                   .addClass('btn-success btnGuardar')
                   .html('<i class="fas fa-save"></i>');
            
            // Cambiar botón eliminar a cancelar
            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar')
                .addClass('btn-secondary btnCancelar')
                .html('<i class="fas fa-times"></i>');
            
            return false;
        });

        // --- GUARDAR EDICIÓN (SIN REDIRECCIÓN) ---
        $('#tblEmpaque tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            let $row = $(this).closest('tr');
            let id = tablaEmpaque.row($row).data().id;
            let datosActualizados = { opcion: 38, id: id };

            // Recoger todos los valores editados
            $row.find('input').each(function() {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            // Enviar actualización
            $.ajax({
                url: "../../BACKEND/controltablas/FOR-E-CTR-122.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tablaEmpaque.ajax.reload(null, false);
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
                    tablaEmpaque.ajax.reload(null, false);
                }
            });
            
            return false;
        });

        // --- CANCELAR EDICIÓN (SIN REDIRECCIÓN) ---
        $('#tblEmpaque tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            tablaEmpaque.ajax.reload(null, false);
            
            return false;
        });
    });
});
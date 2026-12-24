
//---------------------- FOR-S-CCI-20-INSPECCIÓN CALIDAD PRODUCTO TERMINADO--------------------------------------///---------------------//----------------

$(document).ready(function () {
    $(".btncontrolMuestra").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblcontrolMuestra')) {
            $('#tblcontrolMuestra').DataTable().destroy();
        }

        let tabla20 = $("#tblcontrolMuestra").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-E-CCI-13.php",
                "type": "POST",
                "data": { opcion: 65 },
                "dataSrc": ""
            },
            "order": [],
            "columns": [
               { data: "id" },
                { data: "fecha" },
                { data: "hora" },
                { data: "producto" },
                { data: "lote" },
                { data: "fecha_produ" },
                { data: "fecha_venci" },
                { data: "peso_inicial" },
                { data: "color" },
                { data: "olor" },
                { data: "empaque" },
                { data: "apariencia" },
                { data: "temperatura" },
                { data: "dias_almace" },
                { data: "peso_final" },
                { data: "acciones_correcti" },
                { data: "veri_por" },
                { data: "aprobado" },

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
            "dom": "<'d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2'Bf>" +
                   "r<'table-responsive't>" +
                   "<'d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2'ip>",
            "buttons": [
                {
                    extend: "pageLength",
                    className: "btn btn-warning"
                },
                {
                    extend: "excelHtml5",
                    autoFilter: true,
                    sheetName: "CONTROL CONTRAMUESTRA",
                    title: "CONTROL CONTRAMUESTRA",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11,12,13,14,15,16,17,18]
                    }
                }

            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblcontrolMuestra tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla20.row($(this).parents('tr')).data();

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
                        url: "../../BACKEND/controltablas/FOR-E-CCI-13.php",
                        type: "POST",
                        data: { opcion: 1, id: data.id },
                        success: function (response) {
                            tabla20.ajax.reload(null, false);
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
            $('#tblcontrolMuestra tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let $row = $(this).closest('tr');
                let data = tabla20.row($row).data();

                $row.find('td').each(function (index) {
                    // Obtenemos la configuración de la columna para esa celda
                    let colConfig = tabla20.settings().init().columns[index];

                    // Solo editamos si tiene la propiedad "data" definida y no es el ID ni botones
                    if (index > 0 && index < 18) {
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
        $('#tblcontrolMuestra tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla20.row($row).data().id;
            let datosActualizados = { opcion: 2, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-E-CCI-13.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabla20.ajax.reload(null, false);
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
                    tabla20.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---

       // --- CANCELAR ---
        $('#tblcontrolMuestra tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla20.ajax.reload(null, false);  // ✅ CORRECTO

            return false;
        });
            });
});


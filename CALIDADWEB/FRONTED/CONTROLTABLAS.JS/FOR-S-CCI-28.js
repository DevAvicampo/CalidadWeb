
$(document).ready(function () {
    $(".btnConTPD").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblConTPD')) {
            $('#tblConTPD').DataTable().destroy();
        }

        let tabla28 = $("#tblConTPD").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-28.php",
                "type": "POST",
                "data": { opcion: 17 },
                "dataSrc": ""
            },
            "columns": [
                { "data": "id", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { "data": "hora", "width": "80px" },
                { data: "tempAmbiente" },
                { data: "destino" },
                { data: "placas" },
                { data: "producto1" },
                { data: "lote1" },
                { data: "vencimiento1" },
                { data: "temperatura1" },
                { data: "producto2" },
                { data: "lote2" },
                { data: "vencimiento2" },
                { data: "temperatura2" },
                { data: "producto3" },
                { data: "lote3" },
                { data: "vencimiento3" },
                { data: "temperatura3" },
                { data: "producto4" },
                { data: "lote4" },
                { data: "vencimiento4" },
                { data: "temperatura4" },
                { data: "producto5" },
                { data: "lote5" },
                { data: "vencimiento5" },
                { data: "temperatura5" },
                { data: "producto6" },
                { data: "lote6" },
                { data: "vencimiento6" },
                { data: "temperatura6" },
                { data: "producto7" },
                { data: "lote7" },
                { data: "vencimiento7" },
                { data: "temperatura7" },
                { data: "producto8" },
                { data: "lote8" },
                { data: "vencimiento8" },
                { data: "temperatura8" },
                { data: "producto9" },
                { data: "lote9" },
                { data: "vencimiento9" },
                { data: "temperatura9" },
                { data: "producto10" },
                { data: "lote10" },
                { data: "vencimiento10" },
                { data: "temperatura10" },
                { data: "producto11" },
                { data: "lote11" },
                { data: "vencimiento11" },
                { data: "temperatura11" },
                { data: "producto12" },
                { data: "lote12" },
                { data: "vencimiento12" },
                { data: "temperatura12" },
                { data: "producto13" },
                { data: "lote13" },
                { data: "vencimiento13" },
                { data: "temperatura13" },
                { data: "producto14" },
                { data: "lote14" },
                { data: "vencimiento14" },
                { data: "temperatura14" },
                { data: "producto15" },
                { data: "lote15" },
                { data: "vencimiento15" },
                { data: "temperatura15" },
                { data: "producto16" },
                { data: "lote16" },
                { data: "vencimiento16" },
                { data: "temperatura16" },
                { data: "producto17" },
                { data: "lote17" },
                { data: "vencimiento17" },
                { data: "temperatura17" },
                { data: "realizo" },
                { data: "observacion" },
                { data: "correctivo" },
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
                    sheetName: "CONTROL TEMPERATURA PRODUCTOS DESPACHADO",
                    title: "CONTROL TEMPERATURA PRODUCTOS DESPACHADO",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66,
                          67,68,69,70,71,72,73,74,75,76,77
                        ]
                    }
                }
            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblConTPD tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla28.row($(this).parents('tr')).data();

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
                        url: "../../BACKEND/controltablas/FOR-S-CCI-28.php",
                        type: "POST",
                        data: { opcion: 1, id: data.id },
                        success: function (response) {
                            tabla28.ajax.reload(null, false);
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
            $('#tblConTPD tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
                e.preventDefault();
                e.stopPropagation();

                let $row = $(this).closest('tr');
                let data = tabla28.row($row).data();

                $row.find('td').each(function (index) {
                    // Obtenemos la configuración de la columna para esa celda
                    let colConfig = tabla28.settings().init().columns[index];
                    
                    // Solo editamos si tiene la propiedad "data" definida y no es el ID ni botones
                     if (index > 0 && index < 78) {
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
        $('#tblConTPD tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla28.row($row).data().id;
            let datosActualizados = { opcion: 2, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-28.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabla28.ajax.reload(null, false);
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
                    tabla28.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblConTPD tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla28.ajax.reload(null, false);

            return false;
        });
    });
});


/*  */
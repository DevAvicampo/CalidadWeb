$(document).ready(function () {
    $(".btnInspecAntemortem").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblInspecAntemortem')) {
            $('#tblInspecAntemortem').DataTable().destroy();
        }

        let tabla19 = $("#tblInspecAntemortem").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-14.php",
                "type": "POST",
                "data": { opcion: 7 },
                "dataSrc": ""
            },
            "columns": [
                { data: "ID" },
                { data: "fecha" },
                { data: "lotProduc" },
                { data: "pollo" },
                { data: "pavo" },
                { data: "gallina" },
                { data: "viaje" },
                { data: "granja" },
                { data: "sexo" },
                { data: "edad" },
                { data: "avesCadena" },
                { data: "tiempoAyuno" },
                { data: "plumasErizadas" },
                { data: "inflamacionCabezaOjos" },
                { data: "secrecionNarizOjos" },
                { data: "edemaBarbilla" },
                { data: "sinRespEstimulo" },
                { data: "estornudos" },
                { data: "diarreaAcumulacionFecal" },
                { data: "lesionPiel" },
                { data: "heridaSupurante" },
                { data: "deshidratacion" },
                { data: "sintomasNerviosos" },
                { data: "golpesHematomas" },
                { data: "huesosEngrosados" },
                { data: "avesAsfixiadas" },
                { data: "observaciones" },
                { data: "accionesCorrectivas" },
                { data: "realiza" },
                { data: "aprueba" },
                        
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
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.ID + "'><i class='fas fa-edit'></i></button>";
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
                    sheetName: "INSPECCION VETERINARIA",
                    title: "INSPECCION VETERINARIA",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29]
                    }
                }
            ],
        
            "initComplete": function () {
                swal.close();
            }
        });

        $('#tblInspecAntemortem tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla19.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.ID,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-14.php",
                        type: "POST",
                        data: { opcion: 8, id: data.ID },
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

        $('#tblInspecAntemortem tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla19.row($row).data();

            $row.find('td').each(function (index) {
                let colConfig = tabla19.settings().init().columns[index];
                
                if (index > 0 && index < 30) {
                    let valorActual = $(this).text();
                    let nombreColumna = colConfig.data;
                    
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

        $('#tblInspecAntemortem tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla19.row($row).data().ID;
            let datosActualizados = { opcion: 9, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-14.php",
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

        $('#tblInspecAntemortem tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla19.ajax.reload(null, false);
            
            return false;
        });
    });
});



$(document).ready(function () {
    $(".btnInspecPostmortem").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblInspecPostmortem')) {
            $('#tblInspecPostmortem').DataTable().destroy();
        }

        let tabla20 = $("#tblInspecPostmortem").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-14.php",
                "type": "POST",
                "data": { opcion: 10 },
                "dataSrc": ""
            },
            "columns": [
                { data: "ID" },
                { data: "fecha" },
                { data: "pollo" },
                { data: "pavo" },
                { data: "gallina" },
                { data: "viaje" },
                { data: "absesos" },
                { data: "aerosaculitis" },
                { data: "ascitis" },
                { data: "dermatitis" },
                { data: "procesoInflamatorio" },
                { data: "tumor" },
                { data: "contaminacion" },
                { data: "cianosis" },
                { data: "caquexia" },
                { data: "contusionFractura" },
                { data: "ictericia" },
                { data: "marek" },
                { data: "sobreEscaldado" },
                { data: "olor" },
                { data: "osteomielitis" },
                { data: "septicemia" },
                { data: "polloMalSangrado" },
                { data: "totalAveDecomisada" },
                { data: "observaciones" },
                { data: "accionesCorrectivas" },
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
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.ID + "'><i class='fas fa-edit'></i></button>";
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
                    sheetName: "Inspección Postmortem",
                    title: "Inspección Postmortem",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26]
                    }
                }
            ],
        
            "initComplete": function () {
                swal.close();
            }
        });

        $('#tblInspecPostmortem tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla20.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.ID,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-14.php",
                        type: "POST",
                        data: { opcion: 11, id: data.ID },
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

        $('#tblInspecPostmortem tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla20.row($row).data();

            $row.find('td').each(function (index) {
                let colConfig = tabla20.settings().init().columns[index];
                
                if (index > 0 && index < 27) {
                    let valorActual = $(this).text();
                    let nombreColumna = colConfig.data;
                    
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

        $('#tblInspecPostmortem tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla20.row($row).data().ID;
            let datosActualizados = { opcion: 12, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-14.php",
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

        $('#tblInspecPostmortem tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla20.ajax.reload(null, false);
            
            return false;
        });
    });
});
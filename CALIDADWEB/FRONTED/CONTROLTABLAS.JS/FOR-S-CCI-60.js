
$(document).ready(function () {
    $(".btnChequeoExteriores").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblChequeoExteriores')) {
            $('#tblChequeoExteriores').DataTable().destroy();
        }

        let tablalimpieza = $("#tblChequeoExteriores").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-60.php",
                "type": "POST",
                "data": { opcion:73 },
                "dataSrc": ""
            },
            "columns": [
                { "data": "id", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { data: "plagasInstalaciones" },
                { data: "observacionPlaga" },
                { data: "drenajeDesagues" },
                { data: "observacionDrenaje" },
                { data: "areaCafeteria" },
                { data: "observacionCafeteria" },
                { data: "banosEvacuacion" },
                { data: "observacionBanos" },
                { data: "recipientesEmpozamiento" },
                { data: "observacionEmpozamiento" },
                { data: "estacionesLibres" },
                { data: "observacionEstaciones" },
                { data: "almacenamientoSolido" },
                { data: "observacionSolido" },
                { data: "insumosQuimicos" },
                { data: "observacionQuimicos" },
                { data: "muellesCargue" },
                { data: "observacionMuelle" },
                { data: "comedorLimpio" },
                { data: "observacionComedor" },
                { data: "insectosPlagas" },
                { data: "observacionPlagas" },
                { data: "oficinasLimpias" },
                { data: "observacionOficinas" },
                { data: "areaPerimetral" },
                { data: "observacionArea" },
                { data: "areaPodada" },
                { data: "observacionAreaPodada" },
                { data: "alrededorersLibres" },
                { data: "observacionAlrededores" },
                { data: "contenedorBasura" },
                { data: "observacionContenedor" },
                { data: "trampas" },
                { data: "observacionTrampas" },
                { data: "tallerMantenimiento" },
                { data: "observacionTaller" },
                { data: "contenedoresAlma" },
                { data: "observacionAlma" },
                { data: "torreSubproductos" },
                { data: "observacionTorre" },
                { data: "accionesCorrectivas" },
                { data: "observacionCorrectivas" },
                { data: "sanitarioPlanta" },
                { data: "observacionSanitario" },
                { data: "tanques" },
                { data: "observacionTanques" },
                { data: "verifico" },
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
                    sheetName: "LISTA DE CHEQUEO AREAS EXTERIORES",
                    title: "LISTA DE CHEQUEO AREAS EXTERIORES",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36,37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48]
                    }
                }
            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblChequeoExteriores tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tablalimpieza.row($(this).parents('tr')).data();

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
                        url: "../../BACKEND/controltablas/FOR-S-CCI-60.php",
                        type: "POST",
                        data: { opcion: 74, id: data.id },
                        success: function (response) {
                            tablalimpieza.ajax.reload(null, false);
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
        $('#tblChequeoExteriores tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tablalimpieza.row($row).data();

            $row.find('td').each(function (index) {
                if (index > 0 && index < 49) {
                    let valorActual = $(this).text();
                    let nombreColumna = tablalimpieza.settings().init().columns[index].data;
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
        $('#tblChequeoExteriores tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tablalimpieza.row($row).data().id;
            let datosActualizados = { opcion: 75, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-60.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tablalimpieza.ajax.reload(null, false);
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
                    tablalimpieza.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblChequeoExteriores tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tablalimpieza.ajax.reload(null, false);

            return false;
        });
    });
});







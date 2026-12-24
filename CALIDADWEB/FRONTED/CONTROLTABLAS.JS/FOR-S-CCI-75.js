$(document).ready(function () {
    $(".btnliberacion").click(function (e) {
        e.preventDefault();

        Swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblInspeccionOperativa')) {
            $('#tblInspeccionOperativa').DataTable().destroy();
        }

        let tablaInspeccion = $("#tblInspeccionOperativa").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-75.php",
                "type": "POST",
                "data": { opcion: 39 },
                "dataSrc": "data"
            },
            "columns": [
                { data: "id" },
                { data: "fecha" },
                { data: "area" },
                { data: "porcentaje" },
                { data: "observaciones" },
                { data: "responsableInspeccion" },
                { data: "responsableInspeccion1" },
                { data: "aprobo" },
                { data: "verifico" },
                { data: "bandaTransportadoraSeleccionadora" },
                { data: "pateadoresTeflonSeleccionadora" },
                { data: "embudos" },
                { data: "mesaTiqueteado" },
                { data: "tiqueteadoras" },
                { data: "seleccionadora" },
                { data: "mesasDespacho" },
                { data: "basculasGrameras" },
                { data: "selladora" },
                { data: "maquinaPaletizado" },
                { data: "delantales" },
                { data: "carritos" },
                { data: "varillas" },
                { data: "canecasBasura" },
                { data: "cortinas" },
                { data: "estibas" },
                { data: "estibadores" },
                { data: "puertasCuartosTunelesContainers" },
                { data: "paredes" },
                { data: "pisosDesaguesRejillas" },
                { data: "estructuraRecipientePuntoDesinfeccion" },
                { data: "techoscondesacion" },
                { data: "manguerasoporte" },
                { data: "muelle" },
                { data: "areamuelle" },
                { data: "lamparas" },
                {
                    data: null, orderable: false, width: "80px", className: "text-center",
                    render: function () {
                        return "<button class='btn btn-danger btn-sm btnBorrar'><i class='fas fa-trash-alt'></i></button>";
                    }
                },
                {
                    data: null, orderable: false, width: "80px", className: "text-center",
                    render: function (data, type, row) {
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.id + "'><i class='fas fa-edit'></i></button>";
                    }
                }
            ],
            "language": {
                "decimal": "", "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ registros",
                "infoEmpty": "Mostrando 0 a 0 de 0 registros",
                "infoFiltered": "(Filtrado de _MAX_ total registros)",
                "thousands": ",", "lengthMenu": "Mostrar _MENU_ registros",
                "loadingRecords": "Cargando...", "processing": "Procesando...",
                "search": "Buscar:", "zeroRecords": "Sin resultados encontrados",
                "paginate": { "first": "Primero", "last": "Último", "next": "Siguiente", "previous": "Anterior" }
            },
            "scrollX": true, "scrollCollapse": true, "autoWidth": false,
            "dom": "Bfrtip",
            "buttons": [
                { extend: "pageLength", className: "btn btn-warning" },
                {
                    extend: "excelHtml5", autoFilter: true,
                    sheetName: "INSPECCION POES", title: "INSPECCION POES",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: { columns: [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25] }
                }
            ],
            "initComplete": function () { Swal.close(); }
        });

        // ELIMINAR
        $('#tblInspeccionOperativa tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault(); e.stopPropagation();
            let data = tablaInspeccion.row($(this).parents('tr')).data();
            Swal.fire({
                title: "¿Eliminar registro?", text: "ID: " + data.id, icon: "warning",
                showCancelButton: true, confirmButtonColor: "#d33", cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar", confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-75.php",
                        type: "POST", data: { opcion: 45, id: data.id },
                        success: function () {
                            tablaInspeccion.ajax.reload(null, false);
                            Swal.fire({ icon: "success", title: "¡Éxito!", text: "Registro eliminado", showConfirmButton: false, timer: 1500 });
                        },
                        error: function () {
                            Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar", showConfirmButton: false, timer: 1500 });
                        }
                    });
                }
            });
            return false;
        });

        // EDITAR
        $('#tblInspeccionOperativa tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault(); e.stopPropagation();
            let $row = $(this).closest('tr');
            let data = tablaInspeccion.row($row).data();
            $row.find('td').each(function (index) {
                if (index < tablaInspeccion.columns().count() - 2) {
                    let valorActual = $(this).text();
                    let nombreColumna = tablaInspeccion.settings().init().columns[index].data;
                    if (nombreColumna) {
                        $(this).html(`<input type="text" class="form-control form-control-sm" style="min-width:70px;width:100%;padding:2px;" value="${valorActual.replace(/"/g,'&quot;')}" data-campo="${nombreColumna}">`);
                    }
                }
            });
            $(this).removeClass('btn-primary btnEditar').addClass('btn-success btnGuardar').html('<i class="fas fa-save"></i>');
            $row.find('.btnBorrar').removeClass('btn-danger btnBorrar').addClass('btn-secondary btnCancelar').html('<i class="fas fa-times"></i>');
            return false;
        });

        // GUARDAR cambios
        $('#tblInspeccionOperativa tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault(); e.stopPropagation();
            let $row = $(this).closest('tr');
            let id = tablaInspeccion.row($row).data().id;
            let datosActualizados = { opcion: 46, id: id };
            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });
            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-75.php",
                type: "POST", data: datosActualizados,
                success: function () {
                    tablaInspeccion.ajax.reload(null, false);
                    Swal.fire({ icon: "success", title: "¡Éxito!", text: "Registro actualizado", showConfirmButton: false, timer: 1500 });
                },
                error: function () {
                    Swal.fire({ icon: "error", title: "Error", text: "No se pudo actualizar", showConfirmButton: false, timer: 1500 });
                    tablaInspeccion.ajax.reload(null, false);
                }
            });
            return false;
        });

        // CANCELAR
        $('#tblInspeccionOperativa tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault(); e.stopPropagation();
            tablaInspeccion.ajax.reload(null, false);
            return false;
        });
    });
});
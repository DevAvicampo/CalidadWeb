$(document).ready(function () {
    $(".btnRegFrente").click(function (e) {
        e.preventDefault();

        swal.fire({
            title: "Cargando datos...",
            allowOutsideClick: false,
            didOpen: () => { swal.showLoading(); }
        });

        if ($.fn.DataTable.isDataTable('#tblRegFrente')) {
            $('#tblRegFrente').DataTable().destroy();
        }

        let tabla19 = $("#tblRegFrente").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-13.php",
                "type": "POST",
                "data": { opcion: 9 },
                "dataSrc": ""
            },
            "columns": [
                { data: "id" },
                { data: "fecha" },
                { data: "frentViaje" },
                { data: "frentSexo" },
                { data: "frentGranja" },
                { data: "frentNAvesGranja" },
                { data: "tipoAveEvis" },
                { data: "dgranRLace" },
                { data: "dgranPerHema" },
                { data: "dgranAHema" },
                { data: "dgranAFract" },
                { data: "dgranALuxa" },
                { data: "dgranPechHema" },
                { data: "dgranPechGranu" },
                { data: "dgranOGranuPlant" },
                { data: "dgranOAlimen" },
                { data: "dgranOHiGraso" },
                { data: "dgranOHiverde" },
                { data: "dproPerHema" },
                { data: "dproPerFract" },
                { data: "dproAHema" },
                { data: "dproAPuntaRoja" },
                { data: "dproAFract" },
                { data: "dproALuxa" },
                { data: "dproPechHema" },
                { data: "petequias" },
                { data: "dproOPlumCanal" },
                { data: "canalCuticulaOtro" },
                { data: "dproORuptIntes" },
                { data: "dproOContaBili" },
                { data: "dproOPoCampPig" },
                { data: "dproOPoCampPar" },
                { data: "dcarRLace" },
                { data: "dcarPechHema" },
                { data: "dcarPerFract" },
                { data: "dcarPerHema" },
                { data: "dcarAFract" },
                { data: "dcarAHemat" },
                { data: "vproTEscal1" },
                { data: "vproTEscal2" },
                { data: "vproTEscalPatas" },
                { data: "vproVoltAtur" },
                { data: "vproAmpAtur" },
                { data: "vproFrecAtur" },
                { data: "aleteoMomentoCorte" },
                { data: "reflejosPalpebralPupilar" },
                { data: "presenciaDeglucion" },
                { data: "vproTiemEscal" },
                { data: "vproTiemSangra" },
                { data: "vproTiemPoVisce" },
                { data: "vproVelCade" },
                { data: "rvsObservacion" },
                { data: "rvsRealiza" },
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
                    sheetName: "DEFECTOS DE CANAL - EVISCERACION",
                    title: "DEFECTOS DE CANAL - EVISCERACION",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52]
                    }
                }
            ],
        
            "initComplete": function () {
                swal.close();
            }
        });

        $('#tblRegFrente tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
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
                        url: "../../BACKEND/controltablas/FOR-S-CCI-13.php",
                        type: "POST",
                        data: { opcion: 10, id: data.id },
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

        $('#tblRegFrente tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla19.row($row).data();

            $row.find('td').each(function (index) {
                let colConfig = tabla19.settings().init().columns[index];
                
                if (index > 0 && index < 54) {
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

        $('#tblRegFrente tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla19.row($row).data().id;
            let datosActualizados = { opcion: 11, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-13.php",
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

        $('#tblRegFrente tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla19.ajax.reload(null, false);
            
            return false;
        });
    });
});
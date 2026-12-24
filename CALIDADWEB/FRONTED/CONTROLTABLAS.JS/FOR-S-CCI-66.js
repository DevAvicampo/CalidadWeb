$(document).ready(function () {
    $(".btncontrolPuntos").click(function (e) {
        e.preventDefault();

  
        if ($.fn.DataTable.isDataTable('#tblcontrolDesinfeccion')) {
            $('#tblcontrolDesinfeccion').DataTable().destroy();
        }
           // Función para transformar los valores según las reglas dadas
        function transformarValor(data, type, row, meta) {
          if (typeof data !== "string") return data; // Si no es string, devolver sin cambios

          let valor = data.trim().toLowerCase(); // Convertir a minúsculas y eliminar espacios

          // console.log(`Valor recibido: "${data}" -> Transformado: "${valor}"`); // Ver en consola

          if (valor === "cumple") return "1";
          if (valor === "no cumple") return "0";
          if (valor === "no cumple por limpieza") return "L";

          return data; // Si no coincide con ninguna regla, se mantiene igual
        }

        let tabla66 = $("#tblcontrolDesinfeccion").DataTable({
            "ajax": {
                "url": "../../BACKEND/controltablas/FOR-S-CCI-66.php",
                "type": "POST",
                "data": { opcion: 43 },
                "dataSrc": ""
            },
            "columns": [
                { "data": "ID", "width": "50px" },
                { "data": "fecha", "width": "100px" },
                { "data": "Hora", "width": "80px" },
                { data: "zona_blanca", render: transformarValor },
                { data: "empaque_viscera1", render: transformarValor },
                { data: "empaque_viscera2", render: transformarValor },
                { data: "empaque_viscera_cuchillo", render: transformarValor },
                { data: "empaque_viscera_pala", render: transformarValor },
                { data: "empaque_canal1", render: transformarValor },
                { data: "empaque_canal2", render: transformarValor },
                { data: "empaque_canal3", render: transformarValor },
                { data: "empaque_canal4", render: transformarValor },
                { data: "pala_chiller", render: transformarValor },
                { data: "marinado1", render: transformarValor },
                { data: "marinado2", render: transformarValor },
                { data: "marinado3", render: transformarValor },
                { data: "marinado4", render: transformarValor },
                { data: "marinado5", render: transformarValor },
                { data: "marinado6", render: transformarValor },
                { data: "marinado_cuchillo1", render: transformarValor },
                { data: "marinado_cuchillo2", render: transformarValor },
                { data: "marinado_cuchillo3", render: transformarValor },
                { data: "marinado_cuchillo4", render: transformarValor },
                { data: "marinado_cuchillo5", render: transformarValor },
                { data: "marinado_cuchillo6", render: transformarValor },
                { data: "ducha_canastillas", render: transformarValor },
                { data: "carnes_molidas", render: transformarValor },
                { data: "entrada_trolley", render: transformarValor },
                { data: "salida_trolley", render: transformarValor },
                { data: "fileteo_pollo", render: transformarValor },
                { data: "fileteo_pollo_tablas", render: transformarValor },
                { data: "fileteo_pollo_cuchillo1", render: transformarValor },
                { data: "fileteo_pollo_cuchillo2", render: transformarValor },
                { data: "fileteo_pollo_cuchillo3", render: transformarValor },
                { data: "fileteo_pollo_cuchillo4", render: transformarValor },
                { data: "bascula_produccion", render: transformarValor },
                { data: "fileteo_pavos", render: transformarValor },
                { data: "fileteo_pavos2", render: transformarValor },
                { data: "fileteo_pavos_cuchillo1", render: transformarValor },
                { data: "fileteo_pavos_cuchillo2", render: transformarValor },
                { data: "fileteo_pavos_cuchillo3", render: transformarValor },
                { data: "fileteo_pavos_cuchillo4", render: transformarValor },
                { data: "fileteo_pavos_cuchillo5", render: transformarValor },
                { data: "fileteo_pavos_cuchillo6", render: transformarValor },
                { data: "fileteo_pavos_cuchillo7", render: transformarValor },
                { data: "fileteo_pavos_cuchillo8", render: transformarValor },
                { data: "fileteo_pavos_cuchillo9", render: transformarValor },
                { data: "fileteo_pavos_cuchillo10", render: transformarValor },
                { data: "fileteo_pavos_cuchillo11", render: transformarValor },
                { data: "fileteo_pavos_cuchillo12", render: transformarValor },
                { data: "fileteo_pavos_cuchillo13", render: transformarValor },
                { data: "fileteo_pavos_cuchillo14", render: transformarValor },
                { data: "despachos", render: transformarValor },
                { data: "iqf", render: transformarValor },
                { data: "cambio_empaque", render: transformarValor },
                { data: "iqf2", render: transformarValor },
                { data: "reseleccion", render: transformarValor },
                { data: "pediluvio_hielo", render: transformarValor },
                { data: "pala_hielo", render: transformarValor },
                { data: "pediluvio_posproceso1", render: transformarValor },
                { data: "pediluvio_posproceso2", render: transformarValor },
                { data: "posproceso1", render: transformarValor },
                { data: "posproceso2", render: transformarValor },
                { data: "posproceso_cuchillo", render: transformarValor },
                { data: "correctivo" },
                { data: "verifico" },
                { data: "aprobo" },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function () {
                        // ✅ ICONOS CORREGIDOS - Font Awesome 5.15.4
                        return "<button class='btn btn-danger btn-sm btnBorrar' title='Eliminar'><i class='fas fa-trash'></i></button>";
                    }
                },
                {
                    "data": null,
                    "orderable": false,
                    "width": "80px",
                    "className": "text-center",
                    "render": function (data, type, row) {
                        // ✅ ICONOS CORREGIDOS - Usa row.ID (mayúscula)
                        return "<button class='btn btn-primary btn-sm btnEditar' data-id='" + row.ID + "' title='Editar'><i class='fas fa-pencil-alt'></i></button>";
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
                    sheetName: "CONTROL CLORO RESIDUAL PUNTOS DE DESINFECCION",
                    title: "CONTROL CLORO RESIDUAL PUNTOS DE DESINFECCION",
                    text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
                    className: "btn btn-success",
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62,63,64,65,66] // ✅ Exporta todas las columnas excepto la de acciones
                    }
                }
            ],
            "initComplete": function () {
                swal.close();
            }
        });

        // --- ELIMINAR ---
        $('#tblcontrolDesinfeccion tbody').off('click', '.btnBorrar').on('click', '.btnBorrar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let data = tabla66.row($(this).parents('tr')).data();

            swal.fire({
                title: "¿Eliminar registro?",
                text: "ID: " + data.ID,  // ✅ Usa data.ID (mayúscula)
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                cancelButtonText: "Cancelar",
                confirmButtonText: "Sí, borrar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "../../BACKEND/controltablas/FOR-S-CCI-66.php",
                        type: "POST",
                        data: { opcion: 44, id: data.ID },  // ✅ Envía data.ID
                        success: function (response) {
                            tabla66.ajax.reload(null, false);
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
        $('#tblcontrolDesinfeccion tbody').off('click', '.btnEditar').on('click', '.btnEditar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let data = tabla66.row($row).data();

            $row.find('td').each(function (index) {
                if (index > 0 && index < 66) {
                    let valorActual = $(this).text();
                    let nombreColumna = tabla66.settings().init().columns[index].data;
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
        $('#tblcontrolDesinfeccion tbody').off('click', '.btnGuardar').on('click', '.btnGuardar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let $row = $(this).closest('tr');
            let id = tabla66.row($row).data().ID;  // ✅ Usa .ID (mayúscula)
            let datosActualizados = { opcion: 45, id: id };

            $row.find('input').each(function () {
                let campo = $(this).data('campo');
                let valor = $(this).val();
                datosActualizados[campo] = valor;
            });

            $.ajax({
                url: "../../BACKEND/controltablas/FOR-S-CCI-66.php",
                type: "POST",
                data: datosActualizados,
                success: function (response) {
                    tabla66.ajax.reload(null, false);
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
                    tabla66.ajax.reload(null, false);
                }
            });

            return false;
        });

        // --- CANCELAR ---
        $('#tblcontrolDesinfeccion tbody').off('click', '.btnCancelar').on('click', '.btnCancelar', function (e) {
            e.preventDefault();
            e.stopPropagation();

            tabla66.ajax.reload(null, false);

            return false;
        });
    });
});
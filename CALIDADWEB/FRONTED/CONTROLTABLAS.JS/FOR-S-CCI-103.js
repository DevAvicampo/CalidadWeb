/* matrial extraño  */
  $(".btnMaterialExtraño").click(function (e) {
    e.preventDefault();
    swal.fire({
      title: "Cargando Tabla",
      icon: "success",
      buttons: false,
      timer: 800,
    });

    if ($.fn.DataTable.isDataTable("#tblMaterialExtraño")) {
      $("#tblMaterialExtraño").DataTable().destroy();
    }

    // Intenta inicializar DataTables
    $("#tblMaterialExtraño").DataTable({
      ajax: {
        url: "../../BACKEND/controltablas/FOR-S-CCI-103.php",
        type: "POST",
        data: { opcion: 52 },
        dataSrc: "data",
      },
      columns: [
        { data: "id" },
        { data: "id_registro" },
        { data: "fecha" },
        { data: "responsable" },
        { data: "cedula" },
        { data: "planta" },
        { data: "area" },
        { data: "categoria" },
        { data: "aplica" },
        { data: "item" },
        { data: "observaciones" },
        { data: "porcentajeItem" },
        { data: "porcentajeCategoria" },
        { data: "porcentajeGlobal" },
        { data: "aprobo" },
      ],
      autoWidth: false,
      dom: "Bfrtip",
      buttons: [
        {
          extend: "pageLength",
          className: "btnn btn-warning",
        },
        {
          extend: "excelHtml5",
          autoFilter: true,
          sheetName: "Exported data",
          text: '<i class="fa-lg fa-solid fa-file-excel"></i> GENERAR EXCEL',
          className: "btnn btn-success",
        },
      ],
    });
  });

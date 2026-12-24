$(function () {
  var $contenedor = $("#contenedorCamposs");
  var $orig = $contenedor.find(".grupoCamposs").first();
  if (!$orig.length) return;

  var contador = $contenedor.find(".grupoCamposs").length || 1;
  var maxDuplicados = 10;

  // Guardar plantilla limpia sin restos de select2
  var $template = $orig.clone(false).find(".select2-container, .select2").remove().end();
  $template.find("select").each(function () {
    $(this).replaceWith(
      $(this)
        .clone()
        .removeClass(function (i, c) {
          return (c.match(/(^|\s)select2\S+/g) || []).join(" ");
        }),
    );
  });

  // ========== DELEGACIÓN DE EVENTO PARA PLANTA (dinámico) ==========
  // Escuchamos el cambio en cualquier elemento con clase 'select-planta'
  // que esté dentro del contenedor de grupos (incluso los que se agreguen después)
  $contenedor.on('change', '.select-planta', function() {
    var $plantaSelect = $(this);
    var idPlanta = $plantaSelect.val();
    // Buscamos el select de área dentro del mismo grupo .grupoCamposs
    var $grupo = $plantaSelect.closest('.grupoCamposs');
    var $areaSelect = $grupo.find('.select-area');

    if (idPlanta) {
      $.ajax({
        url: '../../BACKEND/conexiones/get_areas.php',
        type: 'POST',
        data: { id_planta: idPlanta },
        beforeSend: function() {
          $areaSelect.html('<option>Cargando áreas...</option>');
        },
        success: function(html) {
          $areaSelect.prop('disabled', false);
          $areaSelect.html(html);
        },
        error: function() {
          alert("Error al conectar con el servidor");
        }
      });
    } else {
      $areaSelect.prop('disabled', true);
      $areaSelect.html('<option value="">SELECCIONAR ORIGEN</option>');
    }
  });

  // Agregar duplicado
  $("#btnAgregarr").on("click", function (e) {
    e.preventDefault();
    if ($contenedor.find(".grupoCamposs").length >= maxDuplicados) {
      return alert("Máximo permitido: " + maxDuplicados);
    }

    contador++;
    var $clone = $template.clone(false);

    // Actualizar atributos y limpiar valores
    $clone.find("input, select, textarea").each(function () {
      var $el = $(this);
      var name = $el.attr("name");
      if (name) $el.attr("name", name.replace(/\[\d+\]/, "[" + contador + "]"));

      var id = $el.attr("id");
      if (id) $el.attr("id", id.replace(/\_\d+$/, "") + "_" + contador);

      if ($el.is("select")) {
        $el.prop("selectedIndex", 0).prop("disabled", false);
      } else if ($el.is(":checkbox, :radio")) {
        $el.prop("checked", false);
      } else if ($el.attr("type") !== "hidden") {
        $el.val("");
      }
    });

    // Actualizar labels
    $clone.find("label[for]").each(function () {
      var forAttr = $(this).attr("for");
      if (forAttr) $(this).attr("for", forAttr.replace(/\_\d+$/, "") + "_" + contador);
    });

    // Botón borrar
    if (!$clone.find(".btnRemove").length) {
      $clone.append(
        '<button type="button" class="btnRemove btn btn-danger btn-sm mt-2">Borrar Producto</button>',
      );
    }

    $contenedor.append('<hr style="border:1px solid blue">').append($clone);

    // ========== INICIAR SELECT2 SOLO EN LOS SELECTS QUE NO TENGAN LA CLASE 'sin-select2' ==========
    if ($.fn.select2) {
      $clone.find("select:not(.sin-select2)").each(function() {
        // Evitar reinicializar si ya tiene select2
        if (!$(this).hasClass('select2-hidden-accessible')) {
          $(this).select2({
            dropdownParent: $("#modal1 .modal-body").length
              ? $("#modal1 .modal-body")
              : $(document.body),
            width: "90%",
          });
        }
      });
    }
  });

  // Borrar duplicado
  $contenedor.on("click", ".btnRemove", function () {
    $(this).closest(".grupoCamposs").prev("hr").remove();
    $(this).closest(".grupoCamposs").remove();
  });
});


document.addEventListener('DOMContentLoaded', function () {
  if (typeof window.swalData !== 'undefined') {
    Swal.fire({
        title: window.swalData.title,
        text: window.swalData.text,
        icon: window.swalData.icon,
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#3085d6'
    });
  }
});

// Nota: Elimina el bloque original que usaba $('#select_planta').on('change', ...)
// porque ya lo estamos manejando con delegación de eventos.
// Si existe, bórralo o coméntalo.
$(document).ready(function() {
    $('#select_planta').on('change', function() {
        var idPlanta = $(this).val();
        var selectArea = $('#select_area');

        if (idPlanta) {
            $.ajax({

                url: '../../BACKEND/conexiones/get_areas.php',
                type: 'POST',
                data: { id_planta: idPlanta },
                beforeSend: function() {
                    selectArea.html('<option>Cargando áreas...</option>');
                },
                success: function(html) {
                    selectArea.removeAttr('disabled');
                    selectArea.html(html);
                },
                error: function() {
                    alert("Error al conectar con el servidor");
                }
            });
        } else {
            selectArea.attr('disabled', 'disabled');
            selectArea.html('<option value="">SELECCIONAR ORIGEN</option>');
        }
    });
});

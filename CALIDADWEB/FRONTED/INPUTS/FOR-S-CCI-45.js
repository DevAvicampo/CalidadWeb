//---- funcion para generar los checkboxes de aspectos en auditoria de cuartos de almacenamiento ---------------//--------------------------------------------------------------------
const categorias = {
  "ORDEN Y ASEO": [
    "El area se encuentra limpia y ordenada, no hay condensacion",
    "Los utensilios de aseo estan en buen estado y en su sitio cuando no se estan utilizando",
    "Cumplen con el lavado y desinfeccion segun cronograma",
  ],
  "MANEJO DE PRODUCTO": [
    "La temperatura del producto en almacenamiento y despacho cumple con lo exigido en normatividad vigente (<4°C refrigerado y -18°C congelado)",
    "En el cuarto se evidencia buena circulación y capacidad moderada",
    "El producto que cae al suelo es desinfectado en las pocetas del área",
    "El rotulo del empaque concuerda con la referencia empacada y contiene trazabilidad",
    "El almacenamienTo cumple con las rotaciones adecuadas, (PEPS)",
    "Las canasta para empaque de producto se encuentran limpia, se usa base canasta o estiba.",
  ],
  "DISPOSICION DE UTENSILIOS": [
    "Los implementos de trabajo se les da el uso adecuado y se almacenan correctamente (grameras, cuchillos, baldes)",
    "Todos los utensilios empleados (Canastas, basecanastas,  carros de transporte interno) permanecen limpios y en buen estado",
  ],
  "DISPOSICION DE RESIDUOS SOLIDOS": [
    "El piso esta libre de suciedad (corbatas, material de empaque, residuos organicos)",
    "Los canales de desagüe  se encuentran limpios, libres de residuos orgánicos y protegidas con sus respectivas rejillas",
  ],
  "DISPOSICION DE RESIDUOS LIQUIDOS": ["El piso esta sin lixiviados."],
};

document.addEventListener("DOMContentLoaded", function () {
  const selectArea = document.getElementById("aspectosAlmacenamiento");
  const controlEnviar = document.getElementById("controlEnviar");

  if (selectArea) selectArea.addEventListener("change", cargarAspectos);
  if (controlEnviar) controlEnviar.addEventListener("click", actualizarAspectosData);
});

let categoriaActual = null;
const estadoCheckboxes = {};

function cargarAspectos(event) {
  const nuevaCategoria = event.target.value;

  // Guardar estado de la categoría actual ANTES de cambiar
  guardarEstadoActual();

  const contenedor = document.getElementById("contenedorCheckboxes2");
  contenedor.innerHTML = "";

  if (!categorias[nuevaCategoria]) return;

  // Cargar checkboxes para la nueva categoría
  categorias[nuevaCategoria].forEach((aspecto) => {
    const checkboxId = aspecto.replace(/\s+/g, "_");
    const div = document.createElement("div");
    div.style.marginBottom = "5px";

    const checkbox = document.createElement("input");
    checkbox.type = "checkbox";
    checkbox.id = checkboxId;
    checkbox.value = aspecto;

    // Establecer estado inicial (usando el valor guardado o false por defecto)
    checkbox.checked = estadoCheckboxes[nuevaCategoria]?.[aspecto] || false;

    checkbox.addEventListener("change", function () {
      if (!estadoCheckboxes[nuevaCategoria]) {
        estadoCheckboxes[nuevaCategoria] = {};
      }
      estadoCheckboxes[nuevaCategoria][aspecto] = this.checked;
      actualizarAspectosData();
    });

    const label = document.createElement("label");
    label.htmlFor = checkboxId;
    label.textContent = aspecto;
    label.style.marginLeft = "5px";

    div.appendChild(checkbox);
    div.appendChild(label);
    contenedor.appendChild(div);
  });

  categoriaActual = nuevaCategoria;
  actualizarAspectosData();
}

function guardarEstadoActual() {
  if (!categoriaActual) return;

  const checkboxes = document.querySelectorAll('#contenedorCheckboxes2 input[type="checkbox"]');
  estadoCheckboxes[categoriaActual] = {};

  checkboxes.forEach((checkbox) => {
    estadoCheckboxes[categoriaActual][checkbox.value] = checkbox.checked;
  });
}

function actualizarAspectosData() {
  const inputAspectos = document.getElementById("superficiesInput2");
  if (!inputAspectos) return;

  const datosAspectos = {};

  // Asegurarse de incluir TODOS los aspectos de TODAS las categorías
  for (const categoria in categorias) {
    for (const aspecto of categorias[categoria]) {
      // Si no existe en el estado, asumir no marcado (1)
      const estado = estadoCheckboxes[categoria]?.[aspecto] ?? false;
      datosAspectos[aspecto] = estado ? 0 : 1;
    }
  }

  const jsonAspectos = JSON.stringify(datosAspectos);
  inputAspectos.value = jsonAspectos;
  //console.log("✅ JSON final generado:", jsonAspectos);
}


/*  hay cosas en mainjefe abajjo  */
$(function () {
  var $contenedor = $("#contenedorCampos");
  var $orig = $contenedor.find(".grupoCampos").first();
  if (!$orig.length) return;

  var contador = $contenedor.find(".grupoCampos").length || 1;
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

  // Agregar duplicado
  $("#btnAgregar").on("click", function (e) {
    e.preventDefault();
    if ($contenedor.find(".grupoCampos").length >= maxDuplicados) {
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

    $contenedor.append("<hr>").append($clone);

    // Iniciar select2
    if ($.fn.select2) {
      $clone.find("select").select2({
        dropdownParent: $("#modal1 .modal-body").length
          ? $("#modal1 .modal-body")
          : $(document.body),
        width: "90%",
      });
    }
  });

  // Borrar duplicado
  $contenedor.on("click", ".btnRemove", function () {
    $(this).closest(".grupoCampos").prev("hr").remove();
    $(this).closest(".grupoCampos").remove();
  });
});

// funcion para el sweet alert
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

$(document).ready(function() {
        $('#productoAlmacenamiento[1],#productoAlmacenamiento_1').select2({
            placeholder: "Seleccione una producto",
            allowClear: true,
            width: '100%'
        });
    });
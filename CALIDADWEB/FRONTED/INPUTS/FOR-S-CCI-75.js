// Constante con áreas y superficies inspeccion operativa POES
const Area = {
  /* BENEFICIO */
  "DESPACHO": [
    "Banda transportadora de seleccionadora",
    "Pateadores de teflón de seleccionadora",
    "Embudos",
    "Mesa de tiqueteado",
    "Tiqueteadoras",
    "Seleccionadora",
    "Mesas de despacho",
    "Carritos",
    "Varillas",
    "Básculas / grameras",
    "Canecas de basura",
    "Cortinas",
    "Estibas",
    "Estibadores",
    "Selladora",
    "Máquina de paletizado",
    "Delantales",
    "Puertas de cuartos, túneles y containers",
    "Paredes",
    "Pisos, desagües y rejillas",
    "Estructura y recipiente de punto de desinfección",
    "Techos(Condensacion)",
    "Manguera y soporte",
    "Muelle",
    "Area exterior del muelle"
  ],
  /* DERIVADOS */
  "ALMACENAMIENTO": [
    "Carritos",
    "Varillas",
    "Canecas de basura",
    "Cortinas",
    "Estibas",
    "Estibadores",
    "Puertas de cuartos, túneles y containers",
    "Paredes",
    "Pisos, desagües y rejillas",
    "Estructura y recipiente de punto de desinfección",
    "Techos(Condensacion)",
    "Lamparas",
    "Manguera y soporte"
  ],
};

document.addEventListener("DOMContentLoaded", function () {
  const selectArea = document.getElementById("Area");

  if (selectArea) {
    selectArea.addEventListener("change", cargarSuperficies);
    // Si el área ya tiene un valor preseleccionado, cargar superficies automáticamente
    if (selectArea.value) {
      cargarSuperficies({ target: selectArea });
    }
  } else {
    console.error("El elemento <select> con id 'area' no se encontró en el DOM.");
  }

  // Asegurar que el JSON se actualice justo antes de enviar el formulario
  const formulario = document.getElementById("tuFormulario"); // Ajusta el ID real del formulario
  if (formulario) {
    formulario.addEventListener("submit", function () {
      actualizarSuperficiesData();
    });
  }
});

function cargarSuperficies(event) {
  const areaSeleccionada = event.target.value || document.getElementById("Area").value;
  const contenedor = document.getElementById("contenedorCheckboxes");

  // Limpiar el contenedor antes de agregar nuevos checkboxes
  contenedor.innerHTML = "";

  // Verificar que el área seleccionada es válida
  console.log("Área seleccionada:", `"${areaSeleccionada}"`);
  if (!areaSeleccionada) {
    console.warn("No se ha seleccionado ninguna área.");
    return;
  }

  if (!(areaSeleccionada in Area)) {
    console.error(`El área seleccionada "${areaSeleccionada}" no existe en el objeto Area.`);
    return;
  }

  // Generar los checkboxes
  Area[areaSeleccionada].forEach((superficie) => {
    const checkbox = document.createElement("input");
    checkbox.type = "checkbox";
    checkbox.name = "superficies"; // Mismo nombre para capturarlos como un array
    checkbox.value = superficie;
    checkbox.id = superficie.replace(/\s+/g, "_"); // Reemplazar espacios con _ para IDs válidos

    // Escuchar cambios en el estado del checkbox
    checkbox.addEventListener("change", function () {
      actualizarSuperficiesData();
      calcularPorcentajeInspeccion();
    });

    const label = document.createElement("label");
    label.htmlFor = checkbox.id;
    label.textContent = superficie;
    label.style.marginLeft = "5px";

    const div = document.createElement("div");
    div.style.marginBottom = "5px";
    div.appendChild(checkbox);
    div.appendChild(label);

    contenedor.appendChild(div);
  });

  console.log("Checkboxes generados correctamente.");

  // Asegurarse de que se actualice el porcentaje y el JSON después de la carga inicial
  actualizarSuperficiesData();
  calcularPorcentajeInspeccion();
}

function calcularPorcentajeInspeccion() {
  const checkboxes = document.querySelectorAll('#contenedorCheckboxes input[type="checkbox"]');
  const seleccionados = document.querySelectorAll(
    '#contenedorCheckboxes input[type="checkbox"]:checked',
  );

  let porcentaje = 100;

  if (checkboxes.length > 0) {
    // El porcentaje se mantiene como la proporción de NO seleccionados (ahora equivalen a estado = 1)
    porcentaje = 100 - (seleccionados.length / checkboxes.length) * 100;
  }

  document.getElementById("porcent").value = porcentaje.toFixed(1) + "%";
}

function actualizarSuperficiesData() {
  const inputSuperficies = document.getElementById("superficiesInput");
  const checkboxes = document.querySelectorAll('input[name="superficies"]');
  const superficiesData = {};

  checkboxes.forEach((checkbox) => {
    const superficie = checkbox.value.trim();
    // ✅ INVERTIDO: marcado = 0, no marcado = 1
    const estado = checkbox.checked ? 0 : 1;
    superficiesData[superficie] = estado;
  });

  const jsonSuperficies = JSON.stringify(superficiesData);
  console.log("✅ JSON que se va a enviar:", jsonSuperficies);
  inputSuperficies.value = jsonSuperficies;
}

// Ejecutar cuando cambie un checkbox (evento delegado en el contenedor)
document.addEventListener("DOMContentLoaded", function () {
  const contenedor = document.getElementById("contenedorCheckboxes");

  if (!contenedor) {
    console.error("❌ Error: No se encontró #contenedorCheckboxes.");
    return;
  }

  contenedor.addEventListener("change", function () {
    actualizarSuperficiesData();
    calcularPorcentajeInspeccion();
  });
});

// Función para el sweet alert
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

// Datos de áreas para filtro por planta
const datosAreas = {
  "DESPACHO": [
    "DESPACHO",
  ],
  "ALMACENAMIENTO": [
    "ALMACENAMIENTO",
  ]
};

function filtrarAreas() {
  const plantaSeleccionada = document.getElementById("FiltroPlanta").value;
  const selectArea = document.getElementById("Area");

  // Limpiamos todo el contenido actual
  selectArea.innerHTML = "";

  if (plantaSeleccionada in datosAreas) {
    // Añadimos una opción por defecto
    let def = document.createElement("option");
    def.text = "SELECCIONAR AREA";
    def.value = "";
    selectArea.add(def);

    // Agregamos las áreas correspondientes
    datosAreas[plantaSeleccionada].forEach(area => {
      let opt = document.createElement("option");
      opt.value = area;
      opt.text = area;
      selectArea.add(opt);
    });
  } else {
    selectArea.innerHTML = '<option value="">-- ELIGE UNA PLANTA PRIMERO --</option>';
  }
}
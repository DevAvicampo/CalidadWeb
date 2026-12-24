// calculo de porcentajes formulario material extraño
document.addEventListener("DOMContentLoaded", function () {

  // Mapeo de plantas a áreas
  const areasPorPlanta = {
    "Derivados Carnicos Pereira": [
      "ALISTAMIENTO, MEZCLADO Y MOLIENDA MPC",
      "ALMACENAMIENTO DE EMPAQUES",
      "CUARTOS DE ALMACENAMIENTO DE PT", 
      "COCCION",
      "CUARTO DE PRODUCTO EN PROCESO",
      "CUARTO MPC 1, 2 Y 3",
      "EMBUTIDO",
      "ESCALAS Y FILTROS SANITARIOS",
      "LOCKERS Y VESTIERES",
      "PESAJE DE MPNC",
      "TERMOFORMADO - EMBALAJE",
      "TUNEL DE CHOQUE",
      "TUNEL Y ALMACENAMIENTO DE CANASTILLAS",
      "ZONA DE PICADO Y TAJADO",
    ],
    "Beneficio y Produccion Pereira": [
      "FILETEO Y MARINADO DE PAVOS",
      "DESPRESE Y MARINADO",
      "ENFRIAMIENTO DE VISCERAS",
      "PLANTA DE HIELO - SALMUERA",
      "POST PROCESO",
      "ALMACENAMIENTO",
      "ENFRIAMIENTO DE CANAL",
      "EVISCERACION",
      "PLATAFORMA",
      "FILETEO DE POLLO",
      "ALMACENAMIENTO",
      "DESPACHOS",
      "LAVADO DE CANASTILLAS",
      "CARNES MOLIDAS",
      "LOTEO",
      "PESAJE DE NMPC",
      "ALMACEN",
    ],
  };

  // Referencias a los selects por sus IDs
  const plantaSelect = document.getElementById("plantaChequeo");
  const areasSelect = document.getElementById("areasChequeo");

  if (!plantaSelect || !areasSelect) {
    console.warn("No se encontraron los selectores plantaChequeo o areasChequeo.");
    return;
  }

  // Escucha cambios en planta
  plantaSelect.addEventListener("change", function () {
    const planta = this.value;

    // Limpiar select de áreas
    areasSelect.innerHTML = '<option value="" selected hidden>Selecciona Área</option>';

    // Llenar select de áreas según la planta
    if (areasPorPlanta[planta]) {
      areasPorPlanta[planta].forEach(area => {
        const option = document.createElement("option");
        option.value = area;
        option.textContent = area;
        areasSelect.appendChild(option);
      });
    }
  });

});
// funcion manejar cambio de pagina y selector de no aplica en el formulario material extraño------------------------------------------//

$(document).ready(function () {
  const paginas = $(".pagina");
  let paginaActual = 0;

  function mostrarPagina(index) {
    paginas.hide(); // Oculta todas las páginas
    paginas.eq(index).show(); // Muestra solo la actual

    // Desactivar botones si estamos en inicio o final
    $("#btnAnterior").prop("disabled", index === 0);
    $("#btnSiguiente").prop("disabled", index === paginas.length - 1);
  }

  function paginaTieneTextareasVacios(index) {
    const pagina = $(".pagina").eq(index);
    const textareas = pagina.find("textarea:visible").not("[readonly]");
    let hayVacios = false;

    textareas.removeClass("campo-vacio");

    textareas.each(function () {
      if ($(this).val().trim() === "") {
        $(this).addClass("campo-vacio");
        hayVacios = true;
      }
    });

    return hayVacios;
  }

  mostrarPagina(paginaActual);

  $("#btnSiguiente").on("click", function (e) {
    e.preventDefault();

    if (paginaTieneTextareasVacios(paginaActual)) {
      alert(
        "Por favor, completa todos los campos de observaciones antes de continuar a la siguiente pagina.",
      );
      return;
    }

    if (paginaActual < paginas.length - 1) {
      paginaActual++;
      mostrarPagina(paginaActual);
    }
  });

  $("#btnAnterior").on("click", function (e) {
    e.preventDefault();
    if (paginaActual > 0) {
      paginaActual--;
      mostrarPagina(paginaActual);
    }
  });
});
document.addEventListener("DOMContentLoaded", function () {
  const inputsPorcentaje = document.querySelectorAll('input[name="porcentajeC[]"]');
  inputsPorcentaje.forEach((input) => aplicarEstiloPorcentaje(input));
  // Configuración centralizada de todas las categorías
  const config = {
    categorias: [
      {
        id: "areasGeneral",
        nombre: "AREAS GENERAL",
        selectorAplica: "categoriaAplicaAreas",
        porcentajeGeneralId: "porcentajeAreas",
        subareas: [
          {
            nombre: "Area",
            checkboxes: [
              "criterio1",
              "criterio2",
              "criterio3",
              "criterio4",
              "criterio5",
              "criterio6",
              "criterio99",
              "criterio100",
              "criterio101",
            ],
            porcentajeId: "porcentajeArea",
          },
          {
            nombre: "Gabinetes-Armarios",
            checkboxes: [
              "criterio7",
              "criterio9",
              "criterio10",
              "criterio11",
              "criterio12",
              "criterio13",
            ],
            porcentajeId: "porcentajeGabinetes",
          },
        ],
      },
      {
        id: "equipos",
        nombre: "EQUIPOS",
        selectorAplica: "categoriaAplicaEquipos",
        porcentajeGeneralId: "porcentajeEquipos",
        subareas: [
          {
            nombre: "Superficies Generales - Bandas Transportadoras",
            checkboxes: [
              "criterio14",
              "criterio15",
              "criterio16",
              "criterio17",
              "criterio18",
              "criterio19",
            ],
            porcentajeId: "porcentajeSuperficiesItem",
          },
          {
            nombre: "Integridad",
            checkboxes: ["criterio20", "criterio21", "criterio22", "criterio23", "criterio24"],
            porcentajeId: "porcentajeIntegridad",
          },
          {
            nombre: "Visualizadores y Tableros de Control",
            checkboxes: [
              "criterio25",
              "criterio26",
              "criterio27",
              "criterio28",
              "criterio29",
              "criterio30",
            ],
            porcentajeId: "porcentajeVisualizadores",
          },
        ],
      },
      {
        id: "instalacioness",
        nombre: "INSTALACIONES",
        selectorAplica: "categoriaAplicaInstalaciones",
        porcentajeGeneralId: "porcentajeInstalaciones",
        subareas: [
          {
            nombre: "Estado de techos y estructuras colgantes",
            checkboxes: [
              "criterio31",
              "criterio32",
              "criterio33",
              "criterio34",
              "criterio35",
              "criterio8",
            ],
            porcentajeId: "porcentajeEstadoTechos",
          },
          {
            nombre: "Integridad de paredes y pisos",
            checkboxes: [
              "criterio36",
              "criterio37",
              "criterio38",
              "criterio39",
              "criterio40",
              "criterio88",
              "criterio103",
            ],
            porcentajeId: "porcentajeIntegridadParedes",
          },
          {
            nombre: "Luminarias y Ventanas",
            checkboxes: ["criterio41", "criterio42", "criterio43", "criterio44"],
            porcentajeId: "porcentajeLuminarias",
          },
        ],
      },
      {
        id: "intervencionesMantenimiento",
        nombre: "INTERVENCIONES MANTENIMIENTO",
        selectorAplica: "categoriaAplicaIntervenciones",
        porcentajeGeneralId: "porcentajeIntervencionesMantenimiento",
        subareas: [
          {
            nombre: "Cultura de Inocuidad Mantenimiento",
            checkboxes: [
              "criterio45",
              "criterio46",
              "criterio47",
              "criterio48",
              "criterio49",
              "criterio50",
              "criterio51",
              "criterio52",
            ],
            porcentajeId: "porcentajeInocuidad",
          },
        ],
      },
      {
        id: "personalLista",
        nombre: "PERSONAL",
        selectorAplica: "categoriaAplicaPersonal",
        porcentajeGeneralId: "porcentajePersonal",
        subareas: [
          {
            nombre: "Objetos metálicos o quebradizos",
            checkboxes: [
              "criterio53",
              "criterio54",
              "criterio55",
              "criterio56",
              "criterio57",
              "criterio58",
            ],
            porcentajeId: "porcentajeObjetos",
          },
          {
            nombre: "Dotacions",
            checkboxes: ["criterio60", "criterio61", "criterio62", "criterio63", "criterio64"],
            porcentajeId: "porcentajeDotacion",
          },
        ],
      },
      {
        id: "superficiesLista",
        nombre: "SUPERFICIES",
        selectorAplica: "categoriaAplicaSuperficies",
        porcentajeGeneralId: "porcentajeSuperficies",
        subareas: [
          {
            nombre: "Mesas de proceso",
            checkboxes: ["criterio65", "criterio66", "criterio67", "criterio68", "criterio69"],
            porcentajeId: "porcentajeMesas",
          },
          {
            nombre: "Canastillas y Estibas",
            checkboxes: ["criterio70", "criterio71", "criterio72", "criterio102"],
            porcentajeId: "porcentajeCanastillas",
          },
        ],
      },
      {
        id: "utensiliosProceso",
        nombre: "UTENSILIOS DE PROCESO",
        selectorAplica: "categoriaAplicaUtensilios",
        porcentajeGeneralId: "porcentajeUtensiliosProceso",
        subareas: [
          {
            nombre: "Baldes - Tanques - Palas - Espatulas",
            checkboxes: ["criterio73", "criterio74", "criterio75", "criterio76", "criterio77"],
            porcentajeId: "porcentajeBaldes",
          },
          {
            nombre: "Cuchillos - Chairas - Asentadores - Esterilizadores",
            checkboxes: [
              "criterio78",
              "criterio79",
              "criterio80",
              "criterio81",
              "criterio82",
              "criterio83",
              "criterio104",
            ],
            porcentajeId: "porcentajeccae",
          },
          {
            nombre: "Instrumentos de Medición",
            checkboxes: ["criterio84", "criterio85", "criterio86", "criterio87"],
            porcentajeId: "porcentajeInstrumentos",
          },
        ],
      },
      {
        id: "productoEnProceso",
        nombre: "PRODUCTO EN PROCESO",
        selectorAplica: "categoriaAplicaProducto",
        porcentajeGeneralId: "porcentajeProductoProceso",
        subareas: [
          {
            nombre: "Idoneidad e inocuidad del producto",
            checkboxes: [
              "criterio89",
              "criterio90",
              "criterio91",
              "criterio92",
              "criterio93",
              "criterio94",
              "criterio95",
              "criterio96",
              "criterio97",
              "criterio98",
            ],
            porcentajeId: "porcentajeIdoneidad",
          },
        ],
      },
    ],
  };

  const globalConfig = {
    porcentajeGlobalId: "globalArea", // ID de tu input global
  };
  // Función para calcular el porcentaje de una subárea o items-------------------
  function calcularPorcentajeSubarea(subarea) {
    const totalCheckboxes = subarea.checkboxes.length;
    if (totalCheckboxes === 0) return 100; // Evitar división por cero

    const valorPorCheckbox = 100 / totalCheckboxes;
    let marcados = 0;

    subarea.checkboxes.forEach((id) => {
      const checkbox = document.getElementById(id);
      if (checkbox && checkbox.checked) marcados++;
    });

    return 100 - marcados * valorPorCheckbox;
  }

  // Función para actualizar pórcentaje  categoria e items
  function actualizarCategoria(categoria) {
    let sumaPorcentajes = 0;
    let subareasValidas = 0;

    // Actualizar cada subárea
    categoria.subareas.forEach((subarea) => {
      const porcentajeInput = document.getElementById(subarea.porcentajeId);
      if (porcentajeInput) {
        const porcentaje = calcularPorcentajeSubarea(subarea);
        porcentajeInput.value = porcentaje.toFixed(1);
        aplicarEstiloPorcentaje(porcentajeInput);
        sumaPorcentajes += porcentaje;
        subareasValidas++;
      }
    });

    // Actualizar porcentaje general de la categoría
    const porcentajeGeneralInput = document.getElementById(categoria.porcentajeGeneralId);
    if (porcentajeGeneralInput) {
      const promedio = subareasValidas > 0 ? sumaPorcentajes / subareasValidas : 100;
      porcentajeGeneralInput.value = promedio.toFixed(1);
      aplicarEstiloPorcentaje(porcentajeGeneralInput);
    }
    calcularPorcentajeGlobal();
  }

  // Función para manejar el estado "Aplica/No aplica" en las categorias e items
  function manejarAplicaNoAplica(categoria) {
    const selector = document.getElementById(categoria.selectorAplica);
    if (!selector) return;

    const noAplica = selector.value === "no";

    // Habilitar/deshabilitar elementos
    categoria.subareas.forEach((subarea) => {
      subarea.checkboxes.forEach((id) => {
        const checkbox = document.getElementById(id);
        if (checkbox) {
          checkbox.disabled = noAplica;
          if (noAplica) checkbox.checked = false;
        }
      });

      const porcentajeInput = document.getElementById(subarea.porcentajeId);
      if (porcentajeInput) {
        porcentajeInput.value = noAplica ? "N/A" : "100.00";
        aplicarEstiloPorcentaje(porcentajeInput);
      }
    });

    // Actualizar porcentaje general
    const generalInput = document.getElementById(categoria.porcentajeGeneralId);
    if (generalInput) {
      // Establecer valor según si aplica o no
      generalInput.value = noAplica ? "N/A" : 100.0;

      // Aplicar estilo correspondiente según el valor actual
      aplicarEstiloPorcentaje(generalInput);
    }
    calcularPorcentajeGlobal();
  }

  // aplica colores a los campos de porcentajes de las categorias-------------
  function aplicarEstiloPorcentaje(input) {
    const valor = input.value;

    if (valor === "N/A") {
      input.style.backgroundColor = "#838383";
      input.style.color = "#ffffff";
      input.style.fontWeight = "bold";
    } else {
      const num = parseFloat(valor);
      if (!isNaN(num)) {
        if (num < 100) {
          input.style.backgroundColor = "#d4edda";
          input.style.color = "#155724";
          input.style.fontWeight = "bold";
        } else {
          input.style.backgroundColor = "#d4edda";
          input.style.color = "#155724";
          input.style.fontWeight = "bold";
        }
      } else {
        // Valor no numérico inesperado
        input.style.backgroundColor = "";
        input.style.color = "";
        input.style.fontWeight = "";
      }
    }
  }

  // Inicialización de todas las categorías
  function inicializarCategorias() {
    config.categorias.forEach((categoria) => {
      // Configurar eventos de checkboxes
      categoria.subareas.forEach((subarea) => {
        subarea.checkboxes.forEach((id) => {
          const checkbox = document.getElementById(id);
          if (checkbox) {
            checkbox.addEventListener("change", () => actualizarCategoria(categoria));
            checkbox.checked = false; // Iniciar desmarcados
          }
        });
      });

      // Configurar selector "Aplica/No aplica"
      const selector = document.getElementById(categoria.selectorAplica);
      if (selector) {
        selector.addEventListener("change", () => {
          manejarAplicaNoAplica(categoria);
          if (selector.value === "si") {
            actualizarCategoria(categoria);
          }
        });
      }

      // Inicializar porcentajes
      actualizarCategoria(categoria);
    });
    calcularPorcentajeGlobal();
  }

  // Iniciar el sistema
  inicializarCategorias();

  function calcularPorcentajeGlobal() {
    let totalCheckboxes = 0;
    let checkboxesMarcados = 0;

    config.categorias.forEach((categoria) => {
      const selector = document.getElementById(categoria.selectorAplica);
      const noAplica = selector && selector.value === "no";

      if (!noAplica) {
        categoria.subareas.forEach((subarea) => {
          subarea.checkboxes.forEach((id) => {
            const checkbox = document.getElementById(id);
            if (checkbox) {
              totalCheckboxes++;
              if (checkbox.checked) checkboxesMarcados++;
            }
          });
        });
      }
    });

    const porcentajeGlobal =
      totalCheckboxes > 0 ? 100 - (checkboxesMarcados / totalCheckboxes) * 100 : 100;

    const globalInput = document.getElementById(globalConfig.porcentajeGlobalId);
    if (globalInput) {
      globalInput.value = porcentajeGlobal.toFixed(1);
    }
  }
});
document.addEventListener("DOMContentLoaded", function () {
  // Configuración de categorías (ID del select y ID del contenedor)
  const categorias = [
    { selectId: "categoriaAplicaAreas", contenedorId: "areasGeneral" },
    { selectId: "categoriaAplicaEquipos", contenedorId: "equipos" },
    { selectId: "categoriaAplicaInstalaciones", contenedorId: "instalacioness" },
    { selectId: "categoriaAplicaIntervenciones", contenedorId: "intervencionesMantenimiento" },
    { selectId: "categoriaAplicaPersonal", contenedorId: "personalLista" },
    { selectId: "categoriaAplicaSuperficies", contenedorId: "superficiesLista" },
    { selectId: "categoriaAplicaUtensilios", contenedorId: "utensiliosProceso" },
    { selectId: "categoriaAplicaProducto", contenedorId: "productoEnProceso" },
  ];

  // Función genérica para manejar el cambio en un select
  function manejarCambioCategoria(selectId, contenedorId) {
    const categoriaAplica = document.getElementById(selectId);
    const pagina = document.getElementById(contenedorId);

    if (!categoriaAplica || !pagina) return; // Si no existe, salir

    categoriaAplica.addEventListener("change", function () {
      const esNoAplica = this.value === "no";

      // 1. Checkboxes: Deshabilitar/marcar o habilitar
      const checkboxes = pagina.querySelectorAll('input[type="checkbox"]');
      checkboxes.forEach((checkbox) => {
        checkbox.disabled = esNoAplica;
        if (esNoAplica) checkbox.checked = false;
      });

      // 2. Porcentajes: Cambiar a "N/A" o restaurar a 100.0
      const porcentajes = pagina.querySelectorAll('input[name^="porcentaje"]');
      porcentajes.forEach((input) => {
        input.value = esNoAplica ? "N/A" : "100.0";
      });

      // 3. Textareas: Deshabilitar/limpiar o habilitar
      const textareas = pagina.querySelectorAll("textarea");
      textareas.forEach((textarea) => {
        if (esNoAplica) {
          textarea.value = "N/A";
          textarea.readOnly = true;
          textarea.classList.add("na-estilo");
        } else {
          textarea.value = "";
          textarea.readOnly = false;
          textarea.classList.remove("na-estilo");
        }
      });
    });
  }

  // Aplicar la función a todas las categorías
  categorias.forEach((categoria) => {
    manejarCambioCategoria(categoria.selectId, categoria.contenedorId);
  });
});

/* QR */
let scanner2 = new Instascan.Scanner({
      video: document.getElementById('escanerMaterial'),
      mirror: false
    });

    // Cuando se escanea un QR
    scanner2.addListener('scan', function(content) {
      console.log("QR leído:", content);
      camMaterial(content);
      document.getElementById('QRcedulaLista').value = content;

      // Opcional: detener escáner después de leer
      scanner2.stop();
      document.getElementById('escanerMaterial').style.display = 'none';
      document.getElementById('btnEscanerCerrar').style.display = 'none';
    });

    // Botón para iniciar el escaneo
    document.getElementById('btnEscanearQR').addEventListener('click', function(e) {
      e.preventDefault();

      Instascan.Camera.getCameras().then(function(cameras) {
        if (cameras.length > 0) {
          let backCam = cameras.find(cam => cam.name.toLowerCase().includes('back'));
          let selectedCam = backCam || cameras[0];

          document.getElementById('escanerMaterial').style.display = 'block';
          document.getElementById('btnEscanerCerrar').style.display = 'inline-block';
          scanner2.start(selectedCam);
        } else {
          alert('No se encontraron cámaras.');
        }
      }).catch(function(e) {
        console.error("Error al acceder a la cámara:", e);
        alert("Error: " + e.message);
      });
    });

    // Botón para cerrar el escáner
    document.getElementById('btnEscanerCerrar').addEventListener('click', function() {
      scanner2.stop();
      document.getElementById('escanerMaterial').style.display = 'none';
      this.style.display = 'none';
    });

   function camMaterial(qrCedula) {
  console.log("Buscando datos para:", qrCedula);

    $.ajax({
      url: "../../BACKEND/models/controlCam.php",
      type: "POST",
      dataType: "json",
      data: { qrCedula: qrCedula },
      success: function(data) {
        console.log("Datos recibidos:", data); // REVISA ESTO EN LA CONSOLA (F12)

        if (data && data.length > 0) {
          const empleados = data[0];
          $("#inpNombreMaterial").val(empleados.nombre);
          $("#QRcedulaLista").val(empleados.cedula);
          
          console.log("Nombre asignado:", empleados.nombre);
        } else {
          alert("No se encontró ningún empleados con esa cédula.");
          $("#inpNombreMaterial").val(""); // Limpiamos campos si no hay resultados
        }
      },
      error: function(xhr, status, error) {
        console.error("Error en AJAX:", error);
        alert("Error al conectar con el servidor.");
      }
    });
}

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


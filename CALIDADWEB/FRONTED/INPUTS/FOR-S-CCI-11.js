document.addEventListener("DOMContentLoaded", () => {

  const canvas = document.getElementById("firmaBPM");
  const ctx = canvas.getContext("2d");
  const clearBtn = document.getElementById("clearBtnBPM");
  const base64Input = document.getElementById("base64BPM");
  const form = document.getElementById("formVeriFrenteBPM");

  if (!canvas || !form || !base64Input) {
    console.error("❌ Elementos no encontrados");
    return;
  }

  let drawing = false;
  let firmado = false; // true cuando el usuario ya dibujó algo
  let lastPos = { x: 0, y: 0 };

  // El canvas se ve con el ancho del CSS (100%, máx. 500px);
  // igualamos su tamaño interno para que el trazo caiga donde está el dedo/mouse.
  function ajustarCanvas() {
    canvas.width = canvas.clientWidth;
    canvas.height = canvas.clientHeight;
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "black";
    firmado = false;
  }
  ajustarCanvas();

  // Si cambia el ancho de la pantalla y aún no hay firma, se reajusta
  window.addEventListener("resize", () => {
    if (!firmado) ajustarCanvas();
  });

  function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    if (e.touches) {
      return {
        x: e.touches[0].clientX - rect.left,
        y: e.touches[0].clientY - rect.top
      };
    }
    return {
      x: e.clientX - rect.left,
      y: e.clientY - rect.top
    };
  }

  canvas.addEventListener("mousedown", e => {
    drawing = true;
    lastPos = getPos(e);
  });

  canvas.addEventListener("mousemove", e => {
    if (!drawing) return;
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(lastPos.x, lastPos.y);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
    lastPos = pos;
    firmado = true;
  });

  canvas.addEventListener("mouseup", () => drawing = false);
  canvas.addEventListener("mouseleave", () => drawing = false);

  canvas.addEventListener("touchstart", e => {
    e.preventDefault();
    drawing = true;
    lastPos = getPos(e);
  }, { passive: false });

  canvas.addEventListener("touchmove", e => {
    e.preventDefault();
    if (!drawing) return;
    const pos = getPos(e);
    ctx.beginPath();
    ctx.moveTo(lastPos.x, lastPos.y);
    ctx.lineTo(pos.x, pos.y);
    ctx.stroke();
    lastPos = pos;
    firmado = true;
  }, { passive: false });

  canvas.addEventListener("touchend", () => drawing = false);

  clearBtn.addEventListener("click", () => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    base64Input.value = "";
    firmado = false;
  });

  // Al enviar: exigir firma y guardarla en base64
  form.addEventListener("submit", (e) => {
    // El escaneo del personal es obligatorio (los campos son readonly,
    // por eso el atributo "required" del navegador no aplica sobre ellos)
    const nombre = document.getElementById("inpNombreBPM").value.trim();
    const cedula = document.getElementById("QRCEDULA").value.trim();
    if (!nombre || !cedula) {
      e.preventDefault();
      Swal.fire({
        title: "Falta escanear",
        text: "Debe escanear el código QR del colaborador antes de enviar.",
        icon: "warning",
        confirmButtonText: "Aceptar"
      });
      document.getElementById("preview").scrollIntoView({ behavior: "smooth", block: "center" });
      return;
    }

    if (!firmado) {
      e.preventDefault();
      Swal.fire({
        title: "Falta la firma",
        text: "El colaborador debe firmar antes de enviar.",
        icon: "warning",
        confirmButtonText: "Aceptar"
      });
      canvas.scrollIntoView({ behavior: "smooth", block: "center" });
      return;
    }
    base64Input.value = canvas.toDataURL("image/png");
  });

});


/**
 * 2. CÁLCULO DE PORCENTAJE
 */
function porcentajeBPM() {
  const select = document.getElementById("selectFrenteBPM");
  if (!select) return;

  const selectedCount = select.selectedOptions.length;
  const porcentajeFijo = 5.555;
  let porcentajeTotal = 100 - (selectedCount * porcentajeFijo);

  porcentajeTotal = Math.max(porcentajeTotal, 0);
  const pcInput = document.getElementById("pcBPM");
  if (pcInput) pcInput.value = porcentajeTotal.toFixed(1);
}

/**
 * 3. INICIALIZACIÓN GENERAL
 */
$(document).ready(function () {
  // Escuchar cambios en el select para el porcentaje
  // (la firma se inicializa arriba; el scanner con cam() más abajo)
  $("#selectFrenteBPM").on("change", porcentajeBPM);
});

// funcion para escanear codigo QR en el formulario verificacion de dotacion y BPM  --------------------------//----------
// 1. Declaramos las variables fuera para que todos las vean
let scanner = null;
let listaDeCamaras = [];

function cam() {
  // 2. Inicializamos el scanner solo si no existe
  if (!scanner) {
    scanner = new Instascan.Scanner({
      video: document.getElementById('preview'),
      mirror: false // False para que la trasera no sea espejo
    });

    // 3. Listener de escaneo (se pone una sola vez)
    scanner.addListener('scan', function (content) {
      console.log("QR Detectado:", content);
      $("#QRCEDULA").val(content);
      if (typeof camMaterial === "function") {
        camMaterial(content);
      }
    });
  }

  // 4. Obtener las cámaras
  Instascan.Camera.getCameras().then(function (cameras) {
    listaDeCamaras = cameras; // Guardamos la lista globalmente

    if (listaDeCamaras.length > 0) {
      // Arranca con la frontal por defecto
      scanner.start(listaDeCamaras[0]);

      // 5. Configurar los botones de cambio (Options)
      $('[name="options"]').off('change').on('change', function () {
        let selected = $(this).val();

        // Detenemos antes de cambiar para no bloquear el sensor
        scanner.stop().then(() => {
          if (selected == "1") {
            // Frontal
            scanner.start(listaDeCamaras[0]);
          } else if (selected == "2") {
            // Trasera: Si hay más de una, usamos la última. Si no, la 0.
            let camaraTrasera = listaDeCamaras.length > 1 ? listaDeCamaras[listaDeCamaras.length - 1] : listaDeCamaras[0];
            scanner.start(camaraTrasera);
          }
        });
      });
    } else {
      alert('No se encontraron cámaras.');
    }
  }).catch(function (e) {
    console.error("Error de cámaras:", e);
  });
}

// 6. Ejecutar al cargar la página
$(document).ready(function () {
  cam();
});

function camMaterial(qrCedula) {
  console.log("Buscando datos para:", qrCedula);

  $.ajax({
    url: "../../BACKEND/models/controlCam.php",
    type: "POST",
    dataType: "json",
    data: { qrCedula: qrCedula },
    success: function (data) {
      console.log("Datos recibidos:", data); // REVISA ESTO EN LA CONSOLA (F12)

      if (data && data.length > 0) {
        const empleados = data[0];
        $("#inpNombreBPM").val(empleados.nombre);
        $("#QRCEDULA").val(empleados.cedula);
        $("#inpDescripcionBPM").val(empleados.descripcion);

        console.log("Nombre asignado:", empleados.nombre);

        Swal.fire({
          title: "Código escaneado",
          html: "<b>" + empleados.nombre + "</b><br>C.C. " + empleados.cedula,
          icon: "success",
          timer: 2500,
          timerProgressBar: true,
          showConfirmButton: false
        });
      } else {
        $("#inpNombreBPM").val(""); // Limpiamos campos si no hay resultados
        $("#QRCEDULA").val("");
        Swal.fire({
          title: "No encontrado",
          text: "No se encontró ningún empleado con esa cédula.",
          icon: "error",
          confirmButtonText: "Aceptar"
        });
      }
    },
    error: function (xhr, status, error) {
      console.error("Error en AJAX:", error);
      Swal.fire({
        title: "Error",
        text: "Error al conectar con el servidor.",
        icon: "error",
        confirmButtonText: "Aceptar"
      });
    }
  });
}
// Escuchador de Escaneo del scanner
document.addEventListener("DOMContentLoaded", function () {
  if (typeof Instascan !== "undefined" && window.scanner) {
    window.scanner.addListener('scan', function (content) {
      console.log("QR Detectado:", content);
      $("#QRCEDULA").val(content);
      if (typeof camMaterial === "function") {
        camMaterial(content);
      }
    });
  }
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
document.addEventListener("DOMContentLoaded", function () {
  // Nota: La clave ahora está en MAYÚSCULAS para coincidir con el HTML
  const areasPorPlanta = {
    "Derivados Carnicos Pereira": [
      "A.CONDIMENTOS",
      "B.PRODUCCION",
      "C.EMPAQUE",
      "D.MANTENIMIENTO",
    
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
      "MANTENIMIENTO",
      "Limpieza y densifeccion(L&D)",
      "AUXILIARES DE RUTA",
      "AMBIENTAL",
      "Cocina",
      "Calidad",
      "Subproductos",
    ]
  };


  const plantaSelect = document.getElementById("plantaroturacondi");
  const areasSelect = document.getElementById("areasroturacondi");

  // Si no hay planta seleccionada, no dejar abrir ÁREA y avisar
  function validarPlantaAntesDeArea(e) {
    if (plantaSelect.value) return;
    if (e.type === "keydown" && e.key === "Tab") return;
    e.preventDefault();
    areasSelect.blur();
    if (Swal.isVisible()) return;
    Swal.fire({
      title: "Atención",
      text: "Debes seleccionar una planta primero",
      icon: "warning",
      confirmButtonText: "Aceptar"
    }).then(() => plantaSelect.focus());
  }
  areasSelect.addEventListener("mousedown", validarPlantaAntesDeArea);
  areasSelect.addEventListener("touchstart", validarPlantaAntesDeArea, { passive: false });
  areasSelect.addEventListener("keydown", validarPlantaAntesDeArea);

  plantaSelect.addEventListener("change", function () {
    const plantaSeleccionada = this.value;

    // Limpiamos las opciones anteriores
    areasSelect.innerHTML = '<option value="" selected hidden>Selecciona Área</option>';

    // Verificamos si existe la planta en nuestro objeto
    if (areasPorPlanta[plantaSeleccionada]) {
      areasPorPlanta[plantaSeleccionada].forEach((area) => {
        const option = document.createElement("option");
        option.value = area;
        option.textContent = area;
        areasSelect.appendChild(option);
      });
    }
  });
});
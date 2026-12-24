document.addEventListener("DOMContentLoaded", () => {
  // Configuración
  const configuraciones = [
    {
      contenedorId: "contenedor-inputs",
      nombre: "numero_",
      inputId: "input_",
      promedioId: "promediopeso",
      fueraRangoBajoId: "pesonocumle",
      fueraRangoAltoId: "pesoalto",
      totalPesadoId: "totalPesado"
    },
  ];

  // Referencia al input donde escribes el número único o rango (ej: 1234-2345)
  const inputRangoManual = document.getElementById("rango");

  // Escuchar cuando escribes en el campo RANGO para recalcular todo en tiempo real
  if (inputRangoManual) {
      inputRangoManual.value = ""; // Nos aseguramos que inicie vacío

      inputRangoManual.addEventListener("input", () => {
          configuraciones.forEach(conf => {
             validarYContarTodo(conf);
          });
      });
  }

  // Generar la cuadrícula inicial
  configuraciones.forEach((conf) => {
    generarInputs(conf);
  });
});

function generarInputs(conf) {
  const { contenedorId, nombre, inputId } = conf;
  const contenedor = document.getElementById(contenedorId);

  // Estilos del grid (11 columnas)
  contenedor.style.display = "grid";
  contenedor.style.gridTemplateColumns = "repeat(11, 1fr)";
  contenedor.style.gap = "5px";
  contenedor.style.marginTop = "20px";

  for (let i = 1; i <= 100; i++) {
    const wrapper = document.createElement("div");
    wrapper.style.cssText = "display:flex;flex-direction:column;align-items:center;width:100%";

    const label = document.createElement("label");
    label.textContent = `${i}`;
    label.style.cssText = "font-size:14px;margin-bottom:4px;text-align:center";

    const input = document.createElement("input");
    input.type = "number";
    input.name = `${nombre}${i}`;
    input.id = `${inputId}${i}`;
    input.style.cssText = "padding:8px;border:1px solid #ccc;border-radius:6px;font-size:15px;width:80%;height:40px";

    // Evento: al escribir en cada casilla de peso
    input.addEventListener("input", () => {
      validarYContarTodo(conf);
    });

    wrapper.appendChild(label);
    wrapper.appendChild(input);
    contenedor.appendChild(wrapper);
  }
}

// --- AQUÍ ESTÁ LA FUNCIÓN MODIFICADA CON LA LÓGICA DE RANGO ---
function validarYContarTodo(conf) {
    const { inputId, promedioId, fueraRangoBajoId, fueraRangoAltoId, totalPesadoId } = conf;

    const inputRangoManual = document.getElementById("rango");
    const textoRango = inputRangoManual ? inputRangoManual.value.trim() : "";

    let min = 0;
    let max = 0;
    let modoRango = false;     // True si detectamos formato "min-max"
    let modoUnico = false;     // True si detectamos solo un número

    // 1. Detectar qué tipo de límite escribió el usuario
    if (textoRango !== "") {
        if (textoRango.includes("-")) {
            // Lógica nueva: RANGO (ej: 1200-1300)
            const partes = textoRango.split("-");
            const val1 = parseFloat(partes[0]);
            const val2 = parseFloat(partes[1]);

            if (!isNaN(val1) && !isNaN(val2)) {
                min = val1;
                max = val2;
                modoRango = true;
            }
        } else {
            // Lógica antigua: SOLO UN NÚMERO (ej: 1200)
            const val = parseFloat(textoRango);
            if (!isNaN(val)) {
                max = val; // Usamos este valor como límite superior referencial antiguo
                modoUnico = true;
            }
        }
    }

    let contadorBajos = 0;
    let contadorAltos = 0;
    let sumaPromedio = 0;
    let cantidadPromedio = 0;

    // 2. Recorrer los 100 inputs
    for (let i = 1; i <= 100; i++) {
        const input = document.getElementById(`${inputId}${i}`);
        if (!input) continue;

        const valorStr = input.value;

        // Si la casilla está vacía, quitar color y saltar
        if (valorStr === "") {
            input.style.backgroundColor = "";
            continue;
        }

        const valor = parseFloat(valorStr);

        // Si no hay rango definido, limpiar colores
        if (!modoRango && !modoUnico) {
            input.style.backgroundColor = "";
        } else {
            if (modoRango) {
                // --- NUEVA LÓGICA DE RANGO COMPLETO ---
                if (valor < min) {
                    // Por debajo del mínimo -> ROJO (Peso bajo)
                    input.style.backgroundColor = "#ff4d4d"; // Rojo suave
                    input.style.color = "white";
                    contadorBajos++;
                } else if (valor > max) {
                    // Por encima del máximo -> NARANJA (Peso alto)
                    input.style.backgroundColor = "orange";
                    input.style.color = "black";
                    contadorAltos++;
                } else {
                    // Entre min y max (inclusive) -> VERDE (Cumple)
                    input.style.backgroundColor = "#90ee90"; // Verde suave
                    input.style.color = "black";
                    // No suma a contadores de error
                }
            } else {
                // --- LÓGICA ANTIGUA (Respaldo por si solo escriben un número) ---
                // Asume que el número escrito es el límite superior
                if (valor > max) {
                    input.style.backgroundColor = "orange";
                    contadorAltos++;
                } else {
                    input.style.backgroundColor = "lightcoral";
                    contadorBajos++;
                }
                 input.style.color = "black";
            }
        }

        // Datos para promedio
        sumaPromedio += valor;
        cantidadPromedio++;
    }

    // 3. Actualizar los resultados en los inputs de arriba
    const inputBajo = document.getElementById(fueraRangoBajoId);
    const inputAlto = document.getElementById(fueraRangoAltoId);
    const inputProm = document.getElementById(promedioId);
    const inputTotalPesado = document.getElementById(totalPesadoId);

    if (inputBajo) inputBajo.value = contadorBajos;
    if (inputAlto) inputAlto.value = contadorAltos;

    if (inputProm) {
        inputProm.value = cantidadPromedio ? (sumaPromedio / cantidadPromedio).toFixed(1) : "0";
    }

    if (inputTotalPesado) {
        inputTotalPesado.value = cantidadPromedio;
    }
}
// ------------------------------------------------------------------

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
  // 🔍 Función para buscar empleado por cédula
  function buscarEmpleado(inputId) {
    let cedula = $(inputId).val().trim();

    if (cedula !== '') {
      $.ajax({
        url: '../../BACKEND/models/buscar_empleado.php',
        type: 'POST',
        data: { cedula: cedula },
        dataType: 'json',
        success: function(response) {
          if (response.error) {
            $(inputId).val('NO ENCONTRADO');
          } else if (response.mostrar) {
            $(inputId).val(response.mostrar);
          } else {
            $(inputId).val('SIN DATOS');
          }
        },
        error: function() {
          $(inputId).val('ERROR SERVIDOR');
        }
      });
    }
  }

  // 👂 Detectar cuando el input pierde el foco (blur)
  $('#nombreProcesopeso1').on('blur', function() {
    buscarEmpleado('#nombreProcesopeso1');
  });

  $('#nombreCalidadpeso2').on('blur', function() {
    buscarEmpleado('#nombreCalidadpeso2');
  });
});

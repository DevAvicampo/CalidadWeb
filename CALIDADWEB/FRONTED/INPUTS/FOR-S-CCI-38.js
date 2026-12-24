//FUNCION PARA DEFECTOS CANAL SALIDA CHILLER
document.addEventListener("DOMContentLoaded", function () {
  // Obtenemos los inputs y el campo del porcentaje
  const decomisoParcialInput = document.getElementById("decomisoParcial");
  const pigmentacionInput = document.getElementById("pigmentacion");
  const hematomaPechugaInput = document.getElementById("hematomaPechuga");
  const hematomaPernilInput = document.getElementById("hematomaPernil");
  const hematomaAlaInput = document.getElementById("hematomaAla");
  const granjaPorcentajeInput = document.getElementById("granjaPorcentaje");

  // Función para actualizar el porcentaje
  function actualizarPorcentaje() {
    // Comienza con el valor de 100
    let nuevoPorcentaje = 100;

    // Sumar todos los valores de los inputs, si el valor es válido
    let totalDescuento = 0;

    // Sumar los valores de cada input (si tiene un valor numérico válido)
    totalDescuento += parseFloat(decomisoParcialInput.value) || 0;
    totalDescuento += parseFloat(pigmentacionInput.value) || 0;
    totalDescuento += parseFloat(hematomaPechugaInput.value) || 0;
    totalDescuento += parseFloat(hematomaPernilInput.value) || 0;
    totalDescuento += parseFloat(hematomaAlaInput.value) || 0;

    // Restar la suma de los valores del total (100)
    nuevoPorcentaje -= totalDescuento;

    // Asegúrate de que el porcentaje no sea menor que 0
    if (nuevoPorcentaje < 0) {
      nuevoPorcentaje = 0;
    }

    // Actualiza el valor del input del porcentaje
    granjaPorcentajeInput.value = nuevoPorcentaje.toFixed(0);
  }

  // Añadimos un evento 'input' para cada campo
  decomisoParcialInput.addEventListener("input", actualizarPorcentaje);
  pigmentacionInput.addEventListener("input", actualizarPorcentaje);
  hematomaPechugaInput.addEventListener("input", actualizarPorcentaje);
  hematomaPernilInput.addEventListener("input", actualizarPorcentaje);
  hematomaAlaInput.addEventListener("input", actualizarPorcentaje);
});

document.addEventListener("DOMContentLoaded", function () {
  // Obtenemos los inputs y el campo del porcentaje
  const parchudoInput = document.getElementById("parchudo");
  const fracturaAlaInput = document.getElementById("fracturaAla");
  const puntaAlaInput = document.getElementById("puntaAla");
  const canalVisceraInput = document.getElementById("canalViscera");
  const canalplumasInput = document.getElementById("canalPlumas");
  const canalCuticulaInput = document.getElementById("canalCuticula");
  const dañoEquipoInput = document.getElementById("dañoEquipo");
  const defectosPorcentajeInput = document.getElementById("defectosPorcentaje");

  // Función para actualizar el porcentaje
  function actualizarPorcentaje() {
    // Comienza con el valor de 100
    let nuevoPorcentaje = 100;

    // Sumar todos los valores de los inputs, si el valor es válido
    let totalDescuento = 0;

    // Sumar los valores de cada input (si tiene un valor numérico válido)
    totalDescuento += parseFloat(parchudoInput.value) || 0;
    totalDescuento += parseFloat(fracturaAlaInput.value) || 0;
    totalDescuento += parseFloat(puntaAlaInput.value) || 0;
    totalDescuento += parseFloat(canalVisceraInput.value) || 0;
    totalDescuento += parseFloat(canalplumasInput.value) || 0;
    totalDescuento += parseFloat(canalCuticulaInput.value) || 0;
    totalDescuento += parseFloat(dañoEquipoInput.value) || 0;

    // Restamos la suma de los valores del total (100)
    nuevoPorcentaje -= totalDescuento;

    // Asegúrate de que el porcentaje no sea menor que 0
    if (nuevoPorcentaje < 0) {
      nuevoPorcentaje = 0;
    }

    // Actualiza el valor del input del porcentaje
    defectosPorcentajeInput.value = nuevoPorcentaje.toFixed(0); // Se mantiene sin decimales
  }

  // Añadimos un evento 'input' para cada campo
  parchudoInput.addEventListener("input", actualizarPorcentaje);
  fracturaAlaInput.addEventListener("input", actualizarPorcentaje);
  puntaAlaInput.addEventListener("input", actualizarPorcentaje);
  canalVisceraInput.addEventListener("input", actualizarPorcentaje);
  canalplumasInput.addEventListener("input", actualizarPorcentaje);
  canalCuticulaInput.addEventListener("input", actualizarPorcentaje);
  dañoEquipoInput.addEventListener("input", actualizarPorcentaje);
});

document.addEventListener("DOMContentLoaded", function () {
  // Obtener los inputs de porcentaje individual y global
  const granjaPorcentajeInput = document.getElementById("granjaPorcentaje");
  const defectosPorcentajeInput = document.getElementById("defectosPorcentaje");
  const porcentajeGlobalInput = document.getElementById("porcentajeGlobal");

  function actualizarPorcentajeGlobal() {
    let granjaPorcentaje = parseFloat(granjaPorcentajeInput.value) || 0;
    let defectosPorcentaje = parseFloat(defectosPorcentajeInput.value) || 0;

    // console.log("Granja:", granjaPorcentaje, "Defectos:", defectosPorcentaje);

    // Calculamos el promedio de los dos porcentajes
    let porcentajeGlobal = (granjaPorcentaje + defectosPorcentaje) / 2;

    // Validamos y mostramos el resultado
    porcentajeGlobalInput.value = porcentajeGlobal.toFixed(0);
  }

  // Escuchar cambios en los inputs que calculan los porcentajes
  function agregarEventos() {
    document.querySelectorAll("input").forEach((input) => {
      input.addEventListener("input", function () {
        // Esperamos un pequeño tiempo para asegurarnos de que los valores se han actualizado
        setTimeout(actualizarPorcentajeGlobal, 100);
      });
    });
  }

  // Ejecutar la función al cargar la página para inicializar el valor
  actualizarPorcentajeGlobal();
  agregarEventos();
});
// script para deshabilitar algunos inputs en Defectos canal salida chiller

document.addEventListener("DOMContentLoaded", function () {
  // Obtén los elementos
  const tipoAveSelect = document.getElementById("tipoAve");
  const parchudoInput = document.getElementById("parchudo");
  const pigmentacionInput = document.getElementById("pigmentacion");
  const canalCuticulaInput = document.getElementById("canalCuticula");

  // Función para habilitar o deshabilitar los inputs y aplicar estilos
  function toggleInputs() {
    // Verifica si "PC" está seleccionado en el select
    if (tipoAveSelect.value === "PC") {
      parchudoInput.disabled = false; // Habilita el input Parchudo
      pigmentacionInput.disabled = false; // Habilita el input Pigmentación
      canalCuticulaInput.disabled = true; // Deshabilita el input Pigmentación

      // Elimina el estilo de deshabilitado (estilos cuando están habilitados)
      parchudoInput.style.backgroundColor = "";
      parchudoInput.style.border = "";
      parchudoInput.style.color = "";
      parchudoInput.style.cursor = "";

      pigmentacionInput.style.backgroundColor = "";
      pigmentacionInput.style.border = "";
      pigmentacionInput.style.color = "";
      pigmentacionInput.style.cursor = "";

      canalCuticulaInput.style.backgroundColor = "#e0e0e0";
      canalCuticulaInput.style.border = "1px solid red";
      canalCuticulaInput.style.color = "#888";
      canalCuticulaInput.style.cursor = "not-allowed";
    } else {
      parchudoInput.disabled = true; // Deshabilita el input Parchudo
      pigmentacionInput.disabled = true; // Deshabilita el input Pigmentación
      canalCuticulaInput.disabled = false; // Habilita el input canalCuticula

      // Aplica el estilo de deshabilitado (estilos cuando están bloqueados)
      parchudoInput.style.backgroundColor = "#e0e0e0";
      parchudoInput.style.border = "1px solid red";
      parchudoInput.style.color = "#888";
      parchudoInput.style.cursor = "not-allowed";

      pigmentacionInput.style.backgroundColor = "#e0e0e0";
      pigmentacionInput.style.border = "1px solid red";
      pigmentacionInput.style.color = "#888";
      pigmentacionInput.style.cursor = "not-allowed";
    }
  }

  // Llama la función inicialmente en caso de que ya se haya seleccionado un valor
  toggleInputs();

  // Escucha el evento de cambio en el select
  tipoAveSelect.addEventListener("change", toggleInputs);
});

// funcion para el sweet alert
document.addEventListener("DOMContentLoaded", function () {
  if (typeof window.swalData !== "undefined") {
    Swal.fire({
      title: window.swalData.title,
      text: window.swalData.text,
      icon: window.swalData.icon,
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#3085d6",
    });
  }
});

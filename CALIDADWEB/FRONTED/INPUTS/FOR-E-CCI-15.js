// funciones para promediar y generar los inputs  de las presas en el formulario control peso producto adobado frisby
document.addEventListener("DOMContentLoaded", () => {
  const configuraciones = [
    {
      contenedorId: "contenedor-inputs",
      nombre: "numero_",
      inputId: "input_",
      rango: [200, 270],
      promedioId: "cumplimientoFrisby",
      fueraRangoId: "pechugasNocumple",
    },
    {
      contenedorId: "contenedor-inputs2",
      nombre: "numero2_",
      inputId: "input2_",
      rango: [160, 200],
      promedioId: "cumplimientoFrisby2",
      fueraRangoId: "contramuslosNocumplen",
    },
    {
      contenedorId: "contenedor-inputs3",
      nombre: "numero3_",
      inputId: "input3_",
      rango: [115, 140],
      promedioId: "cumplimientoFrisby3",
      fueraRangoId: "muslosNocumplen",
    },
    {
      contenedorId: "contenedor-inputs4",
      nombre: "numero4_",
      inputId: "input4_",
      rango: [115, 150],
      promedioId: "cumplimientoFrisby4",
      fueraRangoId: "alasNocumplen",
    },
  ];

  configuraciones.forEach(({ contenedorId, nombre, inputId, rango, promedioId, fueraRangoId }) => {
    generarInputs(contenedorId, nombre, inputId, rango, promedioId, fueraRangoId);
  });
});

function generarInputs(contenedorId, nombreInput, inputId, rango, promedioId, fueraRangoId) {
  const contenedor = document.getElementById(contenedorId);
  contenedor.style.display = "grid";
  contenedor.style.gridTemplateColumns = "repeat(11, 1fr)";
  contenedor.style.gap = "5px";
  contenedor.style.marginTop = "20px";

  let noCumplenRango = 0;
  const inputValues = {};

  for (let i = 1; i <= 100; i++) {
    const wrapper = document.createElement("div");
    wrapper.style.cssText = "display:flex;flex-direction:column;align-items:center;width:100%";

    const label = document.createElement("label");
    label.textContent = `${i}`;
    label.style.cssText = "font-size:14px;margin-bottom:4px;text-align:center";

    const input = document.createElement("input");
    input.type = "number";
    input.name = `${nombreInput}${i}`;
    input.id = `${inputId}${i}`;
    input.style.cssText =
      "padding:8px;border:1px solid #ccc;border-radius:6px;font-size:15px;width:80%;height:40px";

    input.addEventListener("input", () => {
      const valor = parseFloat(input.value);
      const prevValor = inputValues[i] ?? null;

      if (input.value === "") return;

      if (valor < rango[0] || valor > rango[1]) {
        input.style.backgroundColor = "lightcoral";
        if (prevValor === null || (prevValor >= rango[0] && prevValor <= rango[1])) {
          noCumplenRango++;
        }
      } else {
        input.style.backgroundColor = "lightgreen";
        if (prevValor !== null && (prevValor < rango[0] || prevValor > rango[1])) {
          noCumplenRango--;
        }
      }

      inputValues[i] = valor;
      document.getElementById(fueraRangoId).value = noCumplenRango;
      calcularPromedio(inputId, promedioId);
    });

    wrapper.appendChild(label);
    wrapper.appendChild(input);
    contenedor.appendChild(wrapper);
  }
}

function calcularPromedio(inputIdPrefix, promedioId) {
  let suma = 0,
    contador = 0;
  document.querySelectorAll(`[id^="${inputIdPrefix}"]`).forEach((input) => {
    const valor = parseFloat(input.value);
    if (!isNaN(valor) && valor !== 0) {
      suma += valor;
      contador++;
    }
  });

  const promedio = contador ? (suma / contador).toFixed(1) : "0";
  const campo = document.getElementById(promedioId);
  if (campo) campo.value = promedio;
}

// ---------------------------------------------------------------------------------------------
// Envío por AJAX + borrador automático: si hay un error (validación, servidor o internet)
// el formulario NO se recarga y lo escrito se conserva. Además se guarda un borrador en el
// navegador, así que aunque se cierre o recargue la página se puede recuperar.
// (Se registra después de generar los inputs dinámicos, por eso ya existen aquí.)
// ---------------------------------------------------------------------------------------------
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formControlProductoFrisby");
  const btnEnviar = document.getElementById("controlEnviar");
  if (!form || !btnEnviar) return;

  const usuario = typeof usuarioActualNombre !== "undefined" ? usuarioActualNombre : "";
  const CLAVE_BORRADOR = `borrador_FOR-E-CCI-15_${usuario}`;
  const TIEMPO_LIMITE_MS = 60000;

  // Campos que escribe el usuario (los readonly se recalculan solos)
  const camposEditables = () =>
    Array.from(form.elements).filter((el) => el.name && !el.readOnly && el.type !== "submit" && el.type !== "button");

  // --- Borrador ---
  const guardarBorrador = () => {
    const datos = {};
    camposEditables().forEach((el) => {
      if (el.value !== "") datos[el.name] = el.value;
    });
    try {
      if (Object.keys(datos).length) localStorage.setItem(CLAVE_BORRADOR, JSON.stringify(datos));
      else localStorage.removeItem(CLAVE_BORRADOR);
    } catch (e) {
      /* almacenamiento no disponible */
    }
  };

  const borrarBorrador = () => {
    try {
      localStorage.removeItem(CLAVE_BORRADOR);
    } catch (e) {}
  };

  const restaurarBorrador = (datos) => {
    Object.entries(datos).forEach(([nombre, valor]) => {
      const el = form.elements[nombre];
      if (!el || el.readOnly) return;
      el.value = valor;
      // Dispara la lógica de colores / promedios / "no cumplen"
      el.dispatchEvent(new Event("input", { bubbles: true }));
    });
  };

  let temporizador;
  form.addEventListener("input", () => {
    clearTimeout(temporizador);
    temporizador = setTimeout(guardarBorrador, 400);
  });

  let borrador = null;
  try {
    borrador = JSON.parse(localStorage.getItem(CLAVE_BORRADOR) || "null");
  } catch (e) {}

  // Si viene de un envío exitoso no se ofrece el borrador (ya se borró antes de recargar)
  if (borrador && Object.keys(borrador).length && typeof window.swalData === "undefined") {
    Swal.fire({
      title: "Hay datos sin enviar",
      text: `Se encontró un formulario con ${Object.keys(borrador).length} campos llenos que no se alcanzó a registrar. ¿Desea recuperarlo?`,
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Sí, recuperar",
      cancelButtonText: "No, empezar de cero",
      confirmButtonColor: "#3085d6",
      allowOutsideClick: false,
    }).then((r) => {
      if (r.isConfirmed) restaurarBorrador(borrador);
      else borrarBorrador();
    });
  }

  // --- Marcado de errores ---
  const limpiarErrores = () => {
    form.querySelectorAll(".is-invalid").forEach((el) => {
      el.classList.remove("is-invalid");
      el.removeAttribute("title");
    });
  };

  form.addEventListener("input", (e) => {
    if (e.target.classList.contains("is-invalid")) {
      e.target.classList.remove("is-invalid");
      e.target.removeAttribute("title");
    }
  });

  const marcarErrores = (errores) => {
    let primero = null;
    errores.forEach(({ campo, mensaje }) => {
      const el = campo && form.elements[campo];
      if (!el || !el.classList) return;
      el.classList.add("is-invalid");
      el.title = mensaje;
      primero = primero || el;
    });
    return primero;
  };

  const escapar = (t) => String(t).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" })[c]);

  const mostrarError = (mensaje, errores = []) => {
    const lista = errores.length
      ? `<ul style="text-align:left;max-height:250px;overflow:auto">${errores.map((e) => `<li>${escapar(e.mensaje)}</li>`).join("")}</ul>`
      : "";
    const primero = marcarErrores(errores);
    Swal.fire({
      title: "No se pudo registrar",
      html: `<p>${escapar(mensaje)}</p>${lista}<small>Los datos que escribió siguen en el formulario.</small>`,
      icon: "error",
      confirmButtonText: "Corregir",
      confirmButtonColor: "#3085d6",
    }).then(() => {
      if (primero) {
        primero.scrollIntoView({ behavior: "smooth", block: "center" });
        primero.focus({ preventScroll: true });
      }
    });
  };

  // --- Envío ---
  const textoBoton = btnEnviar.innerHTML;
  const bloquearBoton = (bloquear) => {
    btnEnviar.disabled = bloquear;
    btnEnviar.innerHTML = bloquear ? "<i class='bx bx-loader-alt bx-spin'></i> ENVIANDO..." : textoBoton;
  };

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (btnEnviar.disabled) return; // evita doble envío

    limpiarErrores();
    guardarBorrador();

    // Validación nativa del navegador (tipos number, etc.) sin perder nada
    const invalidos = camposEditables().filter((el) => !el.checkValidity());
    if (invalidos.length) {
      mostrarError(
        "Hay campos con valores no válidos.",
        invalidos.map((el) => ({ campo: el.name, mensaje: `${el.name}: ${el.validationMessage}` }))
      );
      return;
    }

    if (!navigator.onLine) {
      mostrarError("No hay conexión a internet. Revise la red y vuelva a presionar ENVIAR.");
      return;
    }

    const datos = new FormData(form);
    datos.append(btnEnviar.name, "1"); // el backend espera este campo

    const controlador = new AbortController();
    const limite = setTimeout(() => controlador.abort(), TIEMPO_LIMITE_MS);
    bloquearBoton(true);

    try {
      const resp = await fetch(form.action, {
        method: "POST",
        body: datos,
        headers: { "X-Requested-With": "XMLHttpRequest" },
        signal: controlador.signal,
      });

      const texto = await resp.text();
      let json;
      try {
        json = JSON.parse(texto);
      } catch (err) {
        const limpio = texto.replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim().slice(0, 400);
        mostrarError(`Respuesta inesperada del servidor (HTTP ${resp.status}). ${limpio}`);
        return;
      }

      if (!json.ok) {
        mostrarError(json.mensaje || "Error desconocido.", json.errores || []);
        return;
      }

      borrarBorrador();
      await Swal.fire({
        title: "Éxito",
        text: json.mensaje,
        icon: "success",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#3085d6",
      });
      window.location.reload(); // deja el formulario limpio para un nuevo registro
    } catch (err) {
      mostrarError(
        err.name === "AbortError"
          ? "El servidor tardó demasiado en responder. Revise su conexión y vuelva a enviar."
          : "No se pudo conectar con el servidor (internet o servidor caído). Vuelva a intentar en unos segundos."
      );
    } finally {
      clearTimeout(limite);
      bloquearBoton(false);
    }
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

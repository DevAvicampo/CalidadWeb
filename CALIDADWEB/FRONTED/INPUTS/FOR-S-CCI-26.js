//---inhabilitacion de campos para el formato for-s-cci-26------
document.addEventListener("DOMContentLoaded", function () {
  const selectPlanta = document.getElementById("CcontrolTempPlanta");
  const selectLugar = document.getElementById("controlLugar");

  const camposInhabilitar = [
    "productoControlCuartos",
    "ControlFechaVencimiento",
    "controlTempProducto",
    "loteControlTemperatura",
    "productoControlCuartos2",
    "ControlFechaVencimiento2",
    "controlTempProducto2",
    "loteControlTemperatura2",
    "productoExpControl",
  ];

  const valoresPrevios = {};

  function bloquearCampos() {
    camposInhabilitar.forEach((id) => {
      const campo = document.getElementById(id);
      if (!campo) return;

      // Guarda el valor anterior solo la primera vez que se bloquea
      if (!(id in valoresPrevios)) {
        valoresPrevios[id] = campo.value;
      }
      campo.value = "N/A";
      campo.disabled = true;

      campo.style.backgroundColor = "#d6d6d6";
      campo.style.color = "#666";
      campo.style.borderColor = "#aaa";
      campo.style.cursor = "not-allowed";
      campo.style.opacity = "1";
    });
  }

  function liberarCampos() {
    camposInhabilitar.forEach((id) => {
      const campo = document.getElementById(id);
      if (!campo) return;

      // Solo restaura si estaba bloqueado por esta lógica
      if (id in valoresPrevios) {
        campo.value = valoresPrevios[id] || "";
        delete valoresPrevios[id];
      }
      campo.disabled = false;

      campo.style.backgroundColor = "";
      campo.style.color = "";
      campo.style.borderColor = "";
      campo.style.cursor = "";
      campo.style.opacity = "";
    });
  }

  function evaluarBloqueo() {
    const esBeneficio = selectPlanta.value === "BENEFICIO Y PRODUCCION";
    const esContainer = selectLugar.value === "CONTAINER";

    // Solo se bloquea si es Beneficio y Producción + Container
    if (esBeneficio && esContainer) {
      bloquearCampos();
    } else {
      liberarCampos();
    }
  }

  // Se reevalúa al cambiar cualquiera de los dos selects
  selectPlanta.addEventListener("change", evaluarBloqueo);
  selectLugar.addEventListener("change", evaluarBloqueo);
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



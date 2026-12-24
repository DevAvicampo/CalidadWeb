// Colores según el valor seleccionado
const COLORES_SELECT = {
  Cumple: "lightgreen",
  "No Cumple": "lightcoral",
  Aceptacion: "lightgreen",
  Rechazo: "lightcoral",
};

// Pinta el select según su valor (si el valor no está en COLORES_SELECT, queda con el fondo normal)
function cambiarColor(selectElement) {
  selectElement.style.backgroundColor =
    COLORES_SELECT[selectElement.value] || "";
}

document.addEventListener("DOMContentLoaded", function () {
  // ---------- SWEET ALERT (mensaje después de enviar) ----------
  if (typeof window.swalData !== "undefined") {
    Swal.fire({
      title: window.swalData.title,
      text: window.swalData.text,
      icon: window.swalData.icon,
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#3085d6",
    });
  }

  // ---------- COLORES CUMPLE / NO CUMPLE ----------
  const form = document.getElementById("formControlMPC");
  if (!form) return;

  // Cualquier select del formulario cambia de color al seleccionar
  form.addEventListener("change", function (e) {
    if (e.target.tagName === "SELECT") {
      cambiarColor(e.target);
    }
  });

  // Al limpiar el formulario, quitar los colores
  form.addEventListener("reset", function () {
    setTimeout(() => form.querySelectorAll("select").forEach(cambiarColor), 0);
  });

  // Pintar los que ya tengan valor al cargar la página
  form.querySelectorAll("select").forEach(cambiarColor);
});

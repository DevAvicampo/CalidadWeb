// Porcentaje asignado a cada campo (suma 100%)
function actualizarPorcentajeAutomatico() {
    const totalMuestrasInput = document.getElementById("muestrasInspeccionCalidad");
    const porcentajeHidden = document.getElementById("porcentajeInspeccion"); // hidden
    const progresoInput = document.getElementById("progresoInspeccion"); // input type=number (disabled)

    if (!totalMuestrasInput || !porcentajeHidden || !progresoInput) return;

    const totalMuestras = parseFloat(totalMuestrasInput.value);
    if (isNaN(totalMuestras) || totalMuestras <= 0) {
        // Limpiar campos cuando no hay un total válido
        porcentajeHidden.value = "";
        progresoInput.value = "";
        return;
    }

    const camposFallas = [
        "dislocacionInspeccionCalidad",
        "residualInspeccionCalidad",
        "plumasInspeccionCalidad",
        "pigmentacionInspeccionCalidad",
        "cuticulaInspeccionCalidad",
        "hematomasInspeccionCalidad",
        "elementosInspeccionCalidad",
        "embalajeIncorrectocalidad",
        "trazabilidadInspeccionCalidad",
        "rupturasInspeccionCalidad",
        "lixiviadoInspeccionCalidad",
        "selladoInspeccionCalidad",
        "fueraInspeccionCalidad",
        "rotulacionCalidad"
    ];

    let totalFallas = 0;
    camposFallas.forEach(id => {
        const campo = document.getElementById(id);
        if (campo && campo.value !== "") {
            const v = parseFloat(campo.value);
            if (!isNaN(v)) totalFallas += v;
        }
    });

    // Cálculo porcentaje restante (0..100)
    let porcentajeRestante = 100 - ((totalFallas / totalMuestras) * 100);
    if (porcentajeRestante < 0) porcentajeRestante = 0;
    if (porcentajeRestante > 100) porcentajeRestante = 100;

    const porcentajeFinal = parseFloat(porcentajeRestante.toFixed(1)); // número

    // Asignar solo valores numéricos a inputs tipo number
    porcentajeHidden.value = porcentajeFinal;        // valor real (ej. 87.5) para enviar
    progresoInput.value = porcentajeFinal;          // muestra el número en el input
}

// Ejecutar cada vez que cambie cualquier campo
document.addEventListener("DOMContentLoaded", function() {
    const campos = [
        "dislocacionInspeccionCalidad",
        "residualInspeccionCalidad",
        "plumasInspeccionCalidad",
        "pigmentacionInspeccionCalidad",
        "cuticulaInspeccionCalidad",
        "hematomasInspeccionCalidad",
        "elementosInspeccionCalidad",
        "embalajeIncorrectocalidad",
        "trazabilidadInspeccionCalidad",
        "rupturasInspeccionCalidad",
        "lixiviadoInspeccionCalidad",
        "selladoInspeccionCalidad",
        "fueraInspeccionCalidad",
        "muestrasInspeccionCalidad",
        "rotulacionCalidad"
    ];

    campos.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener("input", actualizarPorcentajeAutomatico);
            input.addEventListener("change", actualizarPorcentajeAutomatico);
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

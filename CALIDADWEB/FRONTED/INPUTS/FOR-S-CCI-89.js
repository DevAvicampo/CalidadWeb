function calcular() {
  con = 0;
  try {
    var a0 = parseFloat(document.getElementById("controlCa").value) || 0,
      a1 = parseFloat(document.getElementById("controlCz").value) || 0,
      a2 = parseFloat(document.getElementById("controlCc").value) || 0,
      a3 = parseFloat(document.getElementById("controlCd").value) || 0,
      a4 = parseFloat(document.getElementById("controlCe").value) || 0,
      a5 = parseFloat(document.getElementById("controlCf").value) || 0,
      a6 = parseFloat(document.getElementById("controlCg").value) || 0,
      a7 = parseFloat(document.getElementById("controlCh").value) || 0,
      a8 = parseFloat(document.getElementById("controlCi").value) || 0,
      a9 = parseFloat(document.getElementById("controlCj").value) || 0,
      a10 = parseFloat(document.getElementById("controlCk").value) || 0,
      a11 = parseFloat(document.getElementById("controlCl").value) || 0,
      a12 = parseFloat(document.getElementById("controlCm").value) || 0,
      a13 = parseFloat(document.getElementById("controlCn").value) || 0,
      a14 = parseFloat(document.getElementById("controlCñ").value) || 0;
    document.getElementById("tempPromedio").value =
      (a0 + a1 + a2 + a3 + a4 + a5 + a6 + a7 + a8 + a9 + a10 + a11 + a12 + a13 + a14) / 15;

    if (a0 <= 4) {
      con++;
    }

    if (a1 <= 4) {
      con++;
    }

    if (a2 <= 4) {
      con++;
    }
    if (a3 <= 4) {
      con++;
    }
    if (a4 <= 4) {
      con++;
    }
    if (a5 <= 4) {
      con++;
    }
    if (a6 <= 4) {
      con++;
    }
    if (a7 <= 4) {
      con++;
    }
    if (a8 <= 4) {
      con++;
    }
    if (a9 <= 4) {
      con++;
    }
    if (a10 <= 4) {
      con++;
    }
    if (a11 <= 4) {
      con++;
    }
    if (a12 <= 4) {
      con++;
    }
    if (a13 <= 4) {
      con++;
    }
    if (a14 <= 4) {
      con++;
    }

    document.getElementById("porcenCumplimiento").value = parseInt(
      (con * 100) / 15, // habia 15 ahora hay 17
    );
    var e1 = document.getElementById("porcenCumplimiento").value;
    if (e1 < 100) {
      document.getElementById("porcenCumplimiento").style.backgroundColor = "red";
      document.getElementById("porcenCumplimiento").style.fontWeight = "800";
    } else {
      document.getElementById("porcenCumplimiento").style.fontWeight = "400";
      document.getElementById("porcenCumplimiento").style.backgroundColor = "#e8ecef";
    }
  } catch (error) {
    console.log(error);
  }
}

document.addEventListener("DOMContentLoaded", function () {
  function calcularPromedioTemperatura() {
    let suma = 0;
    let cantidadValidos = 0;

    for (let i = 1; i <= 17; i++) {
      const input = document.getElementById("chillConVC" + i);
      if (input && input.value !== "") {
        const valor = parseFloat(input.value);
        if (!isNaN(valor)) {
          suma += valor;
          cantidadValidos++;
        }
      }
    }

    const promedio = cantidadValidos > 0 ? suma / cantidadValidos : 0;
    const campoPromedio = document.getElementById("tempPromedio2");

    campoPromedio.value = promedio.toFixed(2);

    if (promedio > 4) {
      campoPromedio.style.backgroundColor = "red";
      campoPromedio.style.fontWeight = "bold";
    } else {
      campoPromedio.style.backgroundColor = "#49de09";
      campoPromedio.style.fontWeight = "bold";
    }
  }

  // Asignar evento a todos los inputs automáticamente
  for (let i = 1; i <= 17; i++) {
    const input = document.getElementById("chillConVC" + i);
    if (input) {
      input.addEventListener("input", calcularPromedioTemperatura);
    }
  }
});
 //Estructura de calculo de temperatura promedio para el modal/formulario control de proceso enfriamiento de canal.        
    function calcular() {

      let suma = 0;
      let cantidad = 0;

      const inputs = document.querySelectorAll('.controlInput');

      inputs.forEach(function(input) {
        const valor = parseFloat(input.value);

        if (!isNaN(valor)) {
          suma += valor;
          cantidad++;
        }
      });

      let promedio = (cantidad > 0) ? suma / cantidad : 0;

      document.getElementById('tempPromedio').value = promedio.toFixed(2);
    }

    //calculo de porcentaje para el modal/formulario control de proceso enfriamiento canal.

    function porcentCanal() {
      let total = 100; // Porcentaje inicial
      const inputs = document.querySelectorAll('.controlInput');

      inputs.forEach(input => {
        let valor = input.value.trim(); // Obtenemos el valor del input y lo limpiamos

        // Si el valor está vacío o no es un número, lo asignamos como 0
        if (valor === '' || isNaN(valor)) {
          valor = 0;
        } else {
          valor = parseFloat(valor); // Convertimos el valor a número
        }

        // Si el valor es mayor a 3.8, restamos 1% al total
        if (valor > 3.8) {
          total -= 1;
        }
      });

      // Actualizamos el valor del input de resultado con el valor calculado.
      const resultado = document.getElementById('porcenCumplimiento');
      if (resultado) {

        resultado.value = total.toFixed(1); // Asignamos el valor con 1 decimal
      } else {

      }
    }
    // Registrar el evento 'input' para cada uno de los inputs de clase 'controlInput'
    const inputs = document.querySelectorAll('.controlInput');
    inputs.forEach(input => {
      input.addEventListener('input', porcentCanal);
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
document.addEventListener('DOMContentLoaded', function() {
  const selectGeneral = document.getElementById('trazabilidadEnfriamiento');
  if (!selectGeneral) {
      console.error('No se encontró el elemento con id "trazabilidadEnfriamiento"');
      return;
  }
  function aplicarBloqueo() {
      const seleccion = selectGeneral.value;
      console.log('Valor seleccionado:', seleccion);
      const camposABloquear = ['chillConVC1', 'chillConVC2','chillConVC3','chillConVC4','chillConVC5','chillConVC6','chillConVC7','chillConVC8','chillConVC9','chillConVC10','chillConVC11','chillConVC12',
        'chillConVC13','chillConVC14','chillConVC15','chillConVC16','chillConVC17'
      ];

      camposABloquear.forEach(id => {
          const elemento = document.getElementById(id);
          if (elemento) {
              if (seleccion === 'NO') {
                  elemento.disabled = true;
                  elemento.value = ''; // opcional: limpia el campo
                  console.log(`Campo ${id} bloqueado`);
              } else {
                  elemento.disabled = false;
                  console.log(`Campo ${id} desbloqueado`);
              }
          } else {
              console.warn(`No se encontró el campo con id "${id}"`);
          }
      });
  }
  selectGeneral.addEventListener('change', aplicarBloqueo);
  aplicarBloqueo();
});
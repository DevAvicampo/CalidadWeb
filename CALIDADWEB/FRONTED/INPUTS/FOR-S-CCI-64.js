const firm = () => {

    // ===============================
    // VARIABLES PRINCIPALES
    // ===============================
    const canvas = document.getElementById("firmaPreOperativo");
    const clearBtn = document.getElementById("clearBtn");
    const ctx = canvas.getContext("2d");
    const form = document.getElementById("frmio");
    const inputBase64 = document.getElementById("base64");

    let drawing = false;
    let mousePos = { x: 0, y: 0 };
    let lastPos = mousePos;

    // ===============================
    // POLYFILL ANIMACIÓN
    // ===============================
    window.requestAnimFrame = (function () {
        return (
            window.requestAnimationFrame ||
            window.webkitRequestAnimationFrame ||
            window.mozRequestAnimationFrame ||
            function (callback) {
                window.setTimeout(callback, 1000 / 60);
            }
        );
    })();

    // ===============================
    // VALIDAR SI EL CANVAS ESTÁ VACÍO
    // ===============================
    function isCanvasEmpty(cnv) {
        const blank = document.createElement("canvas");
        blank.width = cnv.width;
        blank.height = cnv.height;
        return cnv.toDataURL() === blank.toDataURL();
    }

    // ===============================
    // EVENTOS MOUSE
    // ===============================
    canvas.addEventListener("mousedown", (e) => {
        drawing = true;
        lastPos = getMousePos(canvas, e);
    });

    canvas.addEventListener("mouseup", () => {
        drawing = false;
    });

    canvas.addEventListener("mousemove", (e) => {
        mousePos = getMousePos(canvas, e);
    });

    // ===============================
    // EVENTOS TOUCH (MÓVIL)
    // ===============================
    canvas.addEventListener("touchstart", (e) => {
        e.preventDefault();
        const touch = e.touches[0];
        const mouseEvent = new MouseEvent("mousedown", {
            clientX: touch.clientX,
            clientY: touch.clientY,
        });
        canvas.dispatchEvent(mouseEvent);
    });

    canvas.addEventListener("touchmove", (e) => {
        e.preventDefault();
        const touch = e.touches[0];
        const mouseEvent = new MouseEvent("mousemove", {
            clientX: touch.clientX,
            clientY: touch.clientY,
        });
        canvas.dispatchEvent(mouseEvent);
    });

    canvas.addEventListener("touchend", (e) => {
        e.preventDefault();
        canvas.dispatchEvent(new MouseEvent("mouseup"));
    });

    // ===============================
    // POSICIONES
    // ===============================
    function getMousePos(canvasDom, evt) {
        const rect = canvasDom.getBoundingClientRect();
        return {
            x: evt.clientX - rect.left,
            y: evt.clientY - rect.top,
        };
    }

    // ===============================
    // DIBUJAR
    // ===============================
    function renderCanvas() {
        if (drawing) {
            ctx.beginPath();
            ctx.moveTo(lastPos.x, lastPos.y);
            ctx.lineTo(mousePos.x, mousePos.y);
            ctx.lineWidth = 2;
            ctx.stroke();
            ctx.closePath();
            lastPos = mousePos;
        }
    }

    (function drawLoop() {
        requestAnimFrame(drawLoop);
        renderCanvas();
    })();

    // ===============================
    // LIMPIAR CANVAS
    // ===============================
    clearBtn.addEventListener("click", () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    // ===============================
    // VALIDAR Y GUARDAR FIRMA
    // ===============================
    if (form) {
        form.addEventListener("submit", (e) => {

            if (isCanvasEmpty(canvas)) {
                e.preventDefault();
                swal({
                    icon: "warning",
                    title: "FIRMA OBLIGATORIA",
                    text: "Debe firmar antes de guardar el formulario",
                });
                return;
            }

            const image = canvas.toDataURL("image/png");
            inputBase64.value = image;

            console.log("Firma enviada OK:", image.substring(0, 80));
        });
    }
};

// ===============================
// INICIAR AL CARGAR HTML
// ===============================
document.addEventListener("DOMContentLoaded", firm);

//-- funciones para el calculo de porcentajes en  for-s-cci-64 inspeccion preoperativo planta de sacrificio ----------//
const porcentEscaldado = () => {
  var count = $("#selectEsc :selected").length;
  var ttl = 22;

  $("#pcEscaldado").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentEscaldados = () => {
  var count = $("#selectEscaldados :selected").length;
  var ttl = 30;

  $("#pcEscaldados").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentEviscera = () => {
  var count = $("#selectEvisc :selected").length;
  var ttl = 46;

  $("#pcEviscera").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentVisceras = () => {
  var count = $("#selectViscera :selected").length;
  var ttl = 35;

  $("#pcVisceras").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentEnfriamiento = () => {
  var count = $("#selectEnfri :selected").length;
  var ttl = 40;

  $("#pcEnfriamiento").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentDeshuese = () => {
  var count = $("#selectDeshuese :selected").length;
  var ttl = 22;

  $("#pcDeshuese").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentDesprese = () => {
  var count = $("#selectDespre :selected").length;
  var ttl = 49;

  $("#pcDesprese").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentFileteo = () => {
  var count = $("#selectFileteo :selected").length;
  var ttl = 28;

  $("#pcFileteo").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentProceso = () => {
  var count = $("#selectPosProc :selected").length;
  var ttl = 33;

  $("#pcProceso").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentHielo = () => {
  var count = $("#selectHielo :selected").length;
  var ttl = 14;

  $("#pcHielo").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentAlimentacion = () => {
  var count = $("#selectAlimen :selected").length;
  var ttl = 9;
  
  $("#pcAlimenta").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentCanastilla = () => {
  var count = $("#selectCanast :selected").length;
  var ttl = 9;
  
  $("#pcCanastilla").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentLavanderia = () => {
  var count = $("#selectLavan :selected").length;
  var ttl = 8;
  
  $("#pcLavanderia").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const porcentCarnes = () => {
  var count = $("#selectCarnes :selected").length;
  var ttl = 10;

  $("#pcCarnes").val(parseFloat(((ttl - count) * 100) / ttl).toFixed(2));
};
const pCumpliPreOpe = () => {
  console.log("Función pCumpliPreOpe llamada");
  pcEscaldado = parseInt($("#pcEscaldado").val());
  pcEscaldados = parseInt($("#pcEscaldados").val());
  pcEviscera = parseInt($("#pcEviscera").val());
  pcVisceras = parseInt($("#pcVisceras").val());
  pcEnfriamiento = parseInt($("#pcEnfriamiento").val());
  pcDesprese = parseInt($("#pcDesprese").val());
  pcDeshuese = parseInt($("#pcDeshuese").val());
  pcFileteo = parseInt($("#pcFileteo").val());
  pcProceso = parseInt($("#pcProceso").val());
  pcHielo = parseInt($("#pcHielo").val());
  pcCarnes = parseInt($("#pcCarnes").val());
  pcAlimenta = parseInt($("#pcAlimenta").val());
  pcCanastilla = parseInt($("#pcCanastilla").val());
  pcLavanderia = parseInt($("#pcLavanderia").val());
  $("#pCumplimientoPreOpe").val(
    (
      (pcEscaldado +
        pcEscaldados +
        pcEviscera +
        pcVisceras +
        pcEnfriamiento +
        pcDesprese +
        pcDeshuese +
        pcFileteo +
        pcProceso +
        pcHielo +
        pcCarnes +
        pcAlimenta +
        pcCanastilla +
        pcLavanderia) /
      14
    ).toFixed(2),
  );
};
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
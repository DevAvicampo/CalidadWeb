/* -------------------------- IMAGEN FOR_S_CCI_95 ROTURA Y CONDICION--------------------------------------------------*/

document.addEventListener("DOMContentLoaded", () => {
    // 🎯 Capturamos los nuevos elementos
    const fileInput = document.getElementById("imagenLocativa");
    const previewDiv = document.getElementById("previewLocativa");
    const clearBtn = document.getElementById("clearBtncondicionLocativa");
    const base64Input = document.getElementById("base64condicionLocativa");
    // El botón de envío del formulario (controlEnviar) se mantiene si lo usas para lanzar la subida

    // 1. Manejar la selección y previsualización de la imagen
    fileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                // A) Mostrar previsualización
                previewDiv.innerHTML = `<img src="${e.target.result}" style="max-width: 100%; max-height: 100%; object-fit: contain;">`;

                // B) Guardar la Base64 completa en el input hidden para enviarla al backend
                base64Input.value = e.target.result;
            };

            // Leer el archivo como una URL de datos (Base64)
            reader.readAsDataURL(file);
        } else {
            // Si no hay archivo, limpiar
            previewDiv.innerHTML = `<span id="previewText" style="color:#6c757d;">Previsualización de Imagen</span>`;
            base64Input.value = "";
        }
    });

    // 2. Limpiar el campo de imagen
    clearBtn.addEventListener("click", () => {
        fileInput.value = ""; // Limpiar el input file
        previewDiv.innerHTML = `<span id="previewText" style="color:#6c757d;">Previsualización de Imagen</span>`;
        base64Input.value = ""; // Limpiar el hidden input
    });
});
/* imagen 2 */
document.addEventListener("DOMContentLoaded", () => {
    // 🎯 Capturamos los nuevos elementos
    const fileInput = document.getElementById("imagenLocativa1");
    const previewDiv = document.getElementById("previewLocativa1");
    const clearBtn = document.getElementById("clearBtncondicionLocativa1");
    const base64Input = document.getElementById("base64condicionLocativa1");
    // El botón de envío del formulario (controlEnviar) se mantiene si lo usas para lanzar la subida

    // 1. Manejar la selección y previsualización de la imagen
    fileInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                // A) Mostrar previsualización
                previewDiv.innerHTML = `<img src="${e.target.result}" style="max-width: 100%; max-height: 100%; object-fit: contain;">`;

                // B) Guardar la Base64 completa en el input hidden para enviarla al backend
                base64Input.value = e.target.result;
            };

            // Leer el archivo como una URL de datos (Base64)
            reader.readAsDataURL(file);
        } else {
            // Si no hay archivo, limpiar
            previewDiv.innerHTML = `<span id="previewText1" style="color:#6c757d;">Previsualización de Imagen 2</span>`;
            base64Input.value = "";
        }
    });

    // 2. Limpiar el campo de imagen
    clearBtn.addEventListener("click", () => {
        fileInput.value = ""; // Limpiar el input file
        previewDiv.innerHTML = `<span id="previewText1" style="color:#6c757d;">Previsualización de Imagen 2 </span>`;
        base64Input.value = ""; // Limpiar el hidden input
    });
});




/*----------------------------------------  TRAER ID -------------------------------------*/
/*---------------------------------------- -------------------------------------*/
/*---------------------------------------- -------------------------------------*/

function cargarRoturaCondicion(id) {
    if (!id || id.trim() === "") {
        swal("Atención", "Debes ingresar un ID válido", "warning");
        return;
    }

    // Definición de contenedores de imagen
    const contenedorImagen1 = $("#contenedorImagenLocativa");
    const contenedorImagen2 = $("#contenedorImagenLocativa1");

    $.ajax({
        url: "../../BACKEND/controltablas/FOR-S-CCI-95.php",
        type: "POST",
        dataType: "json",
        data: { opcion: 71, id: id },

        success: function (data) {

            if (data && data.id) {

                // Carga de campos
                $("#tipoReporte").val(data.tipo_reporte);
                $("#comentarioArea").val(data.descripcion_extra);
                $("#comentarioArea1").val(data.descripcion_extra1);
                $("#areasiono").val(data.area_siono);
                $("#areaLiberada").val(data.areaLiberada);


                // ====== CAMPOS COMPARTIDOS ======
                const divComentario = document.getElementById("descripcionno2");
                const inputComentario = document.getElementById("comentarioArea2");


                // ====== AREASIONO (BD) ======
                const isSiArea = data.area_siono === "Si";
                divComentario.style.display = isSiArea ? "block" : "none";

                if (!isSiArea) inputComentario.value = "";

                // Cuando el usuario cambia AREASIONO
                document.getElementById("areasiono").addEventListener("change", function () {
                    const isSi = this.value === "Si";
                    divComentario.style.display = isSi ? "block" : "none";

                    if (!isSi) inputComentario.value = "";
                });


                // ====== AREALIBERADA (BD) ======
                const isSiLiberada = data.areaLiberada === "Si";

                // Si alguno es SI → mostrar
                if (isSiLiberada || isSiArea) {
                    divComentario.style.display = "block";
                } else {
                    divComentario.style.display = "none";
                    inputComentario.value = "";
                }

                // Cuando el usuario cambia AREALIBERADA
                document.getElementById("areaLiberada").addEventListener("change", function () {
                    const isSi = this.value === "Si";

                    if (isSi) {
                        divComentario.style.display = "block";
                    } else {
                        // Solo ocultar si también es NO en areasiono
                        if (document.getElementById("areasiono").value !== "Si") {
                            divComentario.style.display = "none";
                            inputComentario.value = "";
                        }
                    }
                });


                // ============================================================

                // Lógica de visibilidad existente
                if (data.tipo_reporte === "Condicion locativa") {
                    $("#contenedorAreaLiberada").hide();
                    $("#descripcionno").hide();
                    $("#areasiono").val("No");
                    $("#descripcionno1").show();
                    $("#contenedorAreacorreccion").show();
                    $("#contenedorAreacorreccion").show();
                    $("#contenedorcomentarios").hide();

                }
                else if (data.tipo_reporte === "Rotura" || data.tipo_reporte === "Afectacion al Producto") {
                    $("#contenedorAreaLiberada").show();
                    $("#areaLiberada").val(data.areaLiberada);
                    $("#descripcionno").show();
                    $("#descripcionno1").hide();
                    $("#contenedorcomentarios").hide();
                    $("#contenedorAreacorreccion").hide();

                }
                else {
                    $("#contenedorAreaLiberada").hide();
                    $("#descripcionno").hide();
                    $("#descripcionno1").hide();
                    $("#contenedorAreacorreccion").hide();
                    $("#contenedorAreacorreccion").hide();

                }

                contenedorImagen1.hide();

                // 2. Mostrar la segunda imagen (SOLO ESTA DEBE APARECER)
                contenedorImagen2.show();

                // ---------------------------------------------

                // Imagen 1
                const imgData1 = data.imagenLocativaUrl;
                const previewId1 = "#previewLocativa";
                const fileInputId1 = "#imagenLocativa";
                const clearBtnId1 = "#clearBtncondicionLocativa";

                if (imgData1) {
                    const imgTag = `<img src="${imgData1}" style="max-width: 100%; max-height: 100%;">`;
                    $(previewId1).html(imgTag);
                } else {
                    $(previewId1).html(`<span id="previewText" style="color:#6c757d;">Previsualización de Imagen</span>`);
                }

                $(fileInputId1).prop("disabled", true);
                $(clearBtnId1).prop("disabled", true).addClass("disabled");

                // Imagen 2 editable 🔓
                const imgData2 = data.imagenLocativa1Url;
                const previewId2 = "#previewLocativa1";

                if (imgData2) {
                    const imgTag = `<img src="${imgData2}" style="max-width: 100%; max-height: 100%;">`;
                    $(previewId2).html(imgTag);
                } else {
                    $(previewId2).html(`<span id="previewText1" style="color:#6c757d;">Previsualización de Imagen 2</span>`);
                }

                // Bloqueo de campos (tu lógica)
                $("#plantaroturacondi, #detalleReporte, #decripcionrotura, #nombreProceso, #nombreCalidad, #areasChequeo1")
                    .prop("readonly", true)
                    .prop("required", false);

                $("#plantaroturacondi, #areasroturacondi, #detalleReporte, #nombreProceso, #nombreCalidad")
                    .prop("disabled", true);

                $("#preguntasRotura").find("input[type=checkbox]")
                    .prop("disabled", true);

                swal("Listo", "Datos cargados correctamente.", "success");
            } else {

                contenedorImagen1.hide();
                contenedorImagen2.show();

                $("#previewLocativa1").html(`<span id="previewText1" style="color:#6c757d;">Previsualización de Imagen 2</span>`);

                swal("Atención", "No se encontró un registro con ese ID", "warning");
            }
        },

        error: function (xhr) {
            console.error("Error AJAX:", xhr.responseText);
            swal("Error", "No se pudo cargar la información", "error");
        }
    });
}
/*---------------------------------------- FIN TRAER ID -------------------------------------*/
/*---------------------------------------- -------------------------------------*/
/*---------------------------------------- -------------------------------------*/




document.addEventListener("DOMContentLoaded", function () {
    const opcionesPorTipo = {
        "Rotura": [
            "Fragmentación de metal",
            "Fragmentación de elementos electrónicos-herramientas",
            "Fragmentación de cerámica -piedras(paredes o pisos)",
            "Fragmentación de plástico duro y quebradizo-teflón",
            "Fragmentación de vidrio",
            "Presencia de elementos que no afecta la inocuidad"
        ],
        "Afectacion al Producto": [
            "Fragmentación de metal",
            "Fragmentación de elementos electrónicos-herramientas",
            "Fragmentación de cerámica -piedras(paredes o pisos)",
            "Fragmentación de plástico duro y quebradizo-teflón",
            "Fragmentación de vidrio",
            "Presencia de elementos que no afecta la inocuidad"
        ],
        "Condicion locativa": [
            "VIDRIO",
            "CERÁMICA - PIEDRAS",
            "PLÁSTICO DURO Y QUEBRADIZO - TEFLÓN",
            "METAL",
            "ELEMENTOS ELECTRÓNICOS - HERRAMIENTAS",
            "MADERA",
            "PLAGA",
            "PARÁSITOS",
            "CABELLO",
            "POLIPROPILENO - PAPEL",
            "ESPONJILLA",
            "FIBRAS",
            "CERDAS DE CEPILLOS",
            "PRECITOS",
            "INGREDIENTES NO HOMOGENIZADOS",
            "PLÁSTICO BLANDO - POLIETILENO",
            "ETIQUETAS",
            "PLUMAS",
            "PELOS",
            "HUESO",
            "VÍSCERA NO COMESTIBLE",
            "CARTÍLAGO",
            "UÑAS",
            "PICOS",
            "CUTÍCULA"
        ]
    };

    const tipoSelect = document.getElementById("tipoReporte");
    const detalleSelect = document.getElementById("detalleReporte");
    const contenedorPreguntas = document.getElementById("preguntasRotura");
    const areaLiberada = document.getElementById("areaLiberada");
    const contenedorAreaLiberada = document.getElementById("contenedorAreaLiberada");

    tipoSelect.addEventListener("change", function () {
        const tipoSeleccionado = tipoSelect.value;

        // Limpiar selects y preguntas
        detalleSelect.innerHTML = '<option value="" selected hidden>Selecciona</option>';
        contenedorPreguntas.innerHTML = "";

        const lista = opcionesPorTipo[tipoSeleccionado];
        if (Array.isArray(lista)) {
            lista.forEach((opcion) => {
                const opt = document.createElement("option");
                opt.value = opcion;
                opt.textContent = opcion;
                detalleSelect.appendChild(opt);
            });
        }

        // 👇 Mostrar u ocultar el bloque completo (label + select)
        if (tipoSeleccionado === "Condicion locativa") {
            contenedorAreaLiberada.style.display = "none";
        } else {
            contenedorAreaLiberada.style.display = "";
        }

        // 👇 Preguntas dinámicas
        if (tipoSeleccionado === "Rotura" || tipoSeleccionado === "Afectacion al Producto") {
            const preguntas = [
                "1.¿El evento se presento en las areas de proceso con producto expuesto?",
                "2.¿Se evidencia amenaza a la inocuidad del producto terminado?",
                "3.¿Se despejo e identifico el lugar exacto donde ocurrio la rotura de material quebradizo?",
                "4.¿Se realizo limpieza en seco de manera cuidadosa de la zona involucrada?",
                "5.¿Se verifico el calzado del personal presente en el area?",
                "6.¿Se dispusieron de manera adecuada los residuos generados durante el evento?",
                "7.¿El area se encuentra limpia y libre de peligros que afecten la inocuidad del producto terminado?",
                "8.¿Se genero retencion de producto semielaborado o terminado y se gestiono segun el procedimiento de Producto No Conforme?",
                "9.¿No se uso mangueras de agua ni se sopleteo con aire a presion el area comprometida?"
            ];

            preguntas.forEach((texto) => {
                const div = document.createElement("div");
                div.innerHTML = `
          <label style="display:block; margin:3px 0;">
            <input type="checkbox" name="preguntasRotura[]" value="${texto}">
            ${texto}
          </label>`;
                contenedorPreguntas.appendChild(div);
            });
        } else if (tipoSeleccionado === "Condicion locativa") {
            const inputHidden = document.createElement("input");
            inputHidden.type = "hidden";
            inputHidden.name = "preguntasRotura[]";
            inputHidden.value = "No aplica";
            contenedorPreguntas.appendChild(inputHidden);
        }
    });
});



/* FUNION PARA TARER CEDULA Y NOMBRE DEL FORMATO ROTURA Y CONDICION */
$(document).ready(function () {

    // 🔍 Función para buscar empleado por cédula
    function buscarEmpleado(inputId) {
        let cedula = $(inputId).val().trim();

        if (cedula !== '') {
            $.ajax({
                url: '../../BACKEND/models/buscar_empleado.php', // ✅ revisa si necesitas ../models/
                type: 'POST',
                data: { cedula: cedula },
                dataType: 'json',
                success: function (response) {
                    if (response.error) {
                        $(inputId).val('NO ENCONTRADO');
                    } else if (response.mostrar) {
                        // ✅ muestra la respuesta en el mismo input
                        $(inputId).val(response.mostrar);
                    } else {
                        $(inputId).val('SIN DATOS');
                    }
                },
                error: function () {
                    $(inputId).val('ERROR SERVIDOR');
                }
            });
        }
    }

    // 👂 Detectar cuando el input pierde el foco (blur)
    $('#nombreProceso').on('blur', function () {
        buscarEmpleado('#nombreProceso');
    });

    $('#nombreCalidad').on('blur', function () {
        buscarEmpleado('#nombreCalidad');
    });

});

/* AREA LIBERADA ROTURA */
document.addEventListener("DOMContentLoaded", function () {
    const areaLiberada = document.getElementById("areaLiberada");

    const divExclusivoNo = document.getElementById("descripcionno");
    const inputExclusivoNo = document.getElementById("comentarioArea");

    const divIdsComunes = [
        "descripcionno3", "descripcionno4", "descripcionno5",
        "descripcionno6", "descripcionno7", "descripcionno8", "descripcionno9", "small"
    ];

    const inputIdsComunes = [
        "comentarioArea3", "comentarioArea4", "comentarioArea5",
        "comentarioArea6", "comentarioArea7", "comentarioArea8", "comentarioArea10"
    ];

    const comentarioDivsComunes = divIdsComunes.map(id => document.getElementById(id));
    const comentarioInputsComunes = inputIdsComunes.map(id => document.getElementById(id));


    areaLiberada.addEventListener("change", function () {
        const value = this.value;
        const isNo = value === "No";
        const isSi = value === "Si";

        if (divExclusivoNo) {
            divExclusivoNo.style.display = isNo ? "block" : "none";
        }
        if (!isNo && inputExclusivoNo) {
            inputExclusivoNo.value = "";
        }
        const shouldShowComunes = isNo || isSi; // Se muestran si es "No" O "Si"

        comentarioDivsComunes.forEach(div => {
            if (div) {
                div.style.display = shouldShowComunes ? "block" : "none";
            }
        });

        if (!shouldShowComunes) {
            comentarioInputsComunes.forEach(input => {
                if (input) {
                    input.value = "";
                }
            });
        }
    });
});





/* funcion si o no condicion locativa  */
document.addEventListener("DOMContentLoaded", function () {

    const controlPrincipal = document.getElementById("areasiono");

    const divExclusivoNo = document.getElementById("descripcionno1");
    const inputExclusivoNo = document.getElementById("comentarioArea1");


    const divIdsComunes = [
        "descripcionno3", "descripcionno4", "descripcionno5",
        "descripcionno6", "descripcionno7", "descripcionno8", "descripcionno9", "small"
    ];

    const inputIdsComunes = [
        "comentarioArea3", "comentarioArea4", "comentarioArea5",
        "comentarioArea6", "comentarioArea7", "comentarioArea8", "comentarioArea10"
    ];

    const divsComunes = divIdsComunes.map(id => document.getElementById(id));
    const inputsComunes = inputIdsComunes.map(id => document.getElementById(id));


    controlPrincipal.addEventListener("change", function () {
        const value = this.value;
        const isNo = value.trim() === "No";
        const isSi = value.trim() === "Si";
        if (divExclusivoNo) {
            divExclusivoNo.style.display = isNo ? "block" : "none";
        }
        if (!isNo && inputExclusivoNo) {
            inputExclusivoNo.value = "";
        }

        const shouldShowComunes = isNo || isSi;

        divsComunes.forEach(div => {
            if (div) {
                div.style.display = shouldShowComunes ? "block" : "none";
            }
        });
        if (!shouldShowComunes) {
            inputsComunes.forEach(input => {
                if (input) {
                    input.value = "";
                }
            });
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const tipoReporte = document.getElementById("tipoReporte");
    const areaLiberada = document.getElementById("contenedorAreaLiberada");
    const areaCorreccion = document.getElementById("contenedorAreacorreccion");

    tipoReporte.addEventListener("change", function () {
        // 👉 CORRECCIÓN CLAVE: Definir la variable tipoSeleccionado
        const tipoSeleccionado = this.value;
        // 1. Lógica para Rotura y Afectación al Producto
        if (tipoSeleccionado === "Rotura" || tipoSeleccionado === "Afectacion al Producto") {
            // Muestra los campos de Rotura
            areaLiberada.style.display = "block";

            // Oculta los campos de Condición Locativa
            areaCorreccion.style.display = "none";
        }
        // 2. Lógica para Condición Locativa
        else if (tipoSeleccionado === "Condicion locativa") {

            // Oculta los campos de Rotura
            areaLiberada.style.display = "none";
            areaCorreccion.style.display = "block";
        }

        else {
            areaLiberada.style.display = "none";
            areaCorreccion.style.display = "none";
        }
    });
});
/* ROTURA Y CONDICION --------------------------------------------------------------------------------------------------*/
document.addEventListener("DOMContentLoaded", function () {
    const areasPorPlantaroturacondicion = {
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
        ],
    };

    const plantaSelect = document.getElementById("plantaroturacondi");
    const areasSelect = document.getElementById("areasroturacondi");

    plantaSelect.addEventListener("change", function () {
        const plantaSeleccionada = this.value;

        areasSelect.innerHTML = '<option value="" selected hidden>Selecciona Área</option>';

        if (areasPorPlantaroturacondicion[plantaSeleccionada]) {
            areasPorPlantaroturacondicion[plantaSeleccionada].forEach((area) => {
                const option = document.createElement("option");
                option.value = area;
                option.textContent = area;
                areasSelect.appendChild(option);
            });
        }
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const areaLiberada = document.getElementById("areaLiberada");
    const areasiono = document.getElementById("areasiono");


    const contenedorImg1 = document.getElementById("contenedorImagenLocativa");   // IMAGEN ANTES
    const contenedorImg2 = document.getElementById("contenedorImagenLocativa1"); // IMAGEN DESPUÉS


    const fileInput1 = document.getElementById("imagenLocativa");
    const previewDiv1 = document.getElementById("previewLocativa");
    const base64Input1 = document.getElementById("base64condicionLocativa");


    const fileInput2 = document.getElementById("imagenLocativa1");
    const previewDiv2 = document.getElementById("previewLocativa1");
    const base64Input2 = document.getElementById("base64condicionLocativa1");


    window.cargandoDesdeBD = false;

    // ===============================
    // FUNCIÓN QUE CONTROLA VISIBILIDAD
    // ===============================
    function actualizarImagenes(value) {

        if (cargandoDesdeBD) return; // ⛔ Proteger si viene de AJAX

        const isNo = value === "No";
        const isSi = value === "Si";


        contenedorImg1.style.display = (isSi || isNo) ? "block" : "none";

        if (!(isSi || isNo)) {
            fileInput1.value = "";
            previewDiv1.innerHTML = `<span style="color:#6c757d;">Previsualización de Imagen</span>`;
            base64Input1.value = "";
        }

        contenedorImg2.style.display = isSi ? "block" : "none";

        if (!isSi) {
            fileInput2.value = "";
            previewDiv2.innerHTML = `<span style="color:#6c757d;">Previsualización de Imagen 2</span>`;
            base64Input2.value = "";
        }
    }


    if (areaLiberada) {
        areaLiberada.addEventListener("change", function () {
            actualizarImagenes(this.value.trim());
        });
    }

    if (areasiono) {
        areasiono.addEventListener("change", function () {
            actualizarImagenes(this.value.trim());
        });
    }

});

// ============================================================
//  SISTEMA DE PERMISOS PROFESIONAL (COLUMNAS + AUTO-AJUSTE)
// ============================================================
(function() {
    'use strict';

    const CONFIG = {
        nombreColumnaAcciones: 'Acciones',
        selectoresBotones: [
            '.btnEditar', '.btnBorrar', '.btnEliminar', 'button[onclick*="editar"]',
            'button[onclick*="eliminar"]', 'a[onclick*="editar"]', 'i.fa-edit', 'i.fa-trash'
        ]
    };

    function verificarAdmin() {
        return typeof esUsuarioAdmin !== 'undefined' && esUsuarioAdmin === true;
    }

    /**
     * Oculta la columna y reajusta el diseño de la tabla
     */
    function ajustarTablaPermisos() {
        if (verificarAdmin()) return;

        let huboCambios = false;
        const tablas = document.querySelectorAll('table');
        
        tablas.forEach(tabla => {
            const encabezados = tabla.querySelectorAll('th');
            let indiceAcciones = -1;

            // 1. Ocultar TH
            encabezados.forEach((th, index) => {
                if (th.textContent.trim().includes(CONFIG.nombreColumnaAcciones) && th.style.display !== 'none') {
                    indiceAcciones = index;
                    th.style.setProperty('display', 'none', 'important');
                    huboCambios = true;
                }
            });

            // 2. Ocultar TD
            if (indiceAcciones !== -1) {
                const filas = tabla.querySelectorAll('tr');
                filas.forEach(fila => {
                    const celda = fila.children[indiceAcciones];
                    if (celda && celda.style.display !== 'none') {
                        celda.style.setProperty('display', 'none', 'important');
                        huboCambios = true;
                    }
                });
            }
        });

        // 3. Ocultar Botones sueltos
        CONFIG.selectoresBotones.forEach(sel => {
            document.querySelectorAll(sel).forEach(el => {
                if (el.style.display !== 'none') {
                    el.style.setProperty('display', 'none', 'important');
                    huboCambios = true;
                }
            });
        });

        //  EL TRUCO MÁGICO: Si hubo cambios, forzamos a la tabla a recalcularse
        if (huboCambios) {
            recalcularTablas();
        }
    }

    /**
     * Fuerza a los navegadores y a DataTables a reorganizar el ancho
     */
    function recalcularTablas() {
        // Si usas DataTables, esto ajusta las columnas automáticamente
        if (window.jQuery && $.fn.DataTable) {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().draw(false);
        }
        
        // Disparamos un evento de resize global para que el CSS responsive reaccione
        window.dispatchEvent(new Event('resize'));
    }

    // --- INICIALIZACIÓN ---
    function inicializar() {
        ajustarTablaPermisos();

        // Observador para cambios (cuando cambias de página o filtras)
        const observer = new MutationObserver(() => {
            ajustarTablaPermisos();
        });

        observer.observe(document.body, { childList: true, subtree: true });

        // Evento específico para DataTables cuando se redibuja
        if (window.jQuery && $.fn.DataTable) {
            $(document).on('draw.dt', function() {
                ajustarTablaPermisos();
            });
        }
    }

    if (document.readyState === 'complete') inicializar();
    else window.addEventListener('load', inicializar);

})();
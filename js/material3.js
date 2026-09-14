/**
 * Kindo · Material 3 progressive enhancement.
 * Estados, validación y semántica accesible sin acoplarse al backend.
 */
document.addEventListener('DOMContentLoaded', function () {
    configurarElevacionAppBar();
    mejorarCamposMaterial();
    mejorarAccesibilidadFiltros();
    mejorarTablas();
    anunciarMensajesServidor();
    configurarEstadosDeEnvio();
});

/** Eleva la AppBar solo cuando la página se ha desplazado. */
function configurarElevacionAppBar() {
    const appBar = document.querySelector('.navbar');

    if (!appBar) {
        return;
    }

    function actualizar() {
        appBar.classList.toggle('is-scrolled', window.scrollY > 4);
    }

    actualizar();
    window.addEventListener('scroll', actualizar, { passive: true });
}

/**
 * Convierte formularios existentes a campos outlined con etiqueta flotante.
 * Se excluyen filtros, búsquedas, checkboxes y formularios de acciones rápidas.
 */
function mejorarCamposMaterial() {
    document.querySelectorAll('.form-field, .login-group').forEach(function (contenedor) {
        const control = contenedor.querySelector(':scope > input, :scope > select, :scope > textarea');

        if (!control || control.type === 'hidden') {
            return;
        }

        contenedor.classList.add('md-field');
        asociarEtiqueta(contenedor, control);
        prepararCampo(contenedor, control);
    });

    document.querySelectorAll('.form-public > label, .provider-register-fields > label').forEach(function (etiqueta) {
        const control = etiqueta.querySelector(':scope > input, :scope > select, :scope > textarea');

        if (!control || ['checkbox', 'radio', 'hidden'].includes(control.type)) {
            return;
        }

        const nodosTexto = Array.from(etiqueta.childNodes).filter(function (nodo) {
            return nodo.nodeType === Node.TEXT_NODE && nodo.textContent.trim() !== '';
        });
        const texto = nodosTexto.map(function (nodo) {
            return nodo.textContent.trim();
        }).join(' ');

        nodosTexto.forEach(function (nodo) {
            nodo.remove();
        });

        const flotante = document.createElement('span');
        flotante.className = 'md-floating-label';
        flotante.textContent = texto;
        etiqueta.insertBefore(flotante, control);
        etiqueta.classList.add('md-field-wrap');

        asociarEtiqueta(etiqueta, control);
        flotante.id = control.id + '-label';
        control.setAttribute('aria-labelledby', flotante.id);
        prepararCampo(etiqueta, control);
    });

    document.querySelectorAll('.comment-form-public').forEach(function (formulario) {
        const etiqueta = formulario.querySelector(':scope > label[for]');

        if (!etiqueta) {
            return;
        }

        const id = etiqueta.getAttribute('for');
        const control = formulario.querySelector('#' + CSS.escape(id));

        if (!control || control.parentElement !== formulario) {
            return;
        }

        const grupo = document.createElement('div');
        grupo.className = 'md-field md-field-full';
        formulario.insertBefore(grupo, etiqueta);
        grupo.appendChild(etiqueta);
        grupo.appendChild(control);
        prepararCampo(grupo, control);
    });
}

function asociarEtiqueta(contenedor, control) {
    if (!control.id) {
        control.id = 'campo-' + Math.random().toString(36).slice(2, 10);
    }

    const etiqueta = contenedor.matches('label')
        ? contenedor
        : contenedor.querySelector(':scope > label');

    if (etiqueta && etiqueta !== contenedor) {
        etiqueta.setAttribute('for', control.id);
    }
}

function obtenerMensajeValidacion(control) {
    const validez = control.validity;

    if (!validez) {
        return 'Revisa este campo.';
    }
    if (validez.valueMissing) {
        return 'Este campo es obligatorio.';
    }
    if (validez.typeMismatch) {
        return control.type === 'email'
            ? 'Escribe un correo electrónico válido.'
            : 'Escribe un valor válido.';
    }
    if (validez.tooShort) {
        return 'Usa al menos ' + control.minLength + ' caracteres.';
    }
    if (validez.tooLong) {
        return 'Usa como máximo ' + control.maxLength + ' caracteres.';
    }
    if (validez.rangeUnderflow) {
        return 'El valor mínimo permitido es ' + control.min + '.';
    }
    if (validez.rangeOverflow) {
        return 'El valor máximo permitido es ' + control.max + '.';
    }
    if (validez.patternMismatch) {
        return control.dataset.validationMessage || 'Usa el formato solicitado.';
    }

    return control.validationMessage || 'Revisa este campo.';
}

function obtenerError(contenedor, control) {
    let error = contenedor.querySelector(':scope > .md-error-text');

    if (!error) {
        error = document.createElement('small');
        error.className = 'md-error-text';
        error.id = control.id + '-error';
        error.hidden = true;
        error.setAttribute('aria-live', 'polite');
        contenedor.appendChild(error);
    }

    const descripciones = new Set(
        (control.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean)
    );
    descripciones.add(error.id);
    control.setAttribute('aria-describedby', Array.from(descripciones).join(' '));

    return error;
}

/** Mantiene la etiqueta flotante y expone los errores a tecnologías de asistencia. */
function prepararCampo(contenedor, control) {
    const error = obtenerError(contenedor, control);

    function actualizarEstadoVisual() {
        const tieneValor = control.tagName === 'SELECT'
            || String(control.value || '').trim() !== '';
        contenedor.classList.toggle('is-filled', tieneValor);
    }

    function validar(mostrarError) {
        const invalido = Boolean(control.validity && !control.validity.valid);
        const visible = mostrarError && invalido;

        contenedor.classList.toggle('is-error', visible);
        control.setAttribute('aria-invalid', visible ? 'true' : 'false');
        error.hidden = !visible;
        error.textContent = visible ? obtenerMensajeValidacion(control) : '';
        return !invalido;
    }

    control.addEventListener('input', function () {
        control.dataset.userInteracted = 'true';
        actualizarEstadoVisual();

        if (!error.hidden) {
            validar(true);
        }
    });

    control.addEventListener('change', function () {
        control.dataset.userInteracted = 'true';
        actualizarEstadoVisual();
        validar(true);
    });

    control.addEventListener('blur', function () {
        const tieneContenido = String(control.value || '').trim() !== '';
        validar(control.dataset.userInteracted === 'true' || tieneContenido);
    });

    control.addEventListener('invalid', function () {
        control.dataset.userInteracted = 'true';
        validar(true);
    });

    actualizarEstadoVisual();
    validar(false);
}

/** Informa el número de resultados de los filtros a lectores de pantalla. */
function mejorarAccesibilidadFiltros() {
    document.querySelectorAll('[data-live-filter-count]').forEach(function (contador) {
        contador.setAttribute('role', 'status');
        contador.setAttribute('aria-live', 'polite');
        contador.setAttribute('aria-atomic', 'true');
    });

    document.querySelectorAll('[data-live-filter]').forEach(function (input) {
        if (!input.hasAttribute('aria-label')) {
            input.setAttribute('aria-label', input.getAttribute('placeholder') || 'Filtrar registros');
        }
    });
}

/** Completa la semántica y el acceso por teclado de tablas responsivas. */
function mejorarTablas() {
    document.querySelectorAll('table.admin-table').forEach(function (tabla) {
        if (!tabla.querySelector(':scope > caption')) {
            const contexto = tabla.closest('.content-card, .admin-content-card, section, main');
            const titulo = contexto ? contexto.querySelector('h1, h2, h3') : null;
            const caption = document.createElement('caption');

            caption.className = 'visually-hidden';
            caption.textContent = titulo ? titulo.textContent.trim() : 'Listado de registros';
            tabla.prepend(caption);
        }

        tabla.querySelectorAll('thead th').forEach(function (encabezado) {
            if (!encabezado.hasAttribute('scope')) {
                encabezado.setAttribute('scope', 'col');
            }
        });
    });

    function actualizarContenedores() {
        document.querySelectorAll('.admin-table-wrap').forEach(function (contenedor) {
            const tieneDesborde = contenedor.scrollWidth > contenedor.clientWidth + 1;
            contenedor.dataset.scrollable = tieneDesborde ? 'true' : 'false';

            if (tieneDesborde) {
                if (!contenedor.hasAttribute('tabindex')) {
                    contenedor.tabIndex = 0;
                    contenedor.dataset.mdTabindex = 'true';
                }
                if (!contenedor.hasAttribute('aria-label')) {
                    contenedor.setAttribute('aria-label', 'Tabla con desplazamiento horizontal');
                }
            } else if (contenedor.dataset.mdTabindex === 'true') {
                contenedor.removeAttribute('tabindex');
                delete contenedor.dataset.mdTabindex;
            }
        });
    }

    actualizarContenedores();

    if ('ResizeObserver' in window) {
        const observador = new ResizeObserver(actualizarContenedores);
        document.querySelectorAll('.admin-table-wrap').forEach(function (contenedor) {
            observador.observe(contenedor);
        });
    } else {
        window.addEventListener('resize', actualizarContenedores);
    }
}

/** Coloca el foco en el aviso generado por el servidor, sin repetir el anuncio. */
function anunciarMensajesServidor() {
    const mensajes = document.querySelectorAll(
        '[data-focus-on-load], .admin-crud-alert, .login-error, .form-notice, .form-success'
    );
    const mensaje = mensajes[0];

    if (!mensaje) {
        return;
    }

    mensajes.forEach(function (elemento) {
        if (!elemento.hasAttribute('role')) {
            const esError = elemento.matches('.login-error, .form-notice');
            elemento.setAttribute('role', esError ? 'alert' : 'status');
        }
    });

    mensaje.setAttribute('tabindex', '-1');
    window.requestAnimationFrame(function () {
        mensaje.focus({ preventScroll: false });
    });
}

/** Muestra un indicador de progreso y evita envíos repetidos. */
function configurarEstadosDeEnvio() {
    document.querySelectorAll('form[data-submit-loading], form[method="post" i]').forEach(function (formulario) {
        formulario.addEventListener('submit', function () {
            if (!formulario.checkValidity()) {
                return;
            }

            const boton = formulario.querySelector('button[type="submit"], input[type="submit"]');
            formulario.setAttribute('aria-busy', 'true');

            if (boton) {
                boton.setAttribute('aria-busy', 'true');
                boton.setAttribute(
                    'aria-label',
                    boton.dataset.loadingLabel || 'Procesando'
                );
            }
        });
    });
}

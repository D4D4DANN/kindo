document.addEventListener('DOMContentLoaded', function () {
    configurarMenuPublico();
    configurarMenuAdministrativo();
    marcarSeccionActiva();
    inicializarFiltrosAutomaticos();
    configurarRegistroPrestador();
    configurarPanelesDesplegables();
    configurarPreferenciasPerfil();
});

function configurarPanelesDesplegables(){
    document.querySelectorAll('[data-toggle-panel]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const panel = document.getElementById(boton.dataset.togglePanel);
            if (!panel) return;
            panel.hidden = !panel.hidden;
            if (!panel.hidden) {
                const campo = panel.querySelector('input, select, textarea');
                if (campo) campo.focus();
            }
        });
    });
}


/** Menú responsive de las vistas públicas. */
function configurarMenuPublico(){
    const boton = document.querySelector('.nav-toggle');
    const enlaces = document.querySelector('.nav-links');
    const fondo = document.querySelector('[data-nav-backdrop]');

    if (!boton || !enlaces) {
        return;
    }

    function cambiarEstado(abierto, devolverFoco) {
        enlaces.classList.toggle('nav-open', abierto);
        boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        boton.setAttribute(
            'aria-label',
            abierto ? 'Cerrar menú de navegación' : 'Abrir menú de navegación'
        );
        document.body.classList.toggle('nav-menu-open', abierto);

        if (fondo) {
            fondo.hidden = !abierto;
        }

        if (!abierto && devolverFoco) {
            boton.focus();
        }
    }

    boton.addEventListener('click', function () {
        cambiarEstado(boton.getAttribute('aria-expanded') !== 'true', false);
    });

    enlaces.querySelectorAll('a').forEach(function (enlace) {
        enlace.addEventListener('click', function () {
            cambiarEstado(false, false);
        });
    });

    if (fondo) {
        fondo.addEventListener('click', function () {
            cambiarEstado(false, true);
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && boton.getAttribute('aria-expanded') === 'true') {
            cambiarEstado(false, true);
        }
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(width >= 840px)').matches) {
            cambiarEstado(false, false);
        }
    });
}


/** Menú lateral del panel en pantallas pequeñas. */
function configurarMenuAdministrativo(){
    const boton = document.getElementById('adminMenuToggle');
    const menu = document.getElementById('adminSidebar');
    const fondo = document.getElementById('adminSidebarBackdrop');

    if (!boton || !menu || !fondo) {
        return;
    }

    function actualizarAccesibilidad(abierto){
        const esCompacto = window.matchMedia('(width < 840px)').matches;

        menu.inert = esCompacto && !abierto;

        if (esCompacto) {
            menu.setAttribute('aria-hidden', abierto ? 'false' : 'true');
        } else {
            menu.removeAttribute('aria-hidden');
        }
    }

    function cambiarEstado(abierto, devolverFoco){
        menu.classList.toggle('admin-sidebar-open', abierto);
        fondo.classList.toggle('active', abierto);
        boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        boton.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
        document.body.classList.toggle('admin-menu-open', abierto);
        actualizarAccesibilidad(abierto);

        if (!abierto && devolverFoco) {
            boton.focus();
        }
    }

    function cerrarMenu(devolverFoco){
        cambiarEstado(false, devolverFoco);
    }

    boton.addEventListener('click', function () {
        cambiarEstado(boton.getAttribute('aria-expanded') !== 'true', false);
    });

    fondo.addEventListener('click', function () {
        cerrarMenu(true);
    });

    menu.querySelectorAll('a').forEach(function (enlace) {
        enlace.addEventListener('click', function () {
            if (window.matchMedia('(width < 840px)').matches) {
                cerrarMenu(false);
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && boton.getAttribute('aria-expanded') === 'true') {
            cerrarMenu(true);
        }
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(width >= 840px)').matches) {
            cerrarMenu(false);
        } else {
            actualizarAccesibilidad(
                boton.getAttribute('aria-expanded') === 'true'
            );
        }
    });

    actualizarAccesibilidad(false);
}


/** Marca la sección actual del menú y actualiza el título del panel. */
function marcarSeccionActiva(){
    const parametros = new URLSearchParams(window.location.search);
    let vista = parametros.get('cargar') || '';

    if (vista === '') {
        const archivo = window.location.pathname.split('/').pop();

        if (archivo === 'index2.php') {
            vista = 'inicioprestador';
        } else if (archivo === 'index3.php') {
            vista = 'misservicios';
        } else if (archivo === 'index4.php') {
            vista = 'iniciocliente';
        }
    }

    const titulos = {
        inicioprestador: 'Administrar Prestadores',
        crearprestador: 'Administrar Prestadores',
        editarprestador: 'Administrar Prestadores',
        eliminarprestador: 'Administrar Prestadores',

        inicioservicio: 'Administrar Servicios',
        crearservicio: 'Administrar Servicios',
        editarservicio: 'Administrar Servicios',
        eliminarservicio: 'Administrar Servicios',

        iniciocategoria: 'Administrar Categorías',
        crearcategoria: 'Administrar Categorías',
        editarcategoria: 'Administrar Categorías',
        eliminarcategoria: 'Administrar Categorías',

        iniciousuario: 'Administrar Usuarios',
        crearusuario: 'Administrar Usuarios',
        editarusuario: 'Administrar Usuarios',
        eliminarusuario: 'Administrar Usuarios',

        iniciosolicitud: 'Solicitudes',
        iniciocotizacion: 'Cotizaciones',
        inicioorden: 'Órdenes',
        inicioresena: 'Reseñas',
        iniciocomentario: 'Comentarios',
        eliminarcomentario: 'Comentarios',
        inicioreportes: 'Reportes PDF',

        perfilprestador: 'Mi Perfil Profesional',
        misservicios: 'Mi catálogo',
        solicitudesprestador: 'Solicitudes Recibidas',
        cotizacionesprestador: 'Mis Cotizaciones',
        ordenesprestador: 'Órdenes de Servicio',
        resenasprestador: 'Mi Perfil Profesional',

        iniciocliente: 'Inicio',
        buscarservicios: 'Buscar Servicios',
        perfilcliente: 'Mi Perfil',
        missolicitudes: 'Mis Solicitudes',
        miscotizaciones: 'Mis Solicitudes',
        misordenes: 'Mis Solicitudes',
        favoritoscliente: 'Favoritos',
        misresenas: 'Mis Reseñas'
    };

    const secciones = {
        inicioprestador: 'prestadores',
        crearprestador: 'prestadores',
        editarprestador: 'prestadores',
        eliminarprestador: 'prestadores',

        inicioservicio: 'servicios',
        crearservicio: 'servicios',
        editarservicio: 'servicios',
        eliminarservicio: 'servicios',
        misservicios: 'servicios',

        iniciocategoria: 'categorias',
        crearcategoria: 'categorias',
        editarcategoria: 'categorias',
        eliminarcategoria: 'categorias',

        iniciousuario: 'usuarios',
        crearusuario: 'usuarios',
        editarusuario: 'usuarios',
        eliminarusuario: 'usuarios',

        iniciosolicitud: 'solicitudes',
        solicitudesprestador: 'solicitudes',
        missolicitudes: 'solicitudes',

        iniciocotizacion: 'cotizaciones',
        cotizacionesprestador: 'cotizaciones',
        miscotizaciones: 'solicitudes',

        inicioorden: 'ordenes',
        ordenesprestador: 'ordenes',
        misordenes: 'solicitudes',

        inicioresena: 'resenas',
        resenasprestador: 'perfil',
        misresenas: 'resenas',

        iniciocomentario: 'comentarios',
        eliminarcomentario: 'comentarios',
        inicioreportes: 'reportes',

        perfilprestador: 'perfil',
        perfilcliente: 'perfil',
        iniciocliente: 'inicio',
        buscarservicios: 'buscar',
        favoritoscliente: 'favoritos'
    };

    const titulo = document.querySelector('[data-admin-title]');

    if (titulo && titulos[vista]) {
        titulo.textContent = titulos[vista];
    }

    const seccionActual = secciones[vista] || '';

    document.querySelectorAll('.admin-menu-link[data-section]').forEach(function (enlace) {
        const activo = enlace.dataset.section === seccionActual;

        enlace.classList.toggle('active', activo);

        if (activo) {
            enlace.setAttribute('aria-current', 'page');
        } else {
            enlace.removeAttribute('aria-current');
        }
    });
}


/** Quita acentos y normaliza texto para comparar búsquedas. */
function normalizarTexto(texto){
    return String(texto || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();
}


/** Filtra una tabla usando el contenido completo de cada fila. */
function filtrarTabla(input){
    const idTabla = input.getAttribute('data-live-filter');
    const tabla = document.getElementById(idTabla);

    if (!tabla) {
        return;
    }

    const consulta = normalizarTexto(input.value);
    const cuerpo = tabla.tBodies[0];

    if (!cuerpo) {
        return;
    }

    const filas = Array.from(cuerpo.rows).filter(function (fila) {
        return !fila.hasAttribute('data-filter-empty');
    });

    const filaVacia = cuerpo.querySelector('[data-filter-empty]');
    const contador = document.querySelector(
        '[data-live-filter-count="' + idTabla + '"]'
    );

    let visibles = 0;

    filas.forEach(function (fila) {
        const textoFila = normalizarTexto(fila.innerText || fila.textContent);
        const coincide = consulta === '' || textoFila.indexOf(consulta) !== -1;

        fila.style.display = coincide ? '' : 'none';

        if (coincide) {
            visibles++;
        }
    });

    if (filaVacia) {
        filaVacia.style.display = visibles === 0 ? 'table-row' : 'none';
    }

    if (contador) {
        contador.textContent = visibles + (visibles === 1 ? ' registro' : ' registros');
    }
}


/** Inicializa los filtros automáticos de las tablas administrativas. */
function inicializarFiltrosAutomaticos(){
    document.querySelectorAll('[data-live-filter]').forEach(function (input) {
        input.addEventListener('input', function () {
            filtrarTabla(input);
        });

        /* También cubre el botón de limpiar que incluyen algunos navegadores. */
        input.addEventListener('search', function () {
            filtrarTabla(input);
        });

        filtrarTabla(input);
    });
}


/** Muestra campos adicionales cuando el registro es de tipo prestador. */
function configurarRegistroPrestador(){
    const selector = document.getElementById('tipoCuenta');
    const campos = document.getElementById('camposPrestador');

    if (!selector || !campos) {
        return;
    }

    function actualizar(){
        campos.hidden = selector.value !== 'prestador';
    }

    selector.addEventListener('change', actualizar);
    actualizar();
}


/** Recuerda en este dispositivo las preferencias visuales del perfil. */
function configurarPreferenciasPerfil(){
    document.querySelectorAll('[data-profile-preference]').forEach(function (control) {
        const clave = 'kindo.preference.' + control.name;

        try {
            const valorGuardado = window.localStorage.getItem(clave);
            if (valorGuardado !== null) {
                control.checked = valorGuardado === 'true';
            }
        } catch (error) {
            /* La interfaz sigue funcionando si el navegador bloquea el almacenamiento. */
        }

        control.addEventListener('change', function () {
            try {
                window.localStorage.setItem(clave, String(control.checked));
            } catch (error) {
                /* No se interrumpe la navegación por una preferencia opcional. */
            }
        });
    });
}

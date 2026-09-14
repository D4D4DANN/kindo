/** Mensajes breves y accesibles para las operaciones de Kindo. */
(function () {
    'use strict';

    var mensajes = {
        'servicio-registrado': 'Servicio publicado correctamente.',
        'servicio-actualizado': 'Servicio actualizado correctamente.',
        'servicio-pausado': 'Servicio pausado.',
        'servicio-activado': 'Servicio activado.',
        'servicio-eliminado': 'Servicio eliminado.',
        'solicitud-enviada': 'Solicitud enviada correctamente.',
        'cotizacion-enviada': 'Cotización enviada correctamente.',
        'cotizacion-aceptada': 'Cotización aceptada. Se generó la orden.',
        'cotizacion-rechazada': 'Cotización rechazada.',
        'orden-actualizada': 'Estado de la orden actualizado.',
        'resena-publicada': 'Reseña publicada. Gracias por compartir tu experiencia.',
        'favorito-eliminado': 'Servicio eliminado de favoritos.',
        'perfil-actualizado': 'Perfil actualizado correctamente.'
    };

    var url = new URL(window.location.href);
    var codigo = url.searchParams.get('mensaje');
    var contenedor = document.querySelector('.admin-main');

    if (!codigo || !mensajes[codigo] || !contenedor) {
        return;
    }

    var alerta = document.createElement('div');
    alerta.className = 'admin-crud-alert';
    alerta.setAttribute('role', 'status');
    alerta.setAttribute('aria-live', 'polite');
    alerta.textContent = mensajes[codigo];

    contenedor.insertBefore(alerta, contenedor.firstChild);

    url.searchParams.delete('mensaje');
    window.history.replaceState({}, document.title, url.pathname + url.search + url.hash);

    window.setTimeout(function () {
        alerta.classList.add('is-hiding');

        window.setTimeout(function () {
            alerta.remove();
        }, 220);
    }, 4500);
}());

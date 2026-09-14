/**
 * Diálogo de confirmación accesible para acciones destructivas.
 * Conserva el foco, permite Escape y contiene la navegación con Tab.
 */
(function () {
    let targetUrl = '';
    let triggerElement = null;

    function getModal() {
        let overlay = document.querySelector('.confirm-overlay');

        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'confirm-overlay';
            overlay.setAttribute('aria-hidden', 'true');
            overlay.innerHTML = `
                <div
                    class="confirm-box"
                    role="alertdialog"
                    aria-modal="true"
                    aria-labelledby="confirmTitle"
                    aria-describedby="confirmMessage"
                    tabindex="-1"
                >
                    <div class="confirm-icon" aria-hidden="true">
                        <span class="ui-icon ui-icon-trash ui-icon-lg"></span>
                    </div>
                    <h2 id="confirmTitle">Eliminar registro</h2>
                    <p id="confirmMessage">¿Estás seguro de eliminar el registro? Ya no podrás recuperarlo.</p>
                    <div class="confirm-actions">
                        <button type="button" class="confirm-cancel">Cancelar</button>
                        <button type="button" class="confirm-accept">Eliminar</button>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);

            overlay.querySelector('.confirm-cancel').addEventListener('click', closeModal);
            overlay.querySelector('.confirm-accept').addEventListener('click', function () {
                if (targetUrl) {
                    window.location.assign(targetUrl);
                }
            });

            overlay.addEventListener('click', function (event) {
                if (event.target === overlay) {
                    closeModal();
                }
            });

            overlay.addEventListener('keydown', contenerFoco);
        }

        return overlay;
    }

    function elementosEnfocables(dialogo) {
        return Array.from(dialogo.querySelectorAll(
            'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter(function (elemento) {
            return !elemento.hidden && elemento.getClientRects().length > 0;
        });
    }

    function contenerFoco(event) {
        if (event.key !== 'Tab') {
            return;
        }

        const dialogo = event.currentTarget.querySelector('.confirm-box');
        const enfocables = elementosEnfocables(dialogo);

        if (enfocables.length === 0) {
            event.preventDefault();
            dialogo.focus();
            return;
        }

        const primero = enfocables[0];
        const ultimo = enfocables[enfocables.length - 1];

        if (event.shiftKey && document.activeElement === primero) {
            event.preventDefault();
            ultimo.focus();
        } else if (!event.shiftKey && document.activeElement === ultimo) {
            event.preventDefault();
            primero.focus();
        }
    }

    function openModal(link) {
        const overlay = getModal();
        const shell = document.querySelector('.admin-shell');

        triggerElement = link;
        targetUrl = link.getAttribute('href') || '';
        const aceptar = overlay.querySelector('.confirm-accept');
        const icono = overlay.querySelector('.confirm-icon .ui-icon');

        overlay.querySelector('#confirmTitle').textContent =
            link.dataset.confirmTitle || 'Eliminar registro';
        overlay.querySelector('#confirmMessage').textContent =
            link.dataset.confirmMessage || '¿Estás seguro de eliminar el registro? Ya no podrás recuperarlo.';
        aceptar.textContent = link.dataset.confirmAccept || 'Eliminar';
        icono.className = link.hasAttribute('data-confirm-delete')
            ? 'ui-icon ui-icon-trash ui-icon-lg'
            : 'ui-icon ui-icon-logout ui-icon-lg';

        overlay.classList.add('active');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        if (shell) {
            shell.inert = true;
        }

        window.requestAnimationFrame(function () {
            overlay.querySelector('.confirm-cancel').focus();
        });
    }

    function closeModal() {
        const overlay = document.querySelector('.confirm-overlay');
        const shell = document.querySelector('.admin-shell');

        if (!overlay || !overlay.classList.contains('active')) {
            return;
        }

        overlay.classList.remove('active');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        if (shell) {
            shell.inert = false;
        }

        targetUrl = '';

        if (triggerElement && document.contains(triggerElement)) {
            triggerElement.focus();
        }
        triggerElement = null;
    }

    document.addEventListener('click', function (event) {
        const link = event.target.closest('[data-confirm-delete], [data-confirm-action]');

        if (!link) {
            return;
        }

        event.preventDefault();
        openModal(link);
    });

    document.addEventListener('keydown', function (event) {
        const overlay = document.querySelector('.confirm-overlay.active');

        if (event.key === 'Escape' && overlay) {
            event.preventDefault();
            closeModal();
        }
    });
})();

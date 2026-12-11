(function () {
    'use strict';

    const english = document.documentElement.lang.toLowerCase().startsWith('en');
    const messages = english
        ? {
            offline: '⚠ You are offline. Form submissions are paused.',
            online: '✓ Connection restored. You can retry your submission.',
            sending: 'Sending your request…',
            failed: '⚠ The request could not be confirmed because of a network problem. Your entries are saved here. Reconnect and retry without changing them.',
            retry: 'Retry request',
            server: '⚠ The server could not confirm the request. Your entries are preserved; retry the same request.',
            conflict: '⚠ This request was already sent with different data. Reload the page before submitting again.',
            retryDone: 'Request already completed; returning to its result.'
        }
        : {
            offline: '⚠ Vous êtes hors ligne. Les envois sont suspendus.',
            online: '✓ Connexion rétablie. Vous pouvez réessayer votre envoi.',
            sending: 'Envoi de la demande…',
            failed: '⚠ La demande n’a pas pu être confirmée à cause du réseau. Vos saisies sont conservées ici. Reconnectez-vous puis réessayez sans les modifier.',
            retry: 'Réessayer',
            server: '⚠ Le serveur n’a pas pu confirmer la demande. Vos saisies sont conservées; réessayez la même demande.',
            conflict: '⚠ Cette demande a déjà été envoyée avec des données différentes. Rechargez la page avant de soumettre à nouveau.',
            retryDone: 'Demande déjà traitée; retour au résultat.'
        };

    const formStates = new WeakMap();
    const status = document.createElement('div');
    status.className = 'network-status';
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');
    status.hidden = true;
    document.body.prepend(status);

    function updateNetworkStatus(showOnlineNotice) {
        if (!navigator.onLine) {
            status.textContent = messages.offline;
            status.classList.add('network-status-offline');
            status.hidden = false;
            return;
        }

        status.classList.remove('network-status-offline');
        if (showOnlineNotice) {
            status.textContent = messages.online;
            status.hidden = false;
            window.setTimeout(function () {
                if (navigator.onLine) {
                    status.hidden = true;
                }
            }, 5000);
        } else {
            status.hidden = true;
        }
    }

    window.addEventListener('offline', function () {
        updateNetworkStatus(false);
    });
    window.addEventListener('online', function () {
        updateNetworkStatus(true);
    });
    updateNetworkStatus(false);

    function makeRequestId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }

        const bytes = new Uint8Array(16);
        window.crypto.getRandomValues(bytes);
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        const hex = Array.from(bytes, function (byte) {
            return byte.toString(16).padStart(2, '0');
        }).join('');

        return hex.slice(0, 8) + '-' + hex.slice(8, 12) + '-' + hex.slice(12, 16)
            + '-' + hex.slice(16, 20) + '-' + hex.slice(20);
    }

    function setFormLocked(form, locked) {
        form.querySelectorAll('input, select, textarea, button').forEach(function (control) {
            if (control.type !== 'hidden') {
                control.disabled = locked;
            }
        });
        form.setAttribute('aria-busy', locked ? 'true' : 'false');
    }

    function showFeedback(form, state, message, canRetry) {
        let feedback = form.nextElementSibling;
        if (!feedback || !feedback.classList.contains('network-form-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'network-form-feedback';
            feedback.setAttribute('role', 'alert');
            feedback.setAttribute('aria-live', 'assertive');
            form.insertAdjacentElement('afterend', feedback);
        }

        feedback.replaceChildren();
        const text = document.createElement('p');
        text.textContent = message;
        feedback.appendChild(text);

        if (canRetry) {
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'network-retry-button';
            retry.textContent = messages.retry;
            retry.addEventListener('click', function () {
                sendForm(form, state);
            });
            feedback.appendChild(retry);
        }
    }

    function renderResponse(html) {
        document.open();
        document.write(html);
        document.close();
    }

    async function sendForm(form, state) {
        if (state.inFlight) {
            return;
        }

        state.inFlight = true;
        setFormLocked(form, true);
        showFeedback(form, state, messages.sending, false);

        if (!navigator.onLine) {
            state.inFlight = false;
            state.failed = true;
            setFormLocked(form, true);
            showFeedback(form, state, messages.failed, true);
            return;
        }

        try {
            const response = await fetch(form.action || window.location.href, {
                method: 'POST',
                body: state.data,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                redirect: 'follow'
            });

            const replay = response.headers.get('X-Idempotency-Replay');
            if (replay === 'completed') {
                const location = response.headers.get('X-Idempotency-Location');
                if (location && location.startsWith('/') && !location.startsWith('//')) {
                    window.location.assign(location);
                    return;
                }
                showFeedback(form, state, messages.retryDone, false);
                state.inFlight = false;
                setFormLocked(form, false);
                return;
            }
            if (replay === 'conflict') {
                state.inFlight = false;
                showFeedback(form, state, messages.conflict, false);
                return;
            }

            if (!response.ok) {
                state.inFlight = false;
                state.failed = true;
                showFeedback(form, state, messages.server, true);
                return;
            }

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            renderResponse(await response.text());
        } catch (error) {
            state.inFlight = false;
            state.failed = true;
            setFormLocked(form, true);
            showFeedback(form, state, messages.failed, true);
        }
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.method.toUpperCase() !== 'POST') {
            return;
        }

        event.preventDefault();
        let state = formStates.get(form);
        if (state && state.failed) {
            sendForm(form, state);
            return;
        }

        const data = event.submitter
            ? new FormData(form, event.submitter)
            : new FormData(form);
        const requestId = makeRequestId();
        data.set('_request_id', requestId);
        state = { data: data, requestId: requestId, inFlight: false, failed: false };
        formStates.set(form, state);
        sendForm(form, state);
    });
}());

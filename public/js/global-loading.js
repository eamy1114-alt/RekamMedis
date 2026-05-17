(function () {
    let activeRequests = 0;
    let overlay;
    let messageNode;

    function ensureOverlay() {
        if (overlay) {
            return overlay;
        }

        overlay = document.createElement('div');
        overlay.className = 'app-loading-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        overlay.innerHTML = `
            <div class="app-loading-panel" role="status" aria-live="polite">
                <span class="app-loading-spinner" aria-hidden="true"></span>
                <span class="app-loading-copy">
                    <strong>Mohon tunggu</strong>
                    <small data-loading-message>Memproses permintaan...</small>
                </span>
            </div>
        `;

        document.body.appendChild(overlay);
        messageNode = overlay.querySelector('[data-loading-message]');

        return overlay;
    }

    function setMessage(message) {
        ensureOverlay();
        messageNode.textContent = message || 'Memproses permintaan...';
    }

    function show(message) {
        activeRequests += 1;
        setMessage(message);
        ensureOverlay().setAttribute('aria-hidden', 'false');
        document.body.classList.add('app-is-loading');
    }

    function hide(force = false) {
        activeRequests = force ? 0 : Math.max(activeRequests - 1, 0);

        if (activeRequests > 0 || !overlay) {
            return;
        }

        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('app-is-loading');
    }

    function rememberButtonState(button) {
        if (!(button instanceof HTMLElement) || button.dataset.loadingActive === 'true') {
            return;
        }

        button.dataset.loadingActive = 'true';
        button.dataset.loadingWasDisabled = button.matches(':disabled') ? 'true' : 'false';
        button.setAttribute('aria-busy', 'true');

        if (button instanceof HTMLInputElement) {
            button.dataset.loadingOriginalValue = button.value;
        } else {
            button.dataset.loadingOriginalHtml = button.innerHTML;
        }
    }

    function lockButton(button, label = 'Memproses...') {
        if (!(button instanceof HTMLElement) || button.dataset.loadingActive === 'true') {
            return;
        }

        rememberButtonState(button);

        if ('disabled' in button) {
            button.disabled = true;
        }

        button.classList.add('is-loading-action');

        if (button instanceof HTMLInputElement) {
            button.value = label;
            return;
        }

        button.innerHTML = `
            <span class="button-loading-spinner" aria-hidden="true"></span>
            <span>${label}</span>
        `;
    }

    function unlockButton(button) {
        if (!(button instanceof HTMLElement) || button.dataset.loadingActive !== 'true') {
            return;
        }

        button.classList.remove('is-loading-action');
        button.removeAttribute('aria-busy');

        if (button instanceof HTMLInputElement) {
            button.value = button.dataset.loadingOriginalValue || button.value;
            delete button.dataset.loadingOriginalValue;
        } else {
            button.innerHTML = button.dataset.loadingOriginalHtml || button.innerHTML;
            delete button.dataset.loadingOriginalHtml;
        }

        if ('disabled' in button) {
            button.disabled = button.dataset.loadingWasDisabled === 'true';
        }

        delete button.dataset.loadingWasDisabled;
        delete button.dataset.loadingActive;
    }

    function submitButtons(form) {
        return Array.from(form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]'));
    }

    function lockForm(form, submitter) {
        submitButtons(form).forEach(button => {
            const label = button === submitter
                ? (button.dataset.loadingLabel || 'Memproses...')
                : (button.dataset.loadingLabel || button.textContent?.trim() || 'Memproses...');
            lockButton(button, label);
        });
    }

    function unlockForm(form) {
        submitButtons(form).forEach(unlockButton);
        delete form.dataset.loadingSubmitted;
    }

    function run(button, task, options = {}) {
        if (button instanceof HTMLElement && button.dataset.loadingActive === 'true') {
            return Promise.resolve(null);
        }

        const label = options.label || 'Memproses...';
        const message = options.message || 'Memproses permintaan...';
        lockButton(button, label);
        show(message);

        return Promise.resolve()
            .then(task)
            .finally(function () {
                unlockButton(button);
                hide();
            });
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || form.dataset.skipGlobalLoading === 'true' || event.defaultPrevented) {
            return;
        }

        if (form.dataset.loadingSubmitted === 'true') {
            event.preventDefault();
            return;
        }

        form.dataset.loadingSubmitted = 'true';
        lockForm(form, event.submitter);
        show(form.dataset.loadingMessage || 'Memproses permintaan...');
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-loading-submitted="true"]').forEach(unlockForm);
        hide(true);
    });

    window.AppLoading = {
        show,
        hide,
        run,
        lockButton,
        unlockButton,
    };
})();

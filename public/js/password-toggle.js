(function () {
    const eyeIcon = `
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M2.25 12s3.5-6.75 9.75-6.75S21.75 12 21.75 12 18.25 18.75 12 18.75 2.25 12 2.25 12Z"></path>
            <circle cx="12" cy="12" r="3.25"></circle>
        </svg>
    `;
    const eyeOffIcon = `
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3 3l18 18"></path>
            <path d="M10.58 10.58a2 2 0 0 0 2.84 2.84"></path>
            <path d="M9.88 4.74A10.76 10.76 0 0 1 12 4.5c6.25 0 9.75 7.5 9.75 7.5a17.32 17.32 0 0 1-3.18 4.22"></path>
            <path d="M6.18 6.18C3.62 8.07 2.25 12 2.25 12S5.75 19.5 12 19.5a10.82 10.82 0 0 0 4.09-.8"></path>
        </svg>
    `;

    function enhancePasswordInput(input) {
        if (input.dataset.passwordToggleReady === 'true') {
            return;
        }

        input.dataset.passwordToggleReady = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'password-field';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'password-toggle-button';
        button.setAttribute('aria-label', 'Tampilkan password');
        button.setAttribute('aria-pressed', 'false');
        button.title = 'Tampilkan password';
        button.innerHTML = eyeIcon;

        button.addEventListener('click', function () {
            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            button.setAttribute('aria-label', shouldShow ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
            button.title = shouldShow ? 'Sembunyikan password' : 'Tampilkan password';
            button.innerHTML = shouldShow ? eyeOffIcon : eyeIcon;
        });

        wrapper.appendChild(button);
    }

    function initPasswordToggles(root = document) {
        root.querySelectorAll('input[type="password"]').forEach(enhancePasswordInput);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initPasswordToggles();
        });
    } else {
        initPasswordToggles();
    }

    const observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (!(node instanceof Element)) {
                    return;
                }

                if (node.matches('input[type="password"]')) {
                    enhancePasswordInput(node);
                }

                initPasswordToggles(node);
            });
        });
    });

    observer.observe(document.documentElement, {
        childList: true,
        subtree: true,
    });

    window.initPasswordToggles = initPasswordToggles;
})();

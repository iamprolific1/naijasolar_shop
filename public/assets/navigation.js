(() => {
    const header = document.querySelector('.site-header');
    const toggle = document.querySelector('#mobile-menu-toggle');
    const navigation = document.querySelector('#primary-navigation');

    if (!header || !toggle || !navigation) return;

    const closeMenu = (restoreFocus = false) => {
        header.classList.remove('is-menu-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open menu');
        if (restoreFocus) toggle.focus();
    };

    toggle.addEventListener('click', () => {
        if (toggle.getAttribute('aria-expanded') === 'true') {
            closeMenu();
            return;
        }
        header.classList.add('is-menu-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Close menu');
    });

    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') closeMenu(true);
    });

    document.addEventListener('click', (event) => {
        if (toggle.getAttribute('aria-expanded') === 'true' && !header.contains(event.target)) closeMenu();
    });

    window.matchMedia('(min-width: 901px)').addEventListener('change', (event) => {
        if (event.matches) closeMenu();
    });
})();

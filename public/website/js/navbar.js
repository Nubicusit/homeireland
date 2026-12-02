(() => {
    'use strict';

    const menu = document.querySelector('.site-mobile-menu');
    const body = menu?.querySelector('.site-mobile-menu-body');
    if (!body) return;

    document.querySelectorAll('.js-clone-nav').forEach(nav => {
        const clone = nav.cloneNode(true);
        clone.className = 'site-nav-wrap';
        body.append(clone);
    });

    body.querySelectorAll('.has-children').forEach((item, index) => {
        const submenu = item.querySelector(':scope > .dropdown');
        if (!submenu) return;

        submenu.className = 'collapse';
        submenu.id = 'mobile-navigation-submenu-' + index;

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'arrow-collapse collapsed border-0';
        toggle.dataset.bsToggle = 'collapse';
        toggle.dataset.bsTarget = '#' + submenu.id;
        toggle.setAttribute('aria-controls', submenu.id);
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Toggle ' + item.querySelector(':scope > a')?.textContent.trim());
        item.prepend(toggle);
    });

    const toggles = [...document.querySelectorAll('.js-menu-toggle')];
    let opener;

    function setOpen(open) {
        document.body.classList.toggle('offcanvas-menu', open);
        toggles.forEach(toggle => {
            toggle.classList.toggle('active', open);
            toggle.setAttribute('aria-expanded', String(open));
        });
    }

    toggles.forEach(toggle => {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', event => {
            event.preventDefault();
            const open = !document.body.classList.contains('offcanvas-menu');
            if (open) opener = toggle;
            setOpen(open);
            if (!open && menu.contains(toggle)) opener?.focus();
        });
    });

    document.addEventListener('click', event => {
        if (!menu.contains(event.target) && !toggles.some(toggle => toggle.contains(event.target))) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && document.body.classList.contains('offcanvas-menu')) {
            setOpen(false);
            opener?.focus();
        }
    });
})();

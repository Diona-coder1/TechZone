// TechZone front-end helpers: mobile navigation toggle only.
// All forms work without JavaScript (plain POST requests).
(function () {
    'use strict';

    var toggle = document.querySelector('[data-nav-toggle]');
    var nav = document.querySelector('[data-nav]');
    if (!toggle || !nav) {
        return;
    }
    toggle.addEventListener('click', function () {
        nav.classList.toggle('is-open');
    });
})();
